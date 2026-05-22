<?php

namespace App\Filament\Resources\Donations\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class DonationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([

                // 🔹 KOLOM KIRI
                Section::make('Data Donasi')
                    ->schema([
                        TextInput::make('donor_name')->disabled(),
                        TextInput::make('donor_phone')->disabled(),
                        TextInput::make('amount')->disabled(),
                        TextInput::make('fee_amount')->disabled(),
                        TextInput::make('total_amount')->disabled(),
                        TextInput::make('net_amount')->disabled(),
                        Select::make('status')
                            ->options([
                                'pending' => 'Pending',
                                'paid' => 'Paid',
                                'failed' => 'Failed',
                            ])
                            ->required(),
                    ])
                    ->columnSpan(1),

                // 🔹 KOLOM KANAN (Container)
                Section::make() // tanpa title supaya bersih
                    ->schema([

                        Section::make('Doa / Pesan')
                            ->schema([
                                Textarea::make('message')->disabled(),
                                Toggle::make('is_message_visible')
                                    ->label('Tampilkan Doa ke Publik'),
                            ]),

                        Section::make('Bukti Transfer')
                            ->schema([
                                FileUpload::make('bukti_transfer')
                                    ->label('Bukti Transfer')
                                    ->disk('public')
                                    ->directory('bukti-transfer')
                                    ->visibility('public')
                                    ->image()
                                    ->imagePreviewHeight('250')
                                    ->openable()
                                    ->downloadable()
                                    ->dehydrated(false),
                            ]),
                    ])
                    ->columnSpan(1),

            ]);
    }
}
