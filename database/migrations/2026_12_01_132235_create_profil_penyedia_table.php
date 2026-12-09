<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profil_penyedia', function (Blueprint $table) {
            $table->unsignedBigInteger('id_pengguna')->primary();
            $table->text('bio')->nullable();
            $table->boolean('status_verifikasi')->default(false);

            $table->foreign('id_pengguna')
                  ->references('id_pengguna')
                  ->on('pengguna')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profil_penyedia');
    }
};