<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'email')) {
                $table->string('email')->nullable()->change();
            }
            if (Schema::hasColumn('users', 'password')) {
                $table->string('password')->nullable()->change();
            }
            if (!Schema::hasColumn('users', 'phone')) {
                $table->string('phone')->nullable()->after('name');
            }
            if (!Schema::hasColumn('users', 'site_id')) {
                $table->unsignedBigInteger('site_id')->nullable()->after('phone');
                $table->foreign('site_id')->references('Site_id')->on('sites')->onDelete('set null');
            }
            if (!Schema::hasColumn('users', 'nic')) {
                $table->string('nic')->nullable()->after('site_id');
            }
            if (!Schema::hasColumn('users', 'job_role')) {
                $table->string('job_role')->nullable()->after('nic');
            }
            if (!Schema::hasColumn('users', 'joined_date')) {
                $table->date('joined_date')->nullable()->after('job_role');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'site_id')) {
                $table->dropForeign(['site_id']);
            }
            $columns = array_filter(
                ['phone', 'site_id', 'nic', 'job_role', 'joined_date'],
                fn (string $col) => Schema::hasColumn('users', $col)
            );
            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};
