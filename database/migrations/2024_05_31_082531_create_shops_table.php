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
        Schema::create('shops', function (Blueprint $table) {
            $table->id('id');
            $table->tinyInteger('status')->default(1)->index()->comment('店鋪啟用狀態 0:停用 1:啟用');
            $table->string('code', 255)->index()->comment('店鋪編號');
            $table->tinyInteger('is_primary')->default(0)->comment('是否為總店（0:否，1:是）');
            $table->string('name_zh', 255)->comment('店鋪名稱 (中文)');
            $table->string('name_en', 255)->comment('店鋪名稱 (英文)');
            $table->string('address_zh', 255)->comment('地址 (中文)');
            $table->string('address_en', 255)->comment('地址 (英文)');
            $table->string('phone_country_code', 255)->comment('電話國碼');
            $table->string('phone', 255)->comment('店鋪電話');
            $table->string('email', 255)->comment('店鋪電郵');
            $table->time('start_business_time')->index()->comment('開始營業時間');
            $table->time('end_business_time')->index()->comment('結束營業時間');
            $table->unsignedBigInteger('company_id')->comment('所屬公司');
            $table->unsignedBigInteger('employee_id')->nullable()->comment('負責僱員');
            $table->text('remarks')->nullable()->comment('備註');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();
            $table->softDeletes();

            $table->foreign('company_id')->references('id')->on('companies');
            $table->foreign('employee_id')->references('id')->on('employees');

            $table->comment('店鋪資料表');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shops');
    }
};
