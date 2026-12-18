<?php

namespace App\Filament\Superadmin\Resources\Countries\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use JeffersonGoncalves\FilamentExportAction\Enums\ExportFormat;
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

class CountriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('country_name')
                    ->label('Country Name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('country_code')
                    ->label('Code')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('country_phone_code')
                    ->label('Phone Code')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('country_currency_symbol')
                    ->label('Currency Symbol')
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
            ->defaultSort('country_name')
            ->paginated([5, 10, 25, 50, 'all'])
            ->defaultPaginationPageOption(5)
            ->filters([
                TrashedFilter::make(),
            ])
            ->recordActions([
                ViewAction::make()->slideOver(),
                EditAction::make()
                    ->slideOver()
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
