<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pesanan', function (Blueprint $table) {
            $table->increments('id_pesanan');
            $table->unsignedInteger('id_pengguna');
            $table->string('kode_pesanan', 20)->unique();
            $table->dateTime('tanggal_pesanan');
            $table->decimal('total_harga', 12, 2);
            $table->text('alamat_pengiriman');
            $table->enum('status_pesanan', ['menunggu', 'diproses', 'dikirim', 'selesai', 'dibatalkan']);
            $table->text('catatan');

            $table->foreign('id_pengguna')->references('id_pengguna')->on('pengguna');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesanan');
    }
};