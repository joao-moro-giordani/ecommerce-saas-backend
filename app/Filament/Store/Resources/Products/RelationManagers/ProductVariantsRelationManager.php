<?php

namespace App\Filament\Store\Resources\Products\RelationManagers;

use App\Filament\Store\Resources\Products\Pages\ViewProduct;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use App\Models\ProductVariant;
use App\Filament\Store\Resources\Products\Schemas\ProductVariantForm;
use Filament\Facades\Filament;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;

class ProductVariantsRelationManager extends RelationManager
{
    protected static string $relationship = 'variants';

    protected static ?string $title = 'Variantes';

    public static function canViewForRecord(Model $ownerRecord, string $pageClass): bool
    {
        return $pageClass === ViewProduct::class
            && parent::canViewForRecord($ownerRecord, $pageClass);
    }

    public function isReadOnly(): bool
    {
        return false;
    }

    public function table(Table $table): Table
    {
        return $table
            ->heading('Variantes deste produto')
            ->modelLabel('variante')
            ->pluralModelLabel('variantes')
            ->headerActions([
                CreateAction::make()
                    ->label('Adicionar variante')
                    ->modalHeading('Adicionar variante')
                    ->modalSubmitActionLabel('Criar variante')
                    ->model(ProductVariant::class)
                    ->schema(ProductVariantForm::schema())
                    ->mutateDataUsing(fn (array $data): array => [
                        ...$data,
                        'store_id' => Filament::getTenant()->getKey(),
                    ])
                    ->createAnother(false)
                    ->successNotificationTitle('Variante criada com sucesso'),
            ])
            ->recordActions([
                EditAction::make()
                    ->label('Editar')
                    ->modalHeading('Editar variante')
                    ->modalSubmitActionLabel('Salvar alterações')
                    ->mutateRecordDataUsing(fn (array $data): array => [
                        ...$data,
                        'status' => ($data['status'] ?? null) === 'active',
                    ])
                    ->schema(ProductVariantForm::schema())
                    ->successNotificationTitle('Variante atualizada com sucesso'),
                DeleteAction::make()
                    ->disabled(
                        fn (ProductVariant $record): bool =>
                            $record->product->variants()->count() <= 1
                    )
                    ->label('Excluir')
                    ->modalHeading('Excluir variante')
                    ->modalDescription('Tem certeza de que deseja excluir esta variante?')
                    ->modalSubmitActionLabel('Sim, excluir')
                    ->successNotificationTitle('Variante excluída com sucesso'),
            ])
            ->columns([
                TextColumn::make('sku')
                    ->label('SKU')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('name')
                    ->label('Variação')
                    ->placeholder('Sem nome adicional')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('attributes')
                ->label('Atributos')
                ->state(fn (ProductVariant $record): string => collect(
                    $record->getAttribute('attributes') ?? []
                )
                    ->map(fn ($value, $key): string => "{$key}: {$value}")
                    ->implode(' • '))
                ->placeholder('—')
                ->wrap(),

                TextColumn::make('price')
                    ->label('Preço')
                    ->numeric(2, ',', '.')
                    ->sortable(),

                TextColumn::make('cost')
                    ->label('Custo')
                    ->numeric(2, ',', '.')
                    ->placeholder('—')
                    ->sortable(),

                TextColumn::make('shipping_fee_per_unit')
                    ->label('Frete por unidade')
                    ->numeric(2, ',', '.')
                    ->placeholder('—')
                    ->sortable(),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        'active' => 'Ativa',
                        'inactive' => 'Inativa',
                        default => 'Outro',
                    })
                    ->color(fn (?string $state): string => match ($state) {
                        'active' => 'success',
                        'inactive' => 'gray',
                        default => 'gray',
                    })
                    ->sortable(),
            ])
            ->emptyStateHeading('Nenhuma variante cadastrada')
            ->emptyStateDescription('As variantes deste produto aparecerão aqui.');
    }
}