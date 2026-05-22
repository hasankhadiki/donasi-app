<?php

namespace App\Filament\Resources\DonationReports\Pages;

use App\Filament\Resources\DonationReports\DonationReportResource;
use Filament\Resources\Pages\CreateRecord;

class CreateDonationReport extends CreateRecord
{
    protected static string $resource = DonationReportResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    // Tetap di form setelah "Create & create another"
    protected function getCreateAnotherRedirectUrl(): ?string
    {
        return null; // null = stay on current page
    }
}
