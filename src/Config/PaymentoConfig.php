<?php

namespace Alireza\Payment\Config;

use Alireza\Payment\Contracts\GatewayConfigInterface;

readonly class PaymentoConfig implements GatewayConfigInterface
{
    public function __construct(
        public string $apiKey,
        public string $secretKey,
        public string $callbackUrl,
        public string $baseUrl = 'https://api.paymento.io/v1',
        public string $paymentUrl = 'https://app.paymento.io/gateway',
        public string $fiatCurrency = 'USD',
        public string $riskSpeed = '1',
    )
    {
    }

    public static function fromArray(array $config): static
    {
        return new static(
            apiKey      : (string)($config['api_key'] ?? ''),
            secretKey   : (string)($config['secret_key'] ?? ''),
            callbackUrl : (string)($config['callback_url'] ?? ''),
            baseUrl     : (string)($config['base_url'] ?? 'https://api.paymento.io/v1'),
            paymentUrl  : (string)($config['payment_url'] ?? 'https://app.paymento.io/gateway'),
            fiatCurrency: (string)($config['fiat_currency'] ?? 'USD'),
            riskSpeed   : (string)($config['risk_speed'] ?? '1'),
        );
    }

    public function toArray(): array
    {
        return [
            'api_key'       => $this->apiKey,
            'secret_key'    => $this->secretKey,
            'callback_url'  => $this->callbackUrl,
            'base_url'      => $this->baseUrl,
            'payment_url'   => $this->paymentUrl,
            'fiat_currency' => $this->fiatCurrency,
            'risk_speed'    => $this->riskSpeed,
        ];
    }
}
