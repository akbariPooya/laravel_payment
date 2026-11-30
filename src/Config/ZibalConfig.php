<?php

namespace Alireza\Payment\Config;

use Alireza\Payment\Contracts\GatewayConfigInterface;

readonly class ZibalConfig implements GatewayConfigInterface
{
    /**
     * @param string $merchantId
     * @param string $callbackUrl
     * @param string $baseUrl
     * @param string $paymentUrl
     * @param array<string> $allowedCards
     * @param bool $zibalLazy
     */
    public function __construct(
        public string $merchantId,
        public string $callbackUrl,
        public string $baseUrl = 'https://gateway.zibal.ir/v1',
        public string $paymentUrl = 'https://gateway.zibal.ir/start',
        public bool   $sandbox = false,
        public array  $allowedCards = [],
        public bool   $zibalLazy = true,
    )
    {
    }

    public static function fromArray(array $config): static
    {
        $allowedCards = [];
        if (!empty($config['allowed_cards'])) {
            $allowedCards = is_array($config['allowed_cards'])
                ? $config['allowed_cards']
                : array_map('trim', explode(',', (string)$config['allowed_cards']));
        }

        return new static(
            merchantId  : $config['merchant_id'],
            callbackUrl : $config['callback_url'],
            baseUrl     : (string)($config['base_url'] ?? 'https://gateway.zibal.ir/v1'),
            paymentUrl  : (string)($config['payment_url'] ?? 'https://gateway.zibal.ir/start'),
            sandbox     : filter_var($config['sandbox'] ?? false, FILTER_VALIDATE_BOOLEAN),
            allowedCards: $allowedCards,
            zibalLazy   : filter_var($config['zibal_lazy'] ?? true, FILTER_VALIDATE_BOOLEAN),
        );
    }

    public function toArray(): array
    {
        return [
            'merchant_id'   => $this->merchantId,
            'callback_url'  => $this->callbackUrl,
            'base_url'      => $this->baseUrl,
            'payment_url'   => $this->paymentUrl,
            'allowed_cards' => implode(',', $this->allowedCards),
            'zibal_lazy'    => $this->zibalLazy,
            'sandbox'       => $this->sandbox,
        ];
    }
}
