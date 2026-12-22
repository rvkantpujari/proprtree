<?php

namespace App\Filament\Superadmin\Resources\Properties\Pages;

use App\Filament\Superadmin\Resources\Properties\PropertyResource;
use Filament\Resources\Pages\CreateRecord;

class CreateProperty extends CreateRecord
{
    protected static string $resource = PropertyResource::class;

    protected static string|null $title = "Add Property";

    protected static string|null $breadcrumb = "Add";
}
