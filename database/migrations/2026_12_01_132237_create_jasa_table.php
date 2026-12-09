<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jasa', function (Blueprint $table) {
            $table->id('id_jasa');
            $table->unsignedBigInteger('id_penyedia');
            $table->unsignedBigInteger('id_kategori');
            $table->string('judul', 150)->index('idx_jasa_judul');
            $table->text('deskripsi')->nullable();
            $table->decimal('harga', 12, 2);
            $table->enum('status_jasa', ['aktif', 'nonaktif'])->default('aktif');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();

            $table->foreign('id_penyedia')
                ->references('id_pengguna')
                ->on('profil_penyedia')
                ->onDelete('restrict');

            $table->foreign('id_kategori')
                ->references('id_kategori')
                ->on('kategori')
                ->onDelete('restrict');
        });
        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE jasa ADD CONSTRAINT chk_jasa_harga CHECK (harga > 0)');
        }
        // DB::statement('ALTER TABLE jasa ADD CONSTRAINT chk_jasa_harga CHECK (harga > 0)');
    }

    public function down(): void
    {
        Schema::dropIfExists('jasa');
    }
};
