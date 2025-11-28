<?php

namespace App\Filament\Resources\Sepedas\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class SepedaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('tipe_sepeda')
                    ->required(),
                TextInput::make('harga')
                    ->required()
                    ->numeric(),
                Textarea::make('gambar')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('berat')
                    ->required(),
                TextInput::make('ukuran')
                    ->required(),
                Textarea::make('keterangan')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('id_kategori')
                    ->required()
                    ->numeric(),
            ]);
    }
}
