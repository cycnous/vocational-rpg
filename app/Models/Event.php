<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Event extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',          // 事件標題
        'description',    // 事件內容描述
        'event_type',     // 事件類型：'main' / 'random' / 'rescue' / 'secret'
        'trigger_week',   // 主線專用觸發週數
        'phase',          // 隨機事件專用階段 ('early', 'midterm', 'late')
        'image_name',     // 圖片名稱
    ];

    /**
     * 一個事件可以有對應的多個選項
     */
    public function options(): HasMany
    {
        return $this->hasMany(EventOption::class);
    }
}