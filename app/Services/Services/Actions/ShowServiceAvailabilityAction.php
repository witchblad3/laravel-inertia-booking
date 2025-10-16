<?php

namespace App\Services\Services\Actions;

use App\Repositories\Read\Booking\BookingReadRepositoryInterface;
use App\Repositories\Read\Services\ServiceReadRepositoryInterface;
use App\Services\Services\Dto\ShowServiceAvailabilityDto;
use App\Services\Services\Dto\SlotDto;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;

class ShowServiceAvailabilityAction
{
    public function __construct(
        private ServiceReadRepositoryInterface $serviceReadRepository,
        private BookingReadRepositoryInterface $bookingReadRepository
    ) {}


    public function run(ShowServiceAvailabilityDto $dto): array
    {
        $service = $this->serviceReadRepository->getById(
            $dto->serviceId, ['variants','schedules']
        );

        $tz = 'Europe/Moscow';
        $weekStart = $dto->weekStart
            ? CarbonImmutable::createFromFormat('Y-m-d', $dto->weekStart, $tz)->startOfWeek(CarbonInterface::MONDAY)
            : CarbonImmutable::now($tz)->startOfWeek(CarbonInterface::MONDAY);

        $schedules = $service->schedules()->get(['weekday','start_time','end_time'])->groupBy('weekday');

        $result = [];

        foreach ($service->variants as $variant) {
            $duration = $variant->duration_minutes + 30;
            $variantSlots = [];

            for ($d = 0; $d < 7; $d++) {
                $date = $weekStart->addDays($d);
                $dow  = $date->dayOfWeekIso;

                if ($dow === 7) {
                    $variantSlots[$date->toDateString()] = [];
                    continue;
                }

                $daySlots = [];
                $daySchedules = $schedules[$dow] ?? collect();

                foreach ($daySchedules as $sch) {
                    $windowStart = CarbonImmutable::parse($date->toDateString().' '.$sch->start_time, $tz);
                    $windowEnd   = CarbonImmutable::parse($date->toDateString().' '.$sch->end_time, $tz);

                    $hardStart = $date->setTime(10,0);
                    $hardEnd   = $date->setTime(20,0);
                    if ($windowStart->lt($hardStart)) $windowStart = $hardStart;
                    if ($windowEnd->gt($hardEnd))     $windowEnd   = $hardEnd;
                    if ($windowEnd->lte($windowStart)) continue;

                    $cursor = $windowStart->clone();
                    while ($cursor->addMinutes($duration)->lte($windowEnd)) {
                        $slotStart = $cursor;
                        $slotEnd   = $cursor->addMinutes($duration);

                        $overlaps = $this->bookingReadRepository
                            ->getActiveForVariantBetween($variant->id, $slotStart, $slotEnd)
                            ->isNotEmpty();

                        $daySlots[] = SlotDto::make(
                            $slotStart->toDateString(),
                            $slotStart->format('H:i'),
                            !$overlaps,
                            $overlaps ? 'Занято' : null
                        );

                        $cursor = $cursor->addMinutes(30);
                    }
                }

                $variantSlots[$date->toDateString()] = $daySlots;
            }

            $result[$variant->id] = $variantSlots;
        }

        return [
            'service' => $service,
            'slots'   => $result,
        ];
    }
}
