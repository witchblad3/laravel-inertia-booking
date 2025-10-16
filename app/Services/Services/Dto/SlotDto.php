<?php

namespace App\Services\Services\Dto;

use Spatie\LaravelData\Data;

class SlotDto extends Data
{
    public string $date;
    public string $time;
    public bool $available;
    public ?string $reason;

    public static function make(string $date, string $time, bool $available, ?string $reason = null): self
    {
        return self::from(compact('date','time','available','reason'));
    }
}
