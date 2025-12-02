<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SpaCors
{
    public function handle(Request $request, Closure $next): Response
    {
        /** @var Response $response */
        $response = $next($request);

        // Allow your Nuxt app
        $origin = 'http://localhost:3000';

        // Only add header if request actually comes from Nuxt
        if ($request->headers->get('Origin') === $origin) {
            $response->headers->set('Access-Control-Allow-Origin', $origin);
            $response->headers->set('Access-Control-Allow-Credentials', 'true');
            $response->headers->set(
                'Access-Control-Allow-Headers',
                'Content-Type, X-Requested-With, X-XSRF-TOKEN, Accept, Authorization'
            );
            $response->headers->set(
                'Access-Control-Allow-Methods',
                'GET, POST, PUT, PATCH, DELETE, OPTIONS'
            );
        }

        return $response;
    }
}
