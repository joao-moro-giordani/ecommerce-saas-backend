<?php

namespace Database\Factories;

use App\Models\Store;
use App\Models\Supply;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Supply>
 */
class SupplyFactory extends Factory
{
    protected $model = Supply::class;

    public function definition(): array
    {
        // nome, tipo, unidade, custo médio
        $insumos = [
            ['Malha 30.1 penteada', 'tecido', 'm', 18.90],
            ['Brim sarjado', 'tecido', 'm', 24.50],
            ['Moletom peluciado', 'tecido', 'm', 32.00],
            ['Linha de costura 120', 'aviamento', 'un', 6.50],
            ['Zíper de metal 15 cm', 'aviamento', 'un', 1.80],
            ['Botão de pressão', 'aviamento', 'un', 0.35],
            ['Etiqueta de composição', 'aviamento', 'un', 0.12],
            ['Cadarço encerado 120 cm', 'calcado', 'par', 2.40],
            ['Sola de borracha', 'calcado', 'par', 14.00],
            ['Palmilha de EVA', 'calcado', 'par', 3.20],
            ['Sacola plástica 30x40', 'embalagem', 'un', 0.45],
            ['Caixa de papelão para calçado', 'embalagem', 'un', 2.90],
        ];

        [$name, $type, $unit, $cost] = fake()->randomElement($insumos);

        return [
            'store_id' => Store::factory(),
            'name' => $name,
            'type' => $type,
            'unit' => $unit,
            'quantity' => fake()->numberBetween(20, 500),
            'min_quantity' => fake()->numberBetween(5, 30),
            'unit_cost' => $cost,
            'supplier' => fake()->optional()->company(),
            'description' => null,
            'status' => 'active',
        ];
    }
}