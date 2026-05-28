<?php

namespace App\Filament\Resources\Coordinaciones\Pages;

use App\Filament\Resources\Coordinaciones\CoordinacionesResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditCoordinaciones extends EditRecord
{
    protected static string $resource = CoordinacionesResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
