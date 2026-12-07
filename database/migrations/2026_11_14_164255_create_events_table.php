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
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('title')->comment('事件標題');
            $table->text('description')->comment('事件內容描述');
            $table->string('event_type')->comment('事件類型');                                // 事件類型：'main'(主線) / 'random'(隨機) / 'rescue'(救援)
            $table->integer('trigger_week')->nullable()->comment('【主線專用】強制觸發週數');  // 【主線專用】強制觸發週數 (1, 6, 12)，非主線則為 null
            $table->string('phase')->nullable()->comment('【隨機專用】所屬階段');              // 【隨機專用】所屬階段：'early', 'midterm', 'late'，非隨機則為 null
            $table->string('image_name')->nullable()->comment('圖片名稱');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
