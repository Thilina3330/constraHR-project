<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'role')) {
                $table->string('role')->default('Site Supervisor')->after('email');
            }
            if (!Schema::hasColumn('users', 'status')) {
                $table->string('status')->default('pending')->after('joined_date');
            } else {
                $table->string('status')->default('pending')->change();
            }
        });
    }

    public function down(): void
    {
        // Keep columns non-destructively on rollback to preserve user status data
    }
};
