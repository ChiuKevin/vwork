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
        Schema::create('shift_rules', function (Blueprint $table) {
            $table->id('id');
            $table->unsignedBigInteger('company_id')->comment('所屬公司');
            $table->tinyInteger('status')->default(1)->index()->comment('狀態 0:停用 1:啟用');
            $table->tinyInteger('type')->index()->comment('排班類型 0:工作日 1:週末');
            $table->json('employment_mode')->nullable()->comment('雇用模式 0:全職 1:兼職 2:實習');
            $table->json('shift_mode')->nullable()->comment('排班模式 0:固定 1:輪班');
            $table->decimal('public_holiday_bonus', 5, 2)->default(0)->comment('國定假日加成(%)');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();

            $table->foreign('company_id')->references('id')->on('companies')->onDelete('cascade');

            $table->comment('排班規則');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shift_rules');
    }
};
