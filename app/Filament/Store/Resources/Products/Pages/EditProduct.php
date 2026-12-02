<?php

namespace App\Filament\Store\Resources\Products\Pages;

use App\Filament\Store\Resources\Products\ProductResource;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditProduct extends EditRecord
{
    protected static string $resource = ProductResource::class;

    public function getTitle(): string
    {
        return 'Editar produto';
    }

    public function getBreadcrumb(): string
    {
        return 'Editar';
    }

    protected function getSaveFormAction(): Action
    {
        return parent::getSaveFormAction()->label('Salvar alterações');
    }

    protected function getCancelFormAction(): Action
    {
        return parent::getCancelFormAction()->label('Cancelar');
    }

    protected function getSavedNotificationTitle(): ?string
    {
        return 'Produto atualizado com sucesso';
    }

    protected function getRedirectUrl(): ?string
    {
        return static::getResource()::getUrl('index');
    }

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->label('Excluir')
                ->modalHeading('Excluir produto')
                ->modalDescription('Tem certeza de que deseja excluir este produto? Ele poderá ser restaurado depois.')
                ->modalSubmitActionLabel('Sim, excluir'),
            ForceDeleteAction::make()
                ->label('Excluir permanentemente')
                ->modalHeading('Excluir produto permanentemente')
                ->modalDescription('Esta ação é permanente e não poderá ser desfeita.')
                ->modalSubmitActionLabel('Sim, excluir permanentemente'),
            RestoreAction::make()
                ->label('Restaurar')
                ->modalHeading('Restaurar produto')
                ->modalSubmitActionLabel('Sim, restaurar'),
        ];
    }
}
