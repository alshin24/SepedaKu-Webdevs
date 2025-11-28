<?php

namespace App\Filament\Resources\Penggunas\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class PenggunaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nama_pengguna')
                    ->required(),
                Textarea::make('password')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('username')
                    ->required(),
                TextInput::make('level')
                    ->required(),
            ]);
    }
}
