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
        Schema::create('shift_times', function (Blueprint $table) {
            $table->id('id');
            $table->unsignedBigInteger('company_id')->comment('所屬公司');
            $table->string('name')->comment('班次名稱');
            $table->time('start_time')->comment('班次開始時間');
            $table->time('end_time')->comment('班次結束時間');
            $table->unsignedInteger('suggested_people')->comment('建議人數');
            $table->decimal('bonus', 5, 2)->default(0)->comment('薪資加成(%)');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();

            $table->foreign('company_id')->references('id')->on('companies')->onDelete('cascade');

            $table->comment('排班時間');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shift_times');
    }
};
