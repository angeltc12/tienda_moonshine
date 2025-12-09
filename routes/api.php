<?php

use Illuminate\Support\Facades\Route;
use App\Models\Product;

Route::get('/product/{product}', function (Product $product) {
    return response()->json([
        'id'    => $product->id,
        'name'  => $product->name,
        'price' => (float) $product->price,
        'stock' => (int) $product->stock,
    ]);
})->name('api.product.show');

Route::get('/products/{product}/price', function (Product $product) {
    return response()->json([
        'id'    => $product->id,
        'price' => (float) $product->price,
    ]);
})->name('api.product.price');

Route::get('/products/{product}', function (Product $product) {
    return response()->json([
        'id'    => $product->id,
        'name'  => $product->name,
        'price' => (float) $product->price,
        'stock' => (int) $product->stock,
    ]);
})->name('api.products.show');
