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
        Schema::create('site_progress', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('site_id');
            $table->string('title');
            $table->text('description')->nullable();
            $table->date('progress_date');
            $table->unsignedTinyInteger('completion_percentage')->default(0);
            $table->unsignedInteger('workers_count')->default(0);
            $table->string('weather')->nullable();
            $table->enum('status', ['not_started', 'in_progress', 'completed', 'delayed'])->default('in_progress');
            $table->string('photo_path')->nullable();
            $table->timestamps();

            $table->foreign('site_id')->references('Site_id')->on('sites')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('site_progress');
    }
};
