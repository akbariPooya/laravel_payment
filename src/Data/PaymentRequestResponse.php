<?php

namespace Alireza\Payment\Data;

/**
 * Normalised response returned after creating a payment request.
 */
readonly class PaymentRequestResponse
{
    public function __construct(
        public string  $transactionId,
        public string  $result,
        public ?string $message = null,
    )
    {
    }
}
