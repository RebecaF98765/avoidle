<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Avoidle</title>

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
                radial-gradient(circle at 70% 30%, rgba(255, 120, 0, 0.25), transparent 40%),
                radial-gradient(circle at 20% 80%, rgba(120, 0, 255, 0.25), transparent 40%),
                #0a0a0f;
        }

        .nav {
            height: 72px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 40px;
        }

        .logo {
            font-weight: 800;
            font-size: 22px;
            color: white;
            text-decoration: none;
        }

        .logout-btn {
            background: none;
            border: none;
            color: white;
            opacity: 0.8;
            font-weight: 600;
            cursor: pointer;
            font-size: 14px;
        }

        .logout-btn:hover {
            opacity: 1;
        }

        .dashboard {
            min-height: calc(100vh - 72px);
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 30px 20px 50px;
        }

        .dashboard-card {
            width: 760px;
            padding: 36px;
            border-radius: 28px;
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 0 60px rgba(255, 120, 0, 0.3);
        }

        .welcome {
            font-size: 42px;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .welcome span {
            background: linear-gradient(90deg, #ff6a00, #ff2e00);
            -webkit-background-clip: text;
            color: transparent;
        }

        .email {
            opacity: 0.75;
            margin-bottom: 34px;
        }

        .modes {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
        }

        .mode-card {
            padding: 24px;
            border-radius: 22px;
            background: rgba(255, 255, 255, 0.07);
            border: 1px solid rgba(255, 255, 255, 0.1);
            text-decoration: none;
            color: white;
            transition: 0.2s;
        }

        .mode-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 0 35px rgba(255, 80, 0, 0.35);
        }

        .mode-card.primary {
            background: linear-gradient(135deg, #ff6a00, #ff2e00);
            box-shadow: 0 0 30px rgba(255, 80, 0, 0.5);
        }

        .icon {
            font-size: 30px;
            margin-bottom: 14px;
        }

        .mode-title {
            font-size: 20px;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .mode-text {
            font-size: 14px;
            opacity: 0.75;
            line-height: 1.4;
        }

        @media (max-width: 700px) {
            .nav {
                padding: 20px;
            }

            .dashboard-card {
                width: 100%;
                padding: 28px;
            }

            .welcome {
                font-size: 34px;
            }

            .modes {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 760px) {

            body {
                overflow-x: hidden;
            }

            .nav {
                padding: 18px 20px;
                min-height: auto;
                align-items: center;
            }

            .logo {
                font-size: 18px;
            }

            .nav-links {
                gap: 12px;
            }

            .nav-links a,
            .logout-btn {
                font-size: 13px;
            }

            .page {
                padding: 20px 16px 40px;
            }

            .welcome-box {
                padding: 26px 22px;
                border-radius: 26px;
            }

            .welcome-title {
                font-size: 48px;
                line-height: .95;
            }

            .welcome-subtitle {
                font-size: 15px;
            }

            .cards {
                grid-template-columns: 1fr;
                gap: 18px;
            }

            .card {
                min-height: auto;
                padding: 24px;
                border-radius: 24px;
            }

            .card-icon {
                font-size: 34px;
                margin-bottom: 18px;
            }

            .card-title {
                font-size: 20px;
            }

            .card-description {
                font-size: 15px;
                line-height: 1.4;
            }
        }

        @media (max-width: 420px) {

            .welcome-title {
                font-size: 42px;
            }

            .card {
                padding: 22px;
            }

            .card-description {
                font-size: 14px;
            }
        }
    </style>
</head>

<body>

    <div class="nav">
        <a href="{{ url('/') }}" class="logo">AVOIDLE</a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-btn">
                Cerrar sesión
            </button>
        </form>
    </div>

    <div class="dashboard">
        <div class="dashboard-card">

            <div class="welcome">
                Hola, <span>{{ Auth::user()->name }}</span>
            </div>

            <div class="email">
                {{ Auth::user()->email }}
            </div>

            <div class="modes">
                <a href="{{ route('daily.show') }}" class="mode-card primary">
                    <div class="icon">🟢</div>
                    <div class="mode-title">Daily</div>
                    <div class="mode-text">
                        Juega la partida diaria y evita descubrir la palabra secreta.
                    </div>
                </a>

                <a href="{{ route('battle.index') }}" class="mode-card">
                    <div class="icon">⚔️</div>
                    <div class="mode-title">Battle</div>
                    <div class="mode-text">
                        Próximamente podrás competir contra otros jugadores.
                    </div>
                </a>

                <a href="{{ route('ranking.index') }}" class="mode-card">
                    <div class="icon">🏆</div>
                    <div class="mode-title">Ranking</div>
                    <div class="mode-text">
                        Consulta tu posición y compara resultados.
                    </div>
                </a>
            </div>

        </div>
    </div>

</body>

</html>