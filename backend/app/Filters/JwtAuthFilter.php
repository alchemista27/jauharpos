<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use App\Libraries\JwtService;
use CodeIgniter\API\ResponseTrait;
use Config\Services;

class JwtAuthFilter implements FilterInterface
{
    use ResponseTrait;

    public function before(RequestInterface $request, $arguments = null)
    {
        $header = $request->getHeaderLine('Authorization');
        
        if (empty($header) || !preg_match('/Bearer\s(\S+)/', $header, $matches)) {
            $response = Services::response();
            return $response->setJSON(['error' => 'Missing or invalid token'])->setStatusCode(401);
        }

        $token = $matches[1];
        $jwtService = new JwtService();
        $decoded = $jwtService->decode($token);

        if (!$decoded) {
            $response = Services::response();
            return $response->setJSON(['error' => 'Token expired or invalid'])->setStatusCode(401);
        }

        // Attach user info to request
        $request->user = $decoded;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
