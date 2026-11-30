<?php

namespace Alireza\Payment\Config;

use Alireza\Payment\Contracts\GatewayConfigInterface;

readonly class ZarinpalConfig implements GatewayConfigInterface
{

    public function __construct(
        public string $merchantId,
        public string $callbackUrl,
        public string $baseUrl = 'https://payment.zarinpal.com/pg/v4',
        public string $paymentUrl = 'https://www.zarinpal.com/pg/StartPay',
        public string $sandboxUrl = 'https://sandbox.zarinpal.com/pg/v4',
        public bool   $sandbox = false,
        public string $currency = 'IRR',
        public int    $amountMultiplier = 10,
    )
    {
    }

    public static function fromArray(array $config): static
    {
        return new static(
            merchantId      : (string)($config['merchant_id'] ?? ''),
            callbackUrl     : (string)($config['callback_url'] ?? ''),
            baseUrl         : (string)($config['base_url'] ?? 'https://payment.zarinpal.com/pg/v4'),
            paymentUrl      : (string)($config['payment_url'] ?? 'https://www.zarinpal.com/pg/StartPay'),
            sandboxUrl      : (string)($config['sandbox_url'] ?? 'https://sandbox.zarinpal.com/pg/v4'),
            sandbox         : filter_var($config['sandbox'] ?? false, FILTER_VALIDATE_BOOLEAN),
            currency        : (string)($config['currency'] ?? 'IRR'),
            amountMultiplier: (int)($config['amount_multiplier'] ?? 10),
        );
    }

    public function toArray(): array
    {
        return [
            'merchant_id'       => $this->merchantId,
            'callback_url'      => $this->callbackUrl,
            'base_url'          => $this->baseUrl,
            'payment_url'       => $this->paymentUrl,
            'sandbox_url'       => $this->sandboxUrl,
            'currency'          => $this->currency,
            'amount_multiplier' => $this->amountMultiplier,
            'sandbox'           => $this->sandbox,
        ];
    }
}
