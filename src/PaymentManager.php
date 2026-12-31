<?php

namespace Alireza\Payment;

use Alireza\Payment\Config\AqayePardakhtConfig;
use Alireza\Payment\Config\PaymentoConfig;
use Alireza\Payment\Config\ZarinpalConfig;
use Alireza\Payment\Config\ZibalConfig;
use Alireza\Payment\Contracts\PaymentGateway;
use Alireza\Payment\Gateways\AqayePardakht\AqayePardakhtPaymentGateway;
use Alireza\Payment\Gateways\Paymento\PaymentoPaymentGateway;
use Alireza\Payment\Gateways\Zarinpal\ZarinpalPaymentGateway;
use Alireza\Payment\Gateways\Zibal\ZibalPaymentGateway;
use Alireza\Payment\Http\PaymentHttpClient;
use Alireza\Payment\Logging\PaymentLogger;
use Closure;
use InvalidArgumentException;

/**
 * Resolves gateway drivers and supports runtime extensions.
 */
class PaymentManager
{
    /**
     * Already resolved gateway instances.
     *
     * @var array<string, PaymentGateway>
     */
    private array $resolved = [];

    /**
     * Custom driver factories registered via extend().
     *
     * @var array<string, Closure>
     */
    private array $customCreators = [];

    /**
     * @param array<string, mixed> $config
     */
    public function __construct(
        private readonly array             $config,
        private readonly PaymentHttpClient $http,
        private readonly PaymentLogger     $logger,
    )
    {
    }

    /**
     * Resolve a gateway by name (default gateway when null).
     */
    public function gateway(?string $name = null): PaymentGateway
    {
        $name = $name ?: $this->getDefaultGateway();

        return $this->resolved[$name] ??= $this->createGateway($name);
    }

    /**
     * Register a custom gateway factory.
     *
     * @param Closure(string, array<string, mixed>, PaymentHttpClient, PaymentLogger): PaymentGateway $factory
     */
    public function extend(string $name, Closure $factory): static
    {
        $this->customCreators[$name] = $factory;
        unset($this->resolved[$name]);

        return $this;
    }

    public function has(string $name): bool
    {
        return isset($this->customCreators[$name]) || isset($this->config['gateways'][$name]);
    }

    public function getDefaultGateway(): string
    {
        return (string)($this->config['default'] ?? 'zibal');
    }

    /**
     * @return string[]
     */
    public function availableGateways(): array
    {
        return array_keys($this->config['gateways'] ?? []);
    }

    private function createGateway(string $name): PaymentGateway
    {
        $gatewayConfig = $this->config['gateways'][$name] ?? [];

        if (isset($this->customCreators[$name])) {
            return ($this->customCreators[$name])($name, $gatewayConfig, $this->http, $this->logger);
        }

        if (empty($gatewayConfig)) {
            throw new InvalidArgumentException(sprintf(
                'Payment gateway [%s] is not configured. Available gateways: %s.',
                $name,
                implode(', ', $this->availableGateways()) ?: 'none',
            ));
        }

        return match ($name) {
            'zibal'           => new ZibalPaymentGateway(ZibalConfig::fromArray($gatewayConfig), $this->http, $this->logger),
            'zarinpal'        => new ZarinpalPaymentGateway(ZarinpalConfig::fromArray($gatewayConfig), $this->http, $this->logger),
            'paymento'        => new PaymentoPaymentGateway(PaymentoConfig::fromArray($gatewayConfig), $this->http, $this->logger),
            'aqayepardakht'   => new AqayePardakhtPaymentGateway(AqayePardakhtConfig::fromArray($gatewayConfig), $this->http, $this->logger),
            default           => throw new InvalidArgumentException(sprintf(
                'Payment gateway [%s] is not supported. Register it with extend().',
                $name,
            )),
        };
    }
}
