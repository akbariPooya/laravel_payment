<?php

namespace Alireza\Payment\Data;

/**
 * Input data required to create a payment request.
 *
 * The amount is expressed in Toman; each gateway converts it
 * to the unit expected by its own API when necessary.
 */
class Invoice
{
    public function __construct(
        public readonly int     $amount,
        public readonly ?string $mobile = null,
        public readonly ?string $orderId = null,
        public readonly ?string $description = null,
    )
    {
    }
}
