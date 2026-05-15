<?php

namespace App\Http\Controllers;

use App\Models\DailyWord;
use App\Models\Game;
use App\Models\GameAttempt;
use App\Models\Result;
use App\Models\Word;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DailyController extends Controller
{
    private const MAX_ATTEMPTS = 6;

    public function show()
    {
        $today = now()->toDateString();
        $daily = $this->getOrCreateDailyWord($today);

        $game = Game::with(['attempts' => function ($query) {
            $query->orderBy('attempt_number');
        }])
            ->where('user_id', Auth::id())
            ->where('mode', 'daily')
            ->whereDate('started_at', $today)
            ->first();

        $constraints = $game
            ? $this->buildConstraintsFromAttempts($game->attempts, $daily->word->word)
            : $this->emptyConstraints($daily->word_length);

        return view('game.daily', [
            'date' => $today,
            'length' => $daily->word_length,
            'attempts' => $game ? $game->attempts : collect(),
            'game' => $game,
            'constraints' => $constraints,
            'target' => $daily->word?->word,
        ]);
    }

    public function guess(Request $request)
    {
        $today = now()->toDateString();
        $daily = $this->getOrCreateDailyWord($today);
        $target = mb_strtolower($daily->word->word);

        $request->validate([
            'guess' => ['required', 'string', 'size:' . $daily->word_length],
        ], [
            'guess.required' => 'Debes escribir una palabra.',
            'guess.size' => 'La palabra debe tener exactamente ' . $daily->word_length . ' letras.',
        ]);

        $guess = mb_strtolower(trim($request->guess));

        $exists = Word::where('word', $guess)
            ->where('length', $daily->word_length)
            ->where('language', 'es')
            ->exists();

        if (!$exists) {
            return redirect()
                ->route('daily.show')
                ->withErrors(['guess' => 'Esta palabra no existe en el diccionario.'])
                ->withInput();
        }

        $game = Game::with(['attempts' => function ($query) {
            $query->orderBy('attempt_number');
        }])
            ->where('user_id', Auth::id())
            ->where('mode', 'daily')
            ->whereDate('started_at', $today)
            ->first();

        if (!$game) {
            $game = Game::create([
                'user_id' => Auth::id(),
                'word_id' => $daily->word_id,
                'word_length' => $daily->word_length,
                'mode' => 'daily',
                'status' => 'active',
                'won' => null,
                'attempts_count' => 0,
                'started_at' => now(),
            ]);

            $game->load(['attempts' => function ($query) {
                $query->orderBy('attempt_number');
            }]);
        }

        if ($game->status !== 'active') {
            return redirect()
                ->route('daily.show')
                ->withErrors(['guess' => 'La partida de hoy ya está acabada.']);
        }

        if ($game->attempts_count >= self::MAX_ATTEMPTS) {
            return redirect()
                ->route('daily.show')
                ->withErrors(['guess' => 'Ya has llegado al máximo de intentos.']);
        }

        $alreadyUsed = $game->attempts()
            ->where('attempt_word', $guess)
            ->exists();

        if ($alreadyUsed) {
            return redirect()
                ->route('daily.show')
                ->withErrors(['guess' => 'Ya has usado esta palabra.'])
                ->withInput();
        }

        $constraints = $this->buildConstraintsFromAttempts($game->attempts, $target);
        $restrictionError = $this->validateAgainstConstraints($guess, $constraints);

        if ($restrictionError !== null) {
            return redirect()
                ->route('daily.show')
                ->withErrors(['guess' => $restrictionError])
                ->withInput();
        }

        $feedback = $this->evaluateGuess($guess, $target);
        $attemptNumber = $game->attempts_count + 1;

        GameAttempt::create([
            'game_id' => $game->id,
            'attempt_word' => $guess,
            'feedback' => $feedback,
            'attempt_number' => $attemptNumber,
        ]);

        $game->refresh();
        $game->load(['attempts' => function ($query) {
            $query->orderBy('attempt_number');
        }]);

        $playerLosesByGuessingSecret = ($guess === $target);
        $playerWinsBySurviving = (!$playerLosesByGuessingSecret && $attemptNumber >= self::MAX_ATTEMPTS);

        $newConstraints = $this->buildConstraintsFromAttempts($game->attempts, $target);

        $isTrapped = !$playerLosesByGuessingSecret
            && !$playerWinsBySurviving
            && $this->isPlayerTrapped($daily->word_length, $target, $newConstraints);

        if ($playerLosesByGuessingSecret || $isTrapped) {
            $game->update([
                'attempts_count' => $attemptNumber,
                'status' => 'lost',
                'won' => false,
                'finished_at' => now(),
            ]);

            Result::updateOrCreate(
                [
                    'user_id' => Auth::id(),
                    'game_id' => $game->id,
                ],
                [
                    'mode' => 'daily',
                    'score' => 0,
                    'period_date' => $today,
                    'week_year' => now()->format('o-W'),
                ]
            );

            return redirect()->route('daily.show');
        }

        if ($playerWinsBySurviving) {
            $score = 100 + (($daily->word_length - 5) * 25);

            $game->update([
                'attempts_count' => $attemptNumber,
                'status' => 'won',
                'won' => true,
                'finished_at' => now(),
            ]);

            Result::updateOrCreate(
                [
                    'user_id' => Auth::id(),
                    'game_id' => $game->id,
                ],
                [
                    'mode' => 'daily',
                    'score' => $score,
                    'period_date' => $today,
                    'week_year' => now()->format('o-W'),
                ]
            );

            return redirect()->route('daily.show');
        }

        $game->update([
            'attempts_count' => $attemptNumber,
            'status' => 'active',
            'won' => null,
        ]);

        return redirect()->route('daily.show');
    }

    private function getOrCreateDailyWord(string $today): DailyWord
    {
        $daily = DailyWord::with('word')->where('date', $today)->first();

        if (!$daily) {
            $length = collect([5, 6, 7])->random();

            $word = Word::where('length', $length)
                ->where('language', 'es')
                ->inRandomOrder()
                ->first();

            abort_if(!$word, 500, 'No hay palabras disponibles para el reto diario.');

            $daily = DailyWord::create([
                'date' => $today,
                'word_id' => $word->id,
                'word_length' => $word->length,
            ]);

            $daily->load('word');
        }

        return $daily;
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

    private function emptyConstraints(int $length): array
    {
        return [
            'fixed_positions' => [],
            'required_letters' => [],
            'forbidden_letters' => [],
        ];
    }

    private function buildConstraintsFromAttempts($attempts, string $target): array
    {
        $length = mb_strlen($target);
        $constraints = $this->emptyConstraints($length);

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

            $countsInAttempt = [];

            foreach ($letters as $idx => $letter) {
                $state = $feedback[$idx] ?? null;

                if (!$letter || !$state) {
                    continue;
                }

                if (!isset($countsInAttempt[$letter])) {
                    $countsInAttempt[$letter] = [
                        'positive' => 0,
                        'absent' => 0,
                    ];
                }

                if (in_array($state, ['fixed', 'present'], true)) {
                    $countsInAttempt[$letter]['positive']++;
                }

                if ($state === 'absent') {
                    $countsInAttempt[$letter]['absent']++;
                }
            }

            foreach ($countsInAttempt as $letter => $info) {
                if ($info['positive'] === 0 && $info['absent'] > 0) {
                    if (!in_array($letter, $constraints['forbidden_letters'], true)) {
                        $constraints['forbidden_letters'][] = $letter;
                    }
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
                $humanPos = $position + 1;
                return "La posición {$humanPos} debe contener la letra '{$letter}'.";
            }
        }

        return null;
    }

    private function isPlayerTrapped(int $length, string $target, array $constraints): bool
    {
        $candidates = Word::query()
            ->where('length', $length)
            ->where('language', 'es')
            ->pluck('word');

        foreach ($candidates as $candidate) {
            $candidate = mb_strtolower($candidate);

            if ($candidate === $target) {
                continue;
            }

            if ($this->wordMatchesConstraints($candidate, $constraints)) {
                return false;
            }
        }

        return true;
    }

    private function wordMatchesConstraints(string $word, array $constraints): bool
    {
        $letters = mb_str_split($word);

        foreach ($constraints['forbidden_letters'] as $forbidden) {
            if (in_array($forbidden, $letters, true)) {
                return false;
            }
        }

        foreach ($constraints['required_letters'] as $required) {
            if (!in_array($required, $letters, true)) {
                return false;
            }
        }

        foreach ($constraints['fixed_positions'] as $position => $letter) {
            if (($letters[$position] ?? null) !== $letter) {
                return false;
            }
        }

        return true;
    }
}
