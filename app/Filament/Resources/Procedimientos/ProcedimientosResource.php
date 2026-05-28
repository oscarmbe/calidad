<?php

namespace App\Filament\Resources\Procedimientos;

use App\Filament\Resources\Procedimientos\Pages\CreateProcedimientos;
use App\Filament\Resources\Procedimientos\Pages\EditProcedimientos;
use App\Filament\Resources\Procedimientos\Pages\ListProcedimientos;
use App\Filament\Resources\Procedimientos\Pages\ViewProcedimientos;
use App\Filament\Resources\Procedimientos\Schemas\ProcedimientosForm;
use App\Filament\Resources\Procedimientos\Schemas\ProcedimientosInfolist;
use App\Filament\Resources\Procedimientos\Tables\ProcedimientosTable;
use App\Models\Procedimientos;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ProcedimientosResource extends Resource
{
    protected static ?string $model = Procedimientos::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Procedimientos';

    public static function form(Schema $schema): Schema
    {
        return ProcedimientosForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return ProcedimientosInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ProcedimientosTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListProcedimientos::route('/'),
            'create' => CreateProcedimientos::route('/create'),
            'view' => ViewProcedimientos::route('/{record}'),
            'edit' => EditProcedimientos::route('/{record}/edit'),
        ];
    }
}
