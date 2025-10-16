<?php

namespace App\Services\Booking\Actions;

use App\Enum\Booking\BookingStatusEnum;
use App\Models\ServiceVariant;

use App\Repositories\Read\Booking\BookingReadRepositoryInterface;
use App\Repositories\Write\Booking\BookingWriteRepositoryInterface;
use App\Services\Booking\Dto\StoreBookingDto;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class StoreBookingAction
{
    public function __construct(
        private BookingReadRepositoryInterface $bookingReadRepository,
        private BookingWriteRepositoryInterface $bookingWriteRepository
    ) {}

    public function run(StoreBookingDto $dto): int
    {
        $tz = 'Europe/Moscow';

        $variant = ServiceVariant::query()->with('service')->findOrFail($dto->serviceVariantId);

        $start = CarbonImmutable::createFromFormat('Y-m-d H:i', "{$dto->date} {$dto->time}", $tz);

        if ($start->dayOfWeekIso === 7) {
            throw new RuntimeException('Бронирование на воскресенье недоступно.');
        }

        $dayMin = $start->setTime(10,0);
        $dayMax = $start->setTime(20,0);
        if ($start->lt($dayMin) || $start->gte($dayMax)) {
            throw new RuntimeException('Можно бронировать только с 10:00 до 20:00 МСК.');
        }

        $duration = $variant->duration_minutes + 30;
        $end = $start->addMinutes($duration);
        if ($end->gt($start->setTime(20,0))) {
            throw new RuntimeException('СLOT выходит за пределы рабочего времени.');
        }

        $weekday = $start->dayOfWeekIso;
        $hasSchedule = $variant->service->schedules()
            ->where('weekday', $weekday)
            ->where('start_time', '<=', $start->format('H:i:s'))
            ->where('end_time',   '>=', $end->format('H:i:s'))
            ->exists();

        if (!$hasSchedule) {
            throw new RuntimeException('В это время услуга не работает.');
        }

        $lockKey = sprintf('booking:%d:%s', $variant->id, $start->toDateString());
        $gotLock = collect(DB::select('SELECT GET_LOCK(?, 3) as l', [$lockKey]))->first()->l ?? 0;
        if (!$gotLock) {
            throw new RuntimeException('Попробуйте ещё раз (высокая нагрузка).');
        }

        try {
            return DB::transaction(function () use ($variant, $dto, $start, $end, $tz) {
                $conflicts = $variant->bookings()
                    ->where('status',BookingStatusEnum::ACTIVE->value)
                    ->where('starts_at', '<', $end)
                    ->where('ends_at', '>', $start)
                    ->lockForUpdate()
                    ->exists();

                if ($conflicts) {
                    throw new RuntimeException('Слот уже занят.');
                }

                $booking = $this->bookingWriteRepository->create([
                    'service_variant_id' => $variant->id,
                    'customer_name' => $dto->customerName,
                    'customer_phone' => $dto->customerPhone,
                    'starts_at' => $start,
                    'ends_at' => $end,
                    'status' => BookingStatusEnum::ACTIVE->value,
                    'timezone' => $tz,
                ]);

                return $booking->id;
            }, 3);
        } finally {
            DB::select('SELECT RELEASE_LOCK(?)', [$lockKey]);
        }
    }
}
