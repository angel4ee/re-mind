<?php

namespace App\Filament\Resources\ResultResource\Pages;

use App\Filament\Concerns\FillsTranslatedFormData;
use App\Filament\Concerns\Translatable;
use App\Filament\Resources\ResultResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditResult extends EditRecord
{
    use FillsTranslatedFormData, Translatable;

    protected static string $resource = ResultResource::class;

    protected function getHeaderActions(): array
    {
        return [
            $this->localeSwitcherAction(),
            DeleteAction::make(),
        ];
    }
}
