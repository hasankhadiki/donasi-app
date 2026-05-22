<?php

namespace App\Filament\Resources\Campaigns\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CampaignsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('Judul Campaign')
                    ->searchable()
                    ->sortable()
                    ->limit(40),

                TextColumn::make('categories.name')
                    ->label('Kategori')
                    ->badge()
                    ->color(fn($record, $state) => $record->categories->firstWhere('name', $state)?->color)
                    ->separator(',')
                    ->searchable(),
                
                //kode unik
                Tables\Columns\TextColumn::make('unique_code')
                    ->label('Kode Unik')
                    ->searchable()
                    ->sortable()
                    ->limit(40),

                Tables\Columns\ImageColumn::make('thumbnail')
                    ->label('Thumbnail')
                    ->circular(),

                Tables\Columns\TextColumn::make('target_amount')
                    ->label('Target')
                    ->money('IDR')
                    ->sortable(),

                Tables\Columns\TextColumn::make('collected_amount')
                    ->label('Terkumpul')
                    ->money('IDR')
                    ->sortable(),

                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->colors([
                        'gray' => 'draft',
                        'success' => 'published',
                        'warning' => 'archived',
                        'secondary' => 'finished',
                    ])
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->actions([
                ViewAction::make(),
                EditAction::make(),
                // DeleteAction::make(),
            ])
            ->bulkActions([
                DeleteBulkAction::make(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'draft' => 'Draft',
                        'published' => 'Published',
                        'archived' => 'Archived',
                        'finished' => 'Finished',
                    ]),
                Tables\Filters\SelectFilter::make('categories')
                    ->relationship('categories', 'name')
                    ->multiple(),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
