<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasColumn('property_features', 'amenities') && ! Schema::hasColumn('property_features', 'equipements')) {
            Schema::table('property_features', function (Blueprint $table) {
                $table->renameColumn('amenities', 'equipements');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('property_features', 'equipements') && ! Schema::hasColumn('property_features', 'amenities')) {
            Schema::table('property_features', function (Blueprint $table) {
                $table->renameColumn('equipements', 'amenities');
            });
        }
    }
};