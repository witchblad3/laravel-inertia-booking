<?php

use App\Enum\Booking\BookingStatusEnum;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_variant_id')->constrained()->cascadeOnDelete();
            $table->string('customer_name');
            $table->string('customer_phone');
            $table->dateTimeTz('starts_at');
            $table->dateTimeTz('ends_at');
            $table->enum('status', BookingStatusEnum::values());
            $table->string('timezone')->default('Europe/Moscow');
            $table->timestamps();

            $table->index(['service_variant_id','starts_at']);
            $table->index(['service_variant_id','ends_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
