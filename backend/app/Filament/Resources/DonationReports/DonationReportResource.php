<?php

namespace App\Filament\Resources\DonationReports;

use App\Filament\Resources\DonationReports\Pages\CreateDonationReport;
use App\Filament\Resources\DonationReports\Pages\EditDonationReport;
use App\Filament\Resources\DonationReports\Pages\ListDonationReports;
use App\Filament\Resources\DonationReports\Schemas\DonationReportForm;
use App\Filament\Resources\DonationReports\Tables\DonationReportsTable;
use App\Models\DonationReport;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class DonationReportResource extends Resource
{
    protected static ?string $model = DonationReport::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::DocumentText    ;

    protected static ?string $recordTitleAttribute = 'Laporan Campaign';

    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return DonationReportForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DonationReportsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListDonationReports::route('/'),
            'create' => CreateDonationReport::route('/create'),
            'edit' => EditDonationReport::route('/{record}/edit'),
        ];
    }
}
