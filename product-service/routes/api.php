<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductsController;
Route::prefix('/products')
    ->controller(ProductsController::class)
    ->group(function (){
        Route::get('/all','getProducts');
    });