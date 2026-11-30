<?php

namespace Alireza\Payment\Gateways\Paymento\Enums;

/**
 * Paymento order status codes.
 */
enum PaymentoOrderStatus: string
{
    case Initialize   = '0';
    case Pending      = '1';
    case PartialPaid  = '2';
    case WaitingToConfirm = '3';
    case Timeout      = '4';
    case UserCanceled = '5';
    case Paid         = '7';
    case Approve      = '8';
    case Reject       = '9';

    public function label(): string
    {
        return match ($this) {
            self::Initialize   => 'ایجاد شده / مقداردهی اولیه',
            self::Pending      => 'در انتظار پرداخت',
            self::PartialPaid  => 'پرداخت ناقص (بخشی از مبلغ)',
            self::WaitingToConfirm => 'در انتظار تایید',
            self::Timeout      => 'منقضی شده (پایان مهلت پرداخت)',
            self::UserCanceled => 'لغو شده توسط کاربر',
            self::Paid         => 'پرداخت شده',
            self::Approve      => 'تایید شده',
            self::Reject       => 'رد شده / ناموفق',
        };
    }

    public function isSuccessful(): bool
    {
        return in_array($this, [self::Paid, self::Approve], true);
    }

    public function isFailed(): bool
    {
        return in_array($this, [self::Timeout, self::UserCanceled, self::Reject], true);
    }

    public function isPending(): bool
    {
        return in_array($this, [self::Initialize, self::Pending, self::WaitingToConfirm], true);
    }

    /**
     * Resolve a status from either its code or its name.
     */
    public static function tryFromValue(int|string|null $value): ?self
    {
        if ($value === null) {
            return null;
        }

        $stringValue = trim((string)$value);

        $enum = self::tryFrom($stringValue);
        if ($enum !== null) {
            return $enum;
        }

        $normalizedInput = strtolower(str_replace([' ', '_', '-'], '', $stringValue));

        foreach (self::cases() as $case) {
            if (strtolower($case->name) === $normalizedInput) {
                return $case;
            }
        }

        return null;
    }
}
