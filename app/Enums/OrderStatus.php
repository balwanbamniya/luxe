<?php

declare(strict_types=1);

namespace App\Enums;

enum OrderStatus: string
{
    case Pending = 'pending';
    case Confirmed = 'confirmed';
    case Processing = 'processing';
    case Shipped = 'shipped';
    case OutForDelivery = 'out_for_delivery';
    case Delivered = 'delivered';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Pending',
            self::Confirmed => 'Confirmed',
            self::Processing => 'Processing',
            self::Shipped => 'Shipped',
            self::OutForDelivery => 'Out for delivery',
            self::Delivered => 'Delivered',
            self::Cancelled => 'Cancelled',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::Pending => 'Your order has been received and awaits payment confirmation.',
            self::Confirmed => 'Order confirmed by the LUXE Atelier.',
            self::Processing => 'Garments are undergoing quality inspection and luxury packaging.',
            self::Shipped => 'Dispatched from our distribution studio with tracked courier.',
            self::OutForDelivery => 'Parcel is with your local courier for delivery today.',
            self::Delivered => 'Delivered and signed for.',
            self::Cancelled => 'This order was cancelled.',
        };
    }

    public function stepIndex(): int
    {
        return match ($this) {
            self::Pending => 1,
            self::Confirmed => 2,
            self::Processing => 3,
            self::Shipped => 4,
            self::OutForDelivery => 5,
            self::Delivered => 6,
            self::Cancelled => 0,
        };
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::Pending => 'bg-stone-100 text-stone-700 border-stone-300',
            self::Confirmed => 'bg-amber-50 text-amber-900 border-amber-300',
            self::Processing => 'bg-neutral-100 text-neutral-900 border-neutral-400',
            self::Shipped => 'bg-sky-50 text-sky-900 border-sky-300',
            self::OutForDelivery => 'bg-indigo-50 text-indigo-900 border-indigo-300',
            self::Delivered => 'bg-emerald-50 text-emerald-900 border-emerald-300',
            self::Cancelled => 'bg-rose-50 text-rose-900 border-rose-300',
        };
    }

    /**
     * @return list<self>
     */
    public static function timelineStages(): array
    {
        return [
            self::Pending,
            self::Confirmed,
            self::Processing,
            self::Shipped,
            self::OutForDelivery,
            self::Delivered,
        ];
    }
}
