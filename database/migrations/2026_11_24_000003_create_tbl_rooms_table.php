<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_rooms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hotel_id')->constrained('tbl_hotels');
            $table->foreignId('room_type_id')->constrained('tbl_room_types');
            $table->string('room_number', 20);
            $table->string('slug', 150)->unique();
            $table->decimal('price_per_night', 12, 0);
            $table->unsignedInteger('capacity')->default(2);
            $table->text('facilities')->nullable();
            $table->string('img_url')->nullable();
            $table->enum('status', ['available', 'maintenance'])->default('available');
            $table->tinyInteger('archived')->default(0);
            $table->timestamps();

            $table->unique(['hotel_id', 'room_number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_rooms');
    }
};
