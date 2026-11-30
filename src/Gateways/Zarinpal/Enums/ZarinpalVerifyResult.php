<?php

namespace Alireza\Payment\Gateways\Zarinpal\Enums;

/**
 * Zarinpal request/verify result codes.
 */
enum ZarinpalVerifyResult: int
{
    case VALIDATION_ERROR                        = -9;
    case INVALID_MERCHANT_OR_IP                  = -10;
    case TERMINAL_INACTIVE                       = -11;
    case TOO_MANY_ATTEMPTS                       = -12;
    case TERMINAL_LIMIT_REACHED                  = -13;
    case INVALID_CALLBACK_DOMAIN                 = -14;
    case TERMINAL_SUSPENDED                      = -15;
    case INVALID_USER_LEVEL_SILVER               = -16;
    case INVALID_USER_LEVEL_BLUE                 = -17;
    case INVALID_REFERRER_DOMAIN                 = -18;
    case TRANSACTIONS_BANNED                     = -19;
    case FLOATING_WAGES_NOT_ALLOWED              = -30;
    case WAGES_DEFAULT_ACCOUNT_REQUIRED          = -31;
    case FLOATING_WAGES_EXCEEDED_MAX_AMOUNT      = -32;
    case INVALID_WAGES_FLOATING                  = -33;
    case FIXED_WAGES_EXCEEDED_MAX_AMOUNT         = -34;
    case WAGES_PARTS_LIMIT_REACHED               = -35;
    case MINIMUM_WAGES_AMOUNT_INVALID            = -36;
    case WAGES_IBAN_INACTIVE                     = -37;
    case WAGES_IBAN_NOT_SET_IN_SHAPARAK          = -38;
    case WAGES_ERROR                             = -39;
    case INVALID_EXPIRE_IN                       = -40;
    case MAXIMUM_AMOUNT_EXCEEDED                 = -41;
    case VERIFY_AMOUNT_MISMATCH                  = -50;
    case PAYMENT_FAILED                          = -51;
    case UNEXPECTED_ERROR                        = -52;
    case SESSION_MERCHANT_MISMATCH               = -53;
    case INVALID_AUTHORITY                       = -54;
    case TRANSACTION_NOT_FOUND                   = -55;
    case CANNOT_REVERSE_WITH_BANK                = -60;
    case SESSION_NOT_SUCCESS_OR_ALREADY_REVERSED = -61;
    case TERMINAL_IP_LIMIT_MUST_BE_ACTIVE        = -62;
    case REVERSE_TIME_EXPIRED                    = -63;
    case SUCCESS                                 = 100;
    case ALREADY_VERIFIED                        = 101;

    public function label(): string
    {
        return match ($this) {
            self::VALIDATION_ERROR                        => 'خطای اعتبارسنجی',
            self::INVALID_MERCHANT_OR_IP                  => 'مرچنت یا IP نامعتبر',
            self::TERMINAL_INACTIVE                       => 'ترمینال غیرفعال',
            self::TOO_MANY_ATTEMPTS                       => 'تلاش بیش از حد مجاز',
            self::TERMINAL_LIMIT_REACHED                  => 'محدودیت تراکنش ترمینال',
            self::INVALID_CALLBACK_DOMAIN                 => 'مغایرت دامنه بازگشت',
            self::TERMINAL_SUSPENDED                      => 'ترمینال تعلیق شده',
            self::INVALID_USER_LEVEL_SILVER               => 'سطح کاربری پایین‌تر از نقره‌ای',
            self::INVALID_USER_LEVEL_BLUE                 => 'محدودیت سطح آبی',
            self::INVALID_REFERRER_DOMAIN                 => 'دامنه معرف نامعتبر',
            self::TRANSACTIONS_BANNED                     => 'مسدودی تراکنش ترمینال',
            self::FLOATING_WAGES_NOT_ALLOWED              => 'عدم دسترسی به تسهیم شناور',
            self::WAGES_DEFAULT_ACCOUNT_REQUIRED          => 'عدم تعریف حساب تسویه',
            self::FLOATING_WAGES_EXCEEDED_MAX_AMOUNT      => 'مبلغ تسهیم شناور بیش از حد مجاز',
            self::INVALID_WAGES_FLOATING                  => 'درصد تسهیم نامعتبر',
            self::FIXED_WAGES_EXCEEDED_MAX_AMOUNT         => 'مبلغ تسهیم ثابت بیش از حد مجاز',
            self::WAGES_PARTS_LIMIT_REACHED               => 'تعداد دریافت‌کنندگان تسهیم بیش از حد مجاز',
            self::MINIMUM_WAGES_AMOUNT_INVALID            => 'مبلغ تسهیم کمتر از حداقل مجاز',
            self::WAGES_IBAN_INACTIVE                     => 'شبای تسهیم غیرفعال',
            self::WAGES_IBAN_NOT_SET_IN_SHAPARAK          => 'عدم تعریف شبا در شاپرک',
            self::WAGES_ERROR                             => 'خطای تسهیم',
            self::INVALID_EXPIRE_IN                       => 'زمان انقضای نامعتبر',
            self::MAXIMUM_AMOUNT_EXCEEDED                 => 'مبلغ بیش از سقف مجاز',
            self::VERIFY_AMOUNT_MISMATCH                  => 'مغایرت مبلغ تاییدیه',
            self::PAYMENT_FAILED                          => 'پرداخت ناموفق',
            self::UNEXPECTED_ERROR                        => 'خطای غیرمنتظره',
            self::SESSION_MERCHANT_MISMATCH               => 'مغایرت مرچنت تراکنش',
            self::INVALID_AUTHORITY                       => 'شناسه Authority نامعتبر',
            self::TRANSACTION_NOT_FOUND                   => 'تراکنش یافت نشد',
            self::CANNOT_REVERSE_WITH_BANK                => 'عدم امکان برگشت تراکنش',
            self::SESSION_NOT_SUCCESS_OR_ALREADY_REVERSED => 'تراکنش ناموفق یا برگشت‌خورده',
            self::TERMINAL_IP_LIMIT_MUST_BE_ACTIVE        => 'عدم تنظیم IP ترمینال',
            self::REVERSE_TIME_EXPIRED                    => 'انقضای مهلت برگشت تراکنش',
            self::SUCCESS                                 => 'موفق',
            self::ALREADY_VERIFIED                        => 'قبلاً تایید شده',
        };
    }

    public function isSuccess(): bool
    {
        return $this === self::SUCCESS;
    }

    public function isAlreadyVerified(): bool
    {
        return $this === self::ALREADY_VERIFIED;
    }
}
