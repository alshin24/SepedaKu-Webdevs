<?php

namespace App\Filament\Resources\Inventoris\Pages;

use App\Filament\Resources\Inventoris\InventoriResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewInventori extends ViewRecord
{
    protected static string $resource = InventoriResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
