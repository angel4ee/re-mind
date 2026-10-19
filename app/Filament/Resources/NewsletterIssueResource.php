<?php

namespace App\Filament\Resources;

use App\Filament\Resources\NewsletterIssueResource\Pages\CreateNewsletterIssue;
use App\Filament\Resources\NewsletterIssueResource\Pages\EditNewsletterIssue;
use App\Filament\Resources\NewsletterIssueResource\Pages\ListNewsletterIssues;
use App\Models\NewsletterIssue;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class NewsletterIssueResource extends Resource
{
    protected static ?string $model = NewsletterIssue::class;

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedEnvelope;

    protected static ?int $navigationSort = 25;

    public static function getNavigationLabel(): string
    {
        return __('admin.newsletter_issues');
    }

    public static function getModelLabel(): string
    {
        return __('admin.newsletter_issue');
    }

    public static function getPluralModelLabel(): string
    {
        return __('admin.newsletter_issues');
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('title')
                ->label(__('admin.title'))
                ->helperText(__('admin.newsletter_title_help'))
                ->required()
                ->maxLength(255)
                ->columnSpanFull(),
            Repeater::make('highlights')
                ->label(__('admin.newsletter_highlights'))
                ->helperText(__('admin.newsletter_highlights_help'))
                ->schema([
                    TextInput::make('title')->label(__('admin.title'))->required()->maxLength(120),
                    Textarea::make('text')->label(__('admin.description'))->rows(3)->required()->maxLength(400),
                ])
                ->maxItems(3)
                ->addActionLabel(__('admin.newsletter_add_highlight'))
                ->columnSpanFull(),
            Repeater::make('sections')
                ->label(__('admin.newsletter_sections'))
                ->helperText(__('admin.newsletter_sections_help'))
                ->schema([
                    FileUpload::make('image')
                        ->label(__('admin.image'))
                        ->image()
                        ->imageEditor()
                        ->disk('public')
                        ->directory('newsletter')
                        ->maxSize(4096),
                    TextInput::make('title')->label(__('admin.title'))->required()->maxLength(160),
                    Textarea::make('body')->label(__('admin.newsletter_body'))->rows(6)->required()->maxLength(4000),
                ])
                ->addActionLabel(__('admin.newsletter_add_section'))
                ->collapsible()
                ->columnSpanFull(),
            DateTimePicker::make('published_at')
                ->label(__('admin.newsletter_published_at'))
                ->default(now()),
            Toggle::make('is_published')
                ->label(__('admin.published'))
                ->helperText(__('admin.newsletter_publish_help'))
                ->default(false),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->label(__('admin.title'))->searchable()->limit(60),
                TextColumn::make('published_at')->label(__('admin.newsletter_published_at'))->dateTime()->sortable(),
                IconColumn::make('is_published')->label(__('admin.published'))->boolean(),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()])
            ->defaultSort('published_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => ListNewsletterIssues::route('/'),
            'create' => CreateNewsletterIssue::route('/create'),
            'edit' => EditNewsletterIssue::route('/{record}/edit'),
        ];
    }
}
