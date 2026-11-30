<?php

namespace Alireza\Payment\Contracts;

/**
 * Implemented by verify results that carry crypto settlement details.
 */
interface CryptoPaymentVerifyInterface
{
    public function getGateway(): string;

    public function getCryptoAmount(): string;

    public function getCryptoCurrency(): string;

    public function getNetwork(): string;

    public function getStandard(): string;
}
