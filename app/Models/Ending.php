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
        'theme',
        'file',
        'certificate',
        'title',
        'status',
        'story',
        'review',
        'description',
        'hint',
        'conditions',
        'trigger_type',
    ];

    /**
     * 屬性型態轉換
     * 讀取或寫入 story、conditions 時，會自動在 PHP 陣列與 JSON 之間轉換。
     */
    protected $casts = [
        'story' => 'array',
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
