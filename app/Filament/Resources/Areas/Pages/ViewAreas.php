<?php

namespace App\Filament\Resources\Areas\Pages;

use App\Filament\Resources\Areas\AreasResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewAreas extends ViewRecord
{
    protected static string $resource = AreasResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
