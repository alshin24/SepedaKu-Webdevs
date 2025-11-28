<?php

namespace App\Filament\Resources\Sepedas\Schemas;

use App\Models\Sepeda;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class SepedaInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('tipe_sepeda'),
                TextEntry::make('harga')
                    ->numeric(),
                TextEntry::make('gambar')
                    ->columnSpanFull(),
                TextEntry::make('berat'),
                TextEntry::make('ukuran'),
                TextEntry::make('keterangan')
                    ->columnSpanFull(),
                TextEntry::make('id_kategori')
                    ->numeric(),
                TextEntry::make('deleted_at')
                    ->dateTime()
                    ->visible(fn (Sepeda $record): bool => $record->trashed()),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
