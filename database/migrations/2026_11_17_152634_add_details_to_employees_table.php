<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            if (!Schema::hasColumn('employees', 'employee_id')) {
                $table->string('employee_id')->nullable()->unique()->after('id');
            }
            if (!Schema::hasColumn('employees', 'qr_id')) {
                $table->string('qr_id')->nullable()->unique()->after('employee_id');
            }
            if (!Schema::hasColumn('employees', 'designation')) {
                $table->string('designation')->nullable()->after('role');
            }
        });
    }

    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropColumn(['employee_id', 'qr_id', 'designation']);
        });
    }
};