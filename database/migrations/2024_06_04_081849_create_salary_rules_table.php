<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new  class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('salary_rules', function (Blueprint $table) {
            $table->id();
            $table->tinyInteger('status')->default(1)->index()->comment('啟用狀態 0:停用 1:啟用');
            $table->string('code')->comment('規則編號');
            $table->string('name', 255)->comment('規則名稱');
            $table->tinyInteger('assign_by_grade')->comment('按僱員級別分配：0 否 1 是');
            $table->json('statutory_salary_types')->nullable()->comment('法定薪資類型');
            $table->json('custom_salary_types')->nullable()->comment('特許薪資類型');
            $table->unsignedInteger('company_id')->index()->comment('所屬公司');
            $table->unsignedInteger('grade_id')->nullable()->comment('所屬級別');
            $table->text('remarks')->nullable()->comment('備註');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();

            $table->comment('薪酬規則資料表');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('salary_rules');
    }
};
