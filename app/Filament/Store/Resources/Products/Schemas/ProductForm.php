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

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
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
                            ->nullable()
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
                                ->formatStateUsing(fn ($state): bool => $state === true || $state === 'active')
                                ->dehydrateStateUsing(
                                    fn (bool $state): string => $state ? 'active' : 'inactive'
                                ),
                    ]),

            ]);
    }
}
