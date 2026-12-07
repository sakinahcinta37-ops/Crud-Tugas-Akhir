<?php

namespace App\Filament\Widgets;

use App\Models\Pengarang;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class DaftarPengarang extends BaseWidget
{
    protected static ?string $heading = 'Data Pengarang';

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(Pengarang::query()->with('bukus'))
            ->columns([
                TextColumn::make('nama')
                    ->searchable(),
                TextColumn::make('alamat'),
                TextColumn::make('bukus.judul')
                    ->label('Buku')
                    ->badge(),
            ]);
    }
}