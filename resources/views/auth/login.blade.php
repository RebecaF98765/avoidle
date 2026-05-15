<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Avoidle</title>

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

        .nav-links a {
            color: white;
            text-decoration: none;
            font-size: 14px;
            opacity: 0.8;
            font-weight: 600;
        }

        .nav-links a:hover {
            opacity: 1;
        }

        .login-wrapper {
            min-height: calc(100vh - 72px);
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 25px 20px 45px;
        }

        .login-card {
            width: 420px;
            padding: 28px;
            border-radius: 24px;
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 0 60px rgba(255, 120, 0, 0.3);
        }

        .login-title {
            font-size: 34px;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .login-title span {
            background: linear-gradient(90deg, #ff6a00, #ff2e00);
            background-clip: text;
            -webkit-background-clip: text;
            color: transparent;
        }

        .login-subtitle {
            font-size: 14px;
            opacity: 0.75;
            margin-bottom: 22px;
        }

        .field {
            margin-bottom: 16px;
        }

        label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 13px 16px;
            border-radius: 14px;
            border: 1px solid rgba(255, 255, 255, 0.12);
            background: rgba(255, 255, 255, 0.08);
            color: white;
            font-size: 15px;
            outline: none;
        }

        input:focus {
            border-color: #ff6a00;
            box-shadow: 0 0 20px rgba(255, 106, 0, 0.35);
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
            font-size: 14px;
            opacity: 0.8;
        }

        .remember input {
            accent-color: #ff6a00;
        }

        .actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
        }

        .forgot {
            color: white;
            opacity: 0.75;
            font-size: 14px;
        }

        .btn-login {
            border: none;
            cursor: pointer;
            padding: 14px 24px;
            border-radius: 999px;
            background: linear-gradient(90deg, #ff6a00, #ff2e00);
            color: white;
            font-weight: 800;
            box-shadow: 0 0 30px rgba(255, 80, 0, 0.6);
            transition: 0.2s;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 0 50px rgba(255, 80, 0, 0.9);
        }

        .register-link {
            margin-top: 26px;
            text-align: center;
            font-size: 14px;
            opacity: 0.8;
        }

        .register-link a {
            color: #ff6a00;
            text-decoration: none;
            font-weight: 700;
            margin-left: 6px;
        }

        .register-link a:hover {
            text-decoration: underline;
        }

        .error {
            color: #f87171;
            font-size: 13px;
            margin-top: 8px;
        }

        @media (max-width: 600px) {
            .nav {
                padding: 20px;
            }

            .login-card {
                width: 100%;
            }

            .actions {
                flex-direction: column;
                align-items: stretch;
            }

            .btn-login {
                width: 100%;
            }
        }
    </style>
</head>

<body>

    <div class="nav">
        <a href="{{ url('/') }}" class="logo">AVOIDLE</a>

        <div class="nav-links">
            <a href="{{ url('/') }}">Inicio</a>
        </div>
    </div>

    <div class="login-wrapper">
        <div class="login-card">

            <div class="login-title">
                Entrar a <span>Avoidle</span>
            </div>

            <div class="login-subtitle">
                Inicia sesión para guardar tus partidas y competir en el ranking.
            </div>

            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="field">
                    <label for="email">Email</label>

                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        autocomplete="username">

                    @error('email')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="field">
                    <label for="password">Contraseña</label>

                    <input
                        id="password"
                        type="password"
                        name="password"
                        required
                        autocomplete="current-password">

                    @error('password')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <label class="remember" for="remember_me">
                    <input id="remember_me" type="checkbox" name="remember">
                    Recuérdame
                </label>

                <div class="actions">
                    @if (Route::has('password.request'))
                        <a class="forgot" href="{{ route('password.request') }}">
                            ¿Has olvidado la contraseña?
                        </a>
                    @endif

                    <button type="submit" class="btn-login">
                        Entrar
                    </button>
                </div>

                <div class="register-link">
                    ¿No tienes cuenta?
                    <a href="{{ route('register') }}">Crear cuenta</a>
                </div>
            </form>

        </div>
    </div>

</body>
</html>