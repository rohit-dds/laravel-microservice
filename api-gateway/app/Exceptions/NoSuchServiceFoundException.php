<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Http\Request;

class NoSuchServiceFoundException extends Exception
{
    public function render(Request $request) 
    {
        if ($request->expectsJson()) {
            return response()->json([
                'error' => 'No such '.$request->service.' found',
                'message' => $this->getMessage(),
            ], 404);
        }

        return response('No such '.$request->service.' found.', 404);
    }
}
