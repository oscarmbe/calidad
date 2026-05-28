<?php

namespace App\Filament\Resources\Coordinaciones\Pages;

use App\Filament\Resources\Coordinaciones\CoordinacionesResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewCoordinaciones extends ViewRecord
{
    protected static string $resource = CoordinacionesResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
