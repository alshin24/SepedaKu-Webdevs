<?php

namespace App\Filament\Resources\Sepedas\Pages;

use App\Filament\Resources\Sepedas\SepedaResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSepedas extends ListRecords
{
    protected static string $resource = SepedaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
