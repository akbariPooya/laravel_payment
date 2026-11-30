<?php

namespace Alireza\Payment\Logging;

use BackedEnum;
use Illuminate\Support\Facades\Log;
use JsonSerializable;
use Stringable;
use Throwable;

/**
 * Small abstraction over Laravel's log channels.
 *
 * Every payment entry is written to the configured channel (daily by
 * default) and contains normalised, JSON-safe context.
 */
class PaymentLogger
{
    /**
     * Context keys that must never be written to disk in clear text.
     */
    private const SENSITIVE_KEYS
        = [
            'api_key',
            'apikey',
            'secret',
            'secret_key',
            'authorization',
            'token',
            'password',
        ];

    public function __construct(
        private readonly string $channel = 'payment',
        private readonly string $level = 'debug',
        private readonly bool   $enabled = true,
        private readonly bool   $logPayload = true,
    )
    {
    }

    public function debug(string $message, array $context = []): void
    {
        $this->log('debug', $message, $context);
    }

    public function info(string $message, array $context = []): void
    {
        $this->log('info', $message, $context);
    }

    public function warning(string $message, array $context = []): void
    {
        $this->log('warning', $message, $context);
    }

    public function error(string $message, array $context = []): void
    {
        $this->log('error', $message, $context);
    }

    public function log(string $level, string $message, array $context = []): void
    {
        if (!$this->enabled) {
            return;
        }

        try {
            Log::channel($this->channel)->log($level, $message, $this->prepareContext($context));
        } catch (Throwable) {
            // Logging must never break the payment flow.
        }
    }

    /**
     * Remove sensitive values from request headers before logging them.
     *
     * @param array<string, mixed> $headers
     * @return array<string, mixed>
     */
    public function redact(array $headers): array
    {
        foreach ($headers as $key => $value) {
            if (in_array(strtolower((string)$key), self::SENSITIVE_KEYS, true)) {
                $headers[$key] = '***';
            }
        }

        return $headers;
    }

    /**
     * @param array<string, mixed> $context
     * @return array<string, mixed>
     */
    private function prepareContext(array $context): array
    {
        $context['level'] = $this->level;

        if (!$this->logPayload) {
            unset($context['payload'], $context['body'], $context['headers']);
        }

        return $this->normalize($context);
    }

    /**
     * Convert arbitrary values into something Monolog can safely encode.
     */
    private function normalize(mixed $value, int $depth = 0): mixed
    {
        if ($depth > 5) {
            return '[depth limit]';
        }

        if (is_array($value)) {
            return array_map(fn(mixed $item) => $this->normalize($item, $depth + 1), $value);
        }

        if ($value instanceof BackedEnum) {
            return $value->value;
        }

        if (is_object($value)) {
            if (method_exists($value, 'toArray')) {
                return $this->normalize($value->toArray(), $depth + 1);
            }

            if ($value instanceof JsonSerializable) {
                return $this->normalize($value->jsonSerialize(), $depth + 1);
            }

            if ($value instanceof Stringable) {
                return (string)$value;
            }

            return $value::class;
        }

        return $value;
    }
}
