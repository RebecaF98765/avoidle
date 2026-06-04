<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Battle - Avoidle</title>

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
            max-width: 1100px;
            margin: 0 auto;
            padding: 20px 24px 40px;
        }

        .title {
            text-align: center;
            font-size: 52px;
            font-weight: 800;
            margin-bottom: 10px;
            line-height: .95;
        }

        .title span {
            color: #ff5b00;
        }

        .subtitle {
            text-align: center;
            opacity: .7;
            margin-bottom: 40px;
            font-weight: 600;
            font-size: 18px;
        }

        .create-box,
        .rooms-box {
            border-radius: 28px;
            padding: 26px;
            background: rgba(255, 255, 255, .05);
            backdrop-filter: blur(18px);
            border: 1px solid rgba(255, 255, 255, .08);
            margin-bottom: 24px;
        }

        .create-form {
            display: flex;
            align-items: end;
            gap: 16px;
            flex-wrap: wrap;
            margin: 0;
        }

        .field {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .field label {
            font-size: 13px;
            font-weight: 800;
            opacity: .75;
        }

        .field select {
            height: 48px;
            min-width: 180px;
            padding: 0 14px;
            border-radius: 14px;
            border: 1px solid rgba(255, 255, 255, .12);
            background: rgba(255, 255, 255, .08);
            color: white;
            font-weight: 800;
            outline: none;
        }

        .field select option {
            color: black;
        }

        .room form {
            margin: 0;
        }

        .btn {
            background: #ff5b00;
            border: none;
            color: white;
            padding: 14px 22px;
            border-radius: 14px;
            font-weight: 800;
            cursor: pointer;
            font-size: 15px;
            transition: .18s ease;
            text-decoration: none;
            display: inline-block;
        }

        .btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 0 22px rgba(255, 91, 0, .35);
        }

        .room {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 18px 0;
            border-top: 1px solid rgba(255, 255, 255, .08);
            gap: 18px;
        }

        .room:first-of-type {
            margin-top: 12px;
        }

        .code {
            font-size: 22px;
            font-weight: 800;
            color: #ff5b00;
            margin-bottom: 4px;
        }

        .status {
            opacity: .7;
            font-weight: 600;
        }

        h2 {
            margin: 0;
            font-size: 34px;
            font-weight: 800;
        }

        .error {
            margin-bottom: 18px;
            padding: 14px 18px;
            border-radius: 16px;
            background: rgba(239, 68, 68, .12);
            border: 1px solid rgba(239, 68, 68, .35);
            color: #fca5a5;
            font-weight: 800;
        }

        @media (max-width: 768px) {

            .nav {
                height: auto;
                padding: 18px 20px;
                align-items: center;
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
                font-size: 13px;
            }

            .page {
                padding: 10px 16px 40px;
            }

            .title {
                font-size: clamp(42px, 13vw, 58px);
                margin-top: 16px;
            }

            .subtitle {
                font-size: 15px;
                line-height: 1.35;
                margin-bottom: 26px;
                max-width: 320px;
                margin-left: auto;
                margin-right: auto;
            }

            .create-box,
            .rooms-box {
                padding: 18px;
                border-radius: 22px;
            }

            .create-form {
                width: 100%;
                flex-direction: column;
                align-items: stretch;
            }

            .field {
                width: 100%;
            }

            .field select {
                width: 100%;
            }

            .room form {
                width: 100%;
            }

            .btn {
                width: 100%;
                font-size: 15px;
                padding: 14px;
                text-align: center;
            }

            .room {
                flex-direction: column;
                align-items: flex-start;
                gap: 16px;
            }

            .room .btn {
                width: 100%;
            }

            .code {
                font-size: 18px;
            }

            h2 {
                font-size: 26px;
            }
        }

        @media (max-width: 430px) {

            .title {
                font-size: 44px;
            }

            .subtitle {
                font-size: 14px;
            }

            .nav-links {
                max-width: 170px;
            }

            .status {
                font-size: 14px;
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
                <button class="logout-btn" type="submit">
                    Cerrar sesión
                </button>
            </form>
        </div>
    </div>

    <div class="page">

        <div class="title">
            <span>Battle</span> Mode
        </div>

        <div class="subtitle">
            Compite contra otros jugadores en tiempo real
        </div>

        @if ($errors->any())
            <div class="error">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="create-box">
            <form method="POST" action="{{ route('battle.create') }}" class="create-form">
                @csrf

                <div class="field">
                    <label for="word_length">Longitud de palabra</label>

                    <select name="word_length" id="word_length" required>
                        <option value="5">5 letras</option>
                        <option value="6" selected>6 letras</option>
                        <option value="7">7 letras</option>
                    </select>
                </div>

                <button class="btn" type="submit">
                    Crear sala
                </button>
            </form>
        </div>

        <div class="rooms-box">

            <h2>Salas disponibles</h2>

            @forelse ($rooms as $room)

                <div class="room">

                    <div>
                        <div class="code">
                            {{ $room->code }}
                        </div>

                        <div class="status">
                            {{ $room->word_length }} letras · {{ $room->players_count }}/2 jugadores
                        </div>
                    </div>

                    <form method="POST" action="{{ route('battle.join', $room) }}">
                        @csrf

                        <button class="btn" type="submit">
                            Unirse
                        </button>
                    </form>

                </div>

            @empty

                <p>No hay salas disponibles.</p>

            @endforelse

        </div>
    </div>

</body>

</html>