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
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->string('name');                         
            $table->string('phone');                        
            $table->string('nic')->unique();               
            $table->string('role');                         
            $table->decimal('daily_wage', 10, 2);           
            $table->unsignedBigInteger('site_id')->nullable();
            $table->date('joined_date');                   
            $table->string('emergency_contact')->nullable(); 
            $table->text('address')->nullable();            
            $table->string('qr_code')->nullable();     
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();

            $table->foreign('site_id')->references('Site_id')->on('sites')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};