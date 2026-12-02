<?php

namespace App\Filament\Store\Resources\Customers\Pages;

use App\Filament\Store\Resources\Customers\CustomerResource;
use Filament\Actions\Action;
use Filament\Resources\Pages\CreateRecord;

class CreateCustomer extends CreateRecord
{
    protected static string $resource = CustomerResource::class;

    public function getTitle(): string
    {
        return 'Criar cliente';
    }

    public function getBreadcrumb(): string
    {
        return 'Criar';
    }

    protected function getCreateFormAction(): Action
    {
        return parent::getCreateFormAction()
            ->label('Criar cliente');
    }

    protected function getRedirectUrl(): string
    {
        return static::getResource()::getUrl('index');
    }
}