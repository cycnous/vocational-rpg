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
        Schema::create('game_records', function (Blueprint $table) {
            $table->id();                                   // 主鍵 ID (game_id)
            $table->string('player_code')->unique()->comment('6碼對外隨機識別碼');
            $table->string('player_name', 50)->comment('玩家學員暱稱');
            $table->string('background_class', 30)->comment('選擇的身分代碼');       // (laid_off, fresh_grad, survivor, veteran)
            $table->tinyInteger('final_week')->comment('最終存活週數');              //（1–12）
            $table->integer('final_code_power')->comment('最終程式力數值');
            $table->integer('final_san_value')->comment('最終理智值數值');
            $table->integer('final_liver_health')->comment('最終肝指數數值');
            $table->integer('attendance_hours')->comment('累積請假時數');            // 超過48hr退訓)
            $table->integer('ending_id')->comment('達成的結局 ID');
            $table->timestamp('finished_at')->comment('結算通關時間戳記');
            $table->timestamps();                           // created_at & updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('game_records');
    }
};
