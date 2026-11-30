<?php

namespace Alireza\Payment\Contracts;

use Alireza\Payment\Data\Invoice;
use Alireza\Payment\Data\PaymentRequestResponse;
use Alireza\Payment\Data\PaymentVerifyResult;
use Alireza\Payment\Exceptions\PaymentRequestFailException;
use Alireza\Payment\Exceptions\PaymentVerifyException;

/**
 * Contract implemented by every payment gateway driver.
 */
interface PaymentGateway
{
    /**
     * Unique gateway identifier (e.g. "zibal").
     */
    public function name(): string;

    /**
     * Create a payment request at the gateway.
     *
     * @throws PaymentRequestFailException
     */
    public function payRequest(Invoice $invoice): PaymentRequestResponse;

    /**
     * Build the URL the customer must be redirected to.
     */
    public function paymentLink(PaymentRequestResponse $requestResponse): string;

    /**
     * Verify a payment after the customer returns from the gateway.
     *
     * Some gateways (e.g. Zarinpal) also need the original invoice to
     * compare amounts, therefore the invoice is optional on the contract.
     *
     * @throws PaymentVerifyException
     */
    public function verify(string $transactionId, ?Invoice $invoice = null): PaymentVerifyResult;
}
