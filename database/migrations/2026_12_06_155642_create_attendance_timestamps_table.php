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
        Schema::create('attendance_timestamps', function (Blueprint $table) {
            $table->id();           
            $table->integer('emp_id');
            $table->integer('uid');
            $table->string('state', 255);
            $table->dateTime('timestamp');
            $table->dateTime('date');
            $table->integer('approved');
            $table->string('type', 255);
            $table->string('devicesno', 255);
            $table->integer('location');
            $table->timestamps();                      // created_at, updated_at (nullable)
            $table->softDeletes();                     // deleted_at (nullable)
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendance_timestamps');
    }
};
