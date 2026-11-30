<?php

namespace Alireza\Payment\Exceptions;

use Illuminate\Http\Client\Response;
use Throwable;

/**
 * Thrown when a gateway rejects a payment request.
 */
class PaymentRequestFailException extends PaymentException
{
    public function __construct(
        private readonly Response $gatewayResponse,
        string                    $message = '',
        int                       $code = 0,
        ?Throwable                $previous = null,
    )
    {
        parent::__construct(
            $message !== '' ? $message : $this->defaultMessage($gatewayResponse),
            $code,
            $previous,
        );
    }

    public function getGatewayResponse(): Response
    {
        return $this->gatewayResponse;
    }

    private function defaultMessage(Response $response): string
    {
        return sprintf(
            'Payment request failed with HTTP status %d.',
            $response->status(),
        );
    }
}
