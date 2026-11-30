<?php

namespace Alireza\Payment\Gateways\Paymento;

use DateTimeImmutable;
use Throwable;

/**
 * A single on-chain transaction reported by Paymento.
 */
class PaymentoTransaction
{
    /**
     * @param string[] $fromAddresses
     */
    public function __construct(
        public readonly ?string            $txHash,
        public readonly ?string            $explorerUrl,
        public readonly float              $amount,
        public readonly int                $confirmations,
        public readonly int                $requiredConfirmations,
        public readonly string             $status,
        public readonly ?int               $blockHeight,
        public readonly ?DateTimeImmutable $detectedAt,
        public readonly ?DateTimeImmutable $confirmedAt,
        public readonly array              $fromAddresses,
        public readonly ?string            $toAddress,
    )
    {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            txHash               : $data['txHash'] ?? null,
            explorerUrl          : $data['explorerUrl'] ?? null,
            amount               : (float)($data['amount'] ?? 0),
            confirmations        : (int)($data['confirmations'] ?? 0),
            requiredConfirmations: (int)($data['requiredConfirmations'] ?? 0),
            status               : (string)($data['status'] ?? ''),
            blockHeight          : isset($data['blockHeight']) ? (int)$data['blockHeight'] : null,
            detectedAt           : self::parseDateTime($data['detectedAt'] ?? null),
            confirmedAt          : self::parseDateTime($data['confirmedAt'] ?? null),
            fromAddresses        : self::parseAddresses($data['fromAddresses'] ?? null),
            toAddress            : $data['toAddress'] ?? null,
        );
    }

    public function isCompleted(): bool
    {
        return strtolower($this->status) === 'completed';
    }

    public function hasRequiredConfirmations(): bool
    {
        return $this->confirmations >= $this->requiredConfirmations;
    }

    public function toArray(): array
    {
        return [
            'txHash'                => $this->txHash,
            'explorerUrl'           => $this->explorerUrl,
            'amount'                => $this->amount,
            'confirmations'         => $this->confirmations,
            'requiredConfirmations' => $this->requiredConfirmations,
            'status'                => $this->status,
            'blockHeight'           => $this->blockHeight,
            'detectedAt'            => $this->detectedAt?->format(DATE_ATOM),
            'confirmedAt'           => $this->confirmedAt?->format(DATE_ATOM),
            'fromAddresses'         => $this->fromAddresses,
            'toAddress'             => $this->toAddress,
        ];
    }

    /**
     * @return string[]
     */
    private static function parseAddresses(mixed $value): array
    {
        if (empty($value)) {
            return [];
        }

        if (is_array($value)) {
            return array_values($value);
        }

        $decoded = json_decode((string)$value, true);

        return is_array($decoded) ? $decoded : [(string)$value];
    }

    private static function parseDateTime(?string $value): ?DateTimeImmutable
    {
        if (empty($value)) {
            return null;
        }

        try {
            return new DateTimeImmutable($value);
        } catch (Throwable) {
            return null;
        }
    }
}
