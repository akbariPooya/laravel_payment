<?php

namespace Alireza\Payment\Gateways\Paymento;

use Alireza\Payment\Config\PaymentoConfig;
use Alireza\Payment\Contracts\PaymentGateway;
use Alireza\Payment\Data\Invoice;
use Alireza\Payment\Data\PaymentRequestResponse;
use Alireza\Payment\Exceptions\PaymentRequestFailException;
use Alireza\Payment\Exceptions\PaymentVerifyException;
use Alireza\Payment\Http\PaymentHttpClient;
use Alireza\Payment\Logging\PaymentLogger;

/**
 * Paymento (crypto) gateway driver.
 *
 * @see https://docs.paymento.io
 */
class PaymentoPaymentGateway implements PaymentGateway
{
    public function __construct(
        private readonly PaymentoConfig $config,
        private readonly PaymentHttpClient $http,
        private readonly PaymentLogger     $logger,
    )
    {
    }

    public function name(): string
    {
        return 'paymento';
    }

    public function payRequest(Invoice $invoice): PaymentRequestResponse
    {
        $response = $this->http->post($this->name(), $this->url('payment/request'), [
            'fiatAmount'     => $invoice->amount,
            'fiatCurrency' => $this->config->fiatCurrency,
            'ReturnUrl'    => $this->config->callbackUrl,
            'orderId'        => $invoice->orderId,
            'RiskSpeed'    => $this->config->riskSpeed,
            'additionalData' => $invoice instanceof PaymentoInvoice ? $invoice->additionalData : null,
            'EmailAddress'   => $invoice->mobile,
        ], $this->headers());

        $body = $response->json() ?? [];

        if (!$response->ok() || empty($body['success']) || empty($body['body'])) {
            $this->logger->error('payment.request.failed', [
                'gateway' => $this->name(),
                'status'  => $response->status(),
                'message' => $body['message'] ?? null,
            ]);

            throw new PaymentRequestFailException($response, (string)($body['message'] ?? ''));
        }

        return new PaymentRequestResponse(
            transactionId: (string)$body['body'],
            result       : 'success',
            message      : $body['message'] ?? null,
        );
    }

    public function paymentLink(PaymentRequestResponse $requestResponse): string
    {
        return rtrim($this->config->paymentUrl, '/') . '?token=' . $requestResponse->transactionId;
    }

    public function verify(string $transactionId, ?Invoice $invoice = null): PaymentoPaymentVerifyResult
    {
        $response = $this->http->post($this->name(), $this->url('payment/verify'), [
            'token' => $transactionId,
        ], $this->headers());

        if (!$response->ok()) {
            throw new PaymentVerifyException($response);
        }

        $result = PaymentoPaymentVerifyResult::fromApiResponse($response->json() ?? []);

        if (!$result->success) {
            $this->logger->warning('payment.verify.rejected', [
                'gateway' => $this->name(),
                'message' => $result->message,
            ]);

            throw new PaymentVerifyException($response, $result->message);
        }

        return $result;
    }

    /**
     * @return array<string, string>
     */
    private function headers(): array
    {
        return [
            'Api-Key' => $this->config->apiKey,
            'Content-Type' => 'application/json',
            'Accept'       => 'application/json',
        ];
    }

    private function url(string $path): string
    {
        return rtrim($this->config->baseUrl, '/') . '/' . ltrim($path, '/');
    }
}
