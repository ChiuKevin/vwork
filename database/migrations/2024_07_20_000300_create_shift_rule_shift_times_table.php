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
        Schema::create('shift_rule_shift_times', function (Blueprint $table) {
            $table->id('id');
            $table->unsignedBigInteger('shift_rule_id')->comment('排班規則id');
            $table->unsignedBigInteger('shift_time_id')->comment('排班時間id');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();

            $table->foreign('shift_rule_id')->references('id')->on('shift_rules')->onDelete('cascade');
            $table->foreign('shift_time_id')->references('id')->on('shift_times')->onDelete('cascade');

            $table->unique(['shift_rule_id', 'shift_time_id']);

            $table->comment('排班規則時間');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shift_rule_shift_times');
    }
};
