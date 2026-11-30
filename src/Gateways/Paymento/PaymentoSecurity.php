<?php

namespace Alireza\Payment\Gateways\Paymento;

/**
 * Validates the HMAC-SHA256 signature sent with Paymento callbacks.
 */
class PaymentoSecurity
{
    public function __construct(
        private readonly string $secretKey,
    )
    {
    }

    public function checkCallback(string $signature, array|string $payload): bool
    {
        if (is_array($payload)) {
            $body = json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        } else {
            $body = $payload;
        }

        $calculatedHash = hash_hmac('sha256', (string)$body, $this->secretKey);

        return hash_equals(strtolower($calculatedHash), strtolower($signature));
    }
}
