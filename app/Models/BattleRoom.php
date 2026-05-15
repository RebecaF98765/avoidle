<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BattleRoom extends Model
{

    public function word(): BelongsTo
    {
        return $this->belongsTo(Word::class);
    }

    protected $fillable = [
        'code',
        'status',
        'created_by',
        'word_id',
        'word_length',
        'started_at',
        'ended_at',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function players()
    {
        return $this->hasMany(BattlePlayer::class);
    }
}
