<?php

namespace Alireza\Payment\Contracts;

/**
 * Implemented by gateways that sign their callbacks (e.g. HMAC based).
 */
interface VerifiesCallback
{
    /**
     * Validate the signature of an incoming callback payload.
     */
    public function verifyCallback(string $signature, string $payload): bool;
}
