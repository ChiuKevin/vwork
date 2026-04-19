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
        Schema::create('bank_infos', function (Blueprint $table) {
            $table->id('id');
            $table->tinyInteger('type')->comment('類型 (0: 公司, 1: 僱主, 2:僱員)');
            $table->string('bank_code')->comment('銀行代碼');
            $table->string('account_name', 255)->comment('銀行戶口名稱');
            $table->string('account_number', 255)->comment('銀行戶口號碼');
            $table->unsignedInteger('related_id')->comment('關聯的記錄ID');
            $table->text('remarks')->nullable()->comment('備註');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();

            $table->comment('銀行資料表');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bank_infos');
    }
};
