<?php

namespace App\Filament\Store\Resources\Supplies\Pages;

use App\Filament\Store\Resources\Supplies\SupplyResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSupplies extends ListRecords
{
    protected static string $resource = SupplyResource::class;

    public function getTitle(): string
    {
        return 'Insumos';
    }

    public function getBreadcrumb(): ?string
    {
        return 'Insumos';
    }

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Novo insumo'),
        ];
    }
}