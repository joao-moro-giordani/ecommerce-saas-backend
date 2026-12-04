<?php

namespace App\Filament\Store\Resources\Customers\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class CustomersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nome')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('email')
                    ->label('E-mail')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('phone')
                    ->label('Telefone')
                    ->searchable()
                    ->placeholder('Não informado'),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'active' => 'Ativo',
                        'inactive' => 'Inativo',
                        default => $state,
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'active' => 'success',
                        'inactive' => 'gray',
                        default => 'gray',
                    })
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('Cadastrado em')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                TrashedFilter::make()
                    ->label('Clientes excluídos'),
            ])
            ->recordActions([
                EditAction::make()
                    ->label('Editar'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->label('Excluir selecionados')
                        ->modalHeading('Excluir clientes selecionados')
                        ->modalSubmitActionLabel('Sim, excluir'),

                    ForceDeleteBulkAction::make()
                        ->label('Excluir permanentemente')
                        ->modalHeading('Excluir clientes permanentemente')
                        ->modalDescription(
                            'Esta ação é permanente e não poderá ser desfeita.',
                        )
                        ->modalSubmitActionLabel('Sim, excluir permanentemente'),

                    RestoreBulkAction::make()
                        ->label('Restaurar selecionados')
                        ->modalHeading('Restaurar clientes selecionados')
                        ->modalSubmitActionLabel('Sim, restaurar'),
                ]),
            ]);
    }
}