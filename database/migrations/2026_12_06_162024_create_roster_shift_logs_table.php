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
        Schema::create('roster_shift_logs', function (Blueprint $table) {
            $table->id();
            $table->integer('emp_id');                    
            $table->date('work_date')->nullable();        
            $table->integer('old_shift_id')->nullable();  
            $table->integer('new_shift_id')->nullable(); 
            $table->integer('changed_by')->nullable();  
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('roster_shift_logs');
    }
};
