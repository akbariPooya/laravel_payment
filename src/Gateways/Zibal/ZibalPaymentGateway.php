<?php

namespace Alireza\Payment\Gateways\Zibal;

use Alireza\Payment\Config\ZibalConfig;
use Alireza\Payment\Contracts\PaymentGateway;
use Alireza\Payment\Data\Invoice;
use Alireza\Payment\Data\PaymentRequestResponse;
use Alireza\Payment\Data\PaymentVerifyResult;
use Alireza\Payment\Exceptions\PaymentRequestFailException;
use Alireza\Payment\Exceptions\PaymentVerifyException;
use Alireza\Payment\Gateways\Zibal\Enums\ZibalRequestResult;
use Alireza\Payment\Http\PaymentHttpClient;
use Alireza\Payment\Logging\PaymentLogger;

/**
 * Zibal gateway driver.
 *
 * @see https://zibal.ir
 */
class ZibalPaymentGateway implements PaymentGateway
{
    private string $requestUrl;
    private string $merchantId;

    public function __construct(
        private readonly ZibalConfig $config,
        private readonly PaymentHttpClient $http,
        private readonly PaymentLogger     $logger,
    )
    {
        $this->merchantId = $this->config->sandbox ? 'zibal' : $this->config->merchantId;
        $this->requestUrl = $this->config->zibalLazy ? $this->url('/request') : $this->url('request/lazy');
    }

    public function name(): string
    {
        return 'zibal';
    }

    /**
     * The application stores amounts in Toman while Zibal expects Rial.
     * @throws PaymentRequestFailException
     */
    public function payRequest(Invoice $invoice): PaymentRequestResponse
    {
        $payload = array_filter([
            'merchant'    => $this->merchantId ?? null,
            'amount'       => $invoice->amount * 10,
            'callbackUrl' => $this->config->callbackUrl ?? null,
            'mobile'       => $invoice->mobile,
            'description'  => $invoice->description,
            'orderId'      => $invoice->orderId,
            'allowedCards' => $this->allowedCards(),
        ], fn(mixed $value) => $value !== null && $value !== []);

        $response = $this->http->post($this->name(), $this->requestUrl, $payload);

        $body = (array)$response->json();
        $result = ZibalRequestResult::tryFrom((int)($body['result'] ?? 0));

        if (!$response->successful() || !$result?->isSuccess()) {
            $this->logger->error('payment.request.failed', [
                'gateway'     => $this->name(),
                'result_code' => $body['result'] ?? null,
                'status'      => $response->status(),
            ]);

            throw new PaymentRequestFailException(
                $response,
                $result?->label() ?? (string)($body['message'] ?? ''),
            );
        }

        return new PaymentRequestResponse(
            transactionId: (string)($body['trackId'] ?? ''),
            result       : (string)($body['result'] ?? ''),
            message      : isset($body['message']) ? (string)$body['message'] : null,
        );
    }

    public function paymentLink(PaymentRequestResponse $requestResponse): string
    {
        return rtrim(($this->config->paymentUrl), '/') . '/' . $requestResponse->transactionId;
    }

    public function verify(string $transactionId, ?Invoice $invoice = null): PaymentVerifyResult
    {
        $response = $this->http->post($this->name(), $this->url('verify'), [
            'merchant' => $this->merchantId ?? null,
            'trackId'  => $transactionId,
        ]);

        if (!$response->successful()) {
            throw new PaymentVerifyException($response);
        }

        $result = ZibalPaymentVerifyResult::fromResponse($response);
        $status = $result->getResult();

        if ($status === null || !$status->isSuccess()) {
            $this->logger->warning('payment.verify.rejected', [
                'gateway'     => $this->name(),
                'result_code' => $result->getResultCode(),
            ]);

            throw new PaymentVerifyException(
                $response,
                $status?->label() ?? 'Unknown Zibal verification result.',
            );
        }

        return $result;
    }

    /**
     * @return string[]|null
     */
    private function allowedCards(): ?array
    {
        if ($this->config->zibalLazy) return null;

        $cards = $this->config->allowedCards ?? null;

        if ($cards === null) {
            return null;
        }

        if (is_array($cards)) {
            return array_values(array_filter($cards));
        }

        return array_values(array_filter(array_map('trim', explode(',', (string)$cards))));
    }

    private function url(string $path): string
    {
        $base = $this->config->baseUrl ?? 'https://gateway.zibal.ir/v1';

        return rtrim($base, '/') . '/' . ltrim($path, '/');
    }
}
