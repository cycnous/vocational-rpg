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
        // 新增這張表用來對應 P2 右側的「Git Commit / 每日筆記記錄」
        Schema::create('game_logs', function (Blueprint $table) {
            $table->id();
            // 改成player_code 且不做外鍵關聯, 避免result找不到資料
            // $table->foreignId('player_id')->constrained('players')->onDelete('cascade')->comment('關聯玩家 ID');
            $table->string('player_code')->comment('關聯玩家 ID');
            $table->tinyInteger('week_number')->comment('發生時的週數');
            $table->tinyInteger('part_number')->comment('發生時的週數');
            $table->string('commit_hash', 10)->nullable()->comment('Git 提交雜湊碼');
            $table->string('event_title')->comment('當時遭遇的事件標題');
            $table->string('chosen_option')->comment('玩家選擇的選項內容');
            $table->text('result_feedback')->comment('選項帶來的結果回饋文字');

            // 記錄當下數值的變動（方便在日記中顯示 +10 / -5）
            $table->integer('code_power_delta')->default(0);
            $table->integer('san_delta')->default(0);
            $table->integer('liver_delta')->default(0);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('game_logs');
    }
};
