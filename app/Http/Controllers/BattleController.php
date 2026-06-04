<?php

namespace App\Http\Controllers;

use App\Models\BattlePlayer;
use App\Models\BattleRoom;
use App\Models\Game;
use App\Models\GameAttempt;
use App\Models\Result;
use App\Models\Word;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class BattleController extends Controller
{
    private const MAX_ATTEMPTS = 6;

    public function index()
    {
        $rooms = BattleRoom::withCount('players')
            ->where('status', 'waiting')
            ->latest()
            ->get();

        return view('game.battle', compact('rooms'));
    }

    public function create(Request $request)
    {
        $request->validate([
            'word_length' => ['required', 'integer', 'in:5,6,7'],
        ], [
            'word_length.required' => 'Debes elegir la longitud de la palabra.',
            'word_length.in' => 'La longitud debe ser de 5, 6 o 7 letras.',
        ]);

        $length = (int) $request->word_length;

        $word = Word::where('language', 'es')
            ->where('length', $length)
            ->inRandomOrder()
            ->first();

        if (!$word) {
            return back()->withErrors([
                'battle' => 'No hay palabras disponibles para crear una sala con esa longitud.',
            ]);
        }

        $room = BattleRoom::create([
            'code' => strtoupper(Str::random(6)),
            'status' => 'waiting',
            'created_by' => Auth::id(),
            'word_id' => $word->id,
            'word_length' => $word->length,
        ]);

        BattlePlayer::create([
            'battle_room_id' => $room->id,
            'user_id' => Auth::id(),
            'ready' => false,
        ]);

        return redirect()->route('battle.show', $room);
    }

    public function join(BattleRoom $room)
    {
        if ($room->status !== 'waiting') {
            return redirect()->route('battle.index')
                ->withErrors(['battle' => 'Esta sala ya no está disponible.']);
        }

        $alreadyInRoom = $room->players()
            ->where('user_id', Auth::id())
            ->exists();

        if ($room->players()->count() >= 2 && !$alreadyInRoom) {
            return redirect()->route('battle.index')
                ->withErrors(['battle' => 'Esta sala ya está llena.']);
        }

        BattlePlayer::firstOrCreate(
            [
                'battle_room_id' => $room->id,
                'user_id' => Auth::id(),
            ],
            [
                'ready' => false,
            ]
        );

        return redirect()->route('battle.show', $room);
    }

    public function show(BattleRoom $room)
    {
        $room->load(['players.user', 'players.game.result', 'creator', 'word']);

        $isPlayer = $room->players()
            ->where('user_id', Auth::id())
            ->exists();

        if (!$isPlayer) {
            return redirect()->route('battle.index')
                ->withErrors(['battle' => 'Debes unirte a la sala para verla.']);
        }

        return view('game.battle-room', compact('room'));
    }

    public function ready(BattleRoom $room)
    {
        $player = BattlePlayer::where('battle_room_id', $room->id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $player->update([
            'ready' => !$player->ready,
        ]);

        $room->load('players');

        $playersCount = $room->players->count();
        $readyCount = $room->players->where('ready', true)->count();

        if ($playersCount === 2 && $readyCount === 2 && $room->status === 'waiting') {
            $room->update([
                'status' => 'active',
                'started_at' => now(),
            ]);

            foreach ($room->players as $battlePlayer) {
                if (!$battlePlayer->game_id) {
                    $game = Game::create([
                        'user_id' => $battlePlayer->user_id,
                        'word_id' => $room->word_id,
                        'word_length' => $room->word_length,
                        'mode' => 'battle',
                        'status' => 'active',
                        'won' => null,
                        'attempts_count' => 0,
                        'started_at' => now(),
                    ]);

                    $battlePlayer->update([
                        'game_id' => $game->id,
                    ]);
                }
            }
        }

        return redirect()->route('battle.show', $room);
    }

    public function play(BattleRoom $room)
    {
        if ($room->status === 'finished') {
            return redirect()->route('battle.show', $room);
        }

        if ($room->status !== 'active') {
            return redirect()->route('battle.show', $room);
        }

        $room->load(['players.user', 'players.game.attempts', 'word']);

        $battlePlayer = $room->players()
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $game = Game::with(['attempts' => function ($query) {
            $query->orderBy('attempt_number');
        }])->findOrFail($battlePlayer->game_id);

        $attempts = $game->attempts;
        $constraints = $this->buildConstraintsFromAttempts($attempts, $room->word->word);
        $isFinished = in_array($game->status, ['won', 'lost'], true);

        return view('game.battle-play', [
            'room' => $room,
            'battlePlayer' => $battlePlayer,
            'game' => $game,
            'attempts' => $attempts,
            'constraints' => $constraints,
            'length' => $room->word_length,
            'target' => $room->word->word,
            'isFinished' => $isFinished,
        ]);
    }

    public function guess(Request $request, BattleRoom $room)
    {
        $room->load('word');

        $battlePlayer = BattlePlayer::where('battle_room_id', $room->id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $game = Game::with(['attempts' => function ($query) {
            $query->orderBy('attempt_number');
        }])->findOrFail($battlePlayer->game_id);

        if ($game->status !== 'active') {
            return redirect()->route('battle.play', $room)
                ->withErrors(['guess' => 'Tu partida ya está acabada.']);
        }

        $request->validate([
            'guess' => ['required', 'string', 'size:' . $room->word_length],
        ], [
            'guess.required' => 'Debes escribir una palabra.',
            'guess.size' => 'La palabra debe tener exactamente ' . $room->word_length . ' letras.',
        ]);

        $guess = mb_strtolower(trim($request->guess));
        $target = mb_strtolower($room->word->word);

        $exists = Word::where('word', $guess)
            ->where('length', $room->word_length)
            ->where('language', 'es')
            ->exists();

        if (!$exists) {
            return redirect()->route('battle.play', $room)
                ->withErrors(['guess' => 'Esta palabra no existe en el diccionario.']);
        }

        $constraints = $this->buildConstraintsFromAttempts($game->attempts, $target);
        $restrictionError = $this->validateAgainstConstraints($guess, $constraints);

        if ($restrictionError) {
            return redirect()->route('battle.play', $room)
                ->withErrors(['guess' => $restrictionError]);
        }

        $attemptNumber = $game->attempts_count + 1;
        $feedback = $this->evaluateGuess($guess, $target);

        GameAttempt::create([
            'game_id' => $game->id,
            'attempt_word' => $guess,
            'feedback' => $feedback,
            'attempt_number' => $attemptNumber,
        ]);

        $game->refresh();
        $game->load('attempts');

        $playerLosesByGuessingSecret = ($guess === $target);
        $playerWinsBySurviving = (!$playerLosesByGuessingSecret && $attemptNumber >= self::MAX_ATTEMPTS);

        if ($playerLosesByGuessingSecret) {
            $this->finishBattlePlayer($room, $battlePlayer, $game, false, 0, $attemptNumber);
        } elseif ($playerWinsBySurviving) {
            $score = 150 + (($room->word_length - 5) * 25);
            $this->finishBattlePlayer($room, $battlePlayer, $game, true, $score, $attemptNumber);
        } else {
            $game->update([
                'attempts_count' => $attemptNumber,
            ]);

            $battlePlayer->update([
                'attempts_count' => $attemptNumber,
            ]);
        }

        $this->finishRoomIfNeeded($room);

        if ($game->status !== 'active') {
            return redirect()->route('battle.show', $room);
        }

        return redirect()->route('battle.play', $room);
    }

    private function finishBattlePlayer(BattleRoom $room, BattlePlayer $battlePlayer, Game $game, bool $won, int $score, int $attemptNumber): void
    {
        $finishedAt = now();

        $game->update([
            'status' => $won ? 'won' : 'lost',
            'won' => $won,
            'attempts_count' => $attemptNumber,
            'finished_at' => $finishedAt,
        ]);

        $seconds = abs($finishedAt->diffInSeconds($game->started_at));

        $battlePlayer->update([
            'attempts_count' => $attemptNumber,
            'time_seconds' => $seconds,
            'won' => $won,
        ]);

        Result::updateOrCreate(
            [
                'user_id' => $battlePlayer->user_id,
                'game_id' => $game->id,
            ],
            [
                'mode' => 'battle',
                'score' => $score,
                'period_date' => now()->toDateString(),
                'week_year' => now()->format('o-W'),
            ]
        );
    }

    private function finishRoomIfNeeded(BattleRoom $room): void
    {
        $room->load('players.game');

        $allFinished = $room->players->every(function ($player) {
            return $player->game && in_array($player->game->status, ['won', 'lost'], true);
        });

        if ($allFinished) {
            $room->update([
                'status' => 'finished',
                'ended_at' => now(),
            ]);
        }
    }

    private function evaluateGuess(string $guess, string $target): array
    {
        $guessLetters = mb_str_split($guess);
        $targetLetters = mb_str_split($target);

        $result = array_fill(0, count($guessLetters), 'absent');
        $remaining = [];

        for ($i = 0; $i < count($guessLetters); $i++) {
            if ($guessLetters[$i] === $targetLetters[$i]) {
                $result[$i] = 'fixed';
            } else {
                $remaining[] = $targetLetters[$i];
            }
        }

        for ($i = 0; $i < count($guessLetters); $i++) {
            if ($result[$i] === 'fixed') {
                continue;
            }

            $index = array_search($guessLetters[$i], $remaining, true);

            if ($index !== false) {
                $result[$i] = 'present';
                unset($remaining[$index]);
                $remaining = array_values($remaining);
            }
        }

        return $result;
    }

    private function buildConstraintsFromAttempts($attempts, string $target): array
    {
        $length = mb_strlen($target);

        $constraints = [
            'fixed_positions' => [],
            'required_letters' => [],
            'forbidden_letters' => [],
        ];

        foreach ($attempts as $attempt) {
            $word = mb_strtolower($attempt->attempt_word);
            $feedback = $attempt->feedback ?? [];
            $letters = mb_str_split($word);

            for ($i = 0; $i < $length; $i++) {
                $letter = $letters[$i] ?? null;
                $state = $feedback[$i] ?? null;

                if (!$letter || !$state) {
                    continue;
                }

                if ($state === 'fixed') {
                    $constraints['fixed_positions'][$i] = $letter;

                    if (!in_array($letter, $constraints['required_letters'], true)) {
                        $constraints['required_letters'][] = $letter;
                    }
                }

                if ($state === 'present') {
                    if (!in_array($letter, $constraints['required_letters'], true)) {
                        $constraints['required_letters'][] = $letter;
                    }
                }
            }

            foreach ($letters as $idx => $letter) {
                $state = $feedback[$idx] ?? null;

                if (
                    $state === 'absent'
                    && !in_array($letter, $constraints['required_letters'], true)
                    && !in_array($letter, $constraints['forbidden_letters'], true)
                ) {
                    $constraints['forbidden_letters'][] = $letter;
                }
            }
        }

        return $constraints;
    }

    private function validateAgainstConstraints(string $guess, array $constraints): ?string
    {
        $letters = mb_str_split($guess);

        foreach ($constraints['forbidden_letters'] as $forbidden) {
            if (in_array($forbidden, $letters, true)) {
                return "No puedes utilizar la letra prohibida '{$forbidden}'.";
            }
        }

        foreach ($constraints['required_letters'] as $required) {
            if (!in_array($required, $letters, true)) {
                return "Debes incluir la letra obligatoria '{$required}'.";
            }
        }

        foreach ($constraints['fixed_positions'] as $position => $letter) {
            if (($letters[$position] ?? null) !== $letter) {
                return "La posición " . ($position + 1) . " debe contener la letra '{$letter}'.";
            }
        }

        return null;
    }
}
