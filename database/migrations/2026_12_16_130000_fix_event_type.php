<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('events')
            ->where('event_type', 'recruitment')
            ->update([
                'event_type' => 'secret',
            ]);
    }

    public function down(): void
    {
        // 不自動還原，避免誤改其他 secret 事件。
    }
};
