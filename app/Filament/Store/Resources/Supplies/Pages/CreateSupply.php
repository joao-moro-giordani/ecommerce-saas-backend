<?php

namespace App\Filament\Store\Resources\Supplies\Pages;

use App\Filament\Store\Resources\Supplies\SupplyResource;
use Filament\Actions\Action;
use Filament\Resources\Pages\CreateRecord;

class CreateSupply extends CreateRecord
{
    protected static string $resource = SupplyResource::class;

    public function getTitle(): string
    {
        return 'Criar insumo';
    }

    public function getBreadcrumb(): string
    {
        return 'Criar';
    }

    protected function getCreateFormAction(): Action
    {
        return parent::getCreateFormAction()->label('Criar insumo');
    }

    protected function getRedirectUrl(): string
    {
        return static::getResource()::getUrl('index');
    }
}