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
        Schema::create('employee_hong_kong_leaves', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('employee_id')->comment('僱員ID');
            $table->date('leave_hk_date')->comment('離開香港日期');
            $table->text('post_departure_address')->nullable()->comment('離港後的通訊地址');
            $table->boolean('employer_pays_salary_tax')->default(false)->comment('僱員的薪俸稅是否由僱主支付 0:否(預設) 1:是');
            $table->boolean('deduction_under_tax_term')->default(false)->comment('是否有依據《稅務條款》第52(7)條規定扣超仼何款額 0:否(預設) 1:是');
            $table->decimal('estimated_amount', 10, 2)->nullable()->comment('估計款額');
            $table->text('non_deduction_reason')->nullable()->comment('未依據依據《稅務條款》第52(7)條規定扣超原因');
            $table->integer('leaving_reason')->default(1)->comment('離開香港原因');
            $table->string('leaving_reason_other_remarks')->nullable()->comment('因其他原因離開香港的說明');
            $table->boolean('will_return_to_hk')->default(false)->comment('僱員會否返回香港 0:否(預設) 1:是');
            $table->date('estimated_return_date')->nullable()->comment('返回香港的大概日期');
            $table->boolean('has_unexercised_share_options')->default(false)->comment('僱員是否持有未行使的股份認購權 0:否(預設) 1:是');
            $table->integer('unexercised_share_count')->nullable()->comment('未行使的認購股份數目');
            $table->date('share_option_granted_date')->nullable()->comment('發給認購權日期');
            $table->timestamps();

            $table->foreign('employee_id')->references('id')->on('employees')->onDelete('cascade');

            $table->comment('離職及即將離港的僱員表');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_hong_kong_leaves');
    }
};
