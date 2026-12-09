<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pesanan', function (Blueprint $table) {
            $table->id('id_pesanan');
            $table->unsignedBigInteger('id_pemesan');
            $table->unsignedBigInteger('id_jasa');
            $table->text('catatan')->nullable();
            $table->decimal('harga_pesanan', 12, 2);
            $table->enum('status', ['menunggu', 'diproses', 'selesai', 'ditolak'])
                  ->default('menunggu')
                  ->index('idx_pesanan_status');
            $table->timestamp('tanggal_pesan')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();

            $table->foreign('id_pemesan')
                  ->references('id_pengguna')
                  ->on('pengguna')
                  ->onDelete('restrict');

            $table->foreign('id_jasa')
                  ->references('id_jasa')
                  ->on('jasa')
                  ->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesanan');
    }
};