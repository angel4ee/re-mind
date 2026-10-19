<?php

namespace App\Filament\Resources\NewsletterIssueResource\Pages;

use App\Filament\Concerns\Translatable;
use App\Filament\Resources\NewsletterIssueResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListNewsletterIssues extends ListRecords
{
    use Translatable;

    protected static string $resource = NewsletterIssueResource::class;

    protected function getHeaderActions(): array
    {
        return [
            $this->localeSwitcherAction(),
            CreateAction::make(),
        ];
    }
}
