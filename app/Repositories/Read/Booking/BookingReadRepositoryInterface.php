<?php

namespace App\Repositories\Read\Booking;

use Illuminate\Support\Collection;

interface BookingReadRepositoryInterface
{
    public function getActiveForVariantBetween(int $variantId, \DateTimeInterface $from, \DateTimeInterface $to): Collection;
}
