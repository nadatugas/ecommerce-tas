<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->increments('id_pembayaran');
            $table->unsignedInteger('id_pesanan');
            $table->string('metode', 30);
            $table->decimal('jumlah_bayar', 12, 2);
            $table->enum('status_bayar', ['belum', 'lunas']);
            $table->dateTime('tanggal_bayar');

            $table->foreign('id_pesanan')->references('id_pesanan')->on('pesanan');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};