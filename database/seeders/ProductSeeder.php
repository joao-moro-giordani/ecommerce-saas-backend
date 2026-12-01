<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Store;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $store = Store::query()
            ->where('name', 'Demo Store')
            ->firstOrFail();

        $products = [
            ['Camiseta Básica de Algodão', 'Camisetas', 'Camiseta confortável em algodão, com modelagem clássica para o dia a dia.', 'active'],
            ['Camiseta Oversized Urbana', 'Camisetas', 'Camiseta de corte amplo, feita em malha encorpada e macia.', 'active'],
            ['Camiseta Gola V Essencial', 'Camisetas', 'Peça versátil em algodão leve, com gola V e acabamento reforçado.', 'active'],
            ['Calça Jeans Reta', 'Calças', 'Calça jeans de cintura média e corte reto, com lavagem azul clássica.', 'active'],
            ['Calça Chino Slim', 'Calças', 'Calça chino de sarja macia, com caimento slim e visual casual.', 'active'],
            ['Vestido Midi Floral', 'Vestidos', 'Vestido midi leve com estampa floral, ideal para dias quentes.', 'active'],
            ['Vestido Chemise de Linho', 'Vestidos', 'Vestido chemise em tecido com linho e fechamento frontal por botões.', 'active'],
            ['Tênis Casual de Couro', 'Tênis', 'Tênis casual de couro sintético, com palmilha acolchoada e solado leve.', 'active'],
            ['Tênis para Corrida Leve', 'Tênis', 'Tênis esportivo com cabedal respirável e amortecimento para caminhadas e corridas.', 'active'],
            ['Sandália Rasteira de Tiras', 'Sandálias', 'Sandália rasteira com tiras ajustáveis e palmilha confortável.', 'active'],
            ['Sandália de Salto Bloco', 'Sandálias', 'Sandália com salto bloco médio e fechamento ajustável no tornozelo.', 'active'],
            ['Bota de Cano Curto em Couro', 'Botas', 'Bota de cano curto com fechamento lateral e solado emborrachado.', 'active'],
            ['Bolsa Tiracolo Urbana', 'Bolsas', 'Bolsa compacta com alça transversal regulável e bolso interno com zíper.', 'active'],
            ['Bolsa Tote Estruturada', 'Bolsas', 'Bolsa tote espaçosa com estrutura firme e alças de mão reforçadas.', 'active'],
            ['Cinto de Couro com Fivela', 'Cintos', 'Cinto de couro sintético com fivela metálica de acabamento fosco.', 'active'],
            ['Boné de Algodão Aba Curva', 'Bonés', 'Boné de algodão com aba curva e regulagem traseira.', 'active'],
            ['Vaso de Cerâmica Artesanal', 'Decoração', 'Vaso decorativo de cerâmica com acabamento artesanal para ambientes internos.', 'active'],
            ['Luminária de Mesa em Madeira', 'Decoração', 'Luminária de mesa com base de madeira e cúpula de tecido neutro.', 'active'],
            ['Jogo de Canecas de Cerâmica', 'Cozinha', 'Conjunto com quatro canecas de cerâmica para café e outras bebidas.', 'active'],
            ['Tábua de Madeira para Servir', 'Cozinha', 'Tábua de madeira de acácia para preparo e apresentação de alimentos.', 'active'],
            ['Hidratante Facial Diário', 'Cuidados com a pele', 'Hidratante facial de uso diário, com textura leve e rápida absorção.', 'active'],
            ['Sérum Facial com Vitamina C', 'Cuidados com a pele', 'Sérum facial para a rotina de cuidados, acondicionado em frasco com conta-gotas.', 'active'],
            ['Batom Matte Tom Rosé', 'Maquiagem', 'Batom de acabamento matte em tom rosé, com aplicação uniforme.', 'active'],
            ['Máscara para Cílios Volume', 'Maquiagem', 'Máscara para cílios com aplicador que ajuda a definir e dar volume.', 'inactive'],
        ];

        DB::transaction(function () use ($products, $store): void {
            foreach ($products as [$name, $categoryName, $description, $status]) {
                $category = Category::query()
                    ->where('store_id', $store->id)
                    ->where('name', $categoryName)
                    ->firstOrFail();

                $product = Product::withTrashed()->firstOrNew([
                    'store_id' => $store->id,
                    'name' => $name,
                ]);

                if ($product->trashed()) {
                    $product->restore();
                }

                $product->category_id = $category->id;
                $product->description = $description;
                $product->status = $status;
                $product->save();
            }
        });
    }
}
