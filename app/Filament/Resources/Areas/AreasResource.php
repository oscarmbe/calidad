<?php

namespace App\Filament\Resources\Areas;

use App\Filament\Resources\Areas\Pages\CreateAreas;
use App\Filament\Resources\Areas\Pages\EditAreas;
use App\Filament\Resources\Areas\Pages\ListAreas;
use App\Filament\Resources\Areas\Pages\ViewAreas;
use App\Filament\Resources\Areas\Schemas\AreasForm;
use App\Filament\Resources\Areas\Schemas\AreasInfolist;
use App\Filament\Resources\Areas\Tables\AreasTable;
use App\Models\Areas;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class AreasResource extends Resource
{
    protected static ?string $model = Areas::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Areas';

    public static function form(Schema $schema): Schema
    {
        return AreasForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return AreasInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AreasTable::configure($table);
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
            'index' => ListAreas::route('/'),
            'create' => CreateAreas::route('/create'),
            'view' => ViewAreas::route('/{record}'),
            'edit' => EditAreas::route('/{record}/edit'),
        ];
    }
}
