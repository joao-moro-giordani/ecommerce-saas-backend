<?php

namespace App\Filament\Store\Resources\Supplies\Pages;

use App\Filament\Store\Resources\Supplies\SupplyResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditSupply extends EditRecord
{
    protected static string $resource = SupplyResource::class;

    public function getTitle(): string
    {
        return 'Editar insumo';
    }

    public function getBreadcrumb(): string
    {
        return 'Editar';
    }

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->label('Excluir')
                ->modalHeading('Excluir insumo')
                ->modalDescription('Tem certeza de que deseja excluir este insumo? Ele poderá ser restaurado depois.')
                ->modalSubmitActionLabel('Sim, excluir'),
            ForceDeleteAction::make()
                ->label('Excluir permanentemente')
                ->modalHeading('Excluir insumo permanentemente')
                ->modalDescription('Esta ação é permanente e não poderá ser desfeita.')
                ->modalSubmitActionLabel('Sim, excluir permanentemente'),
            RestoreAction::make()
                ->label('Restaurar')
                ->modalHeading('Restaurar insumo')
                ->modalSubmitActionLabel('Sim, restaurar'),
        ];
    }
}