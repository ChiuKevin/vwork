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
        Schema::create('attendance_records', function (Blueprint $table) {
            $table->id('id');
            $table->tinyInteger('type')->default(0)->comment('打卡類型：0 一般打卡 1 加班打卡 2 補鐘');
            $table->tinyInteger('checkin_type')->comment('打卡類型：0 藍芽 1 QRCode 2 GPS 3 手動打卡');
            $table->date('date')->comment('打卡日期');
            $table->time('clock_in_time')->nullable()->comment('上班時間');
            $table->time('clock_out_time')->nullable()->comment('下班時間');
            $table->tinyInteger('manual_checkin_reason')->nullable()->comment('手動打卡原因：0 裝置問題 1 網路訊號弱 2 忘記打卡');
            $table->text('reason_note')->nullable()->comment('原因備註');
            $table->text('remarks')->nullable()->comment('備註');
            $table->unsignedBigInteger('employee_id')->comment('僱員ID');
            $table->unsignedBigInteger('checkin_point_id')->nullable()->comment('打卡地點ID');
            $table->unsignedBigInteger('shop_id')->comment('店鋪ID');
            $table->unsignedBigInteger('company_id')->index()->comment('所屬公司');
            $table->unsignedBigInteger('latest_attendance_id')->default(0)->comment('關聯最新id');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();

            $table->foreign('employee_id')->references('id')->on('employees')->onDelete('cascade');
            $table->foreign('checkin_point_id')->references('id')->on('checkin_points')->onDelete('set null');
            $table->foreign('shop_id')->references('id')->on('shops')->onDelete('cascade');
            $table->foreign('company_id')->references('id')->on('companies')->onDelete('cascade');

            $table->comment('打卡紀錄資料表');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendance_records');
    }
};
