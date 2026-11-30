<?php

namespace Alireza\Payment\Http;

use Alireza\Payment\Logging\PaymentLogger;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;

/**
 * Thin HTTP wrapper shared by all gateways.
 *
 * Centralises retry/timeout behaviour and structured logging so gateway
 * classes only deal with their own payloads.
 */
class PaymentHttpClient
{
    public function __construct(
        private readonly PaymentLogger $logger,
        private readonly int           $retry = 3,
        private readonly int           $retrySleepMs = 200,
        private readonly int           $timeout = 15,
    )
    {
    }

    /**
     * @param array<string, string> $headers
     */
    public function get(string $gateway, string $url, array $headers = []): Response
    {
        return $this->send($gateway, 'GET', $url, $headers);
    }

    /**
     * @param array<string, mixed> $payload
     * @param array<string, string> $headers
     */
    public function post(string $gateway, string $url, array $payload = [], array $headers = []): Response
    {
        return $this->send($gateway, 'POST', $url, $headers, $payload);
    }

    /**
     * @param array<string, string> $headers
     * @param array<string, mixed> $payload
     */
    private function send(string $gateway, string $method, string $url, array $headers, array $payload = []): Response
    {
        $startedAt = microtime(true);

        $this->logger->debug('payment.http.request', [
            'gateway' => $gateway,
            'method'  => $method,
            'url'     => $url,
            'headers' => $this->logger->redact($headers),
            'payload' => $payload,
        ]);

        $request = Http::withHeaders($headers)
                       ->timeout($this->timeout)
                       ->retry($this->retry, $this->retrySleepMs, throw: false);

        $response = $method === 'GET'
            ? $request->get($url)
            : $request->post($url, $payload);

        $this->logger->debug('payment.http.response', [
            'gateway'     => $gateway,
            'method'      => $method,
            'url'         => $url,
            'status'      => $response->status(),
            'duration_ms' => round((microtime(true) - $startedAt) * 1000, 2),
            'body'        => $response->json() ?? $response->body(),
        ]);

        return $response;
    }
}
