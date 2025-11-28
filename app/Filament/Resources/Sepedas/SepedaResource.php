<?php

namespace App\Filament\Resources\Sepedas;

use App\Filament\Resources\Sepedas\Pages\CreateSepeda;
use App\Filament\Resources\Sepedas\Pages\EditSepeda;
use App\Filament\Resources\Sepedas\Pages\ListSepedas;
use App\Filament\Resources\Sepedas\Pages\ViewSepeda;
use App\Filament\Resources\Sepedas\Schemas\SepedaForm;
use App\Filament\Resources\Sepedas\Schemas\SepedaInfolist;
use App\Filament\Resources\Sepedas\Tables\SepedasTable;
use App\Models\Sepeda;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class SepedaResource extends Resource
{
    protected static ?string $model = Sepeda::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return SepedaForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return SepedaInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SepedasTable::configure($table);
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
            'index' => ListSepedas::route('/'),
            'create' => CreateSepeda::route('/create'),
            'view' => ViewSepeda::route('/{record}'),
            'edit' => EditSepeda::route('/{record}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
