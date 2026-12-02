<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Store;
use Illuminate\Database\Eloquent\Builder;

class StorefrontProductController extends Controller
{
    public function index(Store $store)
    {
        abort_unless($store->status === 'active', 404);

        $products = $store->products()
            ->where('status', 'active')
            ->whereHas('category', fn (Builder $query) =>
                $query->where('status', 'active')
            )
            ->whereHas('variants', fn (Builder $query) =>
                $query->where('status', 'active')
            )
            ->with([
                'category',
                'variants' => fn ($query) =>
                    $query->where('status', 'active')->orderBy('id'),
                'variants.images',
            ])
            ->orderBy('name')
            ->paginate(20);

        return $products;
    }
}