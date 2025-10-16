<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    protected $fillable = [
        'service_variant_id',
        'customer_name',
        'customer_phone',
        'starts_at',
        'ends_at',
        'status',
        'timezone'
    ];

    protected $casts = [
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
    ];


    public function variant(): BelongsTo {
        return $this->belongsTo(ServiceVariant::class,'service_variant_id');
    }
}
