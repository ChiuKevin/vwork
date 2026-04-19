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
        Schema::create('draft_shift_submissions', function (Blueprint $table) {
            $table->id('id');
            $table->unsignedBigInteger('shop_id')->index()->comment('店鋪id');
            $table->tinyInteger('status')->comment('狀態 0:待審核 1:已核准 2:駁回');
            $table->unsignedSmallInteger('year')->comment('年份');
            $table->unsignedTinyInteger('month')->comment('月份');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();

            $table->foreign('shop_id')->references('id')->on('shops')->onDelete('cascade');

            $table->unique(['shop_id', 'year', 'month'], 'shop_year_month_unique');

            $table->comment('草稿班次提交');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('draft_shift_submissions');
    }
};
