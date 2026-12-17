<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            $table->string('property_condition', 100)->nullable();
            $table->unsignedSmallInteger('floors')->nullable();
            $table->string('heating', 100)->nullable();
            $table->string('air_conditioning', 100)->nullable();
            $table->string('flooring', 100)->nullable();
            $table->text('interior_details')->nullable();
            $table->string('roof_type', 100)->nullable();
            $table->text('exterior_details')->nullable();
            $table->string('water_source', 100)->nullable();
            $table->decimal('hoa_fee', 14, 2)->nullable();
            $table->json('appliances')->nullable();
            $table->text('ownership_clarity')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            $table->dropColumn([
                'property_condition',
                'floors',
                'heating',
                'air_conditioning',
                'flooring',
                'interior_details',
                'roof_type',
                'exterior_details',
                'water_source',
                'hoa_fee',
                'appliances',
                'ownership_clarity',
            ]);
        });
    }
};
