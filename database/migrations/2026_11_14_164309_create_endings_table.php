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
            $table->string('record_code')->comment('結局代碼');
            $table->string('title')->comment('結局名稱');
            $table->text('description')->comment('結局的劇情描述與結算評語');
            $table->string('hint')->nullable();
            $table->json('conditions')->nullable();
            $table->string('trigger_type')->default('automatic')->comment('觸發類型: automatic=自動判定, event=事件觸發');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('endings');
    }
};
