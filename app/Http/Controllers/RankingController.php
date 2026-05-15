<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Result;
use App\Models\User;

class RankingController extends Controller
{
    public function index()
    {
        $today = now()->toDateString();

        $rankingGlobal = $this->getGlobalRanking();
        $rankingDaily = $this->getDailyRanking($today);

        return view('game.ranking', [
            'rankingGlobal' => $rankingGlobal,
            'rankingDaily' => $rankingDaily,
        ]);
    }

    private function getGlobalRanking()
    {
        return User::query()
            ->withCount([
                'results as partidas_jugadas',

                'results as victorias' => function ($query) {
                    $query->whereHas('game', function ($gameQuery) {
                        $gameQuery->where('won', true);
                    });
                },
            ])
            ->withSum('results as puntuacion_total', 'score')
            ->withAvg('results as puntuacion_media', 'score')
            ->orderByDesc('puntuacion_total')
            ->orderByDesc('victorias')
            ->get();
    }

    private function getDailyRanking(string $today)
    {
        $users = User::query()->get();

        return $users->map(function ($user) use ($today) {

            $game = Game::query()
                ->where('user_id', $user->id)
                ->where('mode', 'daily')
                ->whereDate('started_at', $today)
                ->first();

            $todayResult = $game
                ? Result::query()
                    ->where('user_id', $user->id)
                    ->where('game_id', $game->id)
                    ->where('mode', 'daily')
                    ->first()
                : null;

            $points = $todayResult?->score ?? 0;
            $won = $game?->won;
            $attempts = $game?->attempts_count ?? 0;

            return (object) [
                'name' => $user->name,
                'points' => $points,
                'won' => $won,
                'attempts' => $attempts,
                'streak' => $this->calculateStreak($user),
            ];
        })
        ->sortByDesc('points')
        ->values();
    }

    private function calculateStreak(User $user): int
    {
        $wins = Result::query()
            ->where('user_id', $user->id)
            ->where('mode', 'daily')
            ->whereHas('game', function ($query) {
                $query->where('won', true);
            })
            ->orderByDesc('period_date')
            ->pluck('period_date')
            ->map(fn ($date) => \Carbon\Carbon::parse($date)->toDateString())
            ->unique()
            ->values();

        $streak = 0;
        $current = now()->startOfDay();

        foreach ($wins as $date) {
            if ($date === $current->toDateString()) {
                $streak++;
                $current->subDay();
            } else {
                break;
            }
        }

        return $streak;
    }
}