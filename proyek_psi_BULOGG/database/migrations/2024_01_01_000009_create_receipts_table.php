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
        Schema::create('receipts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('distribution_id')->unique()->constrained('distributions')->onDelete('cascade');
            $table->foreignId('agent_id')->constrained('agents')->onDelete('cascade');
            $table->foreignId('confirmed_by_user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->dateTime('received_date');
            $table->decimal('received_quantity_kg', 10, 2);
            $table->enum('status', ['full_received', 'partial_received', 'damaged'])->default('full_received');
            $table->text('notes')->nullable();
            $table->string('receipt_proof_image')->nullable();
            $table->string('hmac_hash', 64)->nullable(); // HMAC-SHA256 integrity signature
            $table->timestamps();

            $table->index('distribution_id');
            $table->index('agent_id');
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
        Schema::dropIfExists('receipts');
    }
};
