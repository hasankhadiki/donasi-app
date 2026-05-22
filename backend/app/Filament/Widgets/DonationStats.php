<?php

namespace App\Filament\Widgets;

use App\Models\Donation;
use App\Models\Campaign;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DonationStats extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        return [
            Stat::make('Total Dana', 
                'Rp ' . number_format(
                    Donation::where('status', 'paid')->sum('amount'),
                    0, ',', '.'
                )
            ),

            Stat::make('Campaign Aktif',
                Campaign::where('status', 'published')->count()
            ),

            Stat::make('Total Donatur',
                Donation::distinct('donor_name')->count()
            ),

            Stat::make('Donasi Pending',
                Donation::where('status', 'pending')->count()
            ),
        ];
    }
}
