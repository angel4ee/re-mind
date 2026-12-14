<?php

namespace App\Filament\Resources\NewsletterSubscriberResource\Pages;

use App\Filament\Resources\NewsletterSubscriberResource;
use Filament\Actions\Action;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Icons\Heroicon;

class ListNewsletterSubscribers extends ListRecords
{
    protected static string $resource = NewsletterSubscriberResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('export_all')
                ->label(__('subscribe.a_export_all'))
                ->color('gray')
                ->action(fn () => NewsletterSubscriberResource::csvResponse(false)),
            Action::make('export')
                ->label(__('subscribe.a_export'))
                ->icon(Heroicon::OutlinedArrowDownTray)
                ->action(fn () => NewsletterSubscriberResource::csvResponse(true)),
        ];
    }
}
