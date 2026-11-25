<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('pengajuan_beras', function (Blueprint $table) {
            $table->id('id_pengajuan');
            $table->string('nomor_pengajuan', 60)->unique();
            $table->unsignedBigInteger('id_agen');
            $table->unsignedBigInteger('id_verifikator')->nullable();
            $table->decimal('jumlah_kebutuhan_kg', 10, 2);
            $table->decimal('stok_tersisa', 10, 2);
            $table->date('tanggal_dibutuhkan');
            $table->string('periode', 20);
            $table->enum('status', ['Diajukan', 'Diverifikasi', 'Disetujui', 'Ditolak'])->default('Diajukan');
            $table->decimal('kuota_disetujui', 10, 2)->nullable();
            $table->text('catatan_verifikasi')->nullable();
            $table->timestamp('waktu_verifikasi')->nullable();
            $table->text('alasan_penolakan')->nullable();
            $table->text('catatan_agen')->nullable();
            $table->timestamps();

            $table->foreign('id_agen')->references('id_agen')->on('agen')->onDelete('cascade');
            $table->foreign('id_verifikator')->references('id_pengguna')->on('pengguna')->nullOnDelete();
            $table->index('nomor_pengajuan');
            $table->index('status');
            $table->index(['id_agen', 'periode']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('pengajuan_beras');
    }
};

