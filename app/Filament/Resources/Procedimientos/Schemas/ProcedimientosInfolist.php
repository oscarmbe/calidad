<?php

namespace App\Filament\Resources\Procedimientos\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class ProcedimientosInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('user_id')
                    ->numeric(),
                TextEntry::make('coordinacion_id')
                    ->numeric(),
                TextEntry::make('n_procedimiento'),
                TextEntry::make('procedimiento'),
                TextEntry::make('fecha_vigencia')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('fecha_revision')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('estatus_procedimiento_id')
                    ->numeric(),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
