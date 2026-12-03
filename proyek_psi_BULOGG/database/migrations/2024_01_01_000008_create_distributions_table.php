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
        Schema::create('distributions', function (Blueprint $table) {
            $table->id();
            $table->string('distribution_code')->unique(); // e.g. DST-0261
            $table->foreignId('application_id')->nullable()->constrained('rice_applications')->onDelete('set null');
            $table->foreignId('agent_id')->constrained('agents')->onDelete('cascade');
            $table->foreignId('rice_batch_id')->constrained('rice_batches')->onDelete('restrict');
            $table->foreignId('created_by_user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->decimal('quantity_kg', 10, 2);
            $table->date('departure_date');
            $table->date('distribution_date');
            $table->enum('status', ['processed', 'in_transit', 'delivered', 'cancelled'])->default('processed');
            $table->string('driver_name')->nullable();
            $table->string('vehicle_plate_number')->nullable();
            $table->text('notes')->nullable();
            $table->string('hmac_hash', 64)->nullable(); // HMAC-SHA256 integrity signature
            $table->timestamps();

            $table->index('distribution_code');
            $table->index('status');
            $table->index('agent_id');
            $table->index('rice_batch_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('distributions');
    }
};

