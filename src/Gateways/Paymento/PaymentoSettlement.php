<?php

namespace Alireza\Payment\Gateways\Paymento;

/**
 * Crypto settlement details attached to a Paymento order.
 */
class PaymentoSettlement
{
    /**
     * @param PaymentoTransaction[] $transactions
     */
    public function __construct(
        public readonly float   $expectedCryptoAmount,
        public readonly float   $requestedFiatAmount,
        public readonly float   $receivedCryptoAmount,
        public readonly ?string $pendingTxHash,
        public readonly ?string $toAddress,
        public readonly string  $asset,
        public readonly string  $network,
        public readonly string  $standard,
        public readonly ?string $contractAddress,
        public readonly array   $transactions = [],
    )
    {
    }

    public static function fromArray(array $data): self
    {
        $transactions = array_map(
            fn(array $transaction) => PaymentoTransaction::fromArray($transaction),
            $data['transactions'] ?? [],
        );

        return new self(
            expectedCryptoAmount: (float)($data['expectedCryptoAmount'] ?? 0),
            requestedFiatAmount : (float)($data['requestedFiatAmount'] ?? 0),
            receivedCryptoAmount: (float)($data['receivedCryptoAmount'] ?? 0),
            pendingTxHash       : $data['pendingTxHash'] ?? null,
            toAddress           : $data['toAddress'] ?? null,
            asset               : (string)($data['asset'] ?? ''),
            network             : (string)($data['network'] ?? ''),
            standard            : (string)($data['standard'] ?? ''),
            contractAddress     : $data['contractAddress'] ?? null,
            transactions        : $transactions,
        );
    }

    public function isFullyPaid(): bool
    {
        return $this->receivedCryptoAmount >= $this->expectedCryptoAmount;
    }

    public function getPrimaryTxHash(): ?string
    {
        return $this->transactions[0]->txHash ?? $this->pendingTxHash;
    }

    public function toArray(): array
    {
        return [
            'expectedCryptoAmount' => $this->expectedCryptoAmount,
            'requestedFiatAmount' => $this->requestedFiatAmount,
            'receivedCryptoAmount' => $this->receivedCryptoAmount,
            'pendingTxHash'       => $this->pendingTxHash,
            'toAddress'           => $this->toAddress,
            'asset'               => $this->asset,
            'network'             => $this->network,
            'standard'            => $this->standard,
            'contractAddress'     => $this->contractAddress,
            'transactions'        => array_map(
                fn(PaymentoTransaction $transaction) => $transaction->toArray(),
                $this->transactions,
            ),
        ];
    }
}
