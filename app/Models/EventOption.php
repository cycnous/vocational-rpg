<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class EventOption extends Model
{
    use HasFactory, SoftDeletes;

    // 指定對應的資料表名稱（對應 migration 建立的 event_options）
    protected $table = 'event_options';

    protected $fillable = [
        'event_id',          // 所屬事件 ID
        'content',           // 選項按鈕文字
        'required_class',    // 身分限制（如 'veteran' 或 null）
        'code_power_change', // 程式力增減
        'san_change',        // 理智值增減
        'liver_change',      // 健康值增減
        'attendance_delta',  // 出勤率變化
        'result_text',       // 選擇後的結果回饋文字
    ];

    /**
     * 每個選項一定屬於某個事件
     */
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }
}