<?php

namespace App\Http\Middleware;

use Illuminate\Routing\Middleware\ThrottleRequests as Middleware;

class ThrottleRequests extends Middleware
{
    public function getKey($request)
    {
        return $request->ip();
    }

    protected function resolveRequestSignature($request)
    {
        return sha1($this->getKey($request));
    }
}
