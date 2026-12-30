<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_progress', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('site_id');
            $table->date('date');
            $table->unsignedTinyInteger('progress_percentage')->default(0);
            $table->unsignedInteger('workers_present')->default(0);
            $table->string('completed_work');
            $table->text('issues')->nullable();
            $table->timestamps();

            $table->foreign('site_id')
                ->references('Site_id')
                ->on('sites')
                ->onDelete('cascade');
        });

        if (!Schema::hasColumn('sites', 'progress')) {
            Schema::table('sites', function (Blueprint $table) {
                $table->unsignedTinyInteger('progress')->default(0)->after('location');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('site_progress');

        if (Schema::hasColumn('sites', 'progress')) {
            Schema::table('sites', function (Blueprint $table) {
                $table->dropColumn('progress');
            });
        }
    }
};