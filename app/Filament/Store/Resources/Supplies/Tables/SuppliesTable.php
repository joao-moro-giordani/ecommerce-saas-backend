<?php

namespace App\Filament\Store\Resources\Supplies\Tables;

use App\Models\Supply;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class SuppliesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nome')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('type')
                    ->label('Tipo')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => Supply::TYPES[$state] ?? $state)
                    ->sortable(),
                TextColumn::make('quantity')
                    ->label('Estoque')
                    ->formatStateUsing(fn (Supply $record): string => rtrim(rtrim(number_format((float) $record->quantity, 3, ',', '.'), '0'), ',') . ' ' . $record->unit)
                    ->color(fn (Supply $record): ?string => $record->isLowStock() ? 'danger' : null)
                    ->sortable(),
                TextColumn::make('unit_cost')
                    ->label('Custo unitário')
                    ->formatStateUsing(fn ($state): string => 'R$ ' . number_format((float) $state, 2, ',', '.'))
                    ->sortable(),
                TextColumn::make('supplier')
                    ->label('Fornecedor')
                    ->placeholder('-')
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => $state === 'active' ? 'Ativo' : 'Inativo')
                    ->color(fn (string $state): string => $state === 'active' ? 'success' : 'gray')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('type')
                    ->label('Tipo')
                    ->options(Supply::TYPES),
                TrashedFilter::make()->label('Insumos excluídos'),
            ])
            ->recordActions([
                EditAction::make()->label('Editar'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->label('Excluir selecionados')
                        ->modalHeading('Excluir insumos selecionados')
                        ->modalSubmitActionLabel('Sim, excluir'),
                    ForceDeleteBulkAction::make()
                        ->label('Excluir permanentemente')
                        ->modalHeading('Excluir insumos permanentemente')
                        ->modalDescription('Esta ação é permanente e não poderá ser desfeita.')
                        ->modalSubmitActionLabel('Sim, excluir permanentemente'),
                    RestoreBulkAction::make()
                        ->label('Restaurar selecionados')
                        ->modalHeading('Restaurar insumos selecionados')
                        ->modalSubmitActionLabel('Sim, restaurar'),
                ]),
            ]);
    }
}