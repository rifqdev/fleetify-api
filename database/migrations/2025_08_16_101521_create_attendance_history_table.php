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
        Schema::create('attendance_history', function (Blueprint $table) {
            $table->id();
            $table->string('employee_id', 50);
            $table->string('attendance_id', 100);
            $table->timestamp('date_attendance');
            $table->tinyInteger('attendance_type');
            $table->text('description')->nullable();
            $table->timestamps();

            $table->index(['employee_id', 'date_attendance']);
            $table->foreign('employee_id')->references('employee_id')->on('employee')
              ->cascadeOnUpdate()->restrictOnDelete();
            $table->foreign('attendance_id')->references('attendance_id')->on('attendance')
              ->cascadeOnUpdate()->restrictOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendance_history');
    }
};
