<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_code', 20)->unique();
            $table->foreignId('user_id')->constrained('tbl_users');
            $table->foreignId('room_id')->constrained('tbl_rooms');
            $table->string('guest_name', 100);
            $table->string('guest_phone', 20);
            $table->date('check_in_date');
            $table->date('check_out_date');
            $table->unsignedInteger('total_nights');
            $table->decimal('total_price', 12, 0);
            $table->text('notes')->nullable();
            $table->enum('status', ['pending', 'confirmed', 'cancelled', 'completed'])->default('pending');
            $table->tinyInteger('archived')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_bookings');
    }
};
