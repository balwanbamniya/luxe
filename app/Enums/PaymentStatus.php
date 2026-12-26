<?php

declare(strict_types=1);

namespace App\Enums;

enum PaymentStatus: string
{
    case Pending = 'pending';
    case Paid = 'paid';
    case Failed = 'failed';
    case Refunded = 'refunded';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Pending',
            self::Paid => 'Paid',
            self::Failed => 'Failed',
            self::Refunded => 'Refunded',
        };
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::Pending => 'bg-stone-100 text-stone-700 border-stone-300',
            self::Paid => 'bg-emerald-50 text-emerald-900 border-emerald-300',
            self::Failed => 'bg-rose-50 text-rose-900 border-rose-300',
            self::Refunded => 'bg-amber-50 text-amber-900 border-amber-300',
        };
    }
}
