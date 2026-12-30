<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('leaves')) {
            Schema::create('leaves', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('employee_id');
                $table->enum('leave_type', ['casual', 'sick', 'annual', 'unpaid'])->default('casual');
                $table->date('start_date');
                $table->date('end_date');
                $table->unsignedInteger('total_days');
                $table->text('reason')->nullable();
                $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
                $table->unsignedBigInteger('approved_by')->nullable();
                $table->string('remarks')->nullable();
                $table->timestamps();

                $table->foreign('employee_id')->references('id')->on('employees')->onDelete('cascade');
            });
        } elseif (Schema::hasColumn('leaves', 'reason')) {
            Schema::table('leaves', function (Blueprint $table) {
                $table->text('reason')->nullable()->change();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('leaves');
    }
};
