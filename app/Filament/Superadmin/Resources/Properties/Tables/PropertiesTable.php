<?php

namespace App\Filament\Superadmin\Resources\Properties\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use JeffersonGoncalves\FilamentExportAction\Actions\FilamentExportBulkAction;
use JeffersonGoncalves\FilamentExportAction\Actions\FilamentExportHeaderAction;
use JeffersonGoncalves\FilamentExportAction\Enums\ExportFormat;

class PropertiesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('property_name')
                    ->label('Property Name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('property_display_name')
                    ->label('Display Name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('city')
                    ->label('City')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('state')
                    ->label('State')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('country.country_name')
                    ->label('Country')
                    ->searchable()
                    ->sortable()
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
            ->defaultSort('property_name')
            ->paginated([5, 10, 25, 50, 'all'])
            ->defaultPaginationPageOption(5)
            ->filters([
                TrashedFilter::make(),
            ])
            ->recordActions([
                ViewAction::make()
                    ->slideOver()
                    ->modalHeading('View Property'),
                EditAction::make()
                    ->slideOver()
                    ->modalHeading('Edit Property')
                    ->before(function (EditAction $action, $record) {
                        if (! $record->isDirty()) {
                            Notification::make()
                                ->title('No changes found')
                                ->warning()
                                ->send();

                            $action->halt();
                        }
                    }),
                DeleteAction::make()->slideOver(),
                RestoreAction::make()->slideOver(),
                ForceDeleteAction::make()->slideOver(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()->slideOver(),
                    ForceDeleteBulkAction::make()->slideOver(),
                    RestoreBulkAction::make()->slideOver(),
                ]),
            ])
            ->headerActions([
                FilamentExportHeaderAction::make('export')
                    ->formats([
                        ExportFormat::Csv,
                        ExportFormat::Xlsx,
                        ExportFormat::Pdf,
                    ])
                    ->defaultFormat(ExportFormat::Csv)
                    ->withFilters()
                    ->withSearch()
                    ->withSort()
                    ->snappy()
                    ->disableAdditionalColumns()
                    ->extraViewData(['companyName' => 'Propr🌴ree']),
            ])
            ->bulkActions([
                FilamentExportBulkAction::make('export')
                    ->formats([
                        ExportFormat::Csv,
                        ExportFormat::Xlsx,
                        ExportFormat::Pdf,
                    ])
                    ->defaultFormat(ExportFormat::Csv)
                    ->disableAdditionalColumns()
                    ->extraViewData(['companyName' => 'Propr🌴ree']),
            ]);
    }
}
