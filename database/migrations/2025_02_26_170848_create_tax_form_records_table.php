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
        Schema::create('tax_form_records', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('employee_id')->comment('僱員ID');
            $table->unsignedBigInteger('company_id')->comment('公司ID');
            $table->year('tax_year')->comment('報稅年度');
            $table->unsignedTinyInteger('tax_form_category')->comment('報稅表格類別');
            $table->unsignedTinyInteger('form_type')->comment('表格類型');
            $table->unsignedTinyInteger('form_format')->comment('表格格式');
            $table->timestamps();

            $table->foreign('employee_id')->references('id')->on('employees')->onDelete('cascade');
            $table->foreign('company_id')->references('id')->on('companies')->onDelete('cascade');

            $table->comment('報稅表格紀錄表');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tax_form_records');
    }
};
