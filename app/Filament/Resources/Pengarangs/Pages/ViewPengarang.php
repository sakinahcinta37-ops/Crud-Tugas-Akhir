<?php

namespace App\Filament\Resources\Pengarangs\Pages;

use App\Filament\Resources\Pengarangs\PengarangResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewPengarang extends ViewRecord
{
    protected static string $resource = PengarangResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
