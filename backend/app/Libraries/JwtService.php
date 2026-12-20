<?php

namespace App\Libraries;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Exception;

class JwtService
{
    private $secret;
    private $expiration;
    private $issuer;

    public function __construct()
    {
        $configuredSecret = getenv('JWT_SECRET') ?: env('jwt.secret', 'jauharpos-demo-fallback-secret-2026-please-change');
        $this->secret = hash('sha256', (string) $configuredSecret);
        $this->expiration = getenv('JWT_EXPIRATION') ?: env('jwt.expiration', 28800); // 8 hours
        $this->issuer = getenv('JWT_ISSUER') ?: env('jwt.issuer', 'jauharpos');
    }

    public function encode(array $data): string
    {
        $issuedAt = time();
        $expire = $issuedAt + $this->expiration;

        $payload = array_merge([
            'iss' => $this->issuer,
            'iat' => $issuedAt,
            'exp' => $expire
        ], $data);

        return JWT::encode($payload, $this->secret, 'HS256');
    }

    public function decode(string $token)
    {
        try {
            return JWT::decode($token, new Key($this->secret, 'HS256'));
        } catch (Exception $e) {
            return null; // Invalid token
        }
    }
}
