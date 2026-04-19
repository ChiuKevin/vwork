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
        Schema::create('expense_records', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('type')->comment('報銷類型');
            $table->text('name')->comment('報銷名稱');
            $table->date('payment_date')->comment('付款日期');
            $table->date('application_date')->comment('申請日期');
            $table->decimal('expense_amount', 10, 2)->comment('報銷金額');
            $table->decimal('actual_amount_paid', 10, 2)->nullable()->comment('實付金額');
            $table->text('reason')->nullable()->comment('報銷項目及原因');
            $table->unsignedBigInteger('employee_id')->comment('僱員ID');
            $table->unsignedBigInteger('company_id')->comment('公司ID');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();

            $table->foreign('type')->references('id')->on('expense_types')->onDelete('cascade');
            $table->foreign('employee_id')->references('id')->on('employees')->onDelete('cascade');
            $table->foreign('company_id')->references('id')->on('companies')->onDelete('cascade');

            $table->comment('僱員報銷記錄表');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('expense_records');
    }
};
