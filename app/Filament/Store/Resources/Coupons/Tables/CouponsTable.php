<?php

namespace App\Filament\Store\Resources\Coupons\Tables;

use App\Models\Coupon;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Facades\Filament;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Support\Number;

class CouponsTable
{
    public static function configure(Table $table): Table
    {
        $currency = Filament::getTenant()->currency;

        return $table
            ->columns([
                TextColumn::make('code')
                    ->label('Código')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('discount_value')
                    ->label('Desconto')
                    ->formatStateUsing(fn (Coupon $record, float $state): string => $record->discount_type === 'percentage'
                        ? Number::format($state, maxPrecision: 2, locale: 'pt_BR').'%'
                        : Number::currency($state, in: $currency, locale: 'pt_BR')),
                TextColumn::make('used_count')
                    ->label('Usos')
                    ->formatStateUsing(fn (Coupon $record, int $state): string => $record->usage_limit === null
                        ? "{$state} (sem limite)"
                        : "{$state} de {$record->usage_limit}")
                    ->sortable(),
                TextColumn::make('starts_at')
                    ->label('Início')
                    ->dateTime('d/m/Y H:i')
                    ->placeholder('Sem data inicial')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('expires_at')
                    ->label('Validade')
                    ->dateTime('d/m/Y H:i')
                    ->placeholder('Sem vencimento')
                    ->sortable(),
                TextColumn::make('is_active')
                    ->label('Ativação')
                    ->badge()
                    ->formatStateUsing(fn (bool $state): string => $state ? 'Ativo' : 'Inativo')
                    ->color(fn (bool $state): string => $state ? 'success' : 'gray'),
                TextColumn::make('minimum_order_value')
                    ->label('Pedido mínimo')
                    ->money($currency, locale: 'pt_BR')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('maximum_discount')
                    ->label('Desconto máximo')
                    ->money($currency, locale: 'pt_BR')
                    ->placeholder('Sem teto')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('discount_type')
                    ->label('Tipo de desconto')
                    ->options(['percentage' => 'Percentual', 'fixed' => 'Valor fixo']),
                TernaryFilter::make('is_active')
                    ->label('Ativação')
                    ->placeholder('Todos')
                    ->trueLabel('Ativos')
                    ->falseLabel('Inativos'),
            ])
            ->recordActions([
                EditAction::make()->label('Editar'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()->label('Excluir selecionados'),
                ]),
            ]);
    }
}
