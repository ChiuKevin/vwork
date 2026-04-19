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
        Schema::create('expense_types', function (Blueprint $table) {
            $table->id();
            $table->string('code')->comment('類型編號');
            $table->string('name')->comment('類型名稱');
            $table->string('remarks')->nullable()->comment('備註');
            $table->unsignedBigInteger('company_id')->index()->comment('所屬公司');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();

            $table->foreign('company_id')->references('id')->on('companies')->onDelete('cascade');

            $table->comment('報銷類型資料表');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('expense_types');
    }
};
