<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone', 30)->nullable()->unique()->after('email');
            $table->string('phone2', 30)->nullable()->unique()->after('phone');
            $table->string('language', 2)->default('fr')->after('phone2');
            $table->string('status', 20)->default('active')->index()->after('language');
            $table->enum('role', ['admin', 'client', 'agent'])->default('client')->index()->after('status');
            $table->string('document_type', 40)->nullable()->after('role');
            $table->string('document_path')->nullable()->after('document_type');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['phone']);
            $table->dropIndex(['status']);
            $table->dropIndex(['role']);
            $table->dropColumn(['phone', 'language', 'status', 'role', 'document_type', 'document_path']);
        });
    }
};
