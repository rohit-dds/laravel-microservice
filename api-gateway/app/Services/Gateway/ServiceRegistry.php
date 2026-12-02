<?php

namespace App\Services\Gateway;

use InvalidArgumentException;
class ServiceRegistry
{
    public function get(string $service): string
    {
        $url = config("services.microservices.{$service}");

        if (!$url) {
            throw new InvalidArgumentException(
                "Service [{$service}] is not registered."
            );
        }

        return $url;
    }
}