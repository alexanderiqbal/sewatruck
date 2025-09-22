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
        Schema::create('timbangan_pabrik', function (Blueprint $table) {
            $table->bigIncrements('id_timbangan_pabrik');
            $table->string('no_tiket_pabrik');

            $table->string('no_tiket_kebun'); //Foreign Key Id Status
            $table->foreign('no_tiket_kebun')->references('no_tiket_kebun')->on('timbangan_kebun')->onDelete('cascade');

            $table->date('tanggal');
            $table->bigInteger('tarra');
            $table->bigInteger('bruto');
            $table->bigInteger('berat-netto');
            $table->bigInteger('potongan');
            $table->bigInteger('netto');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('timbangan_pabrik');
    }
};
