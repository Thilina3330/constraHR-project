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
        Schema::table('employees', function (Blueprint $table) {
            if (!Schema::hasColumn('employees', 'employee_id')) {
                $table->string('employee_id')->nullable()->unique()->after('id'); // e.g. EMP-0245
            }
            if (!Schema::hasColumn('employees', 'qr_id')) {
                $table->string('qr_id')->nullable()->unique()->after('employee_id'); // e.g. QR-000245
            }
            if (!Schema::hasColumn('employees', 'designation')) {
                $table->string('designation')->nullable()->after('role'); // Mason, Laborer, Carpenter, etc.
            }
            if (Schema::hasColumn('employees', 'phone')) {
                $table->string('phone')->nullable()->change();
            }
            if (Schema::hasColumn('employees', 'nic')) {
                $table->string('nic')->nullable()->change();
            }
            if (Schema::hasColumn('employees', 'role')) {
                $table->string('role')->nullable()->change();
            }
            if (Schema::hasColumn('employees', 'daily_wage')) {
                $table->decimal('daily_wage', 10, 2)->nullable()->change();
            }
            if (Schema::hasColumn('employees', 'joined_date')) {
                $table->date('joined_date')->nullable()->change();
            }
        });
    }

    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $columns = array_filter(
                ['employee_id', 'qr_id', 'designation'],
                fn (string $col) => Schema::hasColumn('employees', $col)
            );
            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }


};
