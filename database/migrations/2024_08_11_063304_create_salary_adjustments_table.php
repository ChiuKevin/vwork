<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('salary_adjustments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('employee_id')->comment('員工ID');
            $table->unsignedBigInteger('salary_type_id')->comment('薪資類型ID');
            $table->tinyInteger('adjustment_type')->comment('調薪類型（增加/減少）');
            $table->decimal('adjustment_value', 10)->comment('調薪值（百分比或金額）');
            $table->tinyInteger('adjustment_unit')->comment('調薪單位（% 或 $）');
            $table->date('adjustment_date')->comment('調薪生效日期');
            $table->text('remarks')->nullable()->comment('調薪原因');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();

            $table->foreign('employee_id')->references('id')->on('employees')->onDelete('cascade');
            $table->foreign('salary_type_id')->references('id')->on('salary_types')->onDelete('cascade');

            $table->comment('調薪紀錄資料表');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('salary_adjustments');
    }
};
