<?php

namespace App\Filament\Resources\Procedimientos\Pages;

use App\Filament\Resources\Procedimientos\ProcedimientosResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListProcedimientos extends ListRecords
{
    protected static string $resource = ProcedimientosResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
