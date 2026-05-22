<?php

namespace App\Filament\Resources\DonationReports\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class DonationReportForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('campaign_id')
                    ->relationship('campaign', 'title')
                    ->required()
                    ->searchable(),

                FileUpload::make('file')
                    ->label('File Laporan (PDF)')
                    ->disk('public')
                    ->directory('campaign-reports')
                    ->acceptedFileTypes(['application/pdf'])
                    ->required(),

                Textarea::make('note')
                    ->rows(3),
            ]);
    }
}
