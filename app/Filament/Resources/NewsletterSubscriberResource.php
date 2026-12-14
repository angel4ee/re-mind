<?php

namespace App\Filament\Resources;

use App\Filament\Resources\NewsletterSubscriberResource\Pages\ListNewsletterSubscribers;
use App\Models\NewsletterSubscriber;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class NewsletterSubscriberResource extends Resource
{
    protected static ?string $model = NewsletterSubscriber::class;

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;

    protected static ?int $navigationSort = 26;

    public static function getNavigationLabel(): string
    {
        return __('subscribe.a_nav');
    }

    public static function getModelLabel(): string
    {
        return __('subscribe.a_label');
    }

    public static function getPluralModelLabel(): string
    {
        return __('subscribe.a_nav');
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('email')->label(__('subscribe.a_email'))->searchable()->sortable()->copyable(),
                TextColumn::make('locale')->label(__('subscribe.a_locale'))->formatStateUsing(fn ($state) => strtoupper((string) $state))->sortable(),
                TextColumn::make('status')->label(__('subscribe.a_status'))->badge()
                    ->formatStateUsing(fn ($state) => __('subscribe.a_'.$state))
                    ->color(fn ($state) => $state === NewsletterSubscriber::SUBSCRIBED ? 'success' : 'gray')
                    ->sortable(),
                TextColumn::make('subscribed_at')->label(__('subscribe.a_subscribed_at'))->dateTime()->sortable(),
                TextColumn::make('unsubscribed_at')->label(__('subscribe.a_unsubscribed_at'))->dateTime()->sortable()->placeholder('—'),
            ])
            ->filters([
                SelectFilter::make('status')->label(__('subscribe.a_status'))->options([
                    NewsletterSubscriber::SUBSCRIBED => __('subscribe.a_subscribed'),
                    NewsletterSubscriber::UNSUBSCRIBED => __('subscribe.a_unsubscribed'),
                ]),
                SelectFilter::make('locale')->label(__('subscribe.a_locale'))
                    ->options(collect(config('app.available_locales'))->mapWithKeys(fn ($l) => [$l => strtoupper($l)])->all()),
            ])
            ->recordActions([
                Action::make('unsubscribe')
                    ->label(__('subscribe.a_unsubscribe'))
                    ->icon(Heroicon::OutlinedXCircle)
                    ->color('gray')
                    ->requiresConfirmation()
                    ->visible(fn (NewsletterSubscriber $record) => $record->isSubscribed())
                    ->action(fn (NewsletterSubscriber $record) => $record->unsubscribe()),
                Action::make('resubscribe')
                    ->label(__('subscribe.a_resubscribe'))
                    ->icon(Heroicon::OutlinedArrowPath)
                    ->requiresConfirmation()
                    ->visible(fn (NewsletterSubscriber $record) => ! $record->isSubscribed())
                    ->action(fn (NewsletterSubscriber $record) => $record->resubscribe()),
            ])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])])
            ->defaultSort('subscribed_at', 'desc');
    }

    /** CSV for Mailchimp & co. Cells that could be read as spreadsheet formulas are neutralised. */
    public static function csvResponse(bool $subscribedOnly)
    {
        $name = 'newsletter-subscribers'.($subscribedOnly ? '' : '-all').'-'.now()->format('Y-m-d').'.csv';
        $safe = fn ($v) => preg_match('/^[=+\-@\t\r]/', (string) $v) ? "'".$v : $v;

        return response()->streamDownload(function () use ($subscribedOnly, $safe) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['email', 'locale', 'status', 'subscribed_at', 'unsubscribed_at']);

            NewsletterSubscriber::query()
                ->when($subscribedOnly, fn ($q) => $q->subscribed())
                ->orderBy('id')
                ->each(fn ($s) => fputcsv($out, [
                    $safe($s->email), $s->locale, $s->status,
                    $s->subscribed_at?->toDateTimeString(), $s->unsubscribed_at?->toDateTimeString(),
                ]));

            fclose($out);
        }, $name, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public static function getPages(): array
    {
        return ['index' => ListNewsletterSubscribers::route('/')];
    }
}
