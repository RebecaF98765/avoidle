<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daily - Avoidle</title>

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
            gap: 14px;
            padding-bottom: 24px;
            position: relative;
        }

        .game-header {
            text-align: center;
            margin-bottom: 4px;
        }

        .game-title {
            margin: 0;
            font-size: 28px;
            font-weight: 800;
            line-height: 1;
        }

        .game-title span {
            background: linear-gradient(90deg, #ff6a00, #ff2e00);
            -webkit-background-clip: text;
            color: transparent;
        }

        .game-subtitle {
            margin-top: 6px;
            font-size: 13px;
            font-weight: 700;
            opacity: .7;
        }

        .debug-target {
            margin-top: 4px;
            font-size: 12px;
            font-weight: 800;
            color: #ff8a3d;
            opacity: .9;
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

        .status-box {
            margin-top: 4px;
            font-size: 12px;
            font-weight: 800;
        }

        .status-box.win {
            color: #86efac;
        }

        .status-box.lose {
            color: #fca5a5;
        }

        .floating-tools {
            position: fixed;
            right: 30px;
            top: 50%;
            transform: translateY(-50%);
            display: flex;
            flex-direction: column;
            gap: 12px;
            z-index: 20;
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
            width: 300px;
            padding: 16px;
            border-radius: 20px;
            background: rgba(18, 18, 26, .84);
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
            font-size: 19px;
            font-weight: 800;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px;
        }

        .stat {
            padding: 10px;
            border-radius: 14px;
            background: rgba(255, 255, 255, .08);
        }

        .stat .k {
            font-size: 11px;
            opacity: .65;
            font-weight: 700;
        }

        .stat .v {
            margin-top: 3px;
            font-size: 18px;
            font-weight: 800;
        }

        .rule-line {
            display: flex;
            align-items: center;
            gap: 9px;
            margin-bottom: 10px;
            font-size: 13px;
            line-height: 1.35;
            opacity: .85;
        }

        .rule-dot {
            width: 12px;
            height: 12px;
            border-radius: 4px;
            flex-shrink: 0;
        }

        .rule-dot.absent {
            background: #3a3a44;
        }

        .rule-dot.present {
            background: #facc15;
        }

        .rule-dot.fixed {
            background: #ef4444;
        }

        .constraint-label {
            margin-top: 12px;
            margin-bottom: 6px;
            font-size: 11px;
            font-weight: 800;
            opacity: .65;
            text-transform: uppercase;
        }

        .chips {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }

        .chip {
            padding: 6px 9px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 800;
            background: rgba(255, 255, 255, .1);
        }

        .chip.absent {
            background: #3a3a44;
        }

        .chip.present {
            background: #facc15;
            color: #000;
        }

        .chip.fixed {
            background: #ef4444;
        }

        .chip.muted {
            opacity: .55;
        }

        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, .58);
            backdrop-filter: blur(12px);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 999;
        }

        .result-modal {
            width: min(460px, 92vw);
            padding: 30px;
            border-radius: 28px;
            background: rgba(20, 20, 28, .94);
            border: 1px solid rgba(255, 255, 255, .12);
            box-shadow: 0 0 70px rgba(255, 90, 0, .28);
            text-align: center;
            animation: popIn .25s ease;
        }

        @keyframes popIn {
            from {
                transform: scale(.92);
                opacity: 0;
            }

            to {
                transform: scale(1);
                opacity: 1;
            }
        }

        .modal-title {
            font-size: 32px;
            font-weight: 800;
            margin-bottom: 12px;
        }

        .modal-title.win {
            color: #86efac;
        }

        .modal-title.lose {
            color: #fca5a5;
        }

        .modal-word {
            font-size: 15px;
            opacity: .85;
            font-weight: 700;
            margin-bottom: 22px;
        }

        .modal-word span {
            color: #ff5b00;
            font-weight: 800;
        }

        .modal-stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            margin-bottom: 22px;
        }

        .modal-stat {
            padding: 16px 10px;
            border-radius: 18px;
            background: rgba(255, 255, 255, .07);
            border: 1px solid rgba(255, 255, 255, .08);
        }

        .modal-stat strong {
            display: block;
            font-size: 22px;
            font-weight: 800;
            color: white;
        }

        .modal-stat span {
            display: block;
            margin-top: 6px;
            font-size: 12px;
            opacity: .65;
            font-weight: 700;
        }

        .modal-message {
            font-size: 14px;
            opacity: .82;
            font-weight: 700;
            margin-bottom: 24px;
            line-height: 1.4;
        }

        .modal-actions {
            display: flex;
            gap: 12px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .modal-btn {
            padding: 13px 20px;
            border-radius: 14px;
            border: none;
            background: linear-gradient(90deg, #ff6a00, #ff2e00);
            color: white;
            font-weight: 800;
            text-decoration: none;
            cursor: pointer;
        }

        .modal-btn.secondary {
            background: rgba(255, 255, 255, .08);
            border: 1px solid rgba(255, 255, 255, .12);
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

        @media (max-width: 760px) {
            body {
                height: auto;
                min-height: 100dvh;
                overflow-y: auto;
            }

            .game {
                height: auto;
                min-height: calc(100dvh - 52px);
                padding: 20px 14px 30px;
            }

            .floating-tools {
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

            .modal-stats {
                grid-template-columns: 1fr;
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
                gap: 12px;
                flex-wrap: wrap;
                justify-content: flex-end;
            }

            .nav-links a,
            .logout-btn {
                font-size: 12px;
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

            .game-subtitle {
                font-size: 12px;
            }

            .debug-target {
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
                width: clamp(38px, 11.5vw, 46px);
                height: clamp(38px, 11.5vw, 46px);
                border-radius: 9px;
                font-size: clamp(16px, 5vw, 20px);
            }

            .keyboard {
                width: 100%;
                max-width: 390px;
                margin-top: 4px;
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
                min-width: 62px;
                padding: 0 8px;
            }

            .hint {
                font-size: 10px;
                max-width: 300px;
                margin-left: auto;
                margin-right: auto;
                line-height: 1.3;
            }

            .floating-tools {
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

            .stats-grid {
                grid-template-columns: 1fr 1fr;
            }

            .modal-stats {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 420px) {
            .tile {
                width: clamp(35px, 11vw, 42px);
                height: clamp(35px, 11vw, 42px);
            }

            .key {
                min-width: 28px;
                height: 36px;
                font-size: 11px;
                padding: 0 6px;
            }

            .key.wide {
                min-width: 56px;
            }
        }
    </style>
</head>

<body>

    @php
    $isFinished = in_array($game?->status, ['won', 'lost'], true);
    @endphp

    <div class="nav">
        <a href="{{ url('/') }}" class="logo">AVOIDLE</a>

        <div class="nav-links">
            <a href="{{ route('dashboard') }}">Dashboard</a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="logout-btn">Cerrar sesión</button>
            </form>
        </div>
    </div>

    <main class="game">

        <div class="game-header">
            <h1 class="game-title">Daily <span>Challenge</span></h1>

            <div class="game-subtitle">
                {{ \Carbon\Carbon::parse($date)->format('d/m/Y') }}
                · {{ $length }} letras
                · {{ count($attempts) }}/6 intentos
            </div>

            <div class="debug-target">
                Palabra del día: {{ strtoupper($target) }}
            </div>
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
                    action="{{ route('daily.guess') }}"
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
                    <button class="key wide"
                        type="button"
                        onclick="submitGuess()">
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

                    <button class="key wide"
                        type="button"
                        onclick="removeLetter()">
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

        <div class="floating-tools">

            <div class="tool">
                <button class="tool-btn" type="button">i</button>

                <div class="tool-card">
                    <h3>Partida</h3>

                    <div class="stats-grid">
                        <div class="stat">
                            <div class="k">Modo</div>
                            <div class="v">Daily</div>
                        </div>

                        <div class="stat">
                            <div class="k">Letras</div>
                            <div class="v">{{ $length }}</div>
                        </div>

                        <div class="stat">
                            <div class="k">Intentos</div>
                            <div class="v">{{ count($attempts) }}/6</div>
                        </div>

                        <div class="stat">
                            <div class="k">Estado</div>
                            <div class="v">
                                @if ($game?->status === 'won')
                                Ganado
                                @elseif ($game?->status === 'lost')
                                Perdido
                                @else
                                Activo
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tool">
                <button class="tool-btn" type="button">?</button>

                <div class="tool-card">
                    <h3>Instrucciones</h3>

                    <div class="rule-line">
                        <span class="rule-dot absent"></span>
                        <span>Gris: letra prohibida.</span>
                    </div>

                    <div class="rule-line">
                        <span class="rule-dot present"></span>
                        <span>Amarillo: letra obligatoria.</span>
                    </div>

                    <div class="rule-line">
                        <span class="rule-dot fixed"></span>
                        <span>Rojo: posición fija.</span>
                    </div>

                    <div class="constraint-label">Fijas</div>

                    <div class="chips">
                        @if (!empty($constraints['fixed_positions']))
                        @foreach ($constraints['fixed_positions'] as $position => $letter)
                        <span class="chip fixed">
                            {{ $position + 1 }}: {{ strtoupper($letter) }}
                        </span>
                        @endforeach
                        @else
                        <span class="chip muted">Ninguna</span>
                        @endif
                    </div>

                    <div class="constraint-label">Obligatorias</div>

                    <div class="chips">
                        @if (!empty($constraints['required_letters']))
                        @foreach ($constraints['required_letters'] as $letter)
                        <span class="chip present">
                            {{ strtoupper($letter) }}
                        </span>
                        @endforeach
                        @else
                        <span class="chip muted">Ninguna</span>
                        @endif
                    </div>

                    <div class="constraint-label">Prohibidas</div>

                    <div class="chips">
                        @if (!empty($constraints['forbidden_letters']))
                        @foreach ($constraints['forbidden_letters'] as $letter)
                        <span class="chip absent">
                            {{ strtoupper($letter) }}
                        </span>
                        @endforeach
                        @else
                        <span class="chip muted">Ninguna</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        @if ($isFinished)
        @php
        $seconds = 0;

        if ($game?->started_at && $game?->finished_at) {
        $seconds = abs($game->started_at->diffInSeconds($game->finished_at));
        }

        $seconds = (int) round($seconds);
        $hours = floor($seconds / 3600);
        $minutes = floor(($seconds % 3600) / 60);
        $secs = $seconds % 60;

        $timeFormatted = sprintf('%02d:%02d:%02d', $hours, $minutes, $secs);
        $score = $game?->status === 'won' ? 100 : 0;
        @endphp

        <div class="modal-overlay" id="resultModal">
            <div class="result-modal">

                <div class="modal-title {{ $game?->status === 'won' ? 'win' : 'lose' }}">
                    {{ $game?->status === 'won' ? 'Reto superado' : 'Partida perdida' }}
                </div>

                <div class="modal-word">
                    Palabra secreta:
                    <span>{{ strtoupper($target) }}</span>
                </div>

                <div class="modal-stats">
                    <div class="modal-stat">
                        <strong>{{ count($attempts) }}/6</strong>
                        <span>Intentos</span>
                    </div>

                    <div class="modal-stat">
                        <strong>{{ $timeFormatted }}</strong>
                        <span>Tiempo</span>
                    </div>

                    <div class="modal-stat">
                        <strong>{{ $score }}</strong>
                        <span>Puntos</span>
                    </div>
                </div>

                <div class="modal-message">
                    @if ($game?->status === 'won')
                    Has sobrevivido sin descubrir la palabra secreta.
                    @else
                    Has descubierto la palabra secreta y has perdido.
                    @endif
                </div>

                <div class="modal-actions">
                    <a href="{{ route('ranking.index') }}" class="modal-btn">
                        Ver ranking
                    </a>

                    <button class="modal-btn secondary" type="button" onclick="closeResultModal()">
                        Cerrar
                    </button>
                </div>

            </div>
        </div>
        @endif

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

        function closeResultModal() {
            const modal = document.getElementById('resultModal');

            if (modal) {
                modal.style.display = 'none';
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