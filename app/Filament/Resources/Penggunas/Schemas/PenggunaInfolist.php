<?php

namespace App\Filament\Resources\Penggunas\Schemas;

use App\Models\Pengguna;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class PenggunaInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('nama_pengguna'),
                TextEntry::make('username'),
                TextEntry::make('level'),
                TextEntry::make('deleted_at')
                    ->dateTime()
                    ->visible(fn (Pengguna $record): bool => $record->trashed()),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
