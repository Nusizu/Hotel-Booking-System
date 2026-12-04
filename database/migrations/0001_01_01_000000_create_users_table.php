<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// MENGGANTIKAN migration bawaan Laravel (tabel users -> tbl_users)
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_users', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('email', 100)->unique();
            $table->string('phone', 20);
            $table->string('password');
            $table->enum('role', ['admin', 'customer'])->default('customer');
            $table->string('img_url')->nullable();
            $table->rememberToken();
            $table->tinyInteger('archived')->default(0);
            $table->timestamps();
        });

        // Dipakai jika SESSION_DRIVER=database (default Laravel 11)
        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('tbl_users');
    }
};
