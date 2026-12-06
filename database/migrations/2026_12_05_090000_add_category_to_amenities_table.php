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
        if (Schema::hasTable('amenities') && ! Schema::hasColumn('amenities', 'category')) {
            Schema::table('amenities', function (Blueprint $table) {
                $table->string('category')->default('items')->after('name');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('amenities') && Schema::hasColumn('amenities', 'category')) {
            Schema::table('amenities', function (Blueprint $table) {
                $table->dropColumn('category');
            });
        }
    }
};
