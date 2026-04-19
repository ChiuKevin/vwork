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
        Schema::create('employee_work_locations', function (Blueprint $table) {
            $table->id('id');
            $table->tinyInteger('is_primary')->comment('是否為主要工作地點');
            $table->unsignedBigInteger('employee_id')->comment('僱員ID');
            $table->unsignedBigInteger('shop_id')->index()->comment('店鋪ID');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();

            $table->foreign('employee_id')->references('id')->on('employees');
            $table->foreign('shop_id')->references('id')->on('shops');

            $table->comment('僱員工作地點資料表');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_work_locations');
    }
};
