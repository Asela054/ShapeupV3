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
            $table->integer('emp_id');                                    // int NOT NULL
            $table->date('work_date');                                    // date NOT NULL
            $table->unsignedInteger('shift_id')->nullable();              // int UNSIGNED NULL
            $table->string('shift_code', 50)->nullable();                 // varchar(50) NULL
            $table->dateTime('scheduled_start')->nullable();
            $table->dateTime('scheduled_end')->nullable();
            $table->dateTime('actual_in')->nullable();
            $table->dateTime('actual_out')->nullable();
            $table->double('worked_hours')->nullable();                   // double NULL
            $table->string('location', 255)->nullable();                  // varchar(255) NULL
            $table->integer('on_type')->nullable();
            $table->integer('off_type')->nullable();
            $table->integer('late_min')->nullable();
            $table->integer('early_late')->nullable();
            $table->integer('leave_type')->nullable();
            $table->decimal('no_of_days', 10, 0)->nullable();             // decimal(10,0) NULL
            $table->integer('leave_id')->nullable();
            $table->tinyInteger('status')->default(1);                    // tinyint NOT NULL DEFAULT 1
            $table->tinyInteger('approved')->default(0);                  // tinyint NOT NULL DEFAULT 0
            $table->timestamps();                                         // created_at, updated_at (nullable)
            $table->softDeletes();                                        // deleted_at (nullable)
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
