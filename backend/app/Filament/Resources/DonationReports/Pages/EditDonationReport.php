<?php

namespace App\Filament\Resources\DonationReports\Pages;

use App\Filament\Resources\DonationReports\DonationReportResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditDonationReport extends EditRecord
{
    protected static string $resource = DonationReportResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
