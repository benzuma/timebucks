<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class BlockUnusedSignatureUploads
{
    public function handle(Request $request, Closure $next)
    {
        // No application model implements CanBeSigned. The package's generic
        // endpoint accepts base64 bytes and a model class without ownership checks.
        if (rawurldecode(trim($request->getPathInfo(), '/')) === 'creagia/sign-pad') {
            return response('Not Found', 404);
        }

        return $next($request);
    }
}
