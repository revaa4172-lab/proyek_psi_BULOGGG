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
        Schema::create('agents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('agent_code')->unique(); // e.g. AG-001
            $table->string('store_name');
            $table->string('owner_name');
            $table->text('address');
            $table->string('phone_number');
            $table->decimal('distance_to_warehouse_km', 8, 2)->default(0.00);
            $table->unsignedInteger('customer_coverage_count')->default(100);
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();

            $table->index('agent_code');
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
        Schema::dropIfExists('agents');
    }
};

