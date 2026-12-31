<?php

namespace Alireza\Payment\Gateways\AqayePardakht;

use Alireza\Payment\Config\AqayePardakhtConfig;
use Alireza\Payment\Contracts\PaymentGateway;
use Alireza\Payment\Data\Invoice;
use Alireza\Payment\Data\PaymentRequestResponse;
use Alireza\Payment\Data\PaymentVerifyResult;
use Alireza\Payment\Exceptions\PaymentRequestFailException;
use Alireza\Payment\Exceptions\PaymentVerifyException;
use Alireza\Payment\Gateways\AqayePardakht\Enums\AqayePardakhtResult;
use Alireza\Payment\Http\PaymentHttpClient;
use Alireza\Payment\Logging\PaymentLogger;
use InvalidArgumentException;

/**
 * Aqaye Pardakht gateway driver (API v2).
 *
 * @see https://aqayepardakht.ir/api/
 */
readonly class AqayePardakhtPaymentGateway implements PaymentGateway
{
    private string $pin;

    public function __construct(
        private AqayePardakhtConfig $config,
        private PaymentHttpClient   $http,
        private PaymentLogger       $logger,
    )
    {
        $this->pin = $this->config->sandbox ? 'sandbox' : $this->config->pin;
    }

    public function name(): string
    {
        return 'aqayepardakht';
    }

    /**
     * Amounts are already stored in Toman, which is the unit this gateway expects.
     *
     * @throws PaymentRequestFailException
     */
    public function payRequest(Invoice $invoice): PaymentRequestResponse
    {
        $payload = array_filter([
            'pin'              => $this->pin,
            'amount'           => $invoice->amount,
            'callback'         => $this->config->callbackUrl,
            'callback_method'  => $this->config->callbackMethod,
            'card_number'      => $this->config->cardNumber,
            'invoice_id'       => $invoice->orderId,
            'mobile'           => $invoice->mobile,
            'description'      => $invoice->description,
        ], fn(mixed $value) => $value !== null && $value !== '');

        $response = $this->http->post($this->name(), $this->url('create'), $payload, $this->headers());
        $body = (array)$response->json();
        $status = (string)($body['status'] ?? '');
        $transId = (string)($body['transid'] ?? '');
        $result = isset($body['code']) ? AqayePardakhtResult::tryFrom((int)$body['code']) : null;

        if (!$response->successful() || $status !== 'success' || $transId === '') {
            $this->logger->error('payment.request.failed', [
                'gateway'     => $this->name(),
                'result_code' => $body['code'] ?? null,
                'status'      => $response->status(),
            ]);

            throw new PaymentRequestFailException(
                $response,
                $result?->label() ?? 'Aqaye Pardakht payment request failed.',
            );
        }

        return new PaymentRequestResponse(
            transactionId: $transId,
            result       : $status,
        );
    }

    public function paymentLink(PaymentRequestResponse $requestResponse): string
    {
        $base = rtrim($this->config->paymentUrl, '/');

        if ($this->config->sandbox) {
            return $base . '/sandbox/' . $requestResponse->transactionId;
        }

        return $base . '/' . $requestResponse->transactionId;
    }

    /**
     * @throws PaymentVerifyException
     */
    public function verify(string $transactionId, ?Invoice $invoice = null): PaymentVerifyResult
    {
        if ($invoice === null) {
            throw new InvalidArgumentException(
                'Aqaye Pardakht verification requires the original invoice to compare the amount.',
            );
        }

        $response = $this->http->post($this->name(), $this->url('verify'), [
            'pin'     => $this->pin,
            'amount'  => $invoice->amount,
            'transid' => $transactionId,
        ], $this->headers());

        $result = AqayePardakhtPaymentVerifyResult::fromResponse($response, $transactionId);
        $status = $result->getResult();

        if (!$response->successful() || $result->status !== 'success' || $status === null || !$status->isSuccess()) {
            $this->logger->warning('payment.verify.rejected', [
                'gateway'     => $this->name(),
                'result_code' => $result->getResultCode(),
            ]);

            throw new PaymentVerifyException(
                $response,
                $status?->label() ?? 'Aqaye Pardakht verification failed.',
            );
        }

        return $result;
    }

    /**
     * @return array<string, string>
     */
    private function headers(): array
    {
        return [
            'Accept'       => 'application/json',
            'Content-Type' => 'application/json',
        ];
    }

    private function url(string $path): string
    {
        return rtrim($this->config->baseUrl, '/') . '/' . ltrim($path, '/');
    }
}
