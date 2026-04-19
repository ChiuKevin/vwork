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
        Schema::create('draft_shifts', function (Blueprint $table) {
            $table->id('id');
            $table->unsignedBigInteger('shop_id')->index()->comment('店鋪id');
            $table->unsignedBigInteger('shift_rule_id')->index()->comment('排班規則id');
            $table->unsignedBigInteger('shift_time_id')->index()->comment('排班時間id');
            $table->date('date')->comment('日期');
            $table->string('name')->comment('排班名稱');
            $table->time('start_time')->comment('排班開始時間');
            $table->time('end_time')->comment('排班結束時間');
            $table->unsignedInteger('suggested_people')->comment('建議人數');
            $table->decimal('bonus', 5, 2)->default(0)->comment('薪資加成(%)');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();

            $table->foreign('shop_id')->references('id')->on('shops')->onDelete('cascade');

            $table->index(['shop_id', 'date']);
            $table->unique(['shop_id', 'date', 'name']);

            $table->comment('草稿排班');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('draft_shifts');
    }
};
