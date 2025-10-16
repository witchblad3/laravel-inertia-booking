<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Service;
use App\Models\ServiceSchedule;
use App\Models\ServiceVariant;
use Carbon\CarbonImmutable;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $quad = Service::query()->firstOrCreate(['slug'=>'quad'], ['name'=>'Поездка на квадроцикле']);
        $endu = Service::query()->firstOrCreate(['slug'=>'enduro'], ['name'=>'Тур на эндуро']);

        $quad30 = ServiceVariant::firstOrCreate(['service_id'=>$quad->id,'name'=>'30 минут'], ['duration_minutes'=>30]);
        $quad60 = ServiceVariant::firstOrCreate(['service_id'=>$quad->id,'name'=>'60 минут'], ['duration_minutes'=>60]);
        $end60  = ServiceVariant::firstOrCreate(['service_id'=>$endu->id,'name'=>'60 минут'], ['duration_minutes'=>60]);
        $end120 = ServiceVariant::firstOrCreate(['service_id'=>$endu->id,'name'=>'120 минут'], ['duration_minutes'=>120]);

        foreach ([$quad, $endu] as $service) {
            for ($wd=1;$wd<=6;$wd++) {
                ServiceSchedule::firstOrCreate(
                    ['service_id'=>$service->id,'weekday'=>$wd,'start_time'=>'10:00:00','end_time'=>'20:00:00']
                );
            }
        }

        $tz = 'Europe/Moscow';
        $book = function(ServiceVariant $variant, string $date, string $time) use ($tz) {
            $start = CarbonImmutable::createFromFormat('Y-m-d H:i', "$date $time", $tz);
            $end   = $start->addMinutes($variant->duration_minutes + 30);
            Booking::firstOrCreate([
                'service_variant_id' => $variant->id,
                'starts_at' => $start,
                'ends_at'   => $end,
            ], [
                'customer_name'  => 'Seed',
                'customer_phone' => '+7 999 000-00-00',
                'status'         => 'active',
                'timezone'       => $tz,
            ]);
        };

        foreach (['2025-10-16 13:00','2025-10-16 16:00','2025-10-17 10:00','2025-10-17 11:00','2025-10-17 13:00','2025-10-17 18:00'] as $dt) {
            [$d,$t] = explode(' ', $dt);
            $book($quad30, $d, $t);
        }

        $book($quad60, '2025-10-16', '10:00');

        foreach (['10:00','11:30','18:30'] as $t) {
            $book($end60, '2025-10-16', $t);
        }

        $book($end120, '2025-10-17', '14:00');
    }
}
