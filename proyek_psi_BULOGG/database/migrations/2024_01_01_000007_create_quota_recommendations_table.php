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
        Schema::create('quota_recommendations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agent_id')->constrained('agents')->onDelete('cascade');
            $table->foreignId('application_id')->nullable()->constrained('rice_applications')->onDelete('set null');
            $table->string('period', 20); // e.g. '2026-11'
            $table->decimal('moora_score', 8, 4);
            $table->decimal('requested_quantity_kg', 10, 2);
            $table->decimal('recommended_quota_kg', 10, 2);
            $table->decimal('available_stock_at_calc_kg', 12, 2);
            $table->boolean('is_approved')->default(false);
            $table->timestamps();

            $table->index(['period', 'agent_id']);
            $table->index('is_approved');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('quota_recommendations');
    }
};

