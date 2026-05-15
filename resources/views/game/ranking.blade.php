<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Ranking - Avoidle</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            overflow-x: hidden;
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
            flex-wrap: wrap;
            gap: 12px;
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
            justify-content: flex-end;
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
            max-width: 1180px;
            margin: 0 auto;
            padding: 30px 24px 50px;
        }

        .title {
            text-align: center;
            font-size: clamp(42px, 6vw, 58px);
            font-weight: 800;
            margin-bottom: 8px;
            line-height: .95;
        }

        .title span {
            color: #ff5b00;
        }

        .subtitle {
            text-align: center;
            opacity: .7;
            margin-bottom: 26px;
            font-weight: 700;
            font-size: 18px;
        }

        .tabs {
            display: flex;
            justify-content: center;
            gap: 12px;
            margin-bottom: 26px;
            flex-wrap: wrap;
        }

        .tab-btn {
            padding: 12px 22px;
            border-radius: 999px;
            border: 1px solid rgba(255, 255, 255, .1);
            background: rgba(255, 255, 255, .07);
            color: white;
            font-weight: 800;
            cursor: pointer;
        }

        .tab-btn.active {
            background: linear-gradient(90deg, #ff6a00, #ff2e00);
            box-shadow: 0 0 25px rgba(255, 80, 0, .35);
        }

        .ranking-section {
            display: none;
        }

        .ranking-section.active {
            display: block;
        }

        .ranking-box {
            border-radius: 28px;
            padding: 26px 32px;
            background: rgba(255, 255, 255, .05);
            backdrop-filter: blur(18px);
            border: 1px solid rgba(255, 255, 255, .08);
            box-shadow: 0 0 60px rgba(255, 120, 0, .16);
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .ranking-box::-webkit-scrollbar {
            height: 8px;
        }

        .ranking-box::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, .05);
            border-radius: 999px;
        }

        .ranking-box::-webkit-scrollbar-thumb {
            background: rgba(255, 91, 0, .75);
            border-radius: 999px;
        }

        table {
            width: 100%;
            min-width: 860px;
            border-collapse: collapse;
        }

        th {
            text-align: left;
            opacity: .6;
            font-size: 13px;
            padding: 0 24px 18px 0;
            white-space: nowrap;
        }

        td {
            padding: 20px 24px 20px 0;
            border-top: 1px solid rgba(255, 255, 255, .08);
            font-weight: 700;
            font-size: 17px;
            white-space: nowrap;
        }

        th:last-child,
        td:last-child {
            padding-right: 0;
        }

        .position {
            color: #ffb347;
            font-weight: 800;
            font-size: 20px;
            min-width: 70px;
        }

        .player {
            font-weight: 800;
            min-width: 150px;
        }

        .score {
            color: #ff5b00;
            font-weight: 800;
            font-size: 20px;
        }

        .muted {
            opacity: .75;
        }

        @media (max-width: 760px) {
            .nav {
                padding: 18px 20px;
                align-items: center;
            }

            .logo {
                font-size: 18px;
            }

            .nav-links {
                gap: 12px;
                max-width: 190px;
            }

            .nav-links a,
            .logout-btn {
                font-size: 13px;
                text-align: right;
            }

            .page {
                padding: 18px 16px 40px;
            }

            .title {
                font-size: 42px;
                text-align: center;
            }

            .subtitle {
                font-size: 15px;
                line-height: 1.35;
                max-width: 300px;
                margin-left: auto;
                margin-right: auto;
            }

            .ranking-box {
                padding: 20px 18px;
                border-radius: 24px;
            }

            table {
                min-width: 760px;
            }

            th {
                font-size: 13px;
                padding: 0 22px 16px 0;
            }

            td {
                font-size: 15px;
                padding: 18px 22px 18px 0;
            }

            .position {
                font-size: 18px;
                min-width: 60px;
            }

            .player {
                min-width: 130px;
            }

            .score {
                font-size: 18px;
            }
        }

        @media (max-width: 420px) {
            .title {
                font-size: 40px;
            }

            .tab-btn {
                padding: 11px 20px;
                font-size: 14px;
            }

            .ranking-box {
                padding: 18px 14px;
            }

            table {
                min-width: 740px;
            }
        }
    </style>
</head>

<body>

    <div class="nav">
        <a href="{{ route('dashboard') }}" class="logo">AVOIDLE</a>

        <div class="nav-links">
            <a href="{{ route('dashboard') }}">Dashboard</a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="logout-btn">Cerrar sesión</button>
            </form>
        </div>
    </div>

    <div class="page">

        <div class="title">
            <span>Ranking</span> Avoidle
        </div>

        <div class="subtitle">
            Clasificaciones globales y diarias
        </div>

        <div class="tabs">
            <button class="tab-btn active" data-tab="global">Global</button>
            <button class="tab-btn" data-tab="daily">Diario</button>
        </div>

        <section class="ranking-section active" id="tab-global">
            <div class="ranking-box">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Jugador</th>
                            <th>Puntos</th>
                            <th>Victorias</th>
                            <th>Partidas</th>
                            <th>Winrate</th>
                            <th>Media</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($rankingGlobal as $index => $user)
                            @php
                                $games = $user->partidas_jugadas ?? 0;
                                $wins = $user->victorias ?? 0;
                                $winrate = $games > 0 ? round(($wins / $games) * 100) : 0;
                            @endphp

                            <tr>
                                <td class="position">#{{ $index + 1 }}</td>

                                <td class="player">
                                    {{ $user->name }}
                                </td>

                                <td class="score">
                                    {{ $user->puntuacion_total ?? 0 }}
                                </td>

                                <td>
                                    {{ $wins }}
                                </td>

                                <td>
                                    {{ $games }}
                                </td>

                                <td class="muted">
                                    {{ $winrate }}%
                                </td>

                                <td class="muted">
                                    {{ round($user->puntuacion_media ?? 0) }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        <section class="ranking-section" id="tab-daily">
            <div class="ranking-box">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Jugador</th>
                            <th>Puntos</th>
                            <th>Estado</th>
                            <th>Intentos</th>
                            <th>Racha</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($rankingDaily as $index => $user)
                            <tr>
                                <td class="position">
                                    #{{ $index + 1 }}
                                </td>

                                <td class="player">
                                    {{ $user->name }}
                                </td>

                                <td class="score">
                                    {{ $user->points }}
                                </td>

                                <td>
                                    @if ($user->won === true)
                                        Superado
                                    @elseif ($user->won === false)
                                        Perdido
                                    @else
                                        Pendiente
                                    @endif
                                </td>

                                <td class="muted">
                                    {{ $user->attempts }}/6
                                </td>

                                <td class="muted">
                                    🔥 {{ $user->streak }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

    </div>

    <script>
        const buttons = document.querySelectorAll('.tab-btn');
        const sections = document.querySelectorAll('.ranking-section');

        buttons.forEach(button => {
            button.addEventListener('click', () => {
                const tab = button.dataset.tab;

                buttons.forEach(btn => btn.classList.remove('active'));
                sections.forEach(section => section.classList.remove('active'));

                button.classList.add('active');
                document.getElementById(`tab-${tab}`).classList.add('active');
            });
        });
    </script>

</body>

</html>