<?php

namespace App\Repositories\Write\Booking;

use App\Models\Booking;
use App\Repositories\Write\Booking\BookingWriteRepositoryInterface;

class BookingWriteRepository implements BookingWriteRepositoryInterface
{
    public function create(array $data): Booking {
        return Booking::create($data);
    }
}
