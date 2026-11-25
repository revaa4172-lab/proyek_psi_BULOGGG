<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('penerimaan', function (Blueprint $table) {
            $table->id('id_penerimaan');
            $table->unsignedBigInteger('id_distribusi')->unique();
            $table->unsignedBigInteger('id_agen');
            $table->unsignedBigInteger('id_pengonfirmasi')->nullable();
            $table->dateTime('tanggal_terima');
            $table->decimal('jumlah_diterima', 10, 2);
            $table->enum('status', ['Diterima', 'Diterima sebagian'])->default('Diterima');
            $table->text('catatan')->nullable();
            $table->string('hmac_hash', 64)->nullable();
            $table->enum('status_integritas', ['Valid', 'Tidak valid (diduga berubah)'])->default('Valid');
            $table->timestamps();

            $table->foreign('id_distribusi')->references('id_distribusi')->on('distribusi')->onDelete('cascade');
            $table->foreign('id_agen')->references('id_agen')->on('agen')->onDelete('cascade');
            $table->foreign('id_pengonfirmasi')->references('id_pengguna')->on('pengguna')->nullOnDelete();
            $table->index('id_agen');
            $table->index('status');
        });
    }

    public function down()
    {
        Schema::dropIfExists('penerimaan');
    }
};

