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
        Schema::create('positions', function (Blueprint $table) {
            $table->id();
            $table->string('code', 255)->comment('職位編號');
            $table->string('name_zh', 255)->comment('職位名稱 (中文)');
            $table->string('name_en', 255)->comment('職位名稱 (英文)');
            $table->unsignedBigInteger('company_id')->index()->comment('所屬公司');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();
            $table->softDeletes();

            $table->foreign('company_id')->references('id')->on('companies');

            $table->comment('職位資料表');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('positions');
    }
};
