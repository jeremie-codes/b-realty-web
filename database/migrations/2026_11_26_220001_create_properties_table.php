<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('properties', function (Blueprint $table) {
            $table->id();
            $table->foreignId('owner_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('agent_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('title');
            $table->text('description');
            $table->string('type', 40)->index();
            $table->string('listing_type', 20)->index();
            $table->decimal('price', 14, 2);
            $table->char('currency', 3)->default('USD');
            $table->string('address')->nullable();
            $table->string('city', 100)->index();
            $table->string('neighborhood', 100)->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->string('title_status', 50)->nullable();
            $table->boolean('verified')->default(false);
            $table->boolean('published')->default(false)->index();
            $table->timestamps();
            $table->index(['published', 'listing_type', 'type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};
