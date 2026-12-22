<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            $table->foreignId('developer_id')->nullable()->constrained('partners')->nullOnDelete();
            $table->string('agent_name', 100)->nullable();
            $table->string('agent_phone', 30)->nullable();
            $table->text('tour_3d_url')->nullable();
            $table->text('floor_plan_url')->nullable();
            $table->boolean('is_premium')->default(false)->index();
            $table->timestamp('premium_until')->nullable();
        });

        Schema::create('property_points_of_interest', function (Blueprint $table) {
            $table->id();
            $table->foreignId('property_id')->constrained()->cascadeOnDelete();
            $table->string('name', 150);
            $table->string('category', 50)->default('other');
            $table->decimal('distance_km', 8, 2)->nullable();
            $table->timestamps();
            $table->index(['property_id', 'category']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('property_points_of_interest');

        Schema::table('properties', function (Blueprint $table) {
            $table->dropForeign(['developer_id']);
            $table->dropColumn([
                'developer_id',
                'agent_name',
                'agent_phone',
                'tour_3d_url',
                'floor_plan_url',
                'is_premium',
                'premium_until',
            ]);
        });
    }
};
