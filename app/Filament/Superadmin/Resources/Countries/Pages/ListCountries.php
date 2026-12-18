<?php

namespace App\Filament\Superadmin\Resources\Countries\Pages;

use App\Filament\Superadmin\Resources\Countries\CountryResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCountries extends ListRecords
{
    protected static string $resource = CountryResource::class;

    protected static string|null $title = 'Manage Countries';

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->slideOver()
                ->label('Add Country'),
        ];
    }
}
