<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Player extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'player_name',
        'background_class',
        'current_week',
        'code_power',
        'san_value',
        'liver_health',
        'triggered_events'
    ];

    // 當 Model 正在被建立時，自動產生 6 碼隨機數字
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($player) {
            if (empty($player->code)) {
                // 產生 000000 ~ 999999 之間的 6 位數隨機字串（不足 6 位自動補 0）
                $player->code = str_pad(mt_rand(0, 999999), 6, '0', STR_PAD_LEFT);
            }
        });
    }

    // 讓 Laravel 路由預設用 'code' 欄位去找資料，而不是用預設的 id
    public function getRouteKeyName()
    {
        return 'code';
    }
}
