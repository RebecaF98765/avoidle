<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Sala Battle - Avoidle</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @if ($room->status === 'waiting')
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
                radial-gradient(circle at 70% 30%, rgba(255, 120, 0, 0.22), transparent 40%),
                radial-gradient(circle at 20% 80%, rgba(120, 0, 255, 0.22), transparent 40%),
                #09090f;
        }

        .nav {
            height: 72px;
            padding: 0 42px;
            display: flex;
            align-items: center;
            justify-content: space-between;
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
        }

        .page {
            max-width: 1050px;
            margin: 0 auto;
            padding: 30px 24px 50px;
        }

        .title {
            text-align: center;
            font-size: 54px;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .title span {
            color: #ff5b00;
        }

        .subtitle {
            text-align: center;
            opacity: .7;
            font-weight: 700;
            margin-bottom: 34px;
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
            opacity: .8;
            margin-bottom: 12px;
        }

        .ready {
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

        @media (max-width: 760px) {

            .grid,
            .results-grid {
                grid-template-columns: 1fr;
            }

            .title {
                font-size: 40px;
            }

            .nav {
                padding: 0 20px;
            }

            .nav-links {
                gap: 14px;
            }
        }

        .nav {
            flex-wrap: wrap;
        }

        @media (max-width: 760px) {
            body {
                overflow-x: hidden;
            }

            .nav {
                height: auto;
                padding: 16px 18px;
                gap: 10px;
                align-items: center;
            }

            .logo {
                font-size: 18px;
            }

            .nav-links {
                gap: 10px;
                flex-wrap: wrap;
                justify-content: flex-end;
                max-width: 180px;
            }

            .nav-links a,
            .logout-btn {
                font-size: 11px;
                text-align: right;
            }

            .page {
                padding: 18px 14px 34px;
            }

            .title {
                font-size: 38px;
                line-height: 1;
                margin-top: 12px;
            }

            .subtitle {
                font-size: 14px;
                line-height: 1.35;
                max-width: 310px;
                margin-left: auto;
                margin-right: auto;
                margin-bottom: 24px;
            }

            .panel {
                padding: 20px 18px;
                border-radius: 24px;
            }

            .grid,
            .results-grid {
                grid-template-columns: 1fr;
                gap: 16px;
                margin-bottom: 20px;
            }

            .player-card,
            .result-card {
                padding: 20px;
                border-radius: 20px;
            }

            .player-name {
                font-size: 24px;
            }

            .active-box {
                padding: 18px;
                border-radius: 18px;
                margin-top: 18px;
                margin-bottom: 18px;
                font-size: 14px;
            }

            .info {
                font-size: 14px;
                line-height: 1.4;
            }

            .actions {
                gap: 12px;
                margin-top: 22px;
            }

            .btn {
                width: 100%;
                text-align: center;
                padding: 14px 18px;
                font-size: 15px;
            }
        }

        @media (max-width: 420px) {
            .title {
                font-size: 34px;
            }

            .panel {
                padding: 18px 14px;
            }

            .player-name {
                font-size: 22px;
            }

            .result-line {
                font-size: 14px;
            }
        }
    </style>
</head>

<body>

    <div class="nav">
        <a href="{{ route('dashboard') }}" class="logo">AVOIDLE</a>

        <div class="nav-links">
            <a href="{{ route('battle.index') }}">Battle</a>
            <a href="{{ route('dashboard') }}">Dashboard</a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="logout-btn">Cerrar sesión</button>
            </form>
        </div>
    </div>

    <div class="page">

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

            @if ($room->status !== 'finished')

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

        @if ($room->status === 'waiting')

        <div class="info">
            Cuando haya 2 jugadores y ambos estén listos,
            la batalla empezará automáticamente.
        </div>

        <div class="actions">
            <form method="POST" action="{{ route('battle.ready', $room) }}">
                @csrf

                @php
                $currentPlayer = $room->players->firstWhere('user_id', auth()->id());
                @endphp

                <button class="btn">
                    {{ $currentPlayer?->ready ? 'Cancelar listo' : 'Estoy listo' }}
                </button>
            </form>

            <a href="{{ route('battle.index') }}" class="btn secondary">
                Volver
            </a>
        </div>

        @elseif ($room->status === 'active')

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

        <div class="active-box">
            Batalla finalizada
        </div>

        <div class="results-grid">
            @foreach ($room->players as $player)
            <div class="result-card">
                <div class="player-name">
                    {{ $player->user->name }}
                </div>

                <div class="result-status {{ $player->won ? 'ready' : 'lost' }}">
                    {{ $player->won ? 'Superado' : 'Perdido' }}
                </div>

                <div class="result-line">
                    Intentos: {{ $player->attempts_count }}/6
                </div>

                <div class="result-line">
                    @php
                    $seconds = (int) round($player->time_seconds);
                    $hours = floor($seconds / 3600);
                    $minutes = floor(($seconds % 3600) / 60);
                    $secs = $seconds % 60;
                    @endphp

                    Tiempo: {{ sprintf('%02d:%02d:%02d', $hours, $minutes, $secs) }}
                </div>

                <div class="result-line">
                    Puntos: {{ $player->game?->result?->score ?? 0 }}
                </div>
            </div>
            @endforeach
        </div>

        <div class="info">
            Palabra secreta:
            <strong>{{ strtoupper($room->word->word) }}</strong>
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

    </div>

</body>

</html>