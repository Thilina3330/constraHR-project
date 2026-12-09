<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('site_expenses') && !Schema::hasColumn('site_expenses', 'bill_photo')) {
            Schema::table('site_expenses', function (Blueprint $table) {
                $table->string('bill_photo')->nullable()->after('description');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('site_expenses') && Schema::hasColumn('site_expenses', 'bill_photo')) {
            Schema::table('site_expenses', function (Blueprint $table) {
                $table->dropColumn('bill_photo');
            });
        }
    }
};
