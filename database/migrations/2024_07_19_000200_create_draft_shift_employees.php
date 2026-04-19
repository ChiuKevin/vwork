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
        Schema::create('draft_shift_employees', function (Blueprint $table) {
            $table->id('id');
            $table->unsignedBigInteger('draft_shift_id')->index()->comment('所屬草稿排班id');
            $table->unsignedBigInteger('employee_id')->index()->comment('雇員id');
            $table->unsignedBigInteger('last_draft_shift_id')->index()->nullable()->comment('調班前草稿排班id');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();

            $table->foreign('draft_shift_id')->references('id')->on('draft_shifts')->onDelete('cascade');
            $table->foreign('employee_id')->references('id')->on('employees')->onDelete('cascade');
            $table->foreign('last_draft_shift_id')->references('id')->on('draft_shifts')->onDelete('cascade');

            $table->unique(['draft_shift_id', 'employee_id']);

            $table->comment('草稿班次雇員');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('draft_shift_employees');
    }
};
