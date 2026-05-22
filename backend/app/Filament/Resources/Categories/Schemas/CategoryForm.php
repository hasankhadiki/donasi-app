<?php

namespace App\Filament\Resources\Categories\Schemas;

use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class CategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->schema([
                        TextInput::make('name')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn(Set $set, ?string $state) => $set('slug', Str::slug($state))),

                        TextInput::make('slug')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true)
                            ->disabled()
                            ->dehydrated(),

                        Textarea::make('description')
                            ->rows(3)
                            ->columnSpanFull(),

                        // change color to list of colors filament
                        Select::make('color')
                            ->options([
                                'primary' => 'Primary',
                                'success' => 'Success',
                                'warning' => 'Warning',
                                'danger' => 'Danger',
                                'info' => 'Info',
                                'gray' => 'Gray',
                            ]),

                        TextInput::make('icon')
                            ->label('Icon (Heroicon name)')
                            ->placeholder('heroicon-o-academic-cap')
                            ->helperText('Opsional: nama heroicon tanpa prefix'),

                        Toggle::make('is_active')
                            ->label('Active')
                            ->default(true),
                    ])
                    ->columns(2),
            ]);
    }
}
