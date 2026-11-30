<?php

namespace Alireza\Payment\Gateways\Zibal\Enums;

/**
 * Zibal verification result codes.
 */
enum ZibalVerifyResult: int
{
    case SUCCESS            = 100;
    case MERCHANT_NOT_FOUND = 102;
    case MERCHANT_INACTIVE  = 103;
    case MERCHANT_INVALID   = 104;
    case ALREADY_VERIFIED   = 201;
    case UNPAID_OR_FAILED   = 202;
    case INVALID_TRACK_ID   = 203;

    public function label(): string
    {
        return match ($this) {
            self::SUCCESS            => 'با موفقیت تایید شد.',
            self::MERCHANT_NOT_FOUND => 'merchant یافت نشد.',
            self::MERCHANT_INACTIVE  => 'merchant غیرفعال',
            self::MERCHANT_INVALID   => 'merchant نامعتبر',
            self::ALREADY_VERIFIED   => 'قبلا تایید شده',
            self::UNPAID_OR_FAILED   => 'سفارش پرداخت نشده یا ناموفق بوده است.',
            self::INVALID_TRACK_ID   => 'trackId نامعتبر می‌باشد.',
        };
    }

    public function isSuccess(): bool
    {
        return $this === self::SUCCESS;
    }
}
