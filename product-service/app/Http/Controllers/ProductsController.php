<?php

namespace App\Http\Controllers;

use App\Service\ProductsService;

class ProductsController extends Controller
{
    public function __construct(protected ProductsService $service){}

    public function getProducts(){
        $response=$this->service->getAllProducts();
        return $response;
    }
}
