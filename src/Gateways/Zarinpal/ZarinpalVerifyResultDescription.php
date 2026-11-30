<?php

namespace Alireza\Payment\Gateways\Zarinpal;

use Alireza\Payment\Gateways\Zarinpal\Enums\ZarinpalVerifyResult;

/**
 * Human readable descriptions for Zarinpal result codes.
 */
class ZarinpalVerifyResultDescription
{
    public static function get(ZarinpalVerifyResult|int $status): string
    {
        $statusEnum = $status instanceof ZarinpalVerifyResult
            ? $status
            : ZarinpalVerifyResult::tryFrom($status);

        return match ($statusEnum) {
            ZarinpalVerifyResult::VALIDATION_ERROR          => 'خطای اعتبار سنجی (مرچنت‌کد، آدرس بازگشت، توضیحات یا مبلغ وارد شده معتبر نیست).',
            ZarinpalVerifyResult::INVALID_MERCHANT_OR_IP    => 'آی‌پی یا مرچنت‌کد پذیرنده صحیح نیست.',
            ZarinpalVerifyResult::TERMINAL_INACTIVE         => 'مرچنت‌کد فعال نیست؛ لطفاً مشکل را به امور مشتریان زرین‌پال ارجاع دهید.',
            ZarinpalVerifyResult::TOO_MANY_ATTEMPTS         => 'تلاش بیش از دفعات مجاز در یک بازه زمانی کوتاه؛ لطفاً به امور مشتریان اطلاع دهید.',
            ZarinpalVerifyResult::TERMINAL_LIMIT_REACHED    => 'خطای مربوط به محدودیت تراکنش؛ نسبت به تکمیل مدارک خود با مراجعه به پشتیبانی اقدام فرمایید.',
            ZarinpalVerifyResult::INVALID_CALLBACK_DOMAIN   => 'آدرس Callback URL با دامنه ثبت شده درگاه مغایرت دارد.',
            ZarinpalVerifyResult::TERMINAL_SUSPENDED        => 'درگاه پرداخت به حالت تعلیق درآمده است؛ پذیرنده مشکل را به امور مشتریان ارجاع دهد.',
            ZarinpalVerifyResult::INVALID_USER_LEVEL_SILVER => 'سطح تایید پذیرنده پایین‌تر از سطح نقره‌ای است.',
            ZarinpalVerifyResult::INVALID_USER_LEVEL_BLUE   => 'محدودیت پذیرنده در سطح آبی.',
            ZarinpalVerifyResult::INVALID_REFERRER_DOMAIN   => 'امکان استفاده از کد درگاه اختصاصی خود بر روی سایت یا جای دیگری را ندارید.',
            ZarinpalVerifyResult::TRANSACTIONS_BANNED       => 'امکان ایجاد تراکنش برای این ترمینال امکان‌پذیر نیست.',
            ZarinpalVerifyResult::MAXIMUM_AMOUNT_EXCEEDED   => 'حداکثر مبلغ پرداختی ۱۰۰ میلیون تومان است.',
            ZarinpalVerifyResult::VERIFY_AMOUNT_MISMATCH    => 'مبلغ پرداخت شده با مقدار مبلغ ارسالی در متد وریفای متفاوت است.',
            ZarinpalVerifyResult::PAYMENT_FAILED            => 'پرداخت ناموفق بوده است.',
            ZarinpalVerifyResult::UNEXPECTED_ERROR          => 'خطای غیرمنتظره‌ای رخ داده است؛ لطفاً مشکل را به امور مشتریان ارجاع دهید.',
            ZarinpalVerifyResult::SESSION_MERCHANT_MISMATCH => 'پرداخت متعلق به این مرچنت‌کد نیست.',
            ZarinpalVerifyResult::INVALID_AUTHORITY         => 'شناسه پرداخت (Authority) نامعتبر است.',
            ZarinpalVerifyResult::TRANSACTION_NOT_FOUND     => 'تراکنش مورد نظر یافت نشد.',
            ZarinpalVerifyResult::SUCCESS                   => 'عملیات پرداخت با موفقیت انجام شد.',
            ZarinpalVerifyResult::ALREADY_VERIFIED          => 'این تراکنش قبلاً با موفقیت تایید و وریفای شده است.',
            default                                         => 'خطای ناشناخته رخ داده است.',
        };
    }
}
