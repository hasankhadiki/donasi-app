<?php

namespace App\Filament\Resources\DonationReports\Pages;

use App\Filament\Resources\DonationReports\DonationReportResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListDonationReports extends ListRecords
{
    protected static string $resource = DonationReportResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Tambah Laporan Donasi')
                ->color('primary')
                ->icon('heroicon-o-plus'),
        ];
    }
}
