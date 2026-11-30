<?php

namespace Alireza\Payment\Gateways\Zibal\Enums;

/**
 * Zibal inquiry API status codes.
 */
enum ZibalInquiryStatus: int
{
    case INQUIRY_SUCCESS    = 100;
    case MERCHANT_NOT_FOUND = 102;
    case MERCHANT_DISABLED  = 103;
    case MERCHANT_INVALID   = 104;
    case INVALID_TRACK_ID   = 203;

    public function message(): string
    {
        return match ($this) {
            self::INQUIRY_SUCCESS    => 'با موفقیت گزارش ایجاد شد.',
            self::MERCHANT_NOT_FOUND => 'merchant یافت نشد.',
            self::MERCHANT_DISABLED  => 'merchant غیرفعال',
            self::MERCHANT_INVALID   => 'merchant نامعتبر',
            self::INVALID_TRACK_ID   => 'trackId نامعتبر می‌باشد.',
        };
    }

    public function isSuccessful(): bool
    {
        return $this === self::INQUIRY_SUCCESS;
    }
}
