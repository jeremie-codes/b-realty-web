<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->string('first_name')->nullable()->after('name');
            $table->string('post_name')->nullable()->after('first_name');
            $table->string('last_name')->nullable()->after('post_name');
            $table->json('client_intentions')->nullable()->after('language');
            $table->string('professional_id', 100)->nullable()->unique()->after('document_path');
            $table->string('agent_verification_status', 20)->nullable()->index()->after('professional_id');
        });

        DB::table('users')->where('role', 'agent')->whereNull('agent_verification_status')
            ->update(['agent_verification_status' => 'pending']);
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropUnique(['professional_id']);
            $table->dropIndex(['agent_verification_status']);
            $table->dropColumn([
                'first_name', 'post_name', 'last_name', 'client_intentions',
                'professional_id', 'agent_verification_status',
            ]);
        });
    }
};
