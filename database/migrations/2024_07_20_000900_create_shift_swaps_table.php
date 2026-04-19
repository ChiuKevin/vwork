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
        Schema::create('shift_swaps', function (Blueprint $table) {
            $table->id('id');
            $table->tinyInteger('status')->default(0)->comment('狀態 0:待審核 1:已核准 2:駁回 3:已結束 4:待回覆');
            $table->unsignedBigInteger('current_shift_id')->index()->comment('當前shift_id');
            $table->unsignedBigInteger('current_employee_id')->index()->comment('當前雇員id');
            $table->unsignedBigInteger('target_shift_id')->index()->comment('目標shift_id');
            $table->unsignedBigInteger('target_employee_id')->nullable()->index()->comment('目標雇員id');
            $table->timestamp('apply_time')->comment('申請時間');
            $table->text('apply_remarks')->nullable()->comment('申請備註');
            $table->timestamp('approved_at')->nullable()->comment('核准時間');
            $table->unsignedBigInteger('approved_by')->nullable()->comment('核准人');
            $table->text('approved_remarks')->nullable()->comment('核准備註');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();

            $table->comment('換班申請');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shift_swaps');
    }
};
