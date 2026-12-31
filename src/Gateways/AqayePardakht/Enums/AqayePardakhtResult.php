<?php

namespace Alireza\Payment\Gateways\AqayePardakht\Enums;

/**
 * Aqaye Pardakht create/verify result codes.
 */
enum AqayePardakhtResult: int
{
    case PAYMENT_FAILED              = 0;
    case SUCCESS                     = 1;
    case ALREADY_VERIFIED            = 2;
    case AMOUNT_REQUIRED             = -1;
    case PIN_REQUIRED                = -2;
    case CALLBACK_REQUIRED           = -3;
    case AMOUNT_NOT_NUMERIC          = -4;
    case AMOUNT_OUT_OF_RANGE         = -5;
    case INVALID_PIN                 = -6;
    case TRANSID_REQUIRED            = -7;
    case TRANSACTION_NOT_FOUND       = -8;
    case PIN_TRANSACTION_MISMATCH    = -9;
    case AMOUNT_MISMATCH             = -10;
    case GATEWAY_INACTIVE            = -11;
    case REQUEST_NOT_ALLOWED         = -12;
    case INVALID_CARD_NUMBER         = -13;
    case GATEWAY_IN_USE              = -14;
    case CALLBACK_DOMAIN_MISMATCH    = -15;
    case INVALID_REFERRER            = -16;
    case INVALID_CALLBACK_METHOD     = -17;

    public function label(): string
    {
        return match ($this) {
            self::PAYMENT_FAILED           => 'پرداخت انجام نشد',
            self::SUCCESS                  => 'تراکنش با موفقیت تأیید شد',
            self::ALREADY_VERIFIED         => 'تراکنش قبلاً وریفای و پرداخت شده است',
            self::AMOUNT_REQUIRED          => 'amount نمی‌تواند خالی باشد',
            self::PIN_REQUIRED             => 'کد پین درگاه نمی‌تواند خالی باشد',
            self::CALLBACK_REQUIRED        => 'callback نمی‌تواند خالی باشد',
            self::AMOUNT_NOT_NUMERIC       => 'amount باید عددی باشد',
            self::AMOUNT_OUT_OF_RANGE      => 'amount باید بین ۱,۰۰۰ تا ۴۰۰,۰۰۰,۰۰۰ تومان باشد',
            self::INVALID_PIN              => 'کد پین درگاه اشتباه است',
            self::TRANSID_REQUIRED         => 'transid نمی‌تواند خالی باشد',
            self::TRANSACTION_NOT_FOUND    => 'تراکنش مورد نظر وجود ندارد',
            self::PIN_TRANSACTION_MISMATCH => 'کد پین با درگاه تراکنش مطابقت ندارد',
            self::AMOUNT_MISMATCH          => 'مبلغ ارسالی با مبلغ اصلی تراکنش مطابقت ندارد',
            self::GATEWAY_INACTIVE         => 'درگاه در انتظار تأیید یا غیرفعال است',
            self::REQUEST_NOT_ALLOWED      => 'امکان ارسال درخواست برای این پذیرنده وجود ندارد',
            self::INVALID_CARD_NUMBER      => 'شماره کارت باید ۱۶ رقم متوالی باشد',
            self::GATEWAY_IN_USE           => 'درگاه بر روی سایت دیگری در حال استفاده است',
            self::CALLBACK_DOMAIN_MISMATCH => 'آدرس کال‌بک ارسالی با دامنه تأییدشده در پنل مغایرت دارد',
            self::INVALID_REFERRER         => 'ارجاع‌دهنده نامعتبر است (Header Referer ارسال نشده است)',
            self::INVALID_CALLBACK_METHOD  => 'مقدار پارامتر callback_method فقط باید GET یا POST باشد',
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
