<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('financing_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('financial_institution_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('property_id')->nullable()->constrained()->nullOnDelete();
            $table->decimal('requested_amount', 14, 2);
            $table->char('currency', 3)->default('USD');
            $table->decimal('monthly_income', 14, 2)->nullable();
            $table->decimal('down_payment', 14, 2)->nullable();
            $table->unsignedSmallInteger('term_years')->nullable();
            $table->text('message')->nullable();
            $table->string('status', 30)->default('pending')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('financing_applications');
    }
};
