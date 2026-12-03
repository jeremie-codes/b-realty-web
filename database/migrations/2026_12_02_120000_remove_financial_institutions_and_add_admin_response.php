<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasColumn('financing_applications', 'financial_institution_id')) {
            Schema::table('financing_applications', function (Blueprint $table): void {
                $table->dropConstrainedForeignId('financial_institution_id');
            });
        }

        if (! Schema::hasColumn('financing_applications', 'admin_response')) {
            Schema::table('financing_applications', function (Blueprint $table): void {
                $table->text('admin_response')->nullable()->after('message');
            });
        }

        Schema::dropIfExists('financial_institutions');
    }

    public function down(): void
    {
        if (! Schema::hasTable('financial_institutions')) {
            Schema::create('financial_institutions', function (Blueprint $table): void {
                $table->id();
                $table->string('name');
                $table->text('description')->nullable();
                $table->string('phone', 30)->nullable();
                $table->string('email')->nullable();
                $table->string('website')->nullable();
                $table->string('city', 100)->nullable();
                $table->char('country_code', 2)->default('CD');
                $table->boolean('active')->default(true)->index();
                $table->timestamps();
            });
        }

        if (Schema::hasColumn('financing_applications', 'admin_response')) {
            Schema::table('financing_applications', function (Blueprint $table): void {
                $table->dropColumn('admin_response');
            });
        }

        if (! Schema::hasColumn('financing_applications', 'financial_institution_id')) {
            Schema::table('financing_applications', function (Blueprint $table): void {
                $table->foreignId('financial_institution_id')->nullable()->constrained()->nullOnDelete();
            });
        }
    }
};