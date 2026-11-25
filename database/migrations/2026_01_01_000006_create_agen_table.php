<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('agen', function (Blueprint $table) {
            $table->id('id_agen');
            $table->unsignedBigInteger('id_pengguna')->nullable();
            $table->string('kode_agen', 50)->unique();
            $table->string('nama_toko');
            $table->string('nama_pemilik');
            $table->text('alamat');
            $table->string('kecamatan', 100)->nullable();
            $table->string('nomor_telepon', 30);
            $table->decimal('jarak_ke_gudang_km', 8, 2)->default(0.00);
            $table->unsignedInteger('jumlah_pelanggan')->default(100);
            $table->enum('status', ['Aktif', 'Nonaktif'])->default('Aktif');
            $table->timestamps();

            $table->foreign('id_pengguna')->references('id_pengguna')->on('pengguna')->nullOnDelete();
            $table->index('kode_agen');
            $table->index('status');
        });
    }

    public function down()
    {
        Schema::dropIfExists('agen');
    }
};

