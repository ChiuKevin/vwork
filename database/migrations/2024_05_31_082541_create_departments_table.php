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
        Schema::create('departments', function (Blueprint $table) {
            $table->id();
            $table->tinyInteger('status')->default(1)->index()->comment('部門啟用狀態 0:停用 1:啟用');
            $table->string('code', 255)->index()->comment('部門編號');
            $table->tinyInteger('is_independent')->default(0)->comment('是否為獨立部門（0:否，1:是');
            $table->string('name_zh', 255)->comment('部門名稱 (中文)');
            $table->string('name_en', 255)->comment('部門名稱 (英文)');
            $table->unsignedBigInteger('parent_id')->nullable()->comment('所屬部門');
            $table->unsignedBigInteger('manager_id')->nullable()->comment('部門主管');
            $table->unsignedBigInteger('company_id')->comment('所屬公司');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();
            $table->softDeletes();

            $table->foreign('parent_id')->references('id')->on('departments');
            $table->foreign('manager_id')->references('id')->on('employees');
            $table->foreign('company_id')->references('id')->on('companies');

            $table->comment('部門資料表');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('departments');
    }
};
