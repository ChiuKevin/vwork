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
        Schema::create('draft_shift_submission_employee_logs', function (Blueprint $table) {
            $table->id('id');
            $table->unsignedBigInteger('draft_shift_submission_employee_id')->comment('草稿班次提交僱員id');
            $table->unsignedTinyInteger('type')->comment('0:刪除 1:新增');
            $table->date('date')->comment('日期');
            $table->time('start_time')->comment('開始時間');
            $table->time('end_time')->comment('結束時間');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();

            $table->foreign('draft_shift_submission_employee_id', 'fk_submission_employees_updates')
                ->references('id')
                ->on('draft_shift_submission_employees')
                ->onDelete('cascade');

            $table->unique([
                'draft_shift_submission_employee_id',
                'type',
                'date',
                'start_time',
                'end_time'
            ], 'update_unique');

            $table->comment('草稿班次提交僱員更新紀錄');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('draft_shift_submission_employee_logs');
    }
};
