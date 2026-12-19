<?php

namespace App\Filament\Superadmin\Resources\Properties\Pages;

use App\Filament\Superadmin\Resources\Properties\PropertyResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListProperties extends ListRecords
{
    protected static string $resource = PropertyResource::class;

    protected static string|null $title = 'Manage Properties';

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Add Property')
                ->modalHeading('Add Property')
                ->slideOver(),
        ];
    }
}
