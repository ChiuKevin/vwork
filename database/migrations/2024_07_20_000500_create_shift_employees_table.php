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
        Schema::create('shift_employees', function (Blueprint $table) {
            $table->id('id');
            $table->unsignedBigInteger('shift_id')->index()->comment('所屬排班id');
            $table->unsignedBigInteger('employee_id')->index()->comment('雇員id');
            $table->unsignedBigInteger('last_shift_id')->index()->nullable()->comment('調班前排班id');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();
            $table->softDeletes();

            $table->foreign('shift_id')->references('id')->on('shifts')->onDelete('cascade');
            $table->foreign('employee_id')->references('id')->on('employees')->onDelete('cascade');
            $table->foreign('last_shift_id')->references('id')->on('shifts')->onDelete('cascade');

            $table->comment('班次雇員');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shift_employees');
    }
};
