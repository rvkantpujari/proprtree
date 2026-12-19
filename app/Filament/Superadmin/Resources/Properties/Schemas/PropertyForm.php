<?php

namespace App\Filament\Superadmin\Resources\Properties\Schemas;

use App\Models\Country;
use App\Models\Property;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;
use Filament\Schemas\Components\Utilities\Set;

class PropertyForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('property_name')
                    ->label('Property Name')
                    ->required()
                    ->live(debounce: 500)
                    ->afterStateUpdated(function ($state, callable $set, callable $get) {
                        $randomSlugKey = $get('random_slug_key');

                        if (filled($randomSlugKey)) {
                            $set(
                                'property_slug',
                                Str::slug($state) . '-' . $randomSlugKey
                            );
                        }
                    })
                    ->columns(1),
                TextInput::make('property_display_name')
                    ->label('Display Name')
                    ->required()
                    ->columns(1),
                TextInput::make('property_slug')
                    ->label('Property Slug')
                    ->disabled()
                    ->dehydrated()
                    ->required()
                    ->maxLength(255)
                    ->columns(1),
                TextInput::make('random_slug_key')
                    ->label('Random Slug Key')
                    ->disabled()
                    ->dehydrated()
                    ->required(),
                TextInput::make('total_units')
                    ->label('Total Units')
                    ->columns(1),
                TextInput::make('street')
                    ->label('Street')
                    ->required()
                    ->columns(1),
                TextInput::make('landmark')
                    ->label('Landmark')
                    ->columns(1),
                TextInput::make('city')
                    ->label('City')
                    ->columns(1),
                TextInput::make('state')
                    ->label('State')
                    ->columns(1),
                Select::make('country_id')
                    ->label('Country')
                    ->relationship('country', 'country_name')
                    ->searchable()
                    ->preload()
                    ->live()
                    ->disabledOn('edit')
                    ->afterStateUpdated(function (Set $set, $state) {

                        if (blank($state)) {
                            return;
                        }

                        $country = Country::findOrFail($state);

                        $key = Property::generateUniqueSlugKey(
                            $country->country_code
                        );

                        $set('random_slug_key', $key);
                    })
                    ->required(),
                RichEditor::make('description')
                    ->label('Property Description')
                    ->toolbarButtons([
                        ['bold', 'italic', 'underline', 'strike'],
                        ['h2', 'h3'],
                        ['bulletList', 'orderedList'],
                        ['blockquote'],
                        ['undo', 'redo'],
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
