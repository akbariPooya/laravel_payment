<?php

namespace Alireza\Payment\Gateways\Zibal;

use Alireza\Payment\Data\PaymentVerifyResult;
use Alireza\Payment\Gateways\Zibal\Enums\ZibalVerifyResult;
use Illuminate\Http\Client\Response;

/**
 * Normalised Zibal verification response.
 */
class ZibalPaymentVerifyResult extends PaymentVerifyResult
{
    public function __construct(
        public readonly ?string $paidAt,
        public readonly ?string $cardNumber,
        public readonly ?int    $status,
        public readonly ?int    $amount,
        public readonly ?int    $refNumber,
        public readonly ?string $result,
        public readonly ?string $description,
        public readonly ?string $message,
    )
    {
    }

    public static function fromResponse(Response $response): static
    {
        $data = (array)$response->json();

        return new static(
            paidAt     : isset($data['paidAt']) ? (string)$data['paidAt'] : null,
            cardNumber : isset($data['cardNumber']) ? (string)$data['cardNumber'] : null,
            status     : isset($data['status']) ? (int)$data['status'] : null,
            amount     : isset($data['amount']) ? (int)$data['amount'] : null,
            refNumber  : isset($data['refNumber']) ? (int)$data['refNumber'] : null,
            result     : isset($data['result']) ? (string)$data['result'] : null,
            description: isset($data['description']) ? (string)$data['description'] : null,
            message    : isset($data['message']) ? (string)$data['message'] : null,
        );
    }

    public function getResult(): ?ZibalVerifyResult
    {
        return $this->result !== null ? ZibalVerifyResult::tryFrom((int)$this->result) : null;
    }

    public function getRefCode(): ?string
    {
        return $this->refNumber !== null ? (string)$this->refNumber : null;
    }

    public function getOrigin(): string
    {
        return (string)$this->cardNumber;
    }

    public function getMessage(): string
    {
        return (string)($this->description ?? $this->message);
    }

    public function getResultCode(): string
    {
        return (string)$this->result;
    }

    public function getResultLabel(): ?string
    {
        return $this->getResult()?->label();
    }
}
