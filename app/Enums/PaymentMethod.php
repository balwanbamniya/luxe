<?php

declare(strict_types=1);

namespace App\Enums;

enum PaymentMethod: string
{
    case Razorpay = 'razorpay';
    case Cod = 'cod';

    public function label(): string
    {
        return match ($this) {
            self::Razorpay => 'Razorpay (Cards, UPI, NetBanking)',
            self::Cod => 'Cash on Delivery',
        };
    }
}
