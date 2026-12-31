<?php

namespace Alireza\Payment\Gateways\AqayePardakht;

use Alireza\Payment\Data\PaymentVerifyResult;
use Alireza\Payment\Gateways\AqayePardakht\Enums\AqayePardakhtResult;
use Illuminate\Http\Client\Response;

/**
 * Normalised Aqaye Pardakht verification response.
 *
 * The verify API only returns status/code. Tracking number and masked
 * card arrive on the merchant callback and can be attached later.
 */
class AqayePardakhtPaymentVerifyResult extends PaymentVerifyResult
{
    public function __construct(
        public readonly string  $status,
        public readonly int     $code,
        public readonly ?string $transId = null,
        public readonly ?string $trackingNumber = null,
        public readonly ?string $cardNumber = null,
        public readonly ?string $invoiceId = null,
        public readonly ?string $bank = null,
    )
    {
    }

    public static function fromResponse(Response $response, ?string $transId = null): static
    {
        $data = (array)$response->json();

        return new static(
            status: (string)($data['status'] ?? ''),
            code  : (int)($data['code'] ?? 0),
            transId: $transId ?? (isset($data['transid']) ? (string)$data['transid'] : null),
        );
    }

    /**
     * Attach callback fields so generic storage helpers can read them.
     *
     * @param array<string, mixed> $callback
     */
    public function withCallback(array $callback): static
    {
        return new static(
            status         : $this->status,
            code           : $this->code,
            transId        : $this->transId ?? (isset($callback['transid']) ? (string)$callback['transid'] : null),
            trackingNumber : isset($callback['tracking_number']) ? (string)$callback['tracking_number'] : $this->trackingNumber,
            cardNumber     : isset($callback['cardnumber']) ? (string)$callback['cardnumber'] : $this->cardNumber,
            invoiceId      : isset($callback['invoice_id']) ? (string)$callback['invoice_id'] : $this->invoiceId,
            bank           : isset($callback['bank']) ? (string)$callback['bank'] : $this->bank,
        );
    }

    public function getResult(): ?AqayePardakhtResult
    {
        return AqayePardakhtResult::tryFrom($this->code);
    }

    public function getRefCode(): ?string
    {
        return $this->trackingNumber ?? $this->transId;
    }

    public function getOrigin(): string
    {
        return (string)$this->cardNumber;
    }

    public function getMessage(): string
    {
        return $this->getResultLabel() ?? $this->status;
    }

    public function getResultCode(): string
    {
        return (string)$this->code;
    }

    public function getResultLabel(): ?string
    {
        return $this->getResult()?->label();
    }
}
