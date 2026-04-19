<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('shift_swap_invitations', function (Blueprint $table) {
            $table->id();
            $table->tinyInteger('status')->default(0)->comment('狀態 0:待回復 1:接受 2:拒絕 3:已結束');
            $table->unsignedBigInteger('shift_swap_id')->index()->comment('調更id');
            $table->unsignedBigInteger('employee_id')->index()->comment('僱員id');
            $table->timestamp('respond_time')->nullable()->comment('回應時間');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shift_swap_invitations');
    }
};
