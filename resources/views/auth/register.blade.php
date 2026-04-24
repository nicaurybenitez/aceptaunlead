<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - Acepta un Lead</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --navy-950: #0a0e1a;
            --navy-900: #0f1629;
            --navy-800: #1a2342;
            --navy-700: #253156;
            --navy-400: #6b7eb0;
            --navy-200: #b8c4e3;
            --amber-500: #f59e0b;
            --amber-400: #fbbf24;
            --green-400: #34d399;
            --red-400: #f87171;
            --white: #ffffff;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Outfit', sans-serif;
            background: var(--navy-950);
            color: var(--white);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }

        .bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            background:
                radial-gradient(ellipse 80% 50% at 20% 40%, rgba(53, 69, 115, 0.4) 0%, transparent 50%),
                radial-gradient(ellipse 60% 40% at 80% 60%, rgba(245, 158, 11, 0.15) 0%, transparent 50%),
                var(--navy-950);
        }

        .register-container {
            width: 100%;
            max-width: 480px;
        }

        .register-card {
            background: linear-gradient(180deg, rgba(26, 35, 66, 0.8) 0%, rgba(15, 22, 41, 0.8) 100%);
            border: 1px solid rgba(107, 126, 176, 0.2);
            border-radius: 24px;
            padding: 2.5rem;
            backdrop-filter: blur(20px);
        }

        .logo {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            margin-bottom: 2rem;
            text-decoration: none;
        }

        .logo-icon {
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, var(--amber-500), var(--amber-400));
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            color: var(--navy-950);
            font-size: 1.5rem;
        }

        .logo-text {
            font-family: 'DM Serif Display', serif;
            font-size: 2rem;
            color: var(--white);
        }

        .register-title {
            text-align: center;
            color: var(--navy-200);
            margin-bottom: 2rem;
            font-weight: 400;
        }

        .alert {
            padding: 1rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            font-size: 0.9rem;
        }

        .alert-warning {
            background: rgba(251, 191, 36, 0.15);
            border: 1px solid rgba(251, 191, 36, 0.3);
            color: var(--amber-400);
        }

        .alert-error {
            background: rgba(239, 68, 68, 0.15);
            border: 1px solid rgba(239, 68, 68, 0.3);
            color: var(--red-400);
        }

        .form-group {
            margin-bottom: 1.25rem;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        .form-label {
            display: block;
            font-size: 0.9rem;
            font-weight: 500;
            color: var(--navy-200);
            margin-bottom: 0.5rem;
        }

        .form-input, .form-select {
            width: 100%;
            padding: 0.875rem 1rem;
            background: rgba(26, 35, 66, 0.5);
            border: 1px solid rgba(107, 126, 176, 0.2);
            border-radius: 12px;
            color: var(--white);
            font-size: 1rem;
            font-family: 'Outfit', sans-serif;
            transition: all 0.2s;
        }

        .form-input:focus, .form-select:focus {
            outline: none;
            border-color: var(--amber-400);
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.15);
        }

        .form-input::placeholder {
            color: var(--navy-400);
        }

        .form-select {
            cursor: pointer;
        }

        .form-select option {
            background: var(--navy-800);
            color: var(--white);
        }

        .btn-primary {
            width: 100%;
            padding: 1rem;
            background: linear-gradient(135deg, var(--amber-500), var(--amber-400));
            border: none;
            border-radius: 12px;
            color: var(--navy-950);
            font-size: 1rem;
            font-weight: 600;
            font-family: 'Outfit', sans-serif;
            cursor: pointer;
            transition: all 0.2s;
            margin-top: 0.5rem;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(245, 158, 11, 0.3);
        }

        .login-link {
            text-align: center;
            margin-top: 2rem;
            padding-top: 1.5rem;
            border-top: 1px solid rgba(107, 126, 176, 0.15);
            font-size: 0.9rem;
            color: var(--navy-200);
        }

        .login-link a {
            color: var(--amber-400);
            text-decoration: none;
            font-weight: 600;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        .home-link {
            display: block;
            text-align: center;
            margin-top: 1.5rem;
            color: var(--navy-400);
            text-decoration: none;
            font-size: 0.9rem;
        }

        .home-link:hover {
            color: var(--white);
        }

        @media (max-width: 480px) {
            .form-row {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="bg"></div>

    <div class="register-container">
        <div class="register-card">
            <a href="/" class="logo">
                <img src="/images/logo.png" alt="Acepta un Lead" style="height: 50px; width: auto; object-fit: contain;">
            </a>

            <p class="register-title">Crea tu cuenta</p>

            @if($errors->any())
            <div class="alert alert-error">
                @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
                @endforeach
            </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="form-group">
                    <label class="form-label">Nombre Completo</label>
                    <input type="text" name="full_name" value="{{ old('full_name') }}" required autofocus class="form-input" placeholder="Juan Perez">
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" required class="form-input" placeholder="tu@email.com">
                    </div>
                    <div class="form-group">
                        <label class="form-label">DNI (opcional)</label>
                        <input type="text" name="dni" value="{{ old('dni') }}" class="form-input" placeholder="12345678A">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Rol</label>
                    <select name="role" required class="form-select">
                        <option value="junior" {{ old('role') === 'junior' ? 'selected' : '' }}>Junior - Crear leads</option>
                        <option value="senior" {{ old('role') === 'senior' ? 'selected' : '' }}>Senior - Gestionar leads</option>
                    </select>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Contrasena</label>
                        <input type="password" name="password" required class="form-input" placeholder="Min. 8 caracteres">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Confirmar Contrasena</label>
                        <input type="password" name="password_confirmation" required class="form-input" placeholder="Repetir contrasena">
                    </div>
                </div>

                <div class="alert alert-warning">
                    Tu cuenta requerira aprobacion de un administrador antes de poder acceder.
                </div>

                <button type="submit" class="btn-primary">Crear Cuenta</button>
            </form>

            <div class="login-link">
                ¿Ya tienes cuenta? <a href="{{ route('login') }}">Inicia sesion</a>
            </div>
        </div>

        <a href="/" class="home-link">← Volver al inicio</a>
    </div>
</body>
</html>
