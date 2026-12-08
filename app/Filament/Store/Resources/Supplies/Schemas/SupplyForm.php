<?php

namespace App\Filament\Store\Resources\Supplies\Schemas;

use App\Models\Supply;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SupplyForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Informações do insumo')
                ->columns(2)
                ->schema([
                    TextInput::make('name')
                        ->label('Nome')
                        ->placeholder('Ex.: Malha 30.1 penteada')
                        ->required()
                        ->maxLength(255),

                    Select::make('type')
                        ->label('Tipo')
                        ->options(Supply::TYPES)
                        ->required(),

                    Select::make('unit')
                        ->label('Unidade de medida')
                        ->options(Supply::UNITS)
                        ->required(),

                    TextInput::make('supplier')
                        ->label('Fornecedor')
                        ->maxLength(255),

                    TextInput::make('quantity')
                        ->label('Quantidade em estoque')
                        ->numeric()
                        ->required()
                        ->default(0)
                        ->minValue(0),

                    TextInput::make('min_quantity')
                        ->label('Estoque mínimo')
                        ->numeric()
                        ->required()
                        ->default(0)
                        ->minValue(0),

                    TextInput::make('unit_cost')
                        ->label('Custo unitário')
                        ->numeric()
                        ->required()
                        ->default(0)
                        ->minValue(0)
                        ->prefix('R$'),

                    Toggle::make('status')
                        ->label('Insumo ativo')
                        ->default(true)
                        ->formatStateUsing(fn ($state): bool => $state === true || $state === 'active')
                        ->dehydrateStateUsing(
                            fn (bool $state): string => $state ? 'active' : 'inactive'
                        ),

                    Textarea::make('description')
                        ->label('Observações')
                        ->rows(3)
                        ->columnSpanFull(),
                ]),
        ]);
    }
}