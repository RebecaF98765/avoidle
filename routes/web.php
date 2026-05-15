<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DailyController;
use App\Http\Controllers\RankingController;
use App\Http\Controllers\BattleController;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/daily', [DailyController::class, 'show'])->name('daily.show');
    Route::post('/daily/guess', [DailyController::class, 'guess'])->name('daily.guess');

    Route::get('/ranking', [RankingController::class, 'index'])->name('ranking.index');

    Route::get('/battle', [BattleController::class, 'index'])->name('battle.index');
    Route::post('/battle/create', [BattleController::class, 'create'])->name('battle.create');

    Route::post('/battle/{room}/join', [BattleController::class, 'join'])->name('battle.join');
    Route::get('/battle/{room}', [BattleController::class, 'show'])->name('battle.show');
    Route::post('/battle/{room}/ready', [BattleController::class, 'ready'])->name('battle.ready');

    Route::get('/battle/{room}/play', [BattleController::class, 'play'])->name('battle.play');
    Route::post('/battle/{room}/guess', [BattleController::class, 'guess'])->name('battle.guess');
});

require __DIR__ . '/auth.php';
