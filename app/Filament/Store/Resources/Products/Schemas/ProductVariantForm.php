<?php

namespace App\Filament\Store\Resources\Products\Schemas;

use App\Models\Category;
use Filament\Facades\Filament;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Illuminate\Validation\Rules\Unique;
use Closure;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Illuminate\Validation\ClosureValidationRule;

class ProductVariantForm
{
    public static function schema(): array
    {
        $storeId = Filament::getTenant()->getKey();

        return [
            Section::make('Informações da variante')
                ->columns(2)
                ->schema([
                    TextInput::make('sku')
                        ->label('SKU')
                        ->required()
                        ->maxLength(100)
                        ->unique(
                            table: 'product_variants',
                            column: 'sku',
                            modifyRuleUsing: fn (Unique $rule) => $rule
                                ->where('store_id', $storeId),
                        ),

                    TextInput::make('name')
                        ->label('Nome da variante')
                        ->placeholder('Ex.: Preta - tamanho M')
                        ->maxLength(255),

                    KeyValue::make('attributes')
                        ->label('Atributos')
                        ->keyLabel('Atributo')
                        ->valueLabel('Valor')
                        ->addActionLabel('Adicionar atributo')
                        ->columnSpanFull(),

                    TextInput::make('price')
                        ->label('Preço de venda')
                        ->numeric()
                        ->required()
                        ->minValue(0)
                        ->step('0.0001')
                        ->helperText('Informe o valor na moeda configurada para a loja.'),

                    TextInput::make('cost')
                        ->label('Custo')
                        ->numeric()
                        ->required()
                        ->minValue(0)
                        ->step('0.01'),

                    TextInput::make('shipping_fee_per_unit')
                        ->label('Frete adicional por unidade')
                        ->numeric()
                        ->required()
                        ->minValue(0)
                        ->step('0.01')
                        ->helperText(
                            'Valor adicional de frete cobrado do cliente por unidade desta variante. Use 0 quando não houver acréscimo.'
                    ),

                    Toggle::make('status')
                        ->label('Variante ativa')
                        ->default(true)
                        ->formatStateUsing(
                            fn ($state): bool => $state === true || $state === 'active'
                        )
                        ->dehydrateStateUsing(
                            fn ($state): string => $state ? 'active' : 'inactive'
                        ),
                ]),

            Section::make('Imagens')
                ->description('Adicione imagens que representam esta variante.')
                ->schema([
                    Repeater::make('images')
                        ->label('Imagens da variante')
                        ->relationship()
                        ->minItems(1)
                        ->rules([
                            new ClosureValidationRule(
                                function (string $attribute, mixed $value, \Closure $fail): void {
                                    $primaryCount = collect($value ?? [])
                                        ->filter(fn (array $image): bool => filter_var(
                                            $image['is_primary'] ?? false,
                                            FILTER_VALIDATE_BOOLEAN
                                        ))
                                        ->count();

                                    if ($primaryCount === 0) {
                                        $fail('Marque uma imagem como principal para esta variante.');
                                    }

                                    if ($primaryCount > 1) {
                                        $fail('Marque somente uma imagem como principal para esta variante.');
                                    }
                                }
                            ),
                        ])
                        ->schema([
                            FileUpload::make('image_path')
                                ->label('Imagem')
                                ->image()
                                ->disk('public')
                                ->directory("product-variant-images/{$storeId}")
                                ->visibility('public')
                                ->required()
                                ->live()
                                ->afterStateUpdated(function (Get $get, Set $set): void {
                                    $images = $get('../../images') ?? [];

                                    $primaryKey = collect($images)->search(
                                        fn (array $image): bool =>
                                            filled($image['image_path'] ?? null)
                                            && filter_var(
                                                $image['is_primary'] ?? false,
                                                FILTER_VALIDATE_BOOLEAN
                                            )
                                    );

                                    if ($primaryKey === false) {
                                        $primaryKey = collect($images)->search(
                                            fn (array $image): bool => filled($image['image_path'] ?? null)
                                        );
                                    }

                                    foreach ($images as $key => $image) {
                                        $images[$key]['is_primary'] =
                                            $primaryKey !== false && $key === $primaryKey;
                                    }

                                    $set('../../images', $images);
                                }),

                            TextInput::make('alt_text')
                                ->label('Texto alternativo')
                                ->maxLength(255),

                            TextInput::make('sort_order')
                                ->label('Ordem')
                                ->numeric()
                                ->integer()
                                ->default(0)
                                ->minValue(0),

                            Toggle::make('is_primary')
                                ->label('Imagem principal')
                                ->default(false)
                                ->live()
                                ->disabled(function (Get $get): bool {
                                    $images = collect($get('../../images') ?? []);

                                    $uploadedImages = $images->filter(
                                        fn (array $image): bool => filled($image['image_path'] ?? null)
                                    );

                                    if ($uploadedImages->count() <= 1) {
                                        return true;
                                    }

                                    $hasPrimary = $uploadedImages->contains(
                                        fn (array $image): bool => filter_var(
                                            $image['is_primary'] ?? false,
                                            FILTER_VALIDATE_BOOLEAN
                                        )
                                    );
                                    return $hasPrimary && ! (bool) $get('is_primary');
                                })
                                ->helperText(function (Get $get): ?string {
                                    $images = collect($get('../../images') ?? []);

                                    $uploadedImages = $images->filter(
                                        fn (array $image): bool => filled($image['image_path'] ?? null)
                                    );

                                    if ($uploadedImages->count() <= 1) {
                                        return 'Adicione outra imagem para poder alterar a imagem principal.';
                                    }

                                    return null;
                                })
                        ])
                        ->columns(2)
                        ->defaultItems(1)
                        ->addActionLabel('Adicionar imagem')
                        ->columnSpanFull(),
                ]),
        ];
    }
}
