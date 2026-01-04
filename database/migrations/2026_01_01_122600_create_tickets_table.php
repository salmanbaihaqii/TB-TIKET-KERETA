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
    Schema::create('tickets', function (Blueprint $table) {
        $table->id();
        $table->string('nama_penumpang');
        $table->string('nomor_kereta');
        $table->string('stasiun_asal');      // TAMBAHKAN INI
        $table->string('stasiun_tujuan');    // TAMBAHKAN INI
        $table->dateTime('tanggal_berangkat'); // TAMBAHKAN INI
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
