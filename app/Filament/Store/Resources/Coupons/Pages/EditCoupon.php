<?php

namespace App\Filament\Store\Resources\Coupons\Pages;

use App\Filament\Store\Resources\Coupons\CouponResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditCoupon extends EditRecord
{
    protected static string $resource = CouponResource::class;

    protected static ?string $title = 'Editar cupom';

    protected static ?string $breadcrumb = 'Editar';

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->label('Excluir cupom'),
        ];
    }

    protected function getSavedNotificationTitle(): ?string
    {
        return 'Cupom atualizado com sucesso!';
    }

    protected function getRedirectUrl(): string
    {
        return static::getResource()::getUrl('index');
    }
}