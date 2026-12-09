<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('portfolio', function (Blueprint $table) {
            $table->id('id_portfolio');
            $table->unsignedBigInteger('id_penyedia');
            $table->string('judul', 100);
            $table->string('path_file', 255);
            $table->timestamp('created_at')->useCurrent();

            $table->foreign('id_penyedia')
                  ->references('id_pengguna')
                  ->on('profil_penyedia')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('portfolio');
    }
};