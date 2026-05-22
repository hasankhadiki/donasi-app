<?php

namespace App\Filament\Widgets;

use App\Models\Donation;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;

class DonationChart extends ChartWidget
{
    protected ?string $heading = 'Donasi 7 Hari Terakhir';

    protected static ?int $sort = 3;

    protected function getData(): array
    {
        $data = [];
        $labels = [];

        foreach (range(6, 0) as $day) {
            $date = Carbon::now()->subDays($day);

            $total = Donation::query()
                ->whereDate('created_at', $date->toDateString())
                ->where('status', 'paid')
                ->sum('amount');

            $data[] = $total;
            $labels[] = $date->format('d M');
        }

        return [
            'datasets' => [
                [
                    'label' => 'Donasi',
                    'data' => $data,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
