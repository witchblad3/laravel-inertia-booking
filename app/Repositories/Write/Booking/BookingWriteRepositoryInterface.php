<?php

namespace App\Repositories\Write\Booking;

use App\Models\Booking;

interface BookingWriteRepositoryInterface
{
    public function create(array $data): Booking;
}
