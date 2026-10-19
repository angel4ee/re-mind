<?php

namespace App\Filament\Resources\NewsletterIssueResource\Pages;

use App\Filament\Concerns\FillsTranslatedFormData;
use App\Filament\Concerns\Translatable;
use App\Filament\Resources\NewsletterIssueResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditNewsletterIssue extends EditRecord
{
    use FillsTranslatedFormData, Translatable;

    protected static string $resource = NewsletterIssueResource::class;

    protected function getHeaderActions(): array
    {
        return [
            $this->localeSwitcherAction(),
            DeleteAction::make(),
        ];
    }
}
