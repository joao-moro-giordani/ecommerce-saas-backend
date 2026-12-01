<?php

namespace App\Filament\Store\Resources\Products\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Grid;

class ProductDetails
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Grid::make(['default' => 1, 'lg' => 3])
                ->columnSpanFull()
                ->schema([
                    Grid::make(1)
                        ->columnSpan(['default' => 1, 'lg' => 2])
                        ->schema([
                            Section::make('Informações do produto')
                                ->columns(2)
                                ->columnSpanFull()
                                ->schema([
                                    TextEntry::make('name')
                                        ->label('Nome')
                                        ->columnSpanFull(),

                                    TextEntry::make('category.name')
                                        ->label('Categoria')
                                        ->placeholder('Sem categoria'),

                                    TextEntry::make('status')
                                        ->label('Status')
                                        ->badge()
                                        ->formatStateUsing(fn (?string $state): string => match ($state) {
                                            'active' => 'Ativo',
                                            'inactive' => 'Inativo',
                                        })
                                        ->color(fn (?string $state): string => match ($state) {
                                            'active' => 'success',
                                            'inactive' => 'gray',
                                            default => 'gray',
                                        }),

                                    TextEntry::make('description')
                                        ->label('Descrição')
                                        ->placeholder('Nenhuma descrição encontrada')
                                        ->prose()
                                        ->columnSpanFull(),
                                ]),

                            Section::make('Registro')
                                ->columns(2)
                                ->columnSpanFull()
                                ->schema([
                                    TextEntry::make('created_at')
                                        ->label('Criado em')
                                        ->dateTime('d/m/Y H:i'),

                                    TextEntry::make('updated_at')
                                        ->label('Última atualização')
                                        ->dateTime('d/m/Y H:i'),
                                ]),
                        ]),

                    Section::make('Visualização')
                        ->columnSpan(['default' => 1, 'lg' => 1])
                        ->schema([
                            
                    ]),
            ]),
        ]);
    }
}