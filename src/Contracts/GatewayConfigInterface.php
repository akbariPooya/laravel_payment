<?php

namespace Alireza\Payment\Contracts;

interface GatewayConfigInterface
{
    public static function fromArray(array $config): static;
    public function toArray(): array;
}
