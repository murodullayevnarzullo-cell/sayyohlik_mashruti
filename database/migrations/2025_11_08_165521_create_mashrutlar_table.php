<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('mashrutlar', function (Blueprint $table) {
            $table->id();
            $table->string('viloyat');           // viloyat nomi
            $table->string('tuman');             // tuman nomi
            $table->string('manzil_nomi');       // manzil nomi
            $table->string('rasm')->nullable();  // rasm saqlash (ixtiyoriy)
            $table->string('manzil_linki')->nullable(); // Google Maps linki (ixtiyoriy)
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('mashrutlar');
    }
};
