<?php

namespace App\Filament\Resources\Sepedas\Pages;

use App\Filament\Resources\Sepedas\SepedaResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewSepeda extends ViewRecord
{
    protected static string $resource = SepedaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
