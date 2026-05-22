<?php

namespace App\Filament\Widgets;

use App\Models\Campaign;
use Filament\Tables;
use Filament\Tables\Columns\ViewColumn;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

class CampaignPerformance extends TableWidget
{
    protected static ?string $heading = 'Performa Campaign';
    
    protected int | string | array $columnSpan = 'full';

    protected static ?int $sort = 2;

    protected function getTableQuery(): Builder
    {
        return Campaign::query()
            ->withSum(
                [
                    'donations as total_collected' => fn($q) =>
                    $q->where('status', 'paid')
                ],
                'amount'
            );
    }

    protected function getTableColumns(): array
    {
        return [

            Tables\Columns\TextColumn::make('title')
                ->label('Campaign')
                ->searchable(),

            Tables\Columns\TextColumn::make('target_amount')
                ->money('IDR')
                ->label('Target'),

            Tables\Columns\TextColumn::make('total_collected')
                ->money('IDR')
                ->label('Terkumpul'),

            ViewColumn::make('progress')
                ->label('Progress')
                ->view('filament.tables.columns.campaign-progress'),
        ];
    }
}
