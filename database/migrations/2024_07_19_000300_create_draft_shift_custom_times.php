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
        Schema::create('draft_shift_custom_times', function (Blueprint $table) {
            $table->id('id');
            $table->unsignedBigInteger('shop_id')->index()->comment('店鋪id');
            $table->unsignedBigInteger('employee_id')->index()->comment('雇員id');
            $table->date('date')->index()->comment('日期');
            $table->time('start_time')->comment('開始時間');
            $table->time('end_time')->comment('結束時間');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();

            $table->foreign('shop_id')->references('id')->on('shops')->onDelete('cascade');
            $table->foreign('employee_id')->references('id')->on('employees')->onDelete('cascade');

            $table->unique(['shop_id', 'employee_id', 'date', 'start_time', 'end_time'], 'custom_time');

            $table->comment('草稿班次自訂工時');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('draft_shift_custom_times');
    }
};
