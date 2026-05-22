<?php

namespace App\Filament\Resources\Campaigns\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\RichEditor;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;
use Filament\Forms\Components\FileUpload;
use Filament\Tables\Columns\Column;

class CampaignForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                Section::make('Informasi Campaign')
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('title')
                            ->label('Judul Campaign')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function ($state, callable $set) {
                                $set('slug', Str::slug($state));
                            }),

                        TextInput::make('slug')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->disabled()
                            ->dehydrated(), // tetap disimpan ke DB

                        // kategori
                        Select::make('categories')
                            ->relationship('categories', 'name')
                            ->multiple()
                            ->preload()
                            ->searchable()
                            ->required(),

                        RichEditor::make('description')
                            ->required()
                            ->columnSpanFull()
                            ->fileAttachmentsDirectory('campaign/attachments'),

                        // unique code
                        TextInput::make('unique_code')
                            ->integer()
                            ->label('Kode Unik')
                            ->minValue(1)
                            ->unique(ignoreRecord: true)
                            ->dehydrated()
                            ->required(),

                        Select::make('status')
                            ->label('Status Campaign')
                            ->options([
                                'draft' => 'Draft',
                                'published' => 'Published',
                                'archived' => 'Archived',
                                'finished' => 'Finished',
                            ])
                            ->required()
                            ->default('draft'),
                    ]),
                Section::make('Target & Periode')
                    ->schema([

                        TextInput::make('target_amount')
                            ->label('Target Dana')
                            ->numeric()
                            ->required()
                            ->prefix('Rp'),

                        DatePicker::make('start_date')
                            ->label('Tanggal Mulai')
                            ->required(),

                        DatePicker::make('end_date')
                            ->label('Tanggal Selesai')
                            ->required(),
                        // set date start and end in 2 column


                    ]),

                Section::make('Media Campaign')
                    ->schema([
                        FileUpload::make('thumbnail')
                            ->label('Thumbnail')
                            ->image()
                            ->directory('campaigns')
                            ->imageEditor()
                            ->maxSize(2048)
                            ->maxFiles(1)
                            ->required(),


                        TextInput::make('video_url')
                            ->label('Video URL (YouTube / Vimeo)')
                            ->url(),
                    ]),


            ]);
    }
}
