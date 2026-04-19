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
        Schema::create('grades', function (Blueprint $table) {
            $table->id();
            $table->tinyInteger('status')->default(1)->index()->comment('啟用狀態 0:停用 1:啟用');
            $table->string('code', 255)->comment('職級編號');
            $table->string('name', 255)->comment('職級名稱');
            $table->tinyInteger('employment_mode')->comment('篩選受雇類型');
            $table->json('targets')->nullable()->comment('篩選對象類型');
            $table->text('remarks')->nullable()->comment('備註');
            $table->unsignedBigInteger('company_id');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();
            $table->softDeletes();

            $table->foreign('company_id')->references('id')->on('companies')->onDelete('cascade');

            $table->comment('職級資料表');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('grades');
    }
};
