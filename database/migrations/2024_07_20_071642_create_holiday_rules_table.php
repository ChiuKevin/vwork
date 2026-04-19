<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHolidayRulesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('holiday_rules', function (Blueprint $table) {
            $table->id('id');
            $table->string('name')->comment('假期名稱');
            $table->tinyInteger('status')->comment('狀態：啟用、停用');
            $table->tinyInteger('type')->comment('假期類型：有薪假期、無薪假期');
            $table->tinyInteger('self_applicable')->comment('僱員可自行申請假期：可以、不可以、不確定');
            $table->tinyInteger('applicable_gender')->comment('適用性別：全部、男生、女生');
            $table->tinyInteger('calculation_method')->comment('假期計算方式');
            $table->double('min_days', 8, 1)->comment('最少申請天數');
            $table->double('max_days', 8, 1)->comment('最多申請天數');
            $table->double('eligibility_days', 8, 1)->comment('入職多久才能申請');
            $table->double('apply_before_days', 8, 1)->comment('需要餘 X 天前申請');
            $table->boolean('include_non_working_days')->comment('假期計算包括非工作日或公眾假期在內');
            $table->double('carryover_days', 8, 1)->comment('年度結算可累計天數');
            $table->tinyInteger('allow_over_request')->comment('容許僱員超額申請');
            $table->json('calculation_details')->nullable()->comment('假期計算詳細信息');
            $table->unsignedInteger('company_id')->index()->comment('所屬公司');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();

            $table->comment('假期規則資料表');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('holiday_rules');
    }
}
