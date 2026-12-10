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
        if (!Schema::hasColumn('sites', 'budget')) {
            Schema::table('sites', function (Blueprint $table) {
                $table->decimal('budget', 15, 2)->default(0)->after('location');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('sites', 'budget')) {
            Schema::table('sites', function (Blueprint $table) {
                $table->dropColumn('budget');
            });
        }
    }
};
