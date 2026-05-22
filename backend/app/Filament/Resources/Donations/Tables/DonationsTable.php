<?php

namespace App\Filament\Resources\Donations\Tables;

use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class DonationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('campaign.title')
                    ->label('Campaign')
                    ->sortable(),

                TextColumn::make('donor_name')
                    ->label('Donatur')
                    ->searchable(),

                TextColumn::make('donor_phone')
                    ->label('No. HP')
                    ->searchable(),

                TextColumn::make('amount')
                    ->label('Jumlah')
                    ->money('IDR')
                    ->sortable(),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->icon(fn(string $state): string => match ($state) {
                        'pending' => 'heroicon-m-clock',
                        'paid' => 'heroicon-m-check-circle',
                        'failed' => 'heroicon-m-x-circle',
                        default => 'heroicon-m-question-mark-circle',
                    })
                    ->color(fn(string $state): string => match ($state) {
                        'pending' => 'warning',
                        'paid' => 'success',
                        'failed' => 'danger',
                        default => 'secondary',
                    })
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'pending' => 'Pending',
                        'paid' => 'Paid',
                        'failed' => 'Failed',
                        default => ucfirst($state),
                    })
                    ->tooltip(fn(string $state): string => match ($state) {
                        'pending' => 'Menunggu konfirmasi pembayaran',
                        'paid' => 'Pembayaran telah diterima',
                        'failed' => 'Pembayaran tidak berhasil',
                        default => 'Status tidak diketahui',
                    }),

                TextColumn::make('is_message_visible')
                    ->label('Doa Tampil')
                    ->badge()
                    ->icon(fn(bool $state): string => match ($state) {
                        true => 'heroicon-m-check-circle',
                        false => 'heroicon-m-x-circle',
                        default => 'heroicon-m-question-mark-circle',
                    })
                    ->formatStateUsing(fn(bool $state): string => match ($state) {
                        true => 'Ya',
                        false => 'Tidak',
                        default => ucfirst($state),
                    })
                    ->color(fn(bool $state): string => match ($state) {
                        true => 'success',
                        false => 'danger',
                        default => 'secondary',
                    })
                    ->tooltip(fn(bool $state): string => match ($state) {
                        true => 'Doa tampil di halaman donasi',
                        false => 'Doa tidak tampil di halaman donasi',
                        default => 'Status tidak diketahui',
                    }),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'paid' => 'Paid',
                        'failed' => 'Failed',
                    ]),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                // BulkActionGroup::make([
                //     DeleteBulkAction::make(),
                // ]),
            ]);
    }
}
