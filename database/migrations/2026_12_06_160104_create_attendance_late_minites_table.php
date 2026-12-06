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
        Schema::create('attendance_late_minites', function (Blueprint $table) {
            $table->id();                    
            $table->integer('attendance_id')->nullable();
            $table->integer('emp_id');
            $table->date('date')->nullable();
            $table->time('check_in_time')->nullable();
            $table->time('check_out_time')->nullable();
            $table->time('working_hours')->nullable();
            $table->integer('minites_count')->nullable();
            $table->string('type', 10)->default('late');
            $table->integer('status')->default(1);
            $table->integer('is_approved')->default(0);
            $table->integer('created_by')->nullable();
            $table->integer('updated_by')->nullable();
            $table->integer('approved_by')->nullable();
            $table->timestamps();  
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendance_late_minites');
    }
};
