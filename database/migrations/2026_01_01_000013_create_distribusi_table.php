<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('distribusi', function (Blueprint $table) {
            $table->id('id_distribusi');
            $table->string('kode_distribusi', 60)->unique();
            $table->unsignedBigInteger('id_pengajuan')->nullable();
            $table->unsignedBigInteger('id_agen');
            $table->unsignedBigInteger('id_batch');
            $table->unsignedBigInteger('id_petugas')->nullable();
            $table->decimal('jumlah_kg', 10, 2);
            $table->date('tanggal_berangkat');
            $table->date('tanggal_distribusi');
            $table->enum('status', ['Dikirim', 'Diterima', 'Diterima sebagian', 'Ditolak'])->default('Dikirim');
            $table->string('nama_supir')->nullable();
            $table->string('plat_kendaraan', 30)->nullable();
            $table->text('catatan')->nullable();
            $table->string('hmac_hash', 64)->nullable();
            $table->enum('status_integritas', ['Valid', 'Tidak valid (diduga berubah)'])->default('Valid');
            $table->timestamps();

            $table->foreign('id_pengajuan')->references('id_pengajuan')->on('pengajuan_beras')->nullOnDelete();
            $table->foreign('id_agen')->references('id_agen')->on('agen')->onDelete('cascade');
            $table->foreign('id_batch')->references('id_batch')->on('batch_beras')->onDelete('restrict');
            $table->foreign('id_petugas')->references('id_pengguna')->on('pengguna')->nullOnDelete();
            $table->index('kode_distribusi');
            $table->index('status');
            $table->index('id_agen');
            $table->index('id_batch');
        });
    }

    public function down()
    {
        Schema::dropIfExists('distribusi');
    }
};

