<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ResultResource\Pages\CreateResult;
use App\Filament\Resources\ResultResource\Pages\EditResult;
use App\Filament\Resources\ResultResource\Pages\ListResults;
use App\Models\Result;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ResultResource extends Resource
{
    protected static ?string $model = Result::class;

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedTrophy;

    protected static ?int $navigationSort = 20;

    public static function getNavigationLabel(): string
    {
        return __('admin.results');
    }

    public static function getModelLabel(): string
    {
        return __('admin.result');
    }

    public static function getPluralModelLabel(): string
    {
        return __('admin.results');
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('title')
                ->label(__('admin.title'))
                ->required()
                ->maxLength(255),
            Textarea::make('description')
                ->label(__('admin.description'))
                ->rows(4)
                ->maxLength(1000)
                ->columnSpanFull(),
            FileUpload::make('image')
                ->label(__('admin.image'))
                ->image()
                ->imageEditor()
                ->disk('public')
                ->directory('results/images')
                ->maxSize(4096),
            TextInput::make('link')
                ->label(__('admin.link'))
                ->helperText(__('admin.link_help'))
                ->maxLength(2048),
            FileUpload::make('file')
                ->label(__('admin.file'))
                ->disk('public')
                ->directory('results/files')
                ->maxSize(51200),
            TextInput::make('sort_order')
                ->label(__('admin.sort_order'))
                ->numeric()
                ->integer()
                ->default(0)
                ->required()
                ->helperText(__('admin.sort_help')),
            Toggle::make('is_published')
                ->label(__('admin.published'))
                ->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')->label('')->disk('public'),
                TextColumn::make('title')->label(__('admin.title'))->searchable()->limit(60),
                TextColumn::make('sort_order')->label(__('admin.order'))->sortable(),
                IconColumn::make('is_published')->label(__('admin.published'))->boolean(),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()])
            ->defaultSort('sort_order');
    }

    public static function getPages(): array
    {
        return [
            'index' => ListResults::route('/'),
            'create' => CreateResult::route('/create'),
            'edit' => EditResult::route('/{record}/edit'),
        ];
    }
}
