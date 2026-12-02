<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('riwayat_status', function (Blueprint $table) {
            $table->increments('id_riwayat');
            $table->unsignedInteger('id_pesanan');
            $table->unsignedInteger('id_admin');
            $table->string('status_lama', 20);
            $table->string('status_baru', 20);
            $table->dateTime('waktu_ubah');

            $table->foreign('id_pesanan')->references('id_pesanan')->on('pesanan');
            $table->foreign('id_admin')->references('id_pengguna')->on('pengguna');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_status');
    }
};