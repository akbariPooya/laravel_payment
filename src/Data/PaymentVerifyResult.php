<?php

namespace Alireza\Payment\Data;

/**
 * Base class for every gateway verification result.
 *
 * Keeping a common contract lets the application store transactions
 * without knowing which gateway produced the result.
 */
abstract class PaymentVerifyResult
{
    abstract public function getRefCode(): ?string;

    abstract public function getOrigin(): string;

    abstract public function getMessage(): string;

    abstract public function getResultCode(): string;

    abstract public function getResultLabel(): ?string;
}
