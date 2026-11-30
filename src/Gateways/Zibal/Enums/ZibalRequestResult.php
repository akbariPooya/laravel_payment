<?php

namespace Alireza\Payment\Gateways\Zibal\Enums;

/**
 * Zibal payment request result codes.
 */
enum ZibalRequestResult: int
{
    case SUCCESS                             = 100;
    case MERCHANT_NOT_FOUND                  = 102;
    case MERCHANT_INACTIVE                   = 103;
    case MERCHANT_INVALID                    = 104;
    case INVALID_AMOUNT                      = 105;
    case INVALID_CALLBACK_URL                = 106;
    case INVALID_PERCENT_MODE                = 107;
    case INVALID_MULTIPLEXING_BENEFICIARY    = 108;
    case INACTIVE_MULTIPLEXING_BENEFICIARY   = 109;
    case SELF_ID_MISSING_IN_MULTIPLEXING     = 110;
    case AMOUNT_MISMATCH_WITH_SHARES         = 111;
    case INSUFFICIENT_WALLET_BALANCE_FOR_FEE = 112;
    case AMOUNT_EXCEEDS_LIMIT                = 113;
    case INVALID_NATIONAL_ID                 = 114;
    case IP_NOT_REGISTERED                   = 115;
    case INVALID_FEE_MODE                    = 116;

    public function label(): string
    {
        return match ($this) {
            self::SUCCESS                             => 'با موفقیت تایید شد.',
            self::MERCHANT_NOT_FOUND                  => 'merchant یافت نشد.',
            self::MERCHANT_INACTIVE                   => 'merchant غیرفعال / عدم امضا قرارداد درگاه مربوطه',
            self::MERCHANT_INVALID                    => 'merchant نامعتبر',
            self::INVALID_AMOUNT                      => 'amount بایستی بزرگتر از 1,000 ریال باشد.',
            self::INVALID_CALLBACK_URL                => 'callbackUrl نامعتبر می‌باشد. (شروع با http و یا https)',
            self::INVALID_PERCENT_MODE                => 'percentMode نامعتبر می‌باشد. (تنها 0 و 1 قابل قبول هستند)',
            self::INVALID_MULTIPLEXING_BENEFICIARY    => 'یک یا چند ذی‌نفع در multiplexingInfos نامعتبر می‌باشند.',
            self::INACTIVE_MULTIPLEXING_BENEFICIARY   => 'یک یا چند ذی‌نفع در multiplexingInfos غیرفعال می‌باشند.',
            self::SELF_ID_MISSING_IN_MULTIPLEXING     => 'id = self در multiplexingInfos وجود ندارد.',
            self::AMOUNT_MISMATCH_WITH_SHARES         => 'amount با مجموع سهم‌ها در multiplexingInfos برابر نمی‌باشد.',
            self::INSUFFICIENT_WALLET_BALANCE_FOR_FEE => 'موجودی کیف پول کارمزد جهت کسر کارمزد کافی نیست.',
            self::AMOUNT_EXCEEDS_LIMIT                => 'amount مبلغ تراکنش از سقف میزان تراکنش بیشتر است.',
            self::INVALID_NATIONAL_ID                 => 'کدملی ارسالی نامعتبر است.',
            self::IP_NOT_REGISTERED                   => 'ip شما در پنل کاربری ثبت نشده است.',
            self::INVALID_FEE_MODE                    => 'feeMode نامعتبر می‌باشد. (تنها عدد صحیح قابل قبول است)',
        };
    }

    public function isSuccess(): bool
    {
        return $this === self::SUCCESS;
    }
}
