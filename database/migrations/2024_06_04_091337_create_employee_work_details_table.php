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
        Schema::create('employee_work_details', function (Blueprint $table) {
            $table->id('id');
            $table->unsignedBigInteger('employee_id')->comment('僱員ID');
            $table->tinyInteger('employment_status')->comment('雇用狀態');
            $table->unsignedBigInteger('grade_id')->index()->comment('所屬僱員級別');
            $table->unsignedBigInteger('position_id')->index()->comment('職位');
            $table->unsignedBigInteger('department_id')->index()->comment('所屬部門');
            $table->unsignedBigInteger('supervisor_id')->nullable()->comment('直屬上司');
            $table->string('work_phone_country_code', 255)->comment('工作電話國碼');
            $table->string('work_phone', 255)->comment('工作電話');
            $table->string('work_email', 255)->comment('工作電郵');
            $table->date('join_date')->comment('入職日期');
            $table->tinyInteger('probation_period')->comment('試用期');
            $table->date('probation_end_date')->nullable()->comment('試用期到期日');
            $table->date('unpaid_leave_start_date')->nullable()->comment('留職停薪生效日期');
            $table->date('unpaid_leave_end_date')->nullable()->comment('留職停薪結束日期');
            $table->tinyInteger('notice_period')->comment('離職通知期');
            $table->date('resignation_effective_date')->nullable()->comment('離職生效日期');
            $table->tinyInteger('resignation_reason')->nullable()->comment('離職原因');
            $table->tinyInteger('long_service_award')->nullable()->comment('長期服務金 (有、沒有)');
            $table->date('resignation_date')->nullable()->comment('離職日期');
            $table->tinyInteger('resignation_payment_method')->nullable()->comment('離職領薪方式');
            $table->tinyInteger('contract_mode')->comment('合約模式');
            $table->date('contract_sign_date')->nullable()->comment('合約簽訂日');
            $table->tinyInteger('contract_term')->nullable()->comment('合約期');
            $table->date('contract_expiry_date')->nullable()->comment('合約到期日');
            $table->tinyInteger('employment_mode')->comment('受雇模式');
            $table->tinyInteger('shift_mode')->comment('輪班模式');
            $table->tinyInteger('special_shift_salary')->nullable()->comment('特別班次薪資');
            $table->tinyInteger('is_paid')->default(1)->comment('僱主專用，是否受薪 (0: 否, 1: 是)');
            $table->decimal('mpf_contribution_ratio', 5, 2)->default(0.00)->comment('僱主專用，MPF 供款佔薪酬比率');
            $table->tinyInteger('salary_type')->comment('薪酬形式');
            $table->integer('basic_salary')->comment('基本薪資');
            $table->unsignedBigInteger('salary_rule_id')->comment('所屬薪資規則');
            $table->tinyInteger('salary_payment_method')->comment('領薪方式');
            $table->unsignedBigInteger('attendance_rule_id')->comment('打卡規則');
            $table->json('attendance_available_modes')->comment('支援的打卡方式：APP、實體卡');
            $table->tinyInteger('work_from_home')->comment('是否可以在家工作');
            $table->string('work_from_home_address', 255)->nullable()->comment('在家工作地址');
            $table->unsignedBigInteger('leave_rule_id')->comment('請假規則');
            $table->text('remarks')->nullable()->comment('備註');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();

            $table->foreign('employee_id')->references('id')->on('employees');
            $table->foreign('grade_id')->references('id')->on('grades');
            $table->foreign('position_id')->references('id')->on('positions');
            $table->foreign('department_id')->references('id')->on('departments');
            $table->foreign('supervisor_id')->references('id')->on('employees');
            $table->foreign('salary_rule_id')->references('id')->on('salary_rules');
            $table->foreign('attendance_rule_id')->references('id')->on('attendance_rules');
            $table->foreign('leave_rule_id')->references('id')->on('leave_rules');

            $table->comment('僱員工作資料表');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_work_details');
    }
};
