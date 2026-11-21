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
        Schema::create('endings', function (Blueprint $table) {
            $table->id();
            $table->string('record_code')->unique()->comment('結局代碼');              // 結局代碼（例如：normal_grad, liver_failure, dropout）
            $table->string('title')->comment('結局名稱');                       // 結局名稱（例如：「成功轉職！迎向全端工程師的康莊大道」）
            $table->text('description')->comment('結局的劇情描述與結算評語');
            $table->string('hint')->nullable();
            $table->json('conditions')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('endings');
    }
};
