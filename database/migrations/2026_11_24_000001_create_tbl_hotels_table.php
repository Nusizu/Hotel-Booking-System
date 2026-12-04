<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_hotels', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('slug', 120)->unique();
            $table->string('city', 60);
            $table->text('address');
            $table->string('phone', 20)->nullable();
            $table->tinyInteger('star_rating')->default(3);
            $table->text('description')->nullable();
            $table->string('img_url')->nullable();
            $table->tinyInteger('archived')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_hotels');
    }
};
