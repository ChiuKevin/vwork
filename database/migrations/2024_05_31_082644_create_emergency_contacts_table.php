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
        Schema::create('employee_emergency_contacts', function (Blueprint $table) {
            $table->id('id');
            $table->unsignedBigInteger('employee_id')->comment('僱員ID');
            $table->string('name_zh', 100)->nullable()->comment('緊急聯絡人姓名 (中文)');
            $table->string('name_en', 100)->nullable()->comment('緊急聯絡人姓名 (英文)');
            $table->tinyInteger('relationship')->nullable()->comment('緊急聯絡人關係');
            $table->string('phone_country_code', 255)->nullable()->comment('緊急聯絡人電話國碼');
            $table->string('phone', 20)->nullable()->comment('緊急聯絡人電話');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();

            $table->foreign('employee_id')->references('id')->on('employees');

            $table->comment('僱員緊急聯絡人資料表');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_emergency_contacts');
    }
};
