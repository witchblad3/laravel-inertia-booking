<?php

namespace App\Services\Booking\Dto;

use App\Http\Requests\Booking\StoreBookingRequest;
use Spatie\LaravelData\Data;

class StoreBookingDto extends Data
{
    public int $serviceVariantId;
    public string $date;
    public string $time;
    public string $customerName;
    public string $customerPhone;

    public static function fromRequest(StoreBookingRequest $request): self
    {
        return self::from([
            'serviceVariantId' => $request->getServiceVariantId(),
            'date' => $request->getDate(),
            'time' => $request->getTime(),
            'customerName' => $request->getCustomerName(),
            'customerPhone' => $request->getCustomerPhone(),
        ]);
    }
}
