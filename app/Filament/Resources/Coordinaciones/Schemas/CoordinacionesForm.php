<?php

namespace App\Filament\Resources\Coordinaciones\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;
use App\Models\Areas; 
use App\Models\Estatus; 

class CoordinacionesForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('area_id')
                    ->label('Area')
                    ->required()
                    ->options(function () {
                        // Obtener opciones de la tabla estatus
                        return Areas::pluck('area', 'id')->toArray();
                    })
                    ->searchable(true)  // Permitir búsqueda
                    ->preload()     // Cargar opciones anticipadamente
                    ->native(false) // Usar select personalizado de Filament
                    ->placeholder('Seleccione un area'),

                TextInput::make('coordinacion')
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
