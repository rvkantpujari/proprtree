<?php

namespace App\Filament\Superadmin\Resources\Properties\Pages;

use App\Filament\Superadmin\Resources\Properties\PropertyResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditProperty extends EditRecord
{
    protected static string $resource = PropertyResource::class;

    protected static string|null $title = "Edit Property";

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()->slideOver(),
            ForceDeleteAction::make()->slideOver(),
            RestoreAction::make()->slideOver(),
        ];
    }
}
