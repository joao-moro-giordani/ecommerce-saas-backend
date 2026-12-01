<?php

namespace App\Filament\Store\Resources\Products\Tables;

use App\Filament\Store\Resources\Products\ProductResource;
use App\Models\Product;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nome')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('category.name')
                    ->label('Categoria')
                    ->placeholder('Sem categoria')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('variants_count')
                    ->label('Variantes')
                    ->counts('variants')
                    ->sortable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'active' => 'Ativo',
                        'inactive' => 'Inativo',
                        'draft' => 'Rascunho',
                        'archived' => 'Arquivado',
                        default => 'Outro',
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'active' => 'success',
                        'draft' => 'warning',
                        'inactive', 'archived' => 'gray',
                        default => 'gray',
                    })
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label('Criado em')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                TrashedFilter::make()->label('Produtos excluídos'),
            ])
            ->recordActions([
                EditAction::make()->label('Editar'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->label('Excluir selecionados')
                        ->modalHeading('Excluir produtos selecionados')
                        ->modalSubmitActionLabel('Sim, excluir'),
                    ForceDeleteBulkAction::make()
                        ->label('Excluir permanentemente')
                        ->modalHeading('Excluir produtos permanentemente')
                        ->modalDescription('Esta ação é permanente e não poderá ser desfeita.')
                        ->modalSubmitActionLabel('Sim, excluir permanentemente'),
                    RestoreBulkAction::make()
                        ->label('Restaurar selecionados')
                        ->modalHeading('Restaurar produtos selecionados')
                        ->modalSubmitActionLabel('Sim, restaurar'),
                ]),
            ])
            ->recordUrl(fn (Product $record): string => ProductResource::getUrl('view', [
                'record' => $record,
            ]));
    }
}
