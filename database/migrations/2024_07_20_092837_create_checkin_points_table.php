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
        Schema::create('checkin_points', function (Blueprint $table) {
            $table->id('id');
            $table->string('code')->comment('打卡點編號');
            $table->tinyInteger('status')->comment('狀態：啟用、停用');
            $table->string('name')->comment('打卡點名稱');
            $table->json('type')->comment('打卡類型：藍芽、QRCode、GPS');
            $table->string('default_checkin_method')->comment('預設打卡方式：bluetooth, qrcode, gps');
            $table->json('checkin_periods')->comment('打卡開放時段');
            $table->text('remarks')->nullable()->comment('備註');
            $table->unsignedBigInteger('shop_id')->comment('店鋪ID');
            $table->unsignedBigInteger('company_id')->index()->comment('所屬公司');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();

            $table->foreign('shop_id')->references('id')->on('shops')->onDelete('cascade');
            $table->foreign('company_id')->references('id')->on('companies')->onDelete('cascade');

            $table->comment('打卡點資料表');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('checkin_points');
    }
};
