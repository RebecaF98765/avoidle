<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Word extends Model
{
    protected $fillable = [
        'word',
        'length',
        'language',
    ];

    public function dailyWords(): HasMany
    {
        return $this->hasMany(DailyWord::class);
    }

    public function games(): HasMany
    {
        return $this->hasMany(Game::class);
    }

    public function battleRooms(): HasMany
    {
        return $this->hasMany(BattleRoom::class);
    }
}