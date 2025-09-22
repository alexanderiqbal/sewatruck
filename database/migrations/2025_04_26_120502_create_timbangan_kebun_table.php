<?php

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
        Schema::create('timbangan_kebun', function (Blueprint $table) {
            $table->bigIncrements('id_timbangan_kebun');
            $table->string('no_tiket_kebun')->unique();
            $table->date('tanggal');
            $table->bigInteger('tarra');
            $table->bigInteger('bruto');
            $table->bigInteger('netto');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('timbangan_kebun');
    }
};
