<?php

namespace App\Filament\Resources\Areas\Pages;

use App\Filament\Resources\Areas\AreasResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditAreas extends EditRecord
{
    protected static string $resource = AreasResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
