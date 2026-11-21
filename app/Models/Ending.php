<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ending extends Model
{
    use HasFactory;

    // 允許批量賦值的欄位（讓 Seeder 可以順利寫入資料）
    protected $fillable = [
        'record_code',
        'title',
        'description',
        'hint',
        'conditions',
        'trigger_type'
    ];

    /**
     * 屬性型態轉換
     * 只要設定 'conditions' => 'array'，
     * 讀取 $ending->conditions 時就會自動變成 PHP 陣列，不需要手動 json_decode()！
     */
    protected $casts = [
        'conditions' => 'array',
    ];

    /**
     * 反向關聯：取得達成此結局的所有遊戲紀錄（方便未來做結局達成率統計）
     */
    public function gameRecords()
    {
        return $this->hasMany(GameRecord::class, 'ending_id');
    }
}
