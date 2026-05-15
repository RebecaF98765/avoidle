<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Avoidle</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            overflow-x: hidden;
            overflow-y: auto;
            font-family: Inter, system-ui;
            color: white;
            background:
                radial-gradient(circle at 70% 30%, rgba(255, 120, 0, .22), transparent 38%),
                radial-gradient(circle at 20% 80%, rgba(120, 0, 255, .20), transparent 40%),
                #09090f;
        }

        .nav {
            height: 72px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 42px;
        }

        .logo {
            color: white;
            text-decoration: none;
            font-size: 24px;
            font-weight: 800;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 26px;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            font-size: 15px;
            font-weight: 700;
            opacity: .8;
            transition: .2s;
        }

        .nav-links a:hover {
            opacity: 1;
        }

        .hero {
            min-height: calc(100vh - 72px);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;

            padding: 10px 30px 28px;
        }

        .hero-title {
            margin: 0;

            text-align: center;

            font-size: clamp(44px, 5.8vw, 74px);

            line-height: .98;
            font-weight: 800;
            letter-spacing: -0.04em;
        }

        .hero-title span {
            display: block;

            background: linear-gradient(90deg, #ff6a00, #ff2e00);

            -webkit-background-clip: text;
            color: transparent;
        }

        .hero-subtitle {
            margin-top: 18px;

            text-align: center;
            max-width: 760px;

            font-size: clamp(15px, 1.4vw, 20px);

            line-height: 1.35;
            font-weight: 500;
            opacity: .82;
        }

        .preview {
            margin-top: 28px;

            padding: 22px;

            border-radius: 28px;

            background: rgba(255, 255, 255, .05);

            border: 1px solid rgba(255, 255, 255, .08);

            backdrop-filter: blur(18px);

            box-shadow:
                0 0 60px rgba(255, 120, 0, .16);
        }

        .board {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .row {
            display: flex;
            gap: 10px;
        }

        .tile {
            width: clamp(48px, 4.2vw, 62px);
            height: clamp(48px, 4.2vw, 62px);

            border-radius: 14px;

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: clamp(22px, 2vw, 30px);

            font-weight: 800;
            text-transform: uppercase;

            color: white;
        }

        .absent {
            background: #3a3a44;
        }

        .present {
            background: #facc15;
            color: #000;
        }

        .fixed {
            background: #ef4444;
        }

        .legend {
            display: flex;
            justify-content: center;
            gap: 34px;

            margin-top: 18px;
        }

        .legend-item {
            display: flex;
            align-items: center;
            gap: 10px;

            font-size: 14px;
            font-weight: 700;

            opacity: .82;
        }

        .legend-dot {
            width: 14px;
            height: 14px;
            border-radius: 5px;
        }

        .hero-action {
            margin-top: 28px;

            display: flex;
            justify-content: center;
        }

        .start-btn {
            padding: 16px 36px;

            border-radius: 18px;

            text-decoration: none;

            font-size: 20px;
            font-weight: 800;

            color: white;

            background: linear-gradient(90deg, #ff6a00, #ff2e00);

            box-shadow:
                0 0 30px rgba(255, 90, 0, .35),
                inset 0 1px 0 rgba(255, 255, 255, .15);

            transition: .2s ease;
        }

        .start-btn:hover {
            transform: translateY(-2px) scale(1.03);

            box-shadow:
                0 0 40px rgba(255, 90, 0, .5),
                inset 0 1px 0 rgba(255, 255, 255, .2);
        }

        @media (max-width: 900px) {

            body {
                overflow-y: auto;
            }

            .nav {
                padding: 0 24px;
            }

            .hero {
                padding: 20px 20px 40px;
            }

            .preview {
                width: 100%;
                overflow-x: auto;
            }

            .legend {
                flex-wrap: wrap;
                gap: 18px;
            }
        }

        @media (max-width: 640px) {
            .nav {
                height: auto;
                padding: 18px 18px 0;
                flex-direction: column;
                gap: 12px;
            }

            .logo {
                font-size: 22px;
            }

            .hero {
                min-height: auto;
                justify-content: flex-start;
                padding: 26px 18px 34px;
            }

            .hero-title {
                font-size: clamp(38px, 12vw, 48px);
                line-height: 1.03;
            }

            .hero-subtitle {
                max-width: 100%;
                font-size: 15px;
                margin-top: 16px;
            }

            .preview {
                width: 100%;
                padding: 18px;
                transform: none;
                overflow-x: hidden;
            }

            .board {
                gap: 8px;
                align-items: center;
            }

            .row {
                gap: 8px;
                justify-content: center;
            }

            .tile {
                width: clamp(37px, 10.5vw, 46px);
                height: clamp(37px, 10.5vw, 46px);
                font-size: clamp(18px, 5vw, 24px);
                border-radius: 12px;
            }

            .legend {
                flex-direction: column;
                align-items: center;
                gap: 10px;
                margin-top: 16px;
            }

            .hero-action {
                width: 100%;
                margin-top: 24px;
                padding-bottom: 10px;
            }

            .start-btn {
                width: 100%;
                text-align: center;
                font-size: 18px;
                padding: 15px 24px;
            }
        }

        @media (max-width: 390px) {
            .hero-title {
                font-size: 36px;
            }

            .preview {
                padding: 14px;
            }

            .tile {
                width: 36px;
                height: 36px;
                font-size: 18px;
            }
        }
    </style>
</head>

<body>

    <nav class="nav">

        <a href="/" class="logo">
            AVOIDLE
        </a>

        <div class="nav-links">

            @guest
            <a href="{{ route('login') }}">Login</a>
            @else
            <a href="{{ route('dashboard') }}">Dashboard</a>
            @endguest

        </div>

    </nav>

    <main class="hero">

        <h1 class="hero-title">
            NO ADIVINES<br>
            LA PALABRA
            <span>EVÍTALA</span>
        </h1>

        <div class="hero-subtitle">
            Avoidle es un juego de estrategia donde cada pista te acerca al peligro.
            Sobrevive sin descubrir la palabra secreta.
        </div>

        <div class="preview">

            <div class="board">

                <div class="row">
                    <div class="tile absent">V</div>
                    <div class="tile present">I</div>
                    <div class="tile absent">R</div>
                    <div class="tile fixed">T</div>
                    <div class="tile present">U</div>
                    <div class="tile present">A</div>
                </div>

                <div class="row">
                    <div class="tile absent">L</div>
                    <div class="tile present">I</div>
                    <div class="tile absent">M</div>
                    <div class="tile present">I</div>
                    <div class="tile fixed">T</div>
                    <div class="tile absent">E</div>
                </div>

            </div>

            <div class="legend">

                <div class="legend-item">
                    <div class="legend-dot absent"></div>
                    Prohibida
                </div>

                <div class="legend-item">
                    <div class="legend-dot present"></div>
                    Obligatoria
                </div>

                <div class="legend-item">
                    <div class="legend-dot fixed"></div>
                    Fija
                </div>

            </div>

        </div>

        <div class="hero-action">

            @auth
            <a href="{{ route('dashboard') }}" class="start-btn">
                Entrar al juego
            </a>
            @else
            <a href="{{ route('login') }}" class="start-btn">
                Comenzar
            </a>
            @endauth

        </div>

    </main>

</body>

</html>