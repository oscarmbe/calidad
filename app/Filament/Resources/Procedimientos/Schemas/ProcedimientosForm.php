<?php

namespace App\Filament\Resources\Procedimientos\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth; 
use App\Models\Areas;
use App\Models\Coordinaciones;

class ProcedimientosForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Select::make('area_id')
                    ->label('Área')
                    ->required()
                    ->options(Areas::where('estatus_id', 1)->pluck('area', 'id'))
                    ->searchable()
                    ->preload()
                    ->native(false)
                    ->placeholder('Seleccione un área')
                    ->reactive()  // 👈 Importante: permite reactividad
                    ->afterStateUpdated(fn ($set) => $set('coordinacion_id', null)), // Resetear coordinación

                    Select::make('coordinacion_id')
                    ->label('Coordinación')
                    ->required()
                    ->options(function ($get) {
                        $areaId = $get('area_id');
                        
                        if (!$areaId) {
                            return [];
                        }
                        
                        return Coordinaciones::where('area_id', $areaId)
                            ->where('estatus_id', 1)
                            ->pluck('coordinacion', 'id')
                            ->toArray();
                    })
                    ->searchable()
                    ->preload()
                    ->native(false)
                    ->placeholder('Primero seleccione un área')
                    ->disabled(fn ($get) => !$get('area_id')), 


                TextInput::make('n_procedimiento')
                    ->required(),
                TextInput::make('procedimiento')
                    ->required(),
                DateTimePicker::make('fecha_vigencia'),
                DateTimePicker::make('fecha_revision'),
                TextInput::make('estatus_procedimiento_id')
                    ->default(1)
                    ->required()
                    ->hidden()
                    ->disabled(),
            ]);
    }
}
