<?php

namespace App\Filament\Superadmin\Resources\Properties;

use App\Filament\Superadmin\Resources\Properties\Pages\ListProperties;
use App\Filament\Superadmin\Resources\Properties\RelationManagers\UnitsRelationManager;
use App\Filament\Superadmin\Resources\Properties\Schemas\PropertyForm;
use App\Filament\Superadmin\Resources\Properties\Tables\PropertiesTable;
use App\Filament\Superadmin\Resources\Properties\Pages\CreateProperty;
use App\Filament\Superadmin\Resources\Properties\Pages\EditProperty;
use App\Models\Property;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class PropertyResource extends Resource
{
    protected static ?string $model = Property::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingOffice2;

    protected static ?string $recordTitleAttribute = 'property_name';

    public static function form(Schema $schema): Schema
    {
        return PropertyForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PropertiesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            UnitsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListProperties::route('/'),
            'create' => CreateProperty::route('/create'),
            'edit' => EditProperty::route('/{record}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
