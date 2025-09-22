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
        Schema::create('dump_truck', function (Blueprint $table) {
            $table->bigIncrements('id_truck');
            $table->string('no_kendaraan');
            $table->string('merk_mobil');
            $table->string('kapasitas_tangki');
            $table->string('status');

            $table->unsignedBigInteger('id_supir'); //Foreign Key No NIK Supir
            $table->foreign('id_supir')->references('id_supir')->on('supir')->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dump_truck');
    }
};
