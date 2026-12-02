<?php

namespace App\Filament\Store\Resources\Products\Pages;

use App\Filament\Store\Resources\Products\ProductResource;
use App\Filament\Store\Resources\Products\Schemas\ProductForm;
use Filament\Actions\Action;
use Filament\Facades\Filament;
use Filament\Resources\Pages\CreateRecord;
use Filament\Resources\Pages\CreateRecord\Concerns\HasWizard;
use Filament\Schemas\Components\Wizard\Step;

class CreateProduct extends CreateRecord
{
    use HasWizard;

    protected static string $resource = ProductResource::class;

    public function getSteps(): array
    {
        return [
            Step::make('Produto')
                ->description('Informe os dados principais do produto.')
                ->schema(ProductForm::productFields()),

            Step::make('Variantes e imagens')
                ->description('Adicione ao menos uma variante e uma imagem.')
                ->schema(ProductForm::variantFields()),
        ];
    }

    public function getTitle(): string
    {
        return 'Criar produto';
    }

    public function getBreadcrumb(): string
    {
        return 'Criar';
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['store_id'] = Filament::getTenant()->getKey();

        return $data;
    }

    protected function getCreateFormAction(): Action
    {
        return parent::getCreateFormAction()->label('Criar produto');
    }

    protected function getCreateAnotherFormAction(): Action
    {
        return parent::getCreateAnotherFormAction()->label('Criar e adicionar outro');
    }

    protected function getCancelFormAction(): Action
    {
        return parent::getCancelFormAction()->label('Cancelar');
    }

    protected function getCreatedNotificationTitle(): ?string
    {
        return 'Produto criado com sucesso';
    }

    protected function getRedirectUrl(): string
    {
        return static::getResource()::getUrl('index');
    }
}
