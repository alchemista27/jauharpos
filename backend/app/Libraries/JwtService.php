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
        $this->secret = env('jwt.secret', 'default_secret');
        $this->expiration = env('jwt.expiration', 28800); // 8 hours
        $this->issuer = env('jwt.issuer', 'jauharpos');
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
