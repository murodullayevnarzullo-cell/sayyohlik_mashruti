<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id(); // foydalanuvchi ID
            $table->string('name'); // foydalanuvchi ismi
            $table->string('email')->unique(); // email
            $table->string('password'); // parol
            $table->string('phone')->nullable(); // telefon (ixtiyoriy)
            $table->string('role')->default('user'); // user yoki admin
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
