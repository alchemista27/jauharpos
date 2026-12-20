<?php

namespace App\Libraries;

class JwtService
{
    private string $secret;
    private int $expiration;
    private string $issuer;

    public function __construct()
    {
        $configuredSecret = getenv('JWT_SECRET') ?: env('jwt.secret', 'jauharpos-demo-fallback-secret-2026-please-change');
        $this->secret = hash('sha256', (string) $configuredSecret);
        $this->expiration = (int) (getenv('JWT_EXPIRATION') ?: env('jwt.expiration', 28800));
        $this->issuer = (string) (getenv('JWT_ISSUER') ?: env('jwt.issuer', 'jauharpos'));
    }

    public function encode(array $data): string
    {
        $header = $this->base64UrlEncode(json_encode([
            'typ' => 'JWT',
            'alg' => 'HS256',
        ], JSON_THROW_ON_ERROR));

        $issuedAt = time();
        $payload = $this->base64UrlEncode(json_encode(array_merge([
            'iss' => $this->issuer,
            'iat' => $issuedAt,
            'exp' => $issuedAt + $this->expiration,
        ], $data), JSON_THROW_ON_ERROR));

        $signingInput = $header . '.' . $payload;
        $signature = $this->base64UrlEncode(hash_hmac('sha256', $signingInput, $this->secret, true));

        return $signingInput . '.' . $signature;
    }

    public function decode(string $token)
    {
        try {
            $parts = explode('.', $token);

            if (count($parts) !== 3) {
                return null;
            }

            [$encodedHeader, $encodedPayload, $signature] = $parts;
            $signingInput = $encodedHeader . '.' . $encodedPayload;
            $expectedSignature = $this->base64UrlEncode(
                hash_hmac('sha256', $signingInput, $this->secret, true)
            );

            if (!hash_equals($expectedSignature, $signature)) {
                return null;
            }

            $claims = json_decode(
                $this->base64UrlDecode($encodedPayload),
                false,
                512,
                JSON_THROW_ON_ERROR
            );

            if (isset($claims->exp) && (int) $claims->exp < time()) {
                return null;
            }

            return $claims;
        } catch (\Throwable) {
            return null;
        }
    }

    private function base64UrlEncode(string $value): string
    {
        return rtrim(strtr(base64_encode($value), '+/', '-_'), '=');
    }

    private function base64UrlDecode(string $value): string
    {
        $padding = (4 - (strlen($value) % 4)) % 4;

        return (string) base64_decode(
            strtr($value . str_repeat('=', $padding), '-_', '+/')
        );
    }
}
