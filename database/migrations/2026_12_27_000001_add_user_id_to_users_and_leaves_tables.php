<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('users', 'user_id')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('user_id')->nullable()->unique()->after('id');
            });

            DB::table('users')->orderBy('id')->get(['id'])->each(function ($user): void {
                DB::table('users')
                    ->where('id', $user->id)
                    ->update(['user_id' => 'USR-' . str_pad((string) $user->id, 4, '0', STR_PAD_LEFT)]);
            });
        }

        if (Schema::hasTable('leaves')) {
            Schema::table('leaves', function (Blueprint $table) {
                if (Schema::hasColumn('leaves', 'employee_id')) {
                    $table->unsignedBigInteger('employee_id')->nullable()->change();
                }
                if (!Schema::hasColumn('leaves', 'user_id')) {
                    $table->unsignedBigInteger('user_id')->nullable()->after('employee_id');
                    $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('leaves') && Schema::hasColumn('leaves', 'user_id')) {
            Schema::table('leaves', function (Blueprint $table) {
                $table->dropForeign(['user_id']);
                $table->dropColumn('user_id');
            });
        }

        if (Schema::hasColumn('users', 'user_id')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropUnique(['user_id']);
                $table->dropColumn('user_id');
            });
        }
    }
};
