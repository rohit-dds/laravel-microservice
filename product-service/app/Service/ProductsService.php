<?php

namespace App\Service;

use App\Models\Product;
use Exception;
use Illuminate\Http\JsonResponse;

class ProductsService{

    public function getAllProducts(): JsonResponse{
        try {
            $products=Product::limit(10)->get();
            return response()->json([
                'success'=>true,
                'data'=>$products,
                'message'=>"Products fetched !"
            ],200);
        } catch (Exception $e) {
            return response()->json([
                'success'=>false,
                'error'=>$e->getMessage(),
            ],404);
        }
    }
}