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
        Schema::create('roster_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('shift_id');              // bigint UNSIGNED NOT NULL
            $table->unsignedBigInteger('emp_id');                // bigint UNSIGNED NOT NULL
            $table->date('work_date');                           // date NOT NULL
            $table->string('scheduling_status', 50)->nullable(); // varchar(50) NULL
            $table->text('remark')->nullable();                  // text NULL
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('roster_details');
    }
};
