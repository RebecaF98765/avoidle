<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Battle - Avoidle</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @if ($game->status !== 'active')
    <meta http-equiv="refresh" content="3">
    @endif
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            height: 100dvh;
            overflow: hidden;
            font-family: Inter, system-ui;
            color: white;
            background:
                radial-gradient(circle at 70% 25%, rgba(255, 120, 0, .22), transparent 36%),
                radial-gradient(circle at 20% 80%, rgba(120, 0, 255, .22), transparent 38%),
                #0a0a0f;
        }

        .nav {
            height: 52px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 34px;
        }

        .logo {
            color: white;
            text-decoration: none;
            font-size: 21px;
            font-weight: 800;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 22px;
        }

        .nav-links a,
        .logout-btn {
            color: white;
            opacity: .8;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            background: none;
            border: 0;
            cursor: pointer;
        }

        .game {
            height: calc(100dvh - 52px);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 12px;
            padding-bottom: 18px;
            position: relative;
        }

        .game-header {
            text-align: center;
        }

        .game-title {
            margin: 0;
            font-size: 28px;
            font-weight: 800;
            line-height: 1;
        }

        .game-title span {
            color: #ff5b00;
        }

        .game-subtitle {
            margin-top: 6px;
            font-size: 13px;
            font-weight: 700;
            opacity: .72;
        }

        .debug-target {
            margin-top: 4px;
            font-size: 12px;
            font-weight: 800;
            color: #ff8a3d;
        }

        .battle-info {
            display: flex;
            gap: 10px;
            margin-top: 8px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .mini-pill {
            padding: 7px 12px;
            border-radius: 999px;
            background: rgba(255, 255, 255, .08);
            border: 1px solid rgba(255, 255, 255, .1);
            font-size: 12px;
            font-weight: 800;
        }

        .board {
            display: flex;
            flex-direction: column;
            gap: 8px;
            align-items: center;
            justify-content: center;
        }

        .row {
            display: flex;
            gap: 8px;
        }

        .tile {
            width: 54px;
            height: 54px;
            border-radius: 10px;
            border: 2px solid rgba(255, 255, 255, .18);
            background: rgba(255, 255, 255, .035);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            font-weight: 800;
            text-transform: uppercase;
            color: white;
        }

        .tile.empty {
            color: transparent;
        }

        .tile-absent {
            background: #3a3a44;
            border-color: #3a3a44;
        }

        .tile-present {
            background: #facc15;
            border-color: #facc15;
            color: #000;
        }

        .tile-fixed {
            background: #ef4444;
            border-color: #ef4444;
            color: #fff;
        }

        .keyboard {
            width: min(760px, 96vw);
            margin-top: 4px;
        }

        .kbd.disabled {
            opacity: .55;
            pointer-events: none;
        }

        .kbd-row {
            display: flex;
            justify-content: center;
            gap: 6px;
            margin-bottom: 6px;
        }

        .key {
            height: 46px;
            min-width: 46px;
            padding: 0 12px;
            border-radius: 8px;
            border: 0;
            background: rgba(255, 255, 255, .16);
            color: white;
            font-size: 15px;
            font-weight: 800;
            cursor: pointer;
            transition: .15s;
        }

        .key:hover {
            background: rgba(255, 255, 255, .24);
        }

        .key.wide {
            min-width: 86px;
        }

        .key-absent {
            background: #3a3a44;
        }

        .key-present {
            background: #facc15;
            color: #000;
        }

        .key-fixed {
            background: #ef4444;
            color: #fff;
        }

        .hint {
            margin-top: 5px;
            text-align: center;
            font-size: 11px;
            font-weight: 700;
            opacity: .55;
        }

        .error {
            text-align: center;
            color: #ff7070;
            font-size: 13px;
            font-weight: 800;
            margin-bottom: 4px;
        }

        .result-box {
            margin-top: 6px;
            padding: 10px 16px;
            border-radius: 14px;
            font-size: 13px;
            font-weight: 800;
            text-align: center;
        }

        .result-box.win {
            color: #86efac;
            background: rgba(34, 197, 94, .12);
            border: 1px solid rgba(34, 197, 94, .35);
        }

        .result-box.lose {
            color: #fca5a5;
            background: rgba(239, 68, 68, .12);
            border: 1px solid rgba(239, 68, 68, .35);
        }

        .side-tools {
            position: fixed;
            right: 28px;
            top: 50%;
            transform: translateY(-50%);
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .tool {
            position: relative;
        }

        .tool-btn {
            width: 46px;
            height: 46px;
            border-radius: 999px;
            border: 1px solid rgba(255, 255, 255, .16);
            background: rgba(255, 255, 255, .09);
            color: white;
            font-size: 20px;
            font-weight: 800;
            cursor: pointer;
            backdrop-filter: blur(18px);
        }

        .tool-card {
            position: absolute;
            right: 58px;
            top: 50%;
            width: 320px;
            padding: 16px;
            border-radius: 20px;
            background: rgba(18, 18, 26, .88);
            border: 1px solid rgba(255, 255, 255, .12);
            backdrop-filter: blur(22px);
            transform: translateY(-50%) translateX(12px);
            opacity: 0;
            pointer-events: none;
            transition: .25s ease;
        }

        .tool:hover .tool-card {
            opacity: 1;
            transform: translateY(-50%) translateX(0);
        }

        .tool-card h3 {
            margin: 0 0 12px;
            font-size: 18px;
            font-weight: 800;
        }

        .player-line {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            padding: 10px 0;
            border-top: 1px solid rgba(255, 255, 255, .08);
            font-weight: 800;
        }

        .player-line:first-of-type {
            border-top: 0;
        }

        .muted {
            opacity: .65;
        }

        @media (max-height: 720px) {
            .tile {
                width: 46px;
                height: 46px;
                font-size: 20px;
            }

            .key {
                height: 40px;
                min-width: 40px;
                font-size: 14px;
            }

            .game-title {
                font-size: 24px;
            }
        }

        @media (max-width: 850px) {
            body {
                overflow-y: auto;
                height: auto;
            }

            .game {
                min-height: calc(100dvh - 52px);
                height: auto;
            }

            .side-tools {
                position: static;
                transform: none;
                flex-direction: row;
                margin-top: 10px;
            }

            .tool-card {
                right: auto;
                left: 0;
                top: 56px;
                transform: translateY(0);
            }

            .tool:hover .tool-card {
                transform: translateY(0);
            }
        }

        .nav {
            flex-wrap: wrap;
        }

        @media (max-width: 760px) {
            body {
                height: auto;
                min-height: 100dvh;
                overflow-y: auto;
                overflow-x: hidden;
            }

            .nav {
                height: auto;
                padding: 16px 18px;
                gap: 10px;
            }

            .logo {
                font-size: 18px;
            }

            .nav-links {
                gap: 10px;
                flex-wrap: wrap;
                justify-content: flex-end;
            }

            .nav-links a,
            .logout-btn {
                font-size: 11px;
            }

            .game {
                height: auto;
                min-height: calc(100dvh - 56px);
                justify-content: flex-start;
                gap: 10px;
                padding: 12px 10px 28px;
            }

            .game-title {
                font-size: 24px;
            }

            .game-subtitle,
            .debug-target {
                font-size: 11px;
            }

            .mini-pill {
                padding: 6px 10px;
                font-size: 11px;
            }

            .board {
                width: 100%;
                gap: 6px;
            }

            .row {
                gap: 5px;
                max-width: 100%;
            }

            .tile {
                width: clamp(36px, 11vw, 46px);
                height: clamp(36px, 11vw, 46px);
                border-radius: 9px;
                font-size: clamp(16px, 5vw, 20px);
            }

            .keyboard {
                width: 100%;
                max-width: 390px;
            }

            .kbd-row {
                gap: 4px;
                margin-bottom: 5px;
            }

            .key {
                height: 38px;
                min-width: 30px;
                padding: 0 7px;
                border-radius: 8px;
                font-size: 12px;
            }

            .key.wide {
                min-width: 58px;
                padding: 0 8px;
            }

            .hint {
                font-size: 10px;
                max-width: 300px;
                margin-left: auto;
                margin-right: auto;
                line-height: 1.3;
            }

            .side-tools {
                position: static;
                transform: none;
                flex-direction: row;
                justify-content: center;
                margin-top: 8px;
                z-index: 50;
            }

            .tool-btn {
                width: 40px;
                height: 40px;
                font-size: 18px;
            }

            .tool-card {
                position: fixed;
                left: 14px;
                right: 14px;
                bottom: 18px;
                top: auto;
                width: auto;
                max-height: 55vh;
                overflow-y: auto;
                transform: translateY(12px);
                z-index: 999;
            }

            .tool:hover .tool-card,
            .tool:focus-within .tool-card {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 420px) {
            .tile {
                width: clamp(34px, 10.5vw, 42px);
                height: clamp(34px, 10.5vw, 42px);
            }

            .key {
                min-width: 28px;
                height: 36px;
                font-size: 11px;
                padding: 0 6px;
            }

            .key.wide {
                min-width: 54px;
            }
        }
    </style>
</head>

<body>

    <div class="nav">
        <a href="{{ route('dashboard') }}" class="logo">AVOIDLE</a>

        <div class="nav-links">
            <a href="{{ route('battle.show', $room) }}">Sala</a>
            <a href="{{ route('dashboard') }}">Dashboard</a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="logout-btn">Cerrar sesión</button>
            </form>
        </div>
    </div>

    <main class="game">

        <div class="game-header">
            <h1 class="game-title">
                Battle <span>1v1</span>
            </h1>

            <div class="game-subtitle">
                Sala {{ $room->code }} · {{ $length }} letras · {{ $game->attempts_count }}/6 intentos
            </div>

            <div class="debug-target">
                Palabra secreta: {{ strtoupper($target) }}
            </div>

            <div class="battle-info">
                <div class="mini-pill">
                    Tú: {{ auth()->user()->name }}
                </div>

                <div class="mini-pill">
                    Estado: {{ $game->status }}
                </div>
            </div>

            @if ($game->status === 'won')
            <div class="result-box win">
                Has sobrevivido a la batalla.
            </div>
            @endif

            @if ($game->status === 'lost')
            <div class="result-box lose">
                Has perdido. La palabra era {{ strtoupper($target) }}.
            </div>
            @endif
        </div>

        <section class="board"
            data-length="{{ $length }}"
            data-finished="{{ $isFinished ? '1' : '0' }}">

            @for ($r = 0; $r < 6; $r++)
                @php
                $attempt=$attempts[$r] ?? null;
                $word=$attempt?->attempt_word ?? '';
                $feedback = $attempt?->feedback ?? [];
                $chars = mb_str_split(str_pad($word, $length, ' '));
                @endphp

                <div class="row">
                    @for ($c = 0; $c < $length; $c++)
                        @php
                        $ch=trim($chars[$c] ?? '' );
                        $state=$feedback[$c] ?? null;
                        @endphp

                        <div class="tile {{ $ch === '' ? 'empty' : '' }} {{ $state ? 'tile-' . $state : '' }}">
                        {{ $ch }}
                </div>
                @endfor
                </div>
                @endfor
        </section>

        <section class="keyboard">
            <div class="kbd {{ $isFinished ? 'disabled' : '' }}">

                <form method="POST"
                    action="{{ route('battle.guess', $room) }}"
                    id="guessForm">
                    @csrf
                    <input type="hidden" name="guess" id="guessInput">
                </form>

                <div class="kbd-row">
                    @foreach (mb_str_split('QWERTYUIOP') as $letter)
                    @php
                    $lower = mb_strtolower($letter);
                    $keyClass = '';

                    if (in_array($lower, $constraints['forbidden_letters'] ?? [], true)) $keyClass = 'key-absent';
                    if (in_array($lower, $constraints['required_letters'] ?? [], true)) $keyClass = 'key-present';
                    if (in_array($lower, array_values($constraints['fixed_positions'] ?? []), true)) $keyClass = 'key-fixed';
                    @endphp

                    <button class="key {{ $keyClass }}"
                        type="button"
                        onclick="addLetter('{{ $letter }}')">
                        {{ $letter }}
                    </button>
                    @endforeach
                </div>

                <div class="kbd-row">
                    @foreach (mb_str_split('ASDFGHJKLÑ') as $letter)
                    @php
                    $lower = mb_strtolower($letter);
                    $keyClass = '';

                    if (in_array($lower, $constraints['forbidden_letters'] ?? [], true)) $keyClass = 'key-absent';
                    if (in_array($lower, $constraints['required_letters'] ?? [], true)) $keyClass = 'key-present';
                    if (in_array($lower, array_values($constraints['fixed_positions'] ?? []), true)) $keyClass = 'key-fixed';
                    @endphp

                    <button class="key {{ $keyClass }}"
                        type="button"
                        onclick="addLetter('{{ $letter }}')">
                        {{ $letter }}
                    </button>
                    @endforeach
                </div>

                <div class="kbd-row">
                    <button class="key wide" type="button" onclick="submitGuess()">
                        ENTER
                    </button>

                    @foreach (mb_str_split('ZXCVBNM') as $letter)
                    @php
                    $lower = mb_strtolower($letter);
                    $keyClass = '';

                    if (in_array($lower, $constraints['forbidden_letters'] ?? [], true)) $keyClass = 'key-absent';
                    if (in_array($lower, $constraints['required_letters'] ?? [], true)) $keyClass = 'key-present';
                    if (in_array($lower, array_values($constraints['fixed_positions'] ?? []), true)) $keyClass = 'key-fixed';
                    @endphp

                    <button class="key {{ $keyClass }}"
                        type="button"
                        onclick="addLetter('{{ $letter }}')">
                        {{ $letter }}
                    </button>
                    @endforeach

                    <button class="key wide" type="button" onclick="removeLetter()">
                        ⌫
                    </button>
                </div>

                @if ($errors->any())
                <div class="error">
                    {{ $errors->first('guess') }}
                </div>
                @endif

                <div class="hint">
                    Escribe con el teclado o haz clic · ENTER para enviar · ⌫ para borrar
                </div>

            </div>
        </section>

        <div class="side-tools">
            <div class="tool">
                <button class="tool-btn" type="button">i</button>

                <div class="tool-card">
                    <h3>Estado de la batalla</h3>

                    @foreach ($room->players as $player)
                    <div class="player-line">
                        <span>{{ $player->user->name }}</span>

                        <span class="muted">
                            @if ($player->game)
                            {{ $player->game->attempts_count }}/6 · {{ $player->game->status }}
                            @else
                            esperando
                            @endif
                        </span>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="tool">
                <button class="tool-btn" type="button">?</button>

                <div class="tool-card">
                    <h3>Reglas Battle</h3>

                    <p class="muted">
                        Ambos jugadores compiten con la misma palabra secreta.
                        Gana quien sobreviva sin descubrirla. Si ambos terminan,
                        gana quien consiga mejor resultado.
                    </p>
                </div>
            </div>
        </div>

    </main>

    <script>
        const container = document.querySelector('[data-length]');
        const WORD_LENGTH = parseInt(container.dataset.length, 10);
        const GAME_FINISHED = container.dataset.finished === '1';
        const attemptCount = {{ count($attempts) }};
        let current = "";

        function sync() {
            document.getElementById('guessInput').value = current;
            paintCurrentRow();
        }

        function paintCurrentRow() {
            const rows = document.querySelectorAll('.board .row');
            const activeRow = rows[attemptCount];

            if (!activeRow) return;

            const tiles = activeRow.querySelectorAll('.tile');

            for (let i = 0; i < WORD_LENGTH; i++) {
                const char = current[i] ? current[i].toUpperCase() : '';

                tiles[i].textContent = char;

                if (char === '') {
                    tiles[i].classList.add('empty');
                } else {
                    tiles[i].classList.remove('empty');
                }
            }
        }

        function addLetter(letter) {
            if (GAME_FINISHED) return;

            if (current.length < WORD_LENGTH) {
                current += letter.toLowerCase();
                sync();
            }
        }

        function removeLetter() {
            if (GAME_FINISHED) return;

            current = current.slice(0, -1);
            sync();
        }

        function submitGuess() {
            if (GAME_FINISHED) return;

            if (current.length === WORD_LENGTH) {
                document.getElementById('guessForm').submit();
            }
        }

        document.addEventListener('keydown', (e) => {
            if (GAME_FINISHED) return;

            const key = e.key;

            if (/^[a-zñ]$/i.test(key)) {
                addLetter(key);
                return;
            }

            if (key === 'Backspace') {
                e.preventDefault();
                removeLetter();
                return;
            }

            if (key === 'Enter') {
                e.preventDefault();
                submitGuess();
                return;
            }
        });

        paintCurrentRow();
    </script>

</body>

</html>