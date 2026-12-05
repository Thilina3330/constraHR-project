<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sites', function (Blueprint $table) {
            $table->decimal('budget', 14, 2)->default(0)->after('site_engineer_id');
            $table->text('description')->nullable()->after('budget');
            $table->string('status')->default('active')->after('description');
        });

        Schema::table('payrolls', function (Blueprint $table) {
            $table->decimal('allowances', 10, 2)->default(0)->after('overtime_pay');
            $table->decimal('advance_deduction', 10, 2)->default(0)->after('deductions');
        });
    }

    public function down(): void
    {
        Schema::table('sites', function (Blueprint $table) {
            $table->dropColumn(['budget', 'description', 'status']);
        });

        Schema::table('payrolls', function (Blueprint $table) {
            $table->dropColumn(['allowances', 'advance_deduction']);
        });
    }
};
