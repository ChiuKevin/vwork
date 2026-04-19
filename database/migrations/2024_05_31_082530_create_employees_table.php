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
        Schema::create('employees', function (Blueprint $table) {
            $table->id('id');
            $table->unsignedBigInteger('user_id')->unique()->comment('使用者ID');
            $table->unsignedBigInteger('company_id')->nullable()->comment('公司ID');
            $table->tinyInteger('status')->default(1)->index()->comment('僱員啟用狀態 0:停用 1:啟用');
            $table->tinyInteger('type')->comment('類型 0:僱員 1:僱主');
            $table->boolean('is_primary_employer')->default(false)->comment('是否為主要僱主');
            $table->string('code')->index()->comment('僱員編號');
            $table->string('nickname')->comment('暱稱');
            $table->string('last_name_zh')->comment('姓 (中)');
            $table->string('first_name_zh')->comment('名 (中)');
            $table->string('last_name_en')->comment('姓 (英)');
            $table->string('first_name_en')->comment('名 (英)');
            $table->boolean('gender')->index()->comment('性別 0:女 1:男');
            $table->string('salutation')->nullable()->comment('稱謂');
            $table->date('birth_date')->comment('出生日期');
            $table->string('birth_place')->nullable()->comment('出生地點');
            $table->tinyInteger('identity')->comment('證件 0:香港身分證 1:護照');
            $table->string('identity_number')->comment('證件號碼');
            $table->string('passport_issue_place')->nullable()->comment('護照簽發地點');
            $table->string('address_zh')->comment('住址 (中)');
            $table->string('address_en')->comment('住址 (英)');
            $table->string('contact_address_zh')->comment('聯絡地址 (中)');
            $table->string('contact_address_en')->comment('聯絡地址 (英)');
            $table->string('phone_country_code')->comment('電話國碼');
            $table->string('phone')->comment('連絡電話');
            $table->string('personal_email')->comment('個人電郵');
            $table->boolean('marital_status')->index()->comment('婚姻狀況 0:未婚 1:已婚');
            $table->string('spouse_last_name_zh')->nullable()->comment('配偶姓 (中)');
            $table->string('spouse_first_name_zh')->nullable()->comment('配偶名 (中)');
            $table->string('spouse_last_name_en')->nullable()->comment('配偶姓 (英)');
            $table->string('spouse_first_name_en')->nullable()->comment('配偶名 (英)');
            $table->tinyInteger('spouse_identity')->default(0)->comment('配偶證件 0:香港身分證 1:護照');
            $table->string('spouse_identity_number')->nullable()->comment('配偶證件號碼');
            $table->string('spouse_passport_issue_place')->nullable()->comment('配偶護照簽發地點');
            $table->text('remarks')->nullable()->comment('備註');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();
            $table->softDeletes();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');

            $table->comment('僱員資料表');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
