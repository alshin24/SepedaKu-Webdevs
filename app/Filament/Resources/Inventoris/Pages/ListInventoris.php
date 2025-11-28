<?php

namespace App\Filament\Resources\Inventoris\Pages;

use App\Filament\Resources\Inventoris\InventoriResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListInventoris extends ListRecords
{
    protected static string $resource = InventoriResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
