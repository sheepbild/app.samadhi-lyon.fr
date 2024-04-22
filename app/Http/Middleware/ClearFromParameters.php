<?php

namespace App\Http\Middleware;

use Closure;

class ClearFromParameters
{
    public function handle($request, Closure $next)
    {
        if ($request->has('modele')) {
            return redirect()->to($request->fullUrlWithoutQuery('modele'));
        }
        $response =  $next($request);

        return $response;
    }
}
