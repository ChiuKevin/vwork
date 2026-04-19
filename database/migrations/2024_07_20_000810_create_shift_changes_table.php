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
        Schema::create('shift_changes', function (Blueprint $table) {
            $table->id('id');
            $table->tinyInteger('status')->default(0)->comment('狀態 0:待審核 1:已核准 2:駁回');
            $table->tinyInteger('type')->comment('類型 1:輪更 rotating 2:自訂 custom');
            $table->unsignedBigInteger('shop_id')->index()->comment('店鋪id');
            $table->unsignedBigInteger('current_shift_id')->index()->comment('輪更關聯shifts.id 自訂關聯shift_custom_times.id');
            $table->unsignedBigInteger('current_employee_id')->index()->comment('當前雇員id');
            $table->unsignedBigInteger('target_shift_id')->index()->comment('輪更關聯shifts.id 自訂關聯shift_custom_times.id');
            $table->unsignedBigInteger('target_employee_id')->index()->comment('目標雇員id');
            $table->time('start_time')->nullable()->comment('開始時間(自訂)');
            $table->time('end_time')->nullable()->comment('結束時間(自訂)');
            $table->timestamp('apply_time')->comment('申請時間');
            $table->text('apply_remarks')->nullable()->comment('申請備註');
            $table->timestamp('approved_at')->nullable()->comment('核准時間');
            $table->unsignedBigInteger('approved_by')->nullable()->comment('核准人');
            $table->text('approved_remarks')->nullable()->comment('核准備註');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();

            $table->comment('更改排班申請');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shift_changes');
    }
};
