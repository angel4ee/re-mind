<?php

namespace App\Filament\Resources\NewsletterIssueResource\Pages;

use App\Filament\Concerns\Translatable;
use App\Filament\Resources\NewsletterIssueResource;
use Filament\Resources\Pages\CreateRecord;

class CreateNewsletterIssue extends CreateRecord
{
    use Translatable;

    protected static string $resource = NewsletterIssueResource::class;
}
