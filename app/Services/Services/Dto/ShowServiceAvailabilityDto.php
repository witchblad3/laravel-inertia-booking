<?php

namespace App\Services\Services\Dto;

use App\Http\Requests\Services\ShowServiceAvailabilityRequest;
use Spatie\LaravelData\Data;

class ShowServiceAvailabilityDto extends Data
{
    public int $serviceId;
    public ?string $weekStart;

    public static function fromRequest(ShowServiceAvailabilityRequest $request): self
    {
        return self::from([
            'serviceId' => $request->getServiceId(),
            'weekStart' => $request->getWeekStart(),
        ]);
    }
}
