<?php

namespace App\Filament\Resources\Pengarangs;

use App\Filament\Resources\Pengarangs\Pages\CreatePengarang;
use App\Filament\Resources\Pengarangs\Pages\EditPengarang;
use App\Filament\Resources\Pengarangs\Pages\ListPengarangs;
use App\Filament\Resources\Pengarangs\Pages\ViewPengarang;
use App\Filament\Resources\Pengarangs\RelationManagers\BukusRelationManager;
use App\Filament\Resources\Pengarangs\Schemas\PengarangForm;
use App\Filament\Resources\Pengarangs\Schemas\PengarangInfolist;
use App\Filament\Resources\Pengarangs\Tables\PengarangsTable;
use App\Models\Pengarang;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PengarangResource extends Resource
{
    protected static ?string $model = Pengarang::class;

    protected static ?string $modelLabel = 'Pengarang';

    protected static ?string $pluralModelLabel = 'Data Pengarang';

    protected static ?string $navigationLabel = 'Data Pengarang';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'nama';

    public static function form(Schema $schema): Schema
    {
        return PengarangForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return PengarangInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PengarangsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            BukusRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPengarangs::route('/'),
            'create' => CreatePengarang::route('/create'),
            'view' => ViewPengarang::route('/{record}'),
            'edit' => EditPengarang::route('/{record}/edit'),
        ];
    }
}