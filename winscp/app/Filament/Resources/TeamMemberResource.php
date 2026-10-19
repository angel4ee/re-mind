<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TeamMemberResource\Pages\ManageTeamMembers;
use App\Models\TeamMember;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class TeamMemberResource extends Resource
{
    protected static ?string $model = TeamMember::class;

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;

    protected static ?int $navigationSort = 30;

    protected static function partnerOptions(): array
    {
        return collect(array_keys(config('consortium')))
            ->mapWithKeys(fn (string $slug) => [$slug => trans('consortium.partners.'.$slug.'.name', [], 'en')])
            ->all();
    }

    public static function getNavigationLabel(): string
    {
        return __('admin.team_members');
    }

    public static function getModelLabel(): string
    {
        return __('admin.team_member');
    }

    public static function getPluralModelLabel(): string
    {
        return __('admin.team_members');
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('partner')
                ->label(__('admin.partner'))
                ->options(fn () => static::partnerOptions())
                ->required()
                ->searchable(),
            TextInput::make('name')
                ->label(__('admin.name'))
                ->required()
                ->maxLength(255),
            FileUpload::make('photo')
                ->label(__('admin.photo'))
                ->image()
                ->imageEditor()
                ->disk('public')
                ->directory('team')
                ->maxSize(4096),
            TextInput::make('sort_order')
                ->label(__('admin.sort_order'))
                ->numeric()
                ->integer()
                ->default(0)
                ->required()
                ->helperText(__('admin.sort_help_team')),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('partner')->label(__('admin.partner'))->formatStateUsing(fn (string $state) => strtoupper($state))->sortable(),
                TextColumn::make('name')->label(__('admin.name'))->searchable(),
                TextColumn::make('sort_order')->label(__('admin.order'))->sortable(),
            ])
            ->filters([
                SelectFilter::make('partner')->label(__('admin.partner'))->options(fn () => static::partnerOptions()),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()])
            ->modifyQueryUsing(fn ($query) => $query->orderBy('partner')->orderBy('sort_order'));
    }

    public static function getPages(): array
    {
        return ['index' => ManageTeamMembers::route('/')];
    }
}
