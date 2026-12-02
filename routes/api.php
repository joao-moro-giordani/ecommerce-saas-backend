<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\StorefrontProductController;

Route::prefix('stores/{store}')
    ->scopeBindings()
    ->group(function (): void {
        Route::get('/products', [StorefrontProductController::class, 'index']);
        Route::get('/products/{product}', [StorefrontProductController::class, 'show']);
    });