<?php

namespace App\Filament\Store\Resources\Coupons\Pages;

use App\Filament\Store\Resources\Coupons\CouponResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCoupons extends ListRecords
{
    protected static string $resource = CouponResource::class;

    protected static ?string $title = 'Cupons';

    protected static ?string $breadcrumb = 'Listagem';

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Novo cupom'),
        ];
    }
}