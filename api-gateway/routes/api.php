<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GatewayController;

Route::any('/products/{path?}',[
    GatewayController::class,'products'
])->where('path','.*');