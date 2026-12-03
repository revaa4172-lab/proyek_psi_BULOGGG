<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('rice_batches', function (Blueprint $table) {
            $table->id();
            $table->string('batch_code')->unique(); // e.g. BTH-2026-041
            $table->string('product_name'); // e.g. Beras SPHP Medium 5kg
            $table->decimal('initial_quantity_kg', 12, 2);
            $table->decimal('remaining_quantity_kg', 12, 2);
            $table->date('received_date');
            $table->enum('status', ['available', 'depleted', 'expired'])->default('available');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index('batch_code');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('rice_batches');
    }
};

