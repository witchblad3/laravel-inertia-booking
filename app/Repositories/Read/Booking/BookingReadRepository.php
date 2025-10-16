<?php

namespace App\Repositories\Read\Booking;

use App\Enum\Booking\BookingStatusEnum;
use App\Models\Booking;
use App\Repositories\Read\Booking\BookingReadRepositoryInterface;
use Illuminate\Support\Collection;

class BookingReadRepository implements BookingReadRepositoryInterface
{
    private function query()
    {
        return Booking::query();
    }
    public function getActiveForVariantBetween(int $variantId, \DateTimeInterface $from, \DateTimeInterface $to): Collection {
        return $this->query()
            ->where('service_variant_id', $variantId)
            ->where('status', BookingStatusEnum::ACTIVE->value)
            ->where('starts_at', '<', $to)
            ->where('ends_at', '>', $from)
            ->get(['id','starts_at','ends_at']);
    }
}
