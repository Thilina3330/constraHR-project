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
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('employee_id');
            $table->unsignedBigInteger('site_id');
            $table->date('date'); // Attendance දිනය
            $table->time('check_in'); // පැමිණි වේලාව
            $table->time('check_out')->nullable(); // පිටව ගිය වේලාව
            $table->string('status')->default('present'); // present, late, etc.
            $table->timestamps();

            // සේවකයෙකුට දිනකට එක් attendance record එකක් පමණක් සෑදීමට (Unique constraint)
            $table->unique(['employee_id', 'date']);

            // Foreign Keys
            $table->foreign('employee_id')->references('id')->on('employees')->onDelete('cascade');
            $table->foreign('site_id')->references('Site_id')->on('sites')->onDelete('cascade');
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};
