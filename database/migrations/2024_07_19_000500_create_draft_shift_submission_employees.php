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
        Schema::create('draft_shift_submission_employees', function (Blueprint $table) {
            $table->id('id');
            $table->unsignedBigInteger('draft_shift_submission_id')->comment('草稿班次提交id');
            $table->unsignedBigInteger('employee_id')->comment('僱員id');
            $table->date('apply_date')->comment('申請日期');
            $table->unsignedInteger('shift_days')->comment('排班天數');
            $table->text('remarks')->nullable()->comment('備註');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();

            $table->foreign('draft_shift_submission_id', 'fk_submission_employees_submission')->references('id')->on('draft_shift_submissions')->onDelete('cascade');
            $table->foreign('employee_id', 'fk_submission_employees_employee')->references('id')->on('employees')->onDelete('cascade');

            $table->unique(['draft_shift_submission_id', 'employee_id'], 'submission_employee_unique');

            $table->comment('草稿班次提交僱員');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('draft_shift_submission_employees');
    }
};
