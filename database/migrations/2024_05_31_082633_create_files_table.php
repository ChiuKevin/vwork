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
        Schema::create('files', function (Blueprint $table) {
            $table->id('id');
            $table->unsignedInteger('fileable_id')->nullable()->comment('關聯的記錄ID');
            $table->tinyInteger('fileable_type')->comment('關聯的記錄類型');
            $table->tinyInteger('file_type')->comment('檔案類型');
            $table->string('file_path')->comment('檔案路徑');
            $table->string('file_name')->comment('檔案名稱');
            $table->string('original_file_name')->comment('原始檔案名稱');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();

            $table->index(['fileable_id', 'fileable_type']);

            $table->comment('檔案關聯資料表');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('files');
    }
};
