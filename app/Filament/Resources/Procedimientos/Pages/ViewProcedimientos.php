<?php

namespace App\Filament\Resources\Procedimientos\Pages;

use App\Filament\Resources\Procedimientos\ProcedimientosResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewProcedimientos extends ViewRecord
{
    protected static string $resource = ProcedimientosResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
