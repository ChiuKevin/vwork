<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('employee_shift_times', function (Blueprint $table) {
            $table->id('id');
            $table->unsignedBigInteger('employee_id')->index()->comment('僱員ID');
            $table->unsignedBigInteger('shift_time_id')->index()->comment('排班規則時間id');

            $table->foreign('employee_id')->references('id')->on('employees')->onDelete('cascade');
            $table->foreign('shift_time_id')->references('id')->on('shift_times')->onDelete('cascade');

            $table->unique(['employee_id', 'shift_time_id']);

            $table->comment('僱員適用排班時間');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_shift_times');
    }
};
