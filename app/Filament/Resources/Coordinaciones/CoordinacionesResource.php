<?php

namespace App\Filament\Resources\Coordinaciones;

use App\Filament\Resources\Coordinaciones\Pages\CreateCoordinaciones;
use App\Filament\Resources\Coordinaciones\Pages\EditCoordinaciones;
use App\Filament\Resources\Coordinaciones\Pages\ListCoordinaciones;
use App\Filament\Resources\Coordinaciones\Pages\ViewCoordinaciones;
use App\Filament\Resources\Coordinaciones\Schemas\CoordinacionesForm;
use App\Filament\Resources\Coordinaciones\Schemas\CoordinacionesInfolist;
use App\Filament\Resources\Coordinaciones\Tables\CoordinacionesTable;
use App\Models\Coordinaciones;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class CoordinacionesResource extends Resource
{
    protected static ?string $model = Coordinaciones::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Coordinaciones';

    public static function form(Schema $schema): Schema
    {
        return CoordinacionesForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return CoordinacionesInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CoordinacionesTable::configure($table);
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
            'index' => ListCoordinaciones::route('/'),
            'create' => CreateCoordinaciones::route('/create'),
            'view' => ViewCoordinaciones::route('/{record}'),
            'edit' => EditCoordinaciones::route('/{record}/edit'),
        ];
    }
}
