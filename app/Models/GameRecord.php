<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GameRecord extends Model
{
    protected $fillable = [
        'player_code',
        'player_name',
        'background_class',
        'final_week',
        'final_code_power',
        'final_san_value',
        'final_liver_health',
        'attendance_hours',
        'ending_id',
        'finished_at',
    ];

    protected $casts = [
        'finished_at' => 'datetime',
    ];

    public function ending(): BelongsTo
    {
        return $this->belongsTo(Ending::class);
    }
}