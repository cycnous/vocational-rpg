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
        Schema::create('players', function (Blueprint $table) {
            $table->id();                                               // 主鍵 ID (game_id)
            $table->string('player_code',10)->unique()->comment('6碼對外隨機識別碼');
            $table->string('player_name', 50)->comment('玩家學員暱稱');
            $table->string('background_class', 30)->comment('選擇的身分代碼');                          // (laid_off, fresh_grad, survivor, veteran)
            $table->tinyInteger('current_week')->default(1)->comment('目前進行到第幾週');               // (1-12)
            $table->tinyInteger('current_part')->default(1)->comment('目前進行到第幾part');               // (1/2)
            $table->integer('code_power')->default(50)->comment('程式力數值');
            $table->integer('san_value')->default(100)->comment('理智值數值');
            $table->integer('liver_health')->default(100)->comment('肝指數數值');
            $table->integer('attendance_hours')->default(0)->comment('累積請假時數');                   // (超過48hr退訓)
            $table->tinyInteger('rescue_chances')->default(2)->comment('剩餘救援次數');
            $table->unsignedBigInteger('current_event_id')->nullable()->comment('當前面對的事件 ID');   // (防 F5 重整洗題)
            $table->json('triggered_events')->nullable()->comment('已觸發過的事件 ID 陣列');             // (防重複抽題)
            $table->timestamps();                                       // 自動產生 created_at 與 updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('players');
    }
};
