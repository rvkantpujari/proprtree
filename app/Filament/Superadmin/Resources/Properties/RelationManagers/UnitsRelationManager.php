<?php

namespace App\Filament\SuperAdmin\Resources\Properties\RelationManagers;

use App\Models\Unit;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Validation\Rule;

class UnitsRelationManager extends RelationManager
{
    protected static string $relationship = 'units';

    protected static ?string $recordTitleAttribute = 'unit_name';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('unit_name')
                    ->label('Unit Name')
                    ->required()
                    ->maxLength(255),

                TextInput::make('unit_number')
                    ->label('Unit Number')
                    ->required()
                    ->maxLength(255)
                    ->rules(fn(RelationManager $livewire, ?Unit $record): array => [
                        Rule::unique('units', 'unit_number')
                            ->where(
                                'property_id',
                                $livewire->getOwnerRecord()->getKey()
                            )
                            ->ignore($record?->getKey()),
                    ]),

                TextInput::make('bedrooms')
                    ->label('Bedrooms')
                    ->numeric()
                    ->integer()
                    ->minValue(0),

                TextInput::make('bathrooms')
                    ->label('Bathrooms')
                    ->numeric()
                    ->minValue(0)
                    ->step(0.5),

                Select::make('status')
                    ->label('Occupancy Status')
                    ->options([
                        'vacant' => 'Vacant',
                        'occupied' => 'Occupied',
                        'under_maintenance' => 'Under Maintenance',
                        'not_disclosed' => 'Prefer Not To Disclose',
                    ])
                    ->default('not_disclosed')
                    ->required()
                    ->native(false),

                Select::make('rental_status')
                    ->label('Rental Availability')
                    ->options([
                        'available' => 'Available for Rent',
                        'not_available' => 'Not Available for Rent',
                    ])
                    ->default('not_available')
                    ->required()
                    ->native(false),

                RichEditor::make('description')
                    ->label('Description / Note')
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

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('unit_name')
            ->columns([
                TextColumn::make('unit_name')
                    ->label('Unit Name')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('unit_number')
                    ->label('Unit Number')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('bedrooms')
                    ->label('Bedrooms')
                    ->sortable()
                    ->placeholder('N/A')
                    ->toggleable(),

                TextColumn::make('bathrooms')
                    ->label('Bathrooms')
                    ->sortable()
                    ->placeholder('N/A')
                    ->toggleable(),

                TextColumn::make('status')
                    ->label('Occupancy')
                    ->badge()
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'vacant' => 'Vacant',
                        'occupied' => 'Occupied',
                        'under_maintenance' => 'Under Maintenance',
                        'not_disclosed' => 'Not Disclosed',
                        default => ucfirst($state),
                    })
                    ->color(fn(string $state): string => match ($state) {
                        'vacant' => 'success',
                        'occupied' => 'warning',
                        'under_maintenance' => 'danger',
                        'not_disclosed' => 'gray',
                        default => 'gray',
                    })
                    ->toggleable(),

                TextColumn::make('rental_status')
                    ->label('Rental Availability')
                    ->badge()
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'available' => 'Available for Rent',
                        'not_available' => 'Not Available',
                        default => ucfirst($state),
                    })
                    ->color(fn(string $state): string => match ($state) {
                        'available' => 'success',
                        'not_available' => 'gray',
                        default => 'gray',
                    })
                    ->toggleable(),

                TextColumn::make('created_at')
                    ->label('Created')
                    ->dateTimeTooltip()
                    ->since()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->label('Updated')
                    ->dateTimeTooltip()
                    ->since()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('deleted_at')
                    ->label('Deleted')
                    ->dateTimeTooltip()
                    ->since()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->paginated([5, 10, 25, 50, 'all'])
            ->defaultPaginationPageOption(5)
            ->filters([
                TrashedFilter::make(),
                SelectFilter::make('status')
                    ->label('Occupancy Status')
                    ->options([
                        'vacant' => 'Vacant',
                        'occupied' => 'Occupied',
                        'under_maintenance' => 'Under Maintenance',
                        'not_disclosed' => 'Not Disclosed',
                    ]),

                SelectFilter::make('rental_status')
                    ->label('Rental Availability')
                    ->options([
                        'available' => 'Available for Rent',
                        'not_available' => 'Not Available for Rent',
                    ]),
            ])
            ->headerActions([
                CreateAction::make()
                    ->label('Add Unit')
                    ->modalHeading('Add Unit')
                    ->slideOver(),
            ])
            ->recordActions([
                ViewAction::make()->slideOver(),
                EditAction::make()
                    ->modalHeading('Edit Unit')
                    ->slideOver(),
                DeleteAction::make()->slideOver(),
                RestoreAction::make()->slideOver(),
                ForceDeleteAction::make()->slideOver(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()->slideOver(),
                    RestoreBulkAction::make()->slideOver(),
                    ForceDeleteBulkAction::make()->slideOver(),
                ]),
            ]);
    }
}
