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
        Schema::create('attendance_rules', function (Blueprint $table) {
            $table->id('id');
            $table->string('rule_code')->comment('規則編號');
            $table->tinyInteger('status')->comment('狀態：啟用、停用');
            $table->string('rule_name')->comment('規則名稱');
            $table->tinyInteger('base_time')->comment('基準時間：0 合約時間 1 工作時間');
            $table->json('supported_modes')->comment('支援打卡模式：藍芽、QRCode、GPS');
            $table->tinyInteger('late_restriction')->comment('受遲到限制：0 否 1 是');
            $table->integer('late_grace_period')->nullable()->comment('遲到寬限期：X 分鐘');
            $table->tinyInteger('late_penalty')->comment('遲到是否扣薪、扣假：0 否 1 是');
            $table->tinyInteger('late_deduction_method')->comment('扣除方式: 0 按薪金比例分鐘計算 1 扣當天一天薪金');
            $table->tinyInteger('early_leave_restriction')->comment('受早退限制：0 否 1 是');
            $table->integer('early_leave_grace_period')->nullable()->comment('早退寬限期：X 分鐘');
            $table->tinyInteger('early_leave_penalty')->comment('早退是否扣薪、扣假：0 否 1 是 ');
            $table->tinyInteger('early_leave_deduction_method')->comment('扣除方式: 0 按薪金比例分鐘計算 1 扣當天一天薪金');
            $table->integer('overtime_minimum')->nullable()->comment('超時最低限度：X 分鐘');
            $table->tinyInteger('absent_restriction')->comment('受曠工限制：0 否 1 是');
            $table->tinyInteger('absent_penalty')->comment('曠工扣薪：0 否 1 是');
            $table->tinyInteger('absent_deduction_method')->comment('扣除方式：0 按薪金比例分鐘計算 1 扣當天一天薪金');
            $table->text('remarks')->nullable()->comment('備註');
            $table->unsignedInteger('company_id')->index()->comment('所屬公司');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();

            $table->comment('打卡規則資料表');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendance_rules');
    }
};
