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
        Schema::create('employee_tax_infos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('employee_id')->comment('僱員ID');
            $table->boolean('has_provided_accommodation')->default(false)->comment('有否提供居所 0:否(預設) 1:是');
            $table->text('address')->nullable()->comment('居所地址');
            $table->string('accommodation_type')->nullable()->comment('居所類型');
            $table->decimal('employer_rent_to_landlord', 10, 2)->nullable()->comment('僱主付給業主的租金');
            $table->decimal('employee_rent_to_landlord', 10, 2)->nullable()->comment('僱員付給業主的租金');
            $table->decimal('employer_reimburse_employee_rent', 10, 2)->nullable()->comment('僱主發還給僱員的租金');
            $table->decimal('employee_rent_to_employer', 10, 2)->nullable()->comment('僱員付給僱主的租金');
            $table->boolean('income_paid_by_non_hk_company')->default(false)->comment('僱員的全部或部分入息是否由非香港公司在本港或其他地區支付 0:否(預設) 1:是');
            $table->string('non_hk_company_name')->nullable()->comment('該非香港公司名稱');
            $table->text('non_hk_company_address')->nullable()->comment('該非香港公司地址');
            $table->decimal('amount_if_known', 10, 2)->nullable()->comment('款額(如知悉)');
            $table->boolean('share_option_before_employment')->default(false)->comment('受僱前的股票認購權');
            $table->timestamps();

            $table->foreign('employee_id')->references('id')->on('employees');

            $table->comment('僱員基本稅務附加資料表');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_tax_infos');
    }
};
