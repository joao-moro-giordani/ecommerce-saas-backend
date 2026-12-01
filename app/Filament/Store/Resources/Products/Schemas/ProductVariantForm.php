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
                        ->nullable()
                        ->minValue(0)
                        ->step('0.01'),

                    TextInput::make('shipping_fee_per_unit')
                        ->label('Frete adicional por unidade')
                        ->numeric()
                        ->nullable()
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
                        ->rules([
                            new ClosureValidationRule(
                                function (string $attribute, mixed $value, \Closure $fail): void {
                                    $primaryCount = collect($value ?? [])
                                        ->filter(fn (array $image): bool => filter_var(
                                            $image['is_primary'] ?? false,
                                            FILTER_VALIDATE_BOOLEAN
                                        ))
                                        ->count();

                                    if ($primaryCount > 1) {
                                        $fail('Selecione no máximo uma imagem principal para a variante.');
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
                                ->required(),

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

                                    $anotherPrimaryIsSelected = $images->contains(
                                        fn (array $image): bool => filter_var(
                                            $image['is_primary'] ?? false,
                                            FILTER_VALIDATE_BOOLEAN
                                        )
                                    );

                                    return $anotherPrimaryIsSelected && ! (bool) $get('is_primary');
                            }),
                        ])
                        ->columns(2)
                        ->defaultItems(0)
                        ->addActionLabel('Adicionar imagem')
                        ->columnSpanFull(),
                ]),
        ];
    }
}