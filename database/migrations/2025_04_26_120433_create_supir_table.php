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
        Schema::create('supir', function (Blueprint $table) {
            $table->bigIncrements('id_supir');
            $table->string('no_nik_supir');
            $table->string('nama_supir');
            $table->string('username_supir');
            $table->string('password_supir');
            $table->string('no_tlp');
            $table->string('no_sim_supir');
            $table->string('status');

            // $table->unsignedBigInteger('id_user'); //Foreign Key Id User
            // $table->foreign('id_user')->references('id_user')->on('user')->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('supir');
    }
};
