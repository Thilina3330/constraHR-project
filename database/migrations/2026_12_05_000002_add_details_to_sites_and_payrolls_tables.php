
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sites', function (Blueprint $table) {
            if (!Schema::hasColumn('sites', 'budget')) {
                $table->decimal('budget', 14, 2)->default(0);
            }

            if (!Schema::hasColumn('sites', 'description')) {
                $table->text('description')->nullable();
            }

            if (!Schema::hasColumn('sites', 'status')) {
                $table->string('status')->default('active');
            }

            if (!Schema::hasColumn('sites', 'progress')) {
                $table->unsignedTinyInteger('progress')->default(0);
            }
        });

        Schema::table('payrolls', function (Blueprint $table) {
            if (!Schema::hasColumn('payrolls', 'allowances')) {
                $table->decimal('allowances', 10, 2)->default(0);
            }

            if (!Schema::hasColumn('payrolls', 'advance_deduction')) {
                $table->decimal('advance_deduction', 10, 2)->default(0);
            }
        });
    }

    public function down(): void
    {
        Schema::table('sites', function (Blueprint $table) {
            $table->dropColumn([
                'budget',
                'description',
                'status',
                'progress'
            ]);
        });

        Schema::table('payrolls', function (Blueprint $table) {
            $table->dropColumn([
                'allowances',
                'advance_deduction'
            ]);
        });
    }
};
