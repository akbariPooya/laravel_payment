<?php

namespace Alireza\Payment\Gateways\Paymento;

use Alireza\Payment\Data\Invoice;

/**
 * Paymento specific invoice with additional metadata.
 */
class PaymentoInvoice extends Invoice
{
    public function __construct(
        int $amount,
        ?string       $mobile = null,
        ?string       $orderId = null,
        ?string       $description = null,
        public ?array $additionalData = null,
    )
    {
        parent::__construct($amount, $mobile, $orderId, $description);
    }
}
