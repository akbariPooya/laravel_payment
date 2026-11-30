<?php

namespace Alireza\Payment\Gateways\Paymento;

use Alireza\Payment\Gateways\Paymento\Enums\PaymentoOrderStatus;

/**
 * Parsed body of a Paymento verify response.
 */
class PaymentoPaymentVerifyResultData
{
    public bool $success = false;
    public string $message = '';

    public ?string              $token          = null;
    public ?string              $orderId        = null;
    public ?PaymentoOrderStatus $orderStatus    = null;
    public ?array               $additionalData = null;
    public ?PaymentoSettlement  $settlement     = null;

    public static function fromApiResponse(array $data): self
    {
        $instance = new self();

        $isSuccess = (bool)($data['success'] ?? false);
        $body = $data['body'] ?? [];

        $instance->success = $isSuccess;
        $instance->message = (string)($data['message'] ?? '');

        if ($isSuccess && !empty($body)) {
            $instance->token = $body['token'] ?? null;
            $instance->orderId = isset($body['orderId']) ? (string)$body['orderId'] : null;
            $instance->orderStatus = PaymentoOrderStatus::tryFromValue($body['orderStatus'] ?? null);
            $instance->additionalData = $body['additionalData'] ?? [];

            if (!empty($body['settlement']) && is_array($body['settlement'])) {
                $instance->settlement = PaymentoSettlement::fromArray($body['settlement']);
            }
        }

        return $instance;
    }

    public function getSettlementDetails(): ?PaymentoSettlement
    {
        return $this->settlement;
    }

    /**
     * @return PaymentoTransaction[]
     */
    public function getTransactions(): array
    {
        return $this->settlement?->transactions ?? [];
    }

    public function isConfirmed(): bool
    {
        return $this->orderStatus === PaymentoOrderStatus::Approve;
    }

    public function toArray(): array
    {
        return [
            'success' => $this->success,
            'message' => $this->message,
            'body' => [
                'token'       => $this->token,
                'orderId'     => $this->orderId,
                'orderStatus' => $this->orderStatus?->value,
                'additionalData' => $this->additionalData,
                'settlement'  => $this->settlement?->toArray(),
            ],
        ];
    }
}
