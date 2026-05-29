<?php

namespace App\Filament\Resources\Procedimientos\Tables;

use Illuminate\Contracts\View\View;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
// 🟢 Todas las acciones unificadas en el namespace global de v5
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Illuminate\Support\Facades\Storage;

class ProcedimientosTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('coordinacion_id')
                    ->label('Coordinación')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('n_procedimiento')
                    ->label('N° Procedimiento')
                    ->searchable(),
                TextColumn::make('procedimiento')
                    ->searchable(),
                TextColumn::make('fecha_vigencia')
                    ->date('d-m-Y') 
                    ->sortable(),
                TextColumn::make('fecha_revision')
                    ->date('d-m-Y') 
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
            ->filters([])
            ->actions([
                ViewAction::make()
                    ->label('Ver'),
                    
                EditAction::make()
                    ->label('Editar'),


                  /*  Action::make('ver_pdf') // Aseguramos el namespace de tabla para v5
                    ->label('Ver PDF')
                    ->icon('heroicon-o-document-text')
                    ->color('success')
                    ->visible(fn ($record) => !empty($record->pdf_path))
                    
                    // Configuramos el Modal de Filament
                    ->modalHeading('Visualización de Documento Confidencial')
                    ->modalWidth('7xl') // Espacio óptimo para lectura
                    ->modalSubmitAction(false) // Oculta el botón de enviar
                    ->modalCancelActionLabel('Cerrar')
                    
                    // Inyectamos la vista y generamos la URL dinámicamente
                    ->modalContent(function ($record): View {
                        return view('procedimientos.view-pdf-modal', [
                            // Pasamos la URL final del stream que consumirá PDF.js
                            'pdfUrl' => route('procedimientos.stream', ['filename' => $record->pdf_path])
                        ]);
                    }),*/

                    Action::make('verPdf')
    ->label('Ver PDF')
    ->icon('heroicon-o-eye')
    ->modalContent(fn ($record) => view('procedimientos.view-pdf-modal', [
        // Usamos el campo real de tu tabla para el nombre del archivo (por ejemplo, $record->pdf_path)
        'pdf_path' => $record->pdf_path ?? $record->archivo, 
    ]))
    // 🟢 CORRECCIÓN: En lugar de usar la clase con Enum, pásale el string directo '7xl'
    ->modalWidth('7xl')
    ->modalSubmitAction(false)
    ->modalCancelActionLabel('Cerrar'),

                   /* Action::make('ver_pdf')
                    ->label('Ver PDF')
                    ->icon('heroicon-o-document-text')
                    ->color('success')
                    ->visible(fn ($record) => !empty($record->pdf_path))
                    
                    // Configuramos el Modal de Filament
                    ->modalHeading('Visualización de Documento Confidencial')
                    ->modalWidth('7xl') // Hace el modal bastante ancho para leer bien el PDF
                    ->modalSubmitAction(false) // Oculta el botón de "Aceptar" del modal
                    ->modalCancelActionLabel('Cerrar') // Cambia el texto de cerrar
                    
                    // Inyectamos la vista y le pasamos el registro actual
                    ->modalContent(fn ($record): View => view(
                        'procedimientos.view-pdf-modal',
                        ['pdf_path' => $record->pdf_path]
                    )),*/


            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}