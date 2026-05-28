<?php

namespace App\Filament\Resources\Coordinaciones\Pages;

use App\Filament\Resources\Coordinaciones\CoordinacionesResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCoordinaciones extends ListRecords
{
    protected static string $resource = CoordinacionesResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
