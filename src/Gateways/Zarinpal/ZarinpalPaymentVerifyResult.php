<?php

namespace Alireza\Payment\Gateways\Zarinpal;

use Alireza\Payment\Data\PaymentVerifyResult;
use Alireza\Payment\Gateways\Zarinpal\Enums\ZarinpalVerifyResult;
use Illuminate\Http\Client\Response;

/**
 * Normalised Zarinpal verification response.
 */
class ZarinpalPaymentVerifyResult extends PaymentVerifyResult
{
    public function __construct(
        public readonly int     $code,
        public readonly ?int    $refNumber,
        public readonly ?string $cardNumber,
        public readonly string  $message,
    )
    {
    }

    public static function fromResponse(Response $response): static
    {
        $data = (array)$response->json('data', []);

        return new static(
            code      : (int)($data['code'] ?? 0),
            refNumber : isset($data['ref_id']) ? (int)$data['ref_id'] : null,
            cardNumber: isset($data['card_pan']) ? (string)$data['card_pan'] : null,
            message   : (string)($data['message'] ?? ''),
        );
    }

    public function getResult(): ?ZarinpalVerifyResult
    {
        return ZarinpalVerifyResult::tryFrom($this->code);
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
        return $this->message;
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
