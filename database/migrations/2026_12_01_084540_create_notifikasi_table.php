<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notifikasi', function (Blueprint $table) {
            $table->increments('id_notif');
            $table->unsignedInteger('id_pengguna');
            $table->unsignedInteger('id_pesanan');
            $table->text('pesan');
            $table->tinyInteger('dibaca');
            $table->dateTime('created_at');

            $table->foreign('id_pengguna')->references('id_pengguna')->on('pengguna');
            $table->foreign('id_pesanan')->references('id_pesanan')->on('pesanan');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifikasi');
    }
};