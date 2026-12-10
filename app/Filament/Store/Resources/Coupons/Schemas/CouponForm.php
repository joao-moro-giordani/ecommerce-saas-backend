<?php

namespace App\Filament\Store\Resources\Coupons\Schemas;

use Filament\Facades\Filament;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Validation\Rules\Unique;

class CouponForm
{
    public static function configure(Schema $schema): Schema
    {
        $store = Filament::getTenant();

        return $schema->components([
            Section::make('Dados do cupom')
                ->columnSpanFull()
                ->columns(2)
                ->schema([
                    TextInput::make('code')
                        ->label('Código do cupom')
                        ->trim()
                        ->required()
                        ->maxLength(50)
                        ->unique(ignoreRecord: true, modifyRuleUsing: fn (Unique $rule): Unique => $rule->where('store_id', $store->getKey()))
                        ->validationMessages(['unique' => 'Esta loja já tem um cupom com esse código.']),
                    Toggle::make('is_active')
                        ->label('Cupom ativo')
                        ->default(true),
                    Select::make('discount_type')
                        ->label('Tipo de desconto')
                        ->options(['percentage' => 'Percentual', 'fixed' => 'Valor fixo'])
                        ->default('percentage')
                        ->required()
                        ->live(),
                    TextInput::make('discount_value')
                        ->label('Valor do desconto')
                        ->suffix(fn (Get $get): string => $get('discount_type') === 'percentage' ? '%' : $store->currency)
                        ->required()
                        ->numeric()
                        ->step(0.01)
                        ->rule('decimal:0,2')
                        ->minValue(0.01)
                        ->maxValue(fn (Get $get): float => $get('discount_type') === 'percentage' ? 100 : 99999999.99),
                ]),
            Section::make('Limites e validade')
                ->columnSpanFull()
                ->columns(2)
                ->schema([
                    TextInput::make('minimum_order_value')
                        ->label('Pedido mínimo')
                        ->suffix($store->currency)
                        ->default(0)
                        ->required()
                        ->numeric()
                        ->step(0.01)
                        ->rule('decimal:0,2')
                        ->minValue(0)
                        ->maxValue(99999999.99),
                    TextInput::make('maximum_discount')
                        ->label('Desconto máximo')
                        ->placeholder('Sem teto')
                        ->suffix($store->currency)
                        ->numeric()
                        ->step(0.01)
                        ->rule('decimal:0,2')
                        ->minValue(0)
                        ->maxValue(99999999.99),
                    TextInput::make('usage_limit')
                        ->label('Limite de usos')
                        ->placeholder('Sem limite')
                        ->integer()
                        ->minValue(1)
                        ->maxValue(4294967295)
                        ->columnSpanFull(),
                    DateTimePicker::make('starts_at')
                        ->label('Início da validade')
                        ->seconds(false),
                    DateTimePicker::make('expires_at')
                        ->label('Fim da validade')
                        ->seconds(false)
                        ->afterOrEqual(fn (Get $get): ?string => filled($get('starts_at')) ? 'starts_at' : null)
                        ->validationMessages(['after_or_equal' => 'O fim da validade deve ser igual ou posterior ao início.']),
                ]),
        ]);
    }
}
