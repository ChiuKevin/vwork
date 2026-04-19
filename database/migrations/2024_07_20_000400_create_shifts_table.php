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
        Schema::create('shifts', function (Blueprint $table) {
            $table->id('id');
            $table->unsignedBigInteger('shop_id')->index()->comment('店鋪id');
            $table->date('date')->index()->comment('日期');
            $table->string('name')->comment('排班名稱');
            $table->time('start_time')->comment('排班開始時間');
            $table->time('end_time')->comment('排班結束時間');
            $table->unsignedInteger('suggested_people')->comment('建議人數');
            $table->decimal('bonus', 5, 2)->default(0)->comment('薪資加成(%)');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();

            $table->index(['start_time', 'end_time']);
            $table->unique(['shop_id', 'date', 'start_time', 'end_time']);

            $table->comment('排班');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shifts');
    }
};
