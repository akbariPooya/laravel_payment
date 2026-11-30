<?php

namespace Alireza\Payment\Gateways\Zarinpal;

use Alireza\Payment\Config\ZarinpalConfig;
use Alireza\Payment\Contracts\PaymentGateway;
use Alireza\Payment\Data\Invoice;
use Alireza\Payment\Data\PaymentRequestResponse;
use Alireza\Payment\Data\PaymentVerifyResult;
use Alireza\Payment\Exceptions\PaymentRequestFailException;
use Alireza\Payment\Exceptions\PaymentVerifyException;
use Alireza\Payment\Gateways\Zarinpal\Enums\ZarinpalVerifyResult;
use Alireza\Payment\Http\PaymentHttpClient;
use Alireza\Payment\Logging\PaymentLogger;
use InvalidArgumentException;

/**
 * Zarinpal gateway driver (REST v4).
 *
 * @see https://www.zarinpal.com/docs
 */
readonly class ZarinpalPaymentGateway implements PaymentGateway
{

    private string $merchantId;
    private string $baseUrl;

    public function __construct(
        private ZarinpalConfig    $config,
        private PaymentHttpClient $http,
        private PaymentLogger     $logger,
    )
    {

        $this->baseUrl = $this->config->sandbox ? $this->config->sandboxUrl : $this->config->baseUrl;
        $this->merchantId = $this->config->sandbox ? 'dda307cd-74b3-4eb7-8500-e672dacc4ece' : $this->config->merchantId;
    }
 
    public function name(): string
    {
        return 'zarinpal';
    }

    public function payRequest(Invoice $invoice): PaymentRequestResponse
    {
        $payload = array_filter([
            'merchant_id'  => $this->merchantId,
            'amount'       => $this->toGatewayAmount($invoice),
            'currency'     => $this->config->currency ?? 'IRR',
            'description'  => $invoice->description ?? 'order payment',
            'callback_url' => $this->config->callbackUrl,
            'order_id'     => $invoice->orderId,
            'metadata'     => $invoice->mobile ? ['mobile' => $invoice->mobile] : null,
        ], fn(mixed $value) => $value !== null && $value !== []);

        $response = $this->http->post($this->name(), $this->url('payment/request.json'), $payload);
        $data = (array)$response->json('data', []);
        $result = ZarinpalVerifyResult::tryFrom((int)($data['code'] ?? 0));

        if (!$response->successful() || !$result?->isSuccess() || empty($data['authority'])) {
            $this->logger->error('payment.request.failed', [
                'gateway'     => $this->name(),
                'result_code' => $data['code'] ?? null,
                'status'      => $response->status(),
            ]);

            throw new PaymentRequestFailException(
                $response,
                $result?->label() ?? 'Zarinpal payment request failed.',
            );
        }

        return new PaymentRequestResponse(
            transactionId: (string)$data['authority'],
            result       : (string)$data['code'],
        );
    }

    public function paymentLink(PaymentRequestResponse $requestResponse): string
    {
        return rtrim($this->config->paymentUrl, '/') . '/' . $requestResponse->transactionId;
    }

    public function verify(string $transactionId, ?Invoice $invoice = null): PaymentVerifyResult
    {
        if ($invoice === null) {
            throw new InvalidArgumentException(
                'Zarinpal verification requires the original invoice to compare the amount.',
            );
        }

        $response = $this->http->post($this->name(), $this->url('payment/verify.json'), [
            'merchant_id' => $this->merchantId,
            'amount'      => $this->toGatewayAmount($invoice),
            'authority'   => $transactionId,
        ]);

        if (!$response->successful()) {
            throw new PaymentVerifyException($response);
        }

        $result = ZarinpalPaymentVerifyResult::fromResponse($response);
        $status = $result->getResult();

        if ($status === null || !$status->isSuccess()) {
            $this->logger->warning('payment.verify.rejected', [
                'gateway'     => $this->name(),
                'result_code' => $result->getResultCode(),
            ]);

            throw new PaymentVerifyException(
                $response,
                $status?->label() ?? 'Zarinpal verification failed.',
            );
        }

        return $result;
    }

    private function toGatewayAmount(Invoice $invoice): int
    {
        return $invoice->amount * $this->config->amountMultiplier;
    }

    private function url(string $path): string
    {
        return rtrim($this->baseUrl, '/') . '/' . ltrim($path, '/');
    }
}
