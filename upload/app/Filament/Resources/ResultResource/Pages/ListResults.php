<?php

namespace App\Filament\Resources\ResultResource\Pages;

use App\Filament\Concerns\Translatable;
use App\Filament\Resources\ResultResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListResults extends ListRecords
{
    use Translatable;

    protected static string $resource = ResultResource::class;

    protected function getHeaderActions(): array
    {
        return [
            $this->localeSwitcherAction(),
            CreateAction::make(),
        ];
    }
}
