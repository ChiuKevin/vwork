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
        Schema::create('salary_types', function (Blueprint $table) {
            $table->id('id');
            $table->string('code')->comment('類型編號');
            $table->string('name')->comment('類型名稱');
            $table->tinyInteger('category')->comment('類別：0 基本 1 加薪 2 扣薪');
            $table->tinyInteger('nature')->comment('性質：0 法定 1 公司特許');
            $table->tinyInteger('calculation_method')->comment('計算方式：0 因人而異 1 定額發放 2 設有上限 3 基本薪資 X');
            $table->integer('calculation_amount')->nullable()->comment('計算方式金額');
            $table->tinyInteger('calculation_unit')->nullable()->comment('計算方式單位：0 每月 1 每年');
            $table->double('calculation_percentage', 5, 2)->nullable()->comment('計算方式百分比');
            $table->tinyInteger('regular_payment')->comment('定期發放：0 是 1 否');
            $table->tinyInteger('payment_cycle')->comment('發放週期：0 沒有 1 每月 2 每年 3 終止合約時');
            $table->tinyInteger('payment_cycle_month')->nullable()->comment('發放週期月份：0 1月 1 2月...');
            $table->tinyInteger('qualification_effective_time')->comment('合資格生效實現：0 入職後 1 試用期後 2 終止合約時 3 工作滿');
            $table->integer('qualification_effective_quantity')->nullable()->comment('合資格生效實現數量');
            $table->tinyInteger('qualification_effective_unit')->nullable()->comment('合資格生效實現單位：0 每月 1 每年');
            $table->tinyInteger('additional_qualification')->comment('其他合資格條件：0 沒有 1 須事前協議 2 按出勤表現 3 按工作表現 4 工作滿 5 年起，同時符合以下其中條件');
            $table->text('remarks')->nullable()->comment('備註');
            $table->text('desc')->nullable()->comment('類型敘述');
            $table->unsignedBigInteger('company_id')->index()->comment('所屬公司');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();

            $table->foreign('company_id')->references('id')->on('companies')->onDelete('cascade');

            $table->comment('薪資類型資料表');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('salary_types');
    }
};
