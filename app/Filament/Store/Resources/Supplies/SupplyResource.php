<?php

namespace App\Filament\Store\Resources\Supplies;

use App\Filament\Store\Resources\Supplies\Pages\CreateSupply;
use App\Filament\Store\Resources\Supplies\Pages\EditSupply;
use App\Filament\Store\Resources\Supplies\Pages\ListSupplies;
use App\Filament\Store\Resources\Supplies\Schemas\SupplyForm;
use App\Filament\Store\Resources\Supplies\Tables\SuppliesTable;
use App\Models\Supply;
use BackedEnum;
use UnitEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class SupplyResource extends Resource
{
    protected static ?string $model = Supply::class;

    protected static ?string $modelLabel = 'insumo';

    protected static ?string $pluralModelLabel = 'insumos';

    protected static ?string $navigationLabel = 'Insumos';

    protected static string | UnitEnum | null $navigationGroup = 'Estoque';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedArchiveBox;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return SupplyForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SuppliesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSupplies::route('/'),
            'create' => CreateSupply::route('/create'),
            'edit' => EditSupply::route('/{record}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}