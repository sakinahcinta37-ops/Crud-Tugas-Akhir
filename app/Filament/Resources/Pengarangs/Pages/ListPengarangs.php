<?php

namespace App\Filament\Resources\Pengarangs\Pages;

use App\Filament\Resources\Pengarangs\PengarangResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPengarangs extends ListRecords
{
    protected static string $resource = PengarangResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
