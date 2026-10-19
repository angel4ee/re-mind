<?php

namespace App\Filament\Resources\ResultResource\Pages;

use App\Filament\Concerns\Translatable;
use App\Filament\Resources\ResultResource;
use Filament\Resources\Pages\CreateRecord;

class CreateResult extends CreateRecord
{
    use Translatable;

    protected static string $resource = ResultResource::class;
}
