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
        Schema::create('salary_records', function (Blueprint $table) {
            $table->id();
            $table->date('payroll_date')->comment('出糧日期');
            $table->decimal('basic_salary', 10, 2)->comment('基本薪資');
            $table->decimal('bonus', 10, 2)->nullable()->comment('獎金');
            $table->decimal('total_allowance', 10, 2)->nullable()->comment('每月總津貼');
            $table->decimal('net_salary', 10, 2)->comment('實付薪資');
            $table->tinyInteger('payment_method')->comment('發薪方式');
            $table->unsignedBigInteger('employee_id');
            $table->unsignedBigInteger('company_id');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();

            $table->foreign('employee_id')->references('id')->on('employees')->onDelete('cascade');
            $table->foreign('company_id')->references('id')->on('companies')->onDelete('cascade');

            $table->comment('薪資紀錄資料表');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('salary_records');
    }
};
