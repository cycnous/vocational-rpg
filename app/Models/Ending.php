<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ending extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',          // 結局名稱（例如：「全端之神降臨」）
        'description',    // 結局劇情描述
        'condition_type', // 觸發條件類型（例如 'week_12_success', 'liver_zero', 'san_zero'）
        'is_good_ending', // 是否為好結局 (true/false)
    ];

    /**
     * 一個結局可能被多筆通關紀錄所達成
     */
    public function gameRecords(): HasMany
    {
        return $this->hasMany(GameRecord::class);
    }
}