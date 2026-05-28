<?php

namespace App\Filament\Resources\Procedimientos\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ProcedimientosTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user_id')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('coordinacion_id')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('n_procedimiento')
                    ->searchable(),
                TextColumn::make('procedimiento')
                    ->searchable(),
                TextColumn::make('fecha_vigencia')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('fecha_revision')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('estatus_procedimiento_id')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
