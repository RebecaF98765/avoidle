<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BattlePlayer extends Model
{

    protected $fillable = [
        'battle_room_id',
        'user_id',
        'game_id',
        'ready',
        'attempts_count',
        'time_seconds',
        'won',
    ];
    public function room(): BelongsTo
    {
        return $this->belongsTo(BattleRoom::class, 'battle_room_id');
    }
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function game(): BelongsTo
    {
        return $this->belongsTo(Game::class);
    }
}
