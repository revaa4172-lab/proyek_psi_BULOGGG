<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('batch_beras', function (Blueprint $table) {
            $table->id('id_batch');
            $table->string('kode_batch', 50)->unique();
            $table->string('nama_produk');
            $table->string('jenis_beras', 100)->default('Beras Medium SPHP');
            $table->string('sumber_pemasok')->nullable();
            $table->decimal('kadar_air_persen', 5, 2)->default(13.50);
            $table->string('mutu_kualitas', 100)->default('Standar SNI BULOG');
            $table->decimal('stok_awal', 12, 2);
            $table->decimal('stok_tersisa', 12, 2);
            $table->date('tanggal_masuk');
            $table->enum('status', ['Aktif', 'Nonaktif'])->default('Aktif');
            $table->text('keterangan')->nullable();
            $table->timestamps();

            $table->index('kode_batch');
            $table->index('status');
        });
    }

    public function down()
    {
        Schema::dropIfExists('batch_beras');
    }
};

