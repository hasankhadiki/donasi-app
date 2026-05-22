<?php

namespace App\Filament\Widgets;

use App\Models\Donation;
use Filament\Tables;
use Filament\Widgets\TableWidget;

class RecentDonations extends TableWidget
{
    protected static ?int $sort = 4;

    protected function getTableQuery(): \Illuminate\Database\Eloquent\Builder
    {
        return Donation::latest()->limit(10);
    }

    protected function getTableColumns(): array
    {
        return [
            Tables\Columns\TextColumn::make('donor_name')
                ->label('Donatur'),

            Tables\Columns\TextColumn::make('amount')
                ->money('IDR')
                ->sortable(),

            Tables\Columns\TextColumn::make('campaign.title')
                ->label('Campaign'),

            Tables\Columns\TextColumn::make('status')
                ->badge()
                ->color(fn (string $state): string => match ($state) {
                    'paid' => 'success',
                    'pending' => 'warning',
                    'failed' => 'danger',
                    default => 'gray',
                }),

            Tables\Columns\TextColumn::make('created_at')
                ->dateTime('d M Y H:i'),
        ];
    }
}
