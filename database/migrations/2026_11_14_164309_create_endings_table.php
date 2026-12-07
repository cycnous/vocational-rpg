<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('endings', function (Blueprint $table) {
            $table->id();
            $table->string('record_code')->unique()->comment('結局代碼，例如 S、A、BE01');
            $table->string('theme')->nullable()->comment('前端樣式主題 class，例如 ending-rank-s');
            $table->string('file')->nullable()->comment('結局圖片檔名或路徑，例如 S.png');
            $table->string('certificate')->nullable()->comment('結訓或通關狀態，例如 passed');
            $table->string('title')->comment('結局名稱');
            $table->string('status')->nullable()->comment('結局狀態副標，例如 完美通關・工程師傳奇的起點');
            $table->json('story')->nullable()->comment('多段劇情內容陣列');
            $table->text('review')->nullable()->comment('結局結算評語');
            $table->text('hint')->nullable()->comment('解鎖提示');
            $table->json('conditions')->nullable()->comment('達成條件設定');
            $table->string('trigger_type')->default('automatic')->comment('觸發類型: automatic=自動判定, event=事件觸發');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('endings');
    }
};
