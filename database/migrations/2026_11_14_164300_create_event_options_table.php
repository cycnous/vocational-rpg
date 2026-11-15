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
        Schema::create('event_options', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')
                ->constrained('events')
                ->onDelete('cascade')
                ->comment('關聯的主事件 ID');                  // 關聯到 events 表格，事件刪除時選項也會一併刪除
            $table->string('content')->comment('選項按鈕文字');
            $table->string('required_class')->nullable()->comment('【身分限制】null=所有人可選，填入身分代號則限特定身分');

            // 選擇該選項後造成的數值增減
            $table->integer('code_power_change')->default(0)->comment('程式能力變化');
            $table->integer('san_change')->default(0)->comment('理智值變化');
            $table->integer('liver_change')->default(0)->comment('肝指數/健康值變化');
            $table->integer('attendance_delta')->default(0)->comment('出勤率變化');
            $table->text('result_text')->nullable()->comment('選擇後顯示的結果回饋文字（選填）');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('event_options');
    }
};
