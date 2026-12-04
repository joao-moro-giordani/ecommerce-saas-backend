<?php

namespace App\Filament\Store\Resources\Customers\Pages;

use App\Filament\Store\Resources\Customers\CustomerResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditCustomer extends EditRecord
{
    protected static string $resource = CustomerResource::class;

    public function getTitle(): string
    {
        return 'Editar cliente';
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
                ->modalHeading('Excluir cliente')
                ->modalDescription(
                    'O cliente poderá ser restaurado depois.',
                )
                ->modalSubmitActionLabel('Sim, excluir'),

            ForceDeleteAction::make()
                ->label('Excluir permanentemente')
                ->modalHeading('Excluir cliente permanentemente')
                ->modalDescription(
                    'Esta ação é permanente e não poderá ser desfeita.',
                )
                ->modalSubmitActionLabel('Sim, excluir permanentemente'),

            RestoreAction::make()
                ->label('Restaurar')
                ->modalHeading('Restaurar cliente')
                ->modalSubmitActionLabel('Sim, restaurar'),
        ];
    }
}