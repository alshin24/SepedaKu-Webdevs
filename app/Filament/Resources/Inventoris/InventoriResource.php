<?php

namespace App\Filament\Resources\Inventoris;

use App\Filament\Resources\Inventoris\Pages\CreateInventori;
use App\Filament\Resources\Inventoris\Pages\EditInventori;
use App\Filament\Resources\Inventoris\Pages\ListInventoris;
use App\Filament\Resources\Inventoris\Pages\ViewInventori;
use App\Filament\Resources\Inventoris\Schemas\InventoriForm;
use App\Filament\Resources\Inventoris\Schemas\InventoriInfolist;
use App\Filament\Resources\Inventoris\Tables\InventorisTable;
use App\Models\Inventori;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class InventoriResource extends Resource
{
    protected static ?string $model = Inventori::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return InventoriForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return InventoriInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return InventorisTable::configure($table);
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
            'index' => ListInventoris::route('/'),
            'create' => CreateInventori::route('/create'),
            'view' => ViewInventori::route('/{record}'),
            'edit' => EditInventori::route('/{record}/edit'),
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
