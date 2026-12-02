<?php

namespace App\Services\Gateway;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ServiceProxy{
    public function __construct(protected ServiceRegistry $registry){
    }

    public function forward(
        string $service,
        string $endpoint,
        Request $request
    ){
        $baseUrl = $this->registry->get($service);

        $url = rtrim($baseUrl, '/') . '/' . ltrim($endpoint, '/');

        $headers = collect($request->headers->all())
            ->except([
                'host',
                'content-length',
                'connection',
                'transfer-encoding',
            ])
            ->toArray();
        
        try {
            $response=Http::withHeaders($headers)
            ->timeout(5)
            ->send(
                $request->method(),
                $url,
                [
                    'query'=>$request->query(),
                    'body'=>$request->getContent(),
                ]
                );

            $responseHeaders=collect($response->headers())
            ->reject(fn ($value, $key) => in_array(strtolower($key), [
                'host',
                'connection',
                'transfer-encoding',
                'content-length',
            ]))
            ->toArray();

            return response(
                $response->body(),
                $response->status()
            )->withHeaders($responseHeaders);
        } catch (ConnectionException $exception) {
            return response()->json([
                'success'=>false,
                'message'=>"This request is currently unavailable",
                'service'=>$service
            ],503);
        }
    }
}
