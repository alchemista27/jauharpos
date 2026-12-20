<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class CorsFilter implements FilterInterface
{
    private function applyCors(RequestInterface $request, ResponseInterface $response): void
    {
        $origin = $request->getHeaderLine('Origin');
        $configured = getenv('CORS_ALLOWED_ORIGINS') ?: env('cors.allowed_origins', 'http://localhost:5173');
        $allowedOrigins = array_filter(array_map('trim', explode(',', $configured)));
        $allowOrigin = in_array($origin, $allowedOrigins, true) ? $origin : ($origin === '' ? $allowedOrigins[0] : '');

        if ($allowOrigin !== '') {
            $response->setHeader('Access-Control-Allow-Origin', $allowOrigin);
            $response->setHeader('Vary', 'Origin');
            $response->setHeader('Access-Control-Allow-Credentials', 'true');
        }
        $response->setHeader('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS');
        $response->setHeader('Access-Control-Allow-Headers', 'Content-Type, Authorization, X-Requested-With');
    }

    public function before(RequestInterface $request, $arguments = null)
    {
        $response = service('response');
        $this->applyCors($request, $response);

        if ($request->getMethod() === 'options') {
            $response->setStatusCode(204);
            return $response;
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        $this->applyCors($request, $response);
    }
}
