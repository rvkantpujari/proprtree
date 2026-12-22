<?php

namespace App\Filament\Superadmin\Resources\Countries\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class CountryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('country_name')
                    ->label('Country Name')
                    ->unique()
                    ->required()
                    ->maxLength(255)
                    ->columnSpanFull(),
                TextInput::make('country_code')
                    ->label('Country Code')
                    ->unique()
                    ->required()
                    ->maxLength(3)
                    ->columns(1),
                TextInput::make('country_phone_code')
                    ->label('Phone Code')
                    ->required()
                    ->maxLength(5)
                    ->columns(1),
                TextInput::make('country_currency_symbol')
                    ->label('Currency Symbol')
                    ->columns(1),
            ]);
    }
}
