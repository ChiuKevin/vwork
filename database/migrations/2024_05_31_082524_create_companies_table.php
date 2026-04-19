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
        Schema::create('companies', function (Blueprint $table) {
            $table->id('id');
            $table->tinyInteger('status')->default(0)->index()->comment('公司啟用狀態 0:停用 1:啟用');
            $table->string('name_zh')->index()->comment('公司名稱 (中文)');
            $table->string('name_en')->index()->comment('公司名稱 (英文)');
            $table->text('address_zh')->comment('地址 (中文)');
            $table->text('address_en')->comment('地址 (英文)');
            $table->string('phone_country_code', 255)->comment('公司電話國碼');
            $table->string('phone', 20)->comment('公司電話');
            $table->string('fax_country_code', 255)->nullable()->comment('傳真國碼');
            $table->string('fax', 20)->nullable()->comment('傳真');
            $table->string('email')->comment('公司電郵');
            $table->date('established_date')->comment('成立日期');
            $table->string('registered_location')->comment('註冊地點');
            $table->string('tax_number')->nullable()->comment('僱主稅務檔案編號');
            $table->string('br_number')->index()->comment('商業登記證號碼');
            $table->string('ci_number')->index()->comment('公司註冊號碼');
            $table->text('remarks')->nullable()->comment('備註');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();
            $table->softDeletes();

            $table->comment('公司資料表');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('companies');
    }
};
