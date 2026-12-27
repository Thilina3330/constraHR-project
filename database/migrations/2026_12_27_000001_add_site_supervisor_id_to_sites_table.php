<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sites', function (Blueprint $table) {
            if (!Schema::hasColumn('sites', 'site_supervisor_id')) {
                $table->unsignedBigInteger('site_supervisor_id')->nullable()->after('site_engineer_id');
                $table->foreign('site_supervisor_id')->references('id')->on('users')->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('sites', function (Blueprint $table) {
            if (Schema::hasColumn('sites', 'site_supervisor_id')) {
                $table->dropForeign(['site_supervisor_id']);
                $table->dropColumn('site_supervisor_id');
            }
        });
    }
};
