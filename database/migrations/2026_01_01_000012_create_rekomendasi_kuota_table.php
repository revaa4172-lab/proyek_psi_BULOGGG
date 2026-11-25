<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('rekomendasi_kuota', function (Blueprint $table) {
            $table->id('id_rekomendasi');
            $table->unsignedBigInteger('id_agen');
            $table->unsignedBigInteger('id_pengajuan')->nullable();
            $table->string('periode', 20);
            $table->decimal('skor_moora', 8, 4);
            $table->decimal('skor_geser', 8, 4)->nullable();
            $table->decimal('proporsi_alokasi', 8, 6)->nullable();
            $table->decimal('kebutuhan_diajukan_kg', 10, 2);
            $table->decimal('rekomendasi_kuota_kg', 10, 2);
            $table->decimal('stok_tersedia_saat_hitung_kg', 12, 2);
            $table->enum('status_persetujuan', ['Diajukan', 'Disetujui'])->default('Diajukan');
            $table->timestamps();

            $table->foreign('id_agen')->references('id_agen')->on('agen')->onDelete('cascade');
            $table->foreign('id_pengajuan')->references('id_pengajuan')->on('pengajuan_beras')->nullOnDelete();
            $table->index(['periode', 'id_agen']);
            $table->index('status_persetujuan');
        });
    }

    public function down()
    {
        Schema::dropIfExists('rekomendasi_kuota');
    }
};

