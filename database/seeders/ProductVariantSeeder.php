<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Store;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductVariantSeeder extends Seeder
{
    public function run(): void
    {
        $store = Store::query()
            ->where('name', 'Demo Store')
            ->firstOrFail();

        $variants = [
            [
                'product' => 'Camiseta Básica de Algodão',
                'sku' => 'CAM-BAS-PT-P',
                'name' => 'Preta - P',
                'attributes' => ['Cor' => 'Preto', 'Tamanho' => 'P'],
                'price' => '79.90',
                'cost' => '32.00',
                'shipping_fee_per_unit' => '4.00',
            ],
            [
                'product' => 'Camiseta Básica de Algodão',
                'sku' => 'CAM-BAS-PT-M',
                'name' => 'Preta - M',
                'attributes' => ['Cor' => 'Preto', 'Tamanho' => 'M'],
                'price' => '79.90',
                'cost' => '32.00',
                'shipping_fee_per_unit' => '4.00',
            ],
            [
                'product' => 'Camiseta Básica de Algodão',
                'sku' => 'CAM-BAS-BR-M',
                'name' => 'Branca - M',
                'attributes' => ['Cor' => 'Branco', 'Tamanho' => 'M'],
                'price' => '79.90',
                'cost' => '32.00',
                'shipping_fee_per_unit' => '4.00',
            ],
            [
                'product' => 'Calça Jeans Reta',
                'sku' => 'CAL-JNS-38',
                'name' => 'Azul - 38',
                'attributes' => ['Cor' => 'Azul', 'Tamanho' => '38'],
                'price' => '189.90',
                'cost' => '82.00',
                'shipping_fee_per_unit' => '9.00',
            ],
            [
                'product' => 'Calça Jeans Reta',
                'sku' => 'CAL-JNS-40',
                'name' => 'Azul - 40',
                'attributes' => ['Cor' => 'Azul', 'Tamanho' => '40'],
                'price' => '189.90',
                'cost' => '82.00',
                'shipping_fee_per_unit' => '9.00',
            ],
            [
                'product' => 'Tênis Casual de Couro',
                'sku' => 'TEN-CAS-38',
                'name' => 'Branco - 38',
                'attributes' => ['Cor' => 'Branco', 'Tamanho' => '38'],
                'price' => '249.90',
                'cost' => '112.00',
                'shipping_fee_per_unit' => '12.00',
            ],
            [
                'product' => 'Tênis Casual de Couro',
                'sku' => 'TEN-CAS-40',
                'name' => 'Branco - 40',
                'attributes' => ['Cor' => 'Branco', 'Tamanho' => '40'],
                'price' => '249.90',
                'cost' => '112.00',
                'shipping_fee_per_unit' => '12.00',
            ],
        ];

        DB::transaction(function () use ($store, $variants): void {
            foreach ($variants as $variantData) {
                $product = Product::query()
                    ->where('store_id', $store->id)
                    ->where('name', $variantData['product'])
                    ->firstOrFail();

                ProductVariant::query()->updateOrCreate(
                    [
                        'store_id' => $product->store_id,
                        'sku' => $variantData['sku'],
                    ],
                    [
                        'store_id' => $product->store_id,
                        'product_id' => $product->id,
                        'name' => $variantData['name'],
                        'attributes' => $variantData['attributes'],
                        'price' => $variantData['price'],
                        'cost' => $variantData['cost'],
                        'shipping_fee_per_unit' => $variantData['shipping_fee_per_unit'],
                        'status' => 'active',
                    ],
                );
            }
        });
    }
}
