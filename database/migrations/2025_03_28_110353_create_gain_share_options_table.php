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
        Schema::create('gain_share_options', function (Blueprint $table) {
            $table->id();
            $table->year('tax_year')->comment('報稅年度');
            $table->unsignedBigInteger('employee_id')->comment('僱員ID');
            $table->unsignedBigInteger('company_id')->comment('公司ID');
            $table->decimal('amount', 15, 2)->comment('款額');
            $table->date('start_date')->nullable()->comment('起始日期');
            $table->date('end_date')->nullable()->comment('結束日期');
            $table->boolean('status')->default(false)->comment('啟用狀態');
            $table->timestamps();

            $table->foreign('employee_id')->references('id')->on('employees')->onDelete('cascade');
            $table->foreign('company_id')->references('id')->on('companies')->onDelete('cascade');

            $table->index('tax_year');
            $table->index('employee_id');

            $table->unique(['employee_id', 'tax_year']);

            $table->comment('在股份認購計劃中賺取的收益');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gain_share_options');
    }
};
