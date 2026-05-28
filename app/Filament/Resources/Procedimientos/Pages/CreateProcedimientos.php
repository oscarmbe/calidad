<?php

namespace App\Filament\Resources\Procedimientos\Pages;

use App\Filament\Resources\Procedimientos\ProcedimientosResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth; 

class CreateProcedimientos extends CreateRecord
{
    protected static string $resource = ProcedimientosResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['user_id'] = auth()->id();
        $data['pdf_path'] = 'ruta_prueba';
        $data['estatus_procedimiento_id'] = 1;
        
        return $data;
    }
}
