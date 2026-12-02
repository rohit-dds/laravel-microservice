<?php

namespace App\Http\Controllers;

use App\Services\Gateway\ServiceProxy;
use Illuminate\Http\Request;

class GatewayController extends Controller
{
    public function __construct(protected ServiceProxy $proxy){}

    public function products(Request $request,?string $path=null){
        
        $urlEndpoint=config('services.endpoints.product_endpoint');

        if ($path) {
            $urlEndpoint .= '/' . $path;
        }

        return $this->proxy->forward(
            'product',
            $urlEndpoint,
            $request
        );
    }
}
