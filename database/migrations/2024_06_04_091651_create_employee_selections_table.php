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
        Schema::create('employee_selections', function (Blueprint $table) {
            $table->id('id');
            $table->unsignedBigInteger('employee_id')->comment('僱員ID');
            $table->tinyInteger('type')->comment('類型');
            $table->string('field_name', 255)->comment('欄位名稱');
            $table->string('field_content', 255)->comment('欄位內容');
            $table->string('remarks', 255)->nullable()->comment('備註');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();
            $table->softDeletes();

            $table->foreign('employee_id')->references('id')->on('employees');

            $table->comment('僱員多選型態資料表');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_selections');
    }
};
