<?php

namespace App\Filament\Store\Resources\Customers\Pages;

use App\Filament\Store\Resources\Customers\CustomerResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCustomers extends ListRecords
{
    protected static string $resource = CustomerResource::class;

    public function getTitle(): string
    {
        return 'Clientes';
    }

    public function getBreadcrumb(): ?string
    {
        return 'Clientes';
    }

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Novo cliente'),
        ];
    }
}