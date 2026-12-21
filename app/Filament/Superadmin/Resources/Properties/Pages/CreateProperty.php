<?php

namespace App\Filament\Superadmin\Resources\Proprties\Pages;

use App\Filament\Superadmin\Resources\Properties\PropertyResource;
use Filament\Resources\Pages\CreateRecord;

class CreateProprty extends CreateRecord
{
    protected static string $resource = PropertyResource::class;

    protected static string|null $title = "Add Property";

    protected static string|null $breadcrumb = "Add";
}
