<?php

namespace Alireza\Payment\Gateways\Paymento;

use Alireza\Payment\Contracts\CryptoPaymentVerifyInterface;
use Alireza\Payment\Data\PaymentVerifyResult;

class PaymentoPaymentVerifyResult extends PaymentVerifyResult implements CryptoPaymentVerifyInterface
{
    public bool $success = false;
    public string $message = '';

    public PaymentoPaymentVerifyResultData $data;

    public static function fromApiResponse(array $data): self
    {
        $instance = new self();

        $instance->data = PaymentoPaymentVerifyResultData::fromApiResponse($data);
        $instance->success = $instance->data->success;
        $instance->message = $instance->data->message;

        return $instance;
    }

    public function getRefCode(): ?string
    {
        return $this->data->token;
    }

    public function getGateway(): string
    {
        return 'paymento';
    }

    public function getCryptoAmount(): string
    {
        return (string)$this->data->getSettlementDetails()?->expectedCryptoAmount;
    }

    public function getCryptoCurrency(): string
    {
        return (string)$this->data->getSettlementDetails()?->asset;
    }

    public function getNetwork(): string
    {
        return (string)$this->data->getSettlementDetails()?->network;
    }

    public function getStandard(): string
    {
        return (string)$this->data->getSettlementDetails()?->standard;
    }

    public function getOrigin(): string
    {
        return (string)($this->data->getTransactions()[0]->fromAddresses[0] ?? '');
    }

    public function getMessage(): string
    {
        return $this->message;
    }

    public function getResultCode(): string
    {
        return (string)$this->data->orderStatus?->value;
    }

    public function getResultLabel(): ?string
    {
        return $this->data->orderStatus?->label();
    }
}
