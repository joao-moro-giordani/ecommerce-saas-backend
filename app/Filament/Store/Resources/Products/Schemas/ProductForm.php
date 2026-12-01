<?php

namespace App\Filament\Store\Resources\Products\Schemas;

use App\Models\Category;
use Filament\Facades\Filament;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Validation\Rule;
use Filament\Forms\Components\Repeater;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components(self::productFields());
    }

    public static function productFields(): array
    {
        return [
            Section::make('Informações do produto')
                ->columns(2)
                ->schema([
                    TextInput::make('name')
                        ->label('Nome do produto')
                        ->required()
                        ->maxLength(255),

                    Select::make('category_id')
                        ->label('Categoria')
                        ->options(fn (): array => Category::query()
                            ->where('store_id', Filament::getTenant()->getKey())
                            ->orderBy('name')
                            ->pluck('name', 'id')
                            ->all())
                        ->searchable()
                        ->preload()
                        ->required()
                        ->rules([
                            Rule::exists('categories', 'id')
                                ->where('store_id', Filament::getTenant()->getKey()),
                        ]),

                    Textarea::make('description')
                        ->label('Descrição')
                        ->rows(5)
                        ->columnSpanFull(),

                    Toggle::make('status')
                        ->label('Produto ativo')
                        ->default(true)
                        ->formatStateUsing(
                            fn ($state): bool => $state === true || $state === 'active'
                        )
                        ->dehydrateStateUsing(
                            fn (bool $state): string => $state ? 'active' : 'inactive'
                        ),
                ]),
        ];
    }

    public static function variantFields(): array
    {
        return [
            Section::make('Variantes e imagens')
                ->description('Adicione pelo menos uma variante e uma imagem para o produto.')
                ->schema([
                    Repeater::make('variants')
                        ->label('Variantes')
                        ->relationship()
                        ->minItems(1)
                        ->defaultItems(1)
                        ->deletable(
                            fn (Repeater $component): bool => count($component->getRawState() ?? []) > 1
                        )
                        ->addActionLabel('Adicionar outra variante')
                        ->mutateRelationshipDataBeforeCreateUsing(
                            fn (array $data): array => [
                                ...$data,
                                'store_id' => Filament::getTenant()->getKey(),
                            ]
                        )
                        ->schema(ProductVariantForm::schema()),
                ]),
        ];
    }
}
