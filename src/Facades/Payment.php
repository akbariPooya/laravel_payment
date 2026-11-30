<?php

namespace Alireza\Payment\Facades;

use Alireza\Payment\Contracts\PaymentGateway;
use Alireza\Payment\PaymentManager;
use Illuminate\Support\Facades\Facade;

/**
 * @method static PaymentGateway gateway(?string $name = null)
 * @method static PaymentManager extend(string $name, \Closure $factory)
 * @method static bool has(string $name)
 * @method static string getDefaultGateway()
 * @method static array availableGateways()
 *
 * @see PaymentManager
 */
class Payment extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'payment';
    }
}
