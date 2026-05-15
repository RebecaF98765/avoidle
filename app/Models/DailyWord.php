<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DailyWord extends Model
{
    protected $fillable = [
        'date',
        'word_id',
        'word_length',
    ];

    // public function word(): BelongsTo
    // {
    //     return $this->belongsTo(Word::class);
    // }

    public function word()
    {
        return $this->belongsTo(\App\Models\Word::class);
    }
}
