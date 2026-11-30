<?php

namespace Alireza\Payment\Gateways\Zibal\Enums;

/**
 * Zibal transaction status codes.
 */
enum ZibalStatus: int
{
    case PENDING                          = -1;
    case INTERNAL_ERROR                   = -2;
    case PAID_CONFIRMED                   = 1;
    case PAID_UNCONFIRMED                 = 2;
    case CANCELED_BY_USER                 = 3;
    case INVALID_CARD_NUMBER              = 4;
    case INSUFFICIENT_FUNDS               = 5;
    case WRONG_PIN                        = 6;
    case TOO_MANY_REQUESTS                = 7;
    case DAILY_TRANSACTION_LIMIT_EXCEEDED = 8;
    case DAILY_AMOUNT_LIMIT_EXCEEDED      = 9;
    case INVALID_CARD_ISSUER              = 10;
    case SWITCH_ERROR                     = 11;
    case CARD_UNREACHABLE                 = 12;
    case REFUNDED                         = 15;
    case REFUNDING                        = 16;
    case REVERSED                         = 18;
    case INVALID_MERCHANT                 = 21;

    public function label(): string
    {
        return match ($this) {
            self::PENDING                          => 'در انتظار پرداخت',
            self::INTERNAL_ERROR                   => 'خطای داخلی',
            self::PAID_CONFIRMED                   => 'پرداخت شده - تاییدشده',
            self::PAID_UNCONFIRMED                 => 'پرداخت شده - تاییدنشده',
            self::CANCELED_BY_USER                 => 'لغوشده توسط کاربر',
            self::INVALID_CARD_NUMBER              => 'شماره کارت نامعتبر می‌باشد.',
            self::INSUFFICIENT_FUNDS               => 'موجودی حساب کافی نمی‌باشد.',
            self::WRONG_PIN                        => 'رمز واردشده اشتباه می‌باشد.',
            self::TOO_MANY_REQUESTS                => 'تعداد درخواست‌ها بیش از حد مجاز می‌باشد.',
            self::DAILY_TRANSACTION_LIMIT_EXCEEDED => 'تعداد پرداخت اینترنتی روزانه بیش از حد مجاز می‌باشد.',
            self::DAILY_AMOUNT_LIMIT_EXCEEDED      => 'مبلغ پرداخت اینترنتی روزانه بیش از حد مجاز می‌باشد.',
            self::INVALID_CARD_ISSUER              => 'صادرکننده‌ی کارت نامعتبر می‌باشد.',
            self::SWITCH_ERROR                     => 'خطای سوییچ',
            self::CARD_UNREACHABLE                 => 'کارت قابل دسترسی نمی‌باشد.',
            self::REFUNDED                         => 'تراکنش استرداد شده',
            self::REFUNDING                        => 'تراکنش در حال استرداد',
            self::REVERSED                         => 'تراکنش ریورس شده',
            self::INVALID_MERCHANT                 => 'پذیرنده نامعتبر است',
        };
    }

    public function isSuccess(): bool
    {
        return $this === self::PAID_CONFIRMED;
    }
}
