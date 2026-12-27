<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('agent_representation_requests', function (Blueprint $table): void {
            $table->id();
            $table->enum('request_type', ['existing_agent', 'invitation', 'platform_match'])->index();
            $table->string('status', 30)->default('pending_agent')->index();
            $table->foreignId('client_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('agent_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('client_name');
            $table->string('client_email');
            $table->string('client_phone', 30)->nullable();
            $table->string('invited_name')->nullable();
            $table->string('invited_phone', 30)->nullable();
            $table->string('invited_email')->nullable();
            $table->string('invite_code', 64)->nullable()->unique();
            $table->timestamp('client_confirmed_at')->nullable();
            $table->timestamp('agent_confirmed_at')->nullable();
            $table->text('admin_notes')->nullable();
            $table->timestamps();
            $table->index(['client_id', 'status']);
            $table->index(['agent_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('agent_representation_requests');
    }
};
