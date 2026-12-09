<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laporan', function (Blueprint $table) {
            $table->id('id_laporan');
            $table->unsignedBigInteger('id_pelapor');
            $table->unsignedBigInteger('id_penangan')->nullable();
            $table->text('deskripsi');
            $table->enum('status_laporan', ['baru', 'ditangani'])->default('baru');
            $table->timestamp('tanggal')->useCurrent();

            $table->foreign('id_pelapor')
                  ->references('id_pengguna')
                  ->on('pengguna')
                  ->onDelete('restrict');

            $table->foreign('id_penangan')
                  ->references('id_pengguna')
                  ->on('pengguna')
                  ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laporan');
    }
};