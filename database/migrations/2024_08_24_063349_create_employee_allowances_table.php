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
        Schema::create('employee_allowances', function (Blueprint $table) {
            $table->id('id');
            $table->decimal('amount', 10, 2)->comment('津貼金額');
            $table->tinyInteger('payment_cycle')->comment('發放週期：0 沒有 1 每月 2 每年 3 終止合約時');
            $table->unsignedBigInteger('salary_type_id')->index()->comment('所屬薪資類型');
            $table->unsignedBigInteger('employee_id')->index()->comment('所屬僱員');
            $table->unsignedBigInteger('company_id')->index()->comment('所屬公司');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();

            $table->foreign('salary_type_id')->references('id')->on('salary_types')->onDelete('cascade');
            $table->foreign('employee_id')->references('id')->on('employees')->onDelete('cascade');
            $table->foreign('company_id')->references('id')->on('companies')->onDelete('cascade');

            $table->comment('僱員個別津貼資料表');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_allowances');
    }
};
