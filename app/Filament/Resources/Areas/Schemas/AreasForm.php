<?php

namespace App\Filament\Resources\Areas\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;
use App\Models\Estatus; 

class AreasForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('area')
                    ->required(),

                Select::make('estatus_id')
                    ->label('Estatus')
                    ->required()
                    ->options(function () {
                        // Obtener opciones de la tabla estatus
                        return Estatus::pluck('estatu', 'id')->toArray();
                    })
                    ->searchable(false)  // Permitir búsqueda
                    ->preload()     // Cargar opciones anticipadamente
                    ->native(false) // Usar select personalizado de Filament
                    ->placeholder('Seleccione un estatus'),
            ]);
    }
}
