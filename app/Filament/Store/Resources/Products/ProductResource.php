<?php

namespace App\Filament\Store\Resources\Products;

use App\Filament\Store\Resources\Products\Pages\CreateProduct;
use App\Filament\Store\Resources\Products\Pages\EditProduct;
use App\Filament\Store\Resources\Products\Pages\ListProducts;
use App\Filament\Store\Resources\Products\Pages\ViewProduct;
use App\Filament\Store\Resources\Products\Schemas\ProductForm;
use App\Filament\Store\Resources\Products\Tables\ProductsTable;
use App\Models\Product;
use App\Filament\Store\Resources\Products\Schemas\ProductDetails;
use App\Filament\Store\Resources\Products\RelationManagers\ProductVariantsRelationManager;

use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use UnitEnum;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static ?string $modelLabel = 'produto';

    protected static ?string $pluralModelLabel = 'produtos';

    protected static ?string $navigationLabel = 'Produtos';

    protected static string | UnitEnum | null $navigationGroup = 'Catálogo';

    protected static string | BackedEnum | null $navigationIcon = Heroicon::OutlinedCube;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return ProductForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ProductsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            ProductVariantsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListProducts::route('/'),
            'create' => CreateProduct::route('/create'),
            'view' => ViewProduct::route('/{record}'),
            'edit' => EditProduct::route('/{record}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }

    public static function infolist(Schema $schema): Schema
    {
        return ProductDetails::configure($schema);
    }
}
