<?php

namespace Alireza\Payment\Config;

use Alireza\Payment\Contracts\GatewayConfigInterface;

readonly class AqayePardakhtConfig implements GatewayConfigInterface
{
    public function __construct(
        public string $pin,
        public string $callbackUrl,
        public string $baseUrl = 'https://panel.aqayepardakht.ir/api/v2',
        public string $paymentUrl = 'https://panel.aqayepardakht.ir/startpay',
        public bool   $sandbox = false,
        public string $callbackMethod = 'GET',
        public ?string $cardNumber = null,
    )
    {
    }

    public static function fromArray(array $config): static
    {
        $cardNumber = $config['card_number'] ?? null;

        return new static(
            pin           : (string)($config['pin'] ?? ''),
            callbackUrl   : (string)($config['callback_url'] ?? ''),
            baseUrl       : (string)($config['base_url'] ?? 'https://panel.aqayepardakht.ir/api/v2'),
            paymentUrl    : (string)($config['payment_url'] ?? 'https://panel.aqayepardakht.ir/startpay'),
            sandbox       : filter_var($config['sandbox'] ?? false, FILTER_VALIDATE_BOOLEAN),
            callbackMethod: strtoupper((string)($config['callback_method'] ?? 'GET')),
            cardNumber    : $cardNumber !== null && $cardNumber !== '' ? (string)$cardNumber : null,
        );
    }

    public function toArray(): array
    {
        return [
            'pin'              => $this->pin,
            'callback_url'     => $this->callbackUrl,
            'base_url'         => $this->baseUrl,
            'payment_url'      => $this->paymentUrl,
            'sandbox'          => $this->sandbox,
            'callback_method'  => $this->callbackMethod,
            'card_number'      => $this->cardNumber,
        ];
    }
}
