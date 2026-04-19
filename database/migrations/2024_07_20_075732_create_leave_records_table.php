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
        Schema::create('leave_records', function (Blueprint $table) {
            $table->id('id');
            $table->unsignedBigInteger('company_id')->index()->comment('所屬公司');
            $table->unsignedBigInteger('employee_id')->index()->comment('所屬僱員');
            $table->unsignedBigInteger('holiday_rule_id')->index()->comment('所屬假期');
            $table->unsignedBigInteger('approver_id')->nullable()->index()->comment('批准人user_id');
            $table->tinyInteger('status')->default(0)->comment('狀態 0:未批准 1:已批准 2:已取消');
            $table->tinyInteger('type')->comment('假別 1:年假 2:病假 3:事假 4:產假 5:待產假');
            $table->dateTime('applied_at')->useCurrent()->comment('申請日期');
            $table->dateTime('start_at')->comment('請假日期時間開始');
            $table->dateTime('end_at')->comment('請假日期時間結束');
            $table->dateTime('approved_at')->nullable()->comment('核准時間');
            $table->text('remarks')->nullable()->comment('備註');
            $table->text('comments')->nullable()->comment('評論');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();

            $table->foreign('holiday_rule_id')->references('id')->on('holiday_rules')->onDelete('cascade');
            $table->foreign('employee_id')->references('id')->on('employees')->onDelete('cascade');
            $table->foreign('company_id')->references('id')->on('companies')->onDelete('cascade');

            $table->comment('請假紀錄資料表');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leave_records');
    }
};
