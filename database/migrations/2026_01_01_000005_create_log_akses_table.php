<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('log_akses', function (Blueprint $table) {
            $table->id('id_log');
            $table->unsignedBigInteger('id_pengguna')->nullable();
            $table->string('username', 100)->nullable();
            $table->string('peran_pengguna', 50)->nullable();
            $table->string('url_tujuan', 255);
            $table->string('metode_http', 10)->default('GET');
            $table->string('kode_hak_akses', 100)->nullable();
            $table->unsignedSmallInteger('kode_status_http')->default(403);
            $table->enum('status_akses', ['Ditolak', 'Diizinkan'])->default('Ditolak');
            $table->text('keterangan')->nullable();
            $table->string('alamat_ip', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamp('waktu_akses');
            $table->timestamps();

            $table->foreign('id_pengguna')->references('id_pengguna')->on('pengguna')->nullOnDelete();
            $table->index('status_akses');
            $table->index('waktu_akses');
        });
    }

    public function down()
    {
        Schema::dropIfExists('log_akses');
    }
};

