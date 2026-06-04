<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Sala Battle - Avoidle</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @if (in_array($room->status, ['waiting', 'active']))
        <meta http-equiv="refresh" content="3">
    @endif

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: Inter, system-ui;
            color: white;
            background:
                radial-gradient(circle at 70% 30%, rgba(255, 120, 0, .22), transparent 40%),
                radial-gradient(circle at 20% 80%, rgba(120, 0, 255, .22), transparent 40%),
                #09090f;
        }

        .nav {
            min-height: 72px;
            padding: 0 42px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            flex-wrap: wrap;
        }

        .logo {
            color: white;
            text-decoration: none;
            font-size: 24px;
            font-weight: 800;
        }

        .nav-links {
            display: flex;
            gap: 28px;
            align-items: center;
            flex-wrap: wrap;
        }

        .nav-links a,
        .logout-btn {
            color: white;
            text-decoration: none;
            font-weight: 700;
            opacity: .8;
            background: none;
            border: none;
            cursor: pointer;
            font-size: 15px;
        }

        .page {
            max-width: 1050px;
            margin: 0 auto;
            padding: 30px 24px 50px;
        }

        .title {
            text-align: center;
            font-size: clamp(42px, 6vw, 54px);
            font-weight: 800;
            margin-bottom: 8px;
            line-height: 1;
        }

        .title span {
            color: #ff5b00;
        }

        .subtitle {
            text-align: center;
            opacity: .72;
            font-weight: 700;
            margin-bottom: 34px;
            line-height: 1.4;
        }

        .room-code {
            color: #ff5b00;
            font-weight: 800;
        }

        .panel {
            border-radius: 28px;
            padding: 30px;
            background: rgba(255, 255, 255, .05);
            backdrop-filter: blur(18px);
            border: 1px solid rgba(255, 255, 255, .08);
            box-shadow: 0 0 60px rgba(255, 120, 0, .16);
        }

        .grid,
        .results-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 22px;
            margin-bottom: 28px;
        }

        .player-card,
        .result-card {
            border-radius: 22px;
            padding: 24px;
            background: rgba(255, 255, 255, .06);
            border: 1px solid rgba(255, 255, 255, .08);
        }

        .player-name {
            font-size: 26px;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .player-status,
        .result-status {
            font-weight: 800;
            opacity: .9;
            margin-bottom: 12px;
        }

        .ready,
        .won {
            color: #22c55e;
        }

        .waiting {
            color: #facc15;
        }

        .lost {
            color: #f87171;
        }

        .empty {
            opacity: .55;
            font-weight: 700;
        }

        .result-line {
            margin-top: 8px;
            font-weight: 700;
            opacity: .82;
        }

        .actions {
            display: flex;
            justify-content: center;
            gap: 16px;
            margin-top: 28px;
            flex-wrap: wrap;
        }

        .btn {
            padding: 15px 28px;
            border-radius: 16px;
            border: none;
            background: linear-gradient(90deg, #ff6a00, #ff2e00);
            color: white;
            font-weight: 800;
            cursor: pointer;
            font-size: 16px;
            text-decoration: none;
            display: inline-block;
        }

        .btn.secondary {
            background: rgba(255, 255, 255, .08);
            border: 1px solid rgba(255, 255, 255, .12);
        }

        .info {
            text-align: center;
            opacity: .72;
            font-weight: 700;
            line-height: 1.6;
        }

        .active-box {
            text-align: center;
            padding: 22px;
            border-radius: 20px;
            background: rgba(34, 197, 94, .12);
            border: 1px solid rgba(34, 197, 94, .35);
            color: #86efac;
            font-weight: 800;
            margin-top: 24px;
            margin-bottom: 24px;
        }

        .waiting-box {
            text-align: center;
            padding: 22px;
            border-radius: 20px;
            background: rgba(250, 204, 21, .12);
            border: 1px solid rgba(250, 204, 21, .35);
            color: #fde68a;
            font-weight: 800;
            margin-top: 24px;
            margin-bottom: 24px;
        }

        .finish-box {
            text-align: center;
            padding: 22px;
            border-radius: 20px;
            background: rgba(255, 255, 255, .08);
            border: 1px solid rgba(255, 255, 255, .12);
            font-weight: 800;
            margin-top: 24px;
            margin-bottom: 24px;
        }

        @media (max-width: 760px) {
            .grid,
            .results-grid {
                grid-template-columns: 1fr;
            }

            .nav {
                height: auto;
                padding: 16px 18px;
            }

            .logo {
                font-size: 18px;
            }

            .nav-links {
                gap: 12px;
                justify-content: flex-end;
            }

            .nav-links a,
            .logout-btn {
                font-size: 12px;
            }

            .page {
                padding: 18px 14px 34px;
            }

            .panel {
                padding: 20px;
                border-radius: 24px;
            }

            .player-card,
            .result-card {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

    @php
        $currentPlayer = $room->players->firstWhere('user_id', auth()->id());
        $currentGame = $currentPlayer?->game;

        $currentFinished = $currentGame && in_array($currentGame->status, ['won', 'lost'], true);

        $allFinished = $room->players->every(function ($player) {
            return $player->game && in_array($player->game->status, ['won', 'lost'], true);
        });
    @endphp

    <div class="nav">
        <a href="{{ route('dashboard') }}" class="logo">AVOIDLE</a>

        <div class="nav-links">
            <a href="{{ route('battle.index') }}">Battle</a>
            <a href="{{ route('dashboard') }}">Dashboard</a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="logout-btn" type="submit">Cerrar sesión</button>
            </form>
        </div>
    </div>

    <main class="page">

        <div class="title">
            Sala <span>Battle</span>
        </div>

        <div class="subtitle">
            Código de sala:
            <span class="room-code">{{ $room->code }}</span>
            · {{ $room->word_length }} letras
            · Estado:
            @if ($room->status === 'waiting')
                esperando
            @elseif ($room->status === 'active')
                en curso
            @else
                finalizada
            @endif
        </div>

        <div class="panel">

            @if ($room->status === 'waiting')

                <div class="grid">
                    @foreach ($room->players as $player)
                        <div class="player-card">
                            <div class="player-name">
                                {{ $player->user->name }}
                            </div>

                            <div class="player-status {{ $player->ready ? 'ready' : 'waiting' }}">
                                {{ $player->ready ? 'Listo' : 'Esperando' }}
                            </div>
                        </div>
                    @endforeach

                    @for ($i = $room->players->count(); $i < 2; $i++)
                        <div class="player-card empty">
                            Esperando jugador...
                        </div>
                    @endfor
                </div>

                <div class="info">
                    Cuando los dos jugadores estén listos, la batalla empezará automáticamente.
                </div>

                <div class="actions">
                    @if ($currentPlayer)
                        <form method="POST" action="{{ route('battle.ready', $room) }}">
                            @csrf
                            <button class="btn" type="submit">
                                {{ $currentPlayer->ready ? 'Cancelar listo' : 'Estoy listo' }}
                            </button>
                        </form>
                    @endif

                    <a href="{{ route('battle.index') }}" class="btn secondary">
                        Volver
                    </a>
                </div>

            @elseif ($room->status === 'active')

                <div class="results-grid">
                    @foreach ($room->players as $player)
                        @php
                            $playerGame = $player->game;
                            $playerFinished = $playerGame && in_array($playerGame->status, ['won', 'lost'], true);
                            $seconds = $player->time_seconds ?? 0;
                            $timeFormatted = gmdate('H:i:s', $seconds);
                        @endphp

                        <div class="result-card">
                            <div class="player-name">
                                {{ $player->user->name }}
                            </div>

                            @if ($playerFinished)
                                <div class="result-status {{ $playerGame->status === 'won' ? 'won' : 'lost' }}">
                                    {{ $playerGame->status === 'won' ? 'Superado' : 'Perdido' }}
                                </div>

                                <div class="result-line">
                                    Intentos: {{ $playerGame->attempts_count }}/6
                                </div>

                                <div class="result-line">
                                    Tiempo: {{ $timeFormatted }}
                                </div>

                                <div class="result-line">
                                    Puntos: {{ $playerGame->result?->score ?? 0 }}
                                </div>
                            @else
                                <div class="result-status waiting">
                                    Jugando...
                                </div>

                                <div class="result-line">
                                    Intentos: {{ $playerGame?->attempts_count ?? 0 }}/6
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>

                @if ($currentFinished && !$allFinished)

                    <div class="waiting-box">
                        Has terminado tu partida. Esperando a que el rival finalice...
                    </div>

                    <div class="actions">
                        <a href="{{ route('battle.index') }}" class="btn secondary">
                            Volver
                        </a>
                    </div>

                @else

                    <div class="active-box">
                        La batalla ha empezado.
                    </div>

                    <div class="actions">
                        <a href="{{ route('battle.play', $room) }}" class="btn">
                            Entrar a batalla
                        </a>

                        <a href="{{ route('battle.index') }}" class="btn secondary">
                            Volver
                        </a>
                    </div>

                @endif

            @else

                <div class="finish-box">
                    Batalla finalizada
                </div>

                <div class="results-grid">
                    @foreach ($room->players as $player)
                        @php
                            $playerGame = $player->game;
                            $seconds = $player->time_seconds ?? 0;
                            $timeFormatted = gmdate('H:i:s', $seconds);
                        @endphp

                        <div class="result-card">
                            <div class="player-name">
                                {{ $player->user->name }}
                            </div>

                            <div class="result-status {{ $playerGame?->status === 'won' ? 'won' : 'lost' }}">
                                @if ($playerGame?->status === 'won')
                                    Superado
                                @elseif ($playerGame?->status === 'lost')
                                    Perdido
                                @else
                                    Sin resultado
                                @endif
                            </div>

                            <div class="result-line">
                                Intentos: {{ $playerGame?->attempts_count ?? 0 }}/6
                            </div>

                            <div class="result-line">
                                Tiempo: {{ $timeFormatted }}
                            </div>

                            <div class="result-line">
                                Puntos: {{ $playerGame?->result?->score ?? 0 }}
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="info">
                    Palabra secreta: <strong>{{ strtoupper($room->word?->word) }}</strong>
                </div>

                <div class="actions">
                    <a href="{{ route('battle.index') }}" class="btn">
                        Volver a Battle
                    </a>

                    <a href="{{ route('dashboard') }}" class="btn secondary">
                        Dashboard
                    </a>
                </div>

            @endif

        </div>

    </main>

</body>

</html>