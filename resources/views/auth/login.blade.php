<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesion - Acepta un Lead</title>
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
            --blue-400: #60a5fa;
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

        .main-container {
            display: flex;
            gap: 3rem;
            max-width: 1000px;
            width: 100%;
            align-items: stretch;
        }

        .login-container {
            width: 100%;
            max-width: 420px;
            flex-shrink: 0;
        }

        .login-card {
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

        .login-title {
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

        .alert-success {
            background: rgba(16, 185, 129, 0.15);
            border: 1px solid rgba(16, 185, 129, 0.3);
            color: var(--green-400);
        }

        .alert-error {
            background: rgba(239, 68, 68, 0.15);
            border: 1px solid rgba(239, 68, 68, 0.3);
            color: var(--red-400);
        }

        .form-group {
            margin-bottom: 1.25rem;
        }

        .form-label {
            display: block;
            font-size: 0.9rem;
            font-weight: 500;
            color: var(--navy-200);
            margin-bottom: 0.5rem;
        }

        .form-input {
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

        .form-input:focus {
            outline: none;
            border-color: var(--amber-400);
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.15);
        }

        .form-input::placeholder {
            color: var(--navy-400);
        }

        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 1.5rem;
        }

        .checkbox-group input {
            width: 18px;
            height: 18px;
            accent-color: var(--amber-400);
        }

        .checkbox-group label {
            font-size: 0.9rem;
            color: var(--navy-200);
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
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(245, 158, 11, 0.3);
        }

        .register-link {
            text-align: center;
            margin-top: 2rem;
            padding-top: 1.5rem;
            border-top: 1px solid rgba(107, 126, 176, 0.15);
            font-size: 0.9rem;
            color: var(--navy-200);
        }

        .register-link a {
            color: var(--amber-400);
            text-decoration: none;
            font-weight: 600;
        }

        .register-link a:hover {
            text-decoration: underline;
        }

        /* Info Panel */
        .info-panel {
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .info-card {
            background: linear-gradient(180deg, rgba(26, 35, 66, 0.6) 0%, rgba(15, 22, 41, 0.6) 100%);
            border: 1px solid rgba(107, 126, 176, 0.15);
            border-radius: 20px;
            padding: 1.5rem;
            backdrop-filter: blur(10px);
        }

        .info-title {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 1rem;
            color: var(--white);
        }

        .process-steps {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }

        .process-step {
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            padding: 0.75rem;
            border-radius: 12px;
            background: rgba(26, 35, 66, 0.3);
        }

        .step-icon {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.85rem;
            flex-shrink: 0;
        }

        .step-icon.junior {
            background: rgba(52, 211, 153, 0.2);
            color: var(--green-400);
        }

        .step-icon.admin {
            background: rgba(248, 113, 113, 0.2);
            color: var(--red-400);
        }

        .step-icon.senior {
            background: rgba(96, 165, 250, 0.2);
            color: var(--blue-400);
        }

        .step-content {
            flex: 1;
        }

        .step-role {
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 0.15rem;
        }

        .step-role.junior { color: var(--green-400); }
        .step-role.admin { color: var(--red-400); }
        .step-role.senior { color: var(--blue-400); }

        .step-text {
            font-size: 0.85rem;
            color: var(--navy-200);
            line-height: 1.4;
        }

        /* Commission Card */
        .commission-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        .commission-box {
            padding: 1rem;
            border-radius: 12px;
            text-align: center;
        }

        .commission-box.junior {
            background: rgba(52, 211, 153, 0.1);
            border: 1px solid rgba(52, 211, 153, 0.3);
        }

        .commission-box.senior {
            background: rgba(96, 165, 250, 0.1);
            border: 1px solid rgba(96, 165, 250, 0.3);
        }

        .commission-percent {
            font-size: 2rem;
            font-weight: 700;
            line-height: 1;
        }

        .commission-percent.junior { color: var(--green-400); }
        .commission-percent.senior { color: var(--blue-400); }

        .commission-label {
            font-size: 0.75rem;
            color: var(--navy-200);
            margin-top: 0.25rem;
        }

        .commission-desc {
            font-size: 0.7rem;
            color: var(--navy-400);
            margin-top: 0.5rem;
        }

        .tagline {
            text-align: center;
            font-size: 0.85rem;
            color: var(--navy-400);
            font-style: italic;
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

        @media (max-width: 900px) {
            .main-container {
                flex-direction: column-reverse;
                gap: 2rem;
            }

            .login-container {
                max-width: 100%;
            }

            .info-panel {
                flex-direction: row;
                flex-wrap: wrap;
            }

            .info-card {
                flex: 1;
                min-width: 280px;
            }
        }

        @media (max-width: 600px) {
            .info-panel {
                flex-direction: column;
            }

            .commission-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="bg"></div>

    <div class="main-container">
        <div class="login-container">
            <div class="login-card">
                <a href="/" class="logo">
                    <img src="/images/logo.png" alt="Acepta un Lead" style="height: 50px; width: auto; object-fit: contain;">
                </a>

                <p class="login-title">Inicia sesion en tu cuenta</p>

                @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if($errors->any())
                <div class="alert alert-error">
                    @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                    @endforeach
                </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" required autofocus class="form-input" placeholder="tu@email.com">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Contrasena</label>
                        <input type="password" name="password" required class="form-input" placeholder="••••••••">
                    </div>

                    <div class="checkbox-group">
                        <input type="checkbox" name="remember" id="remember">
                        <label for="remember">Recordarme</label>
                    </div>

                    <button type="submit" class="btn-primary">Iniciar Sesion</button>
                </form>

                <div class="register-link">
                    ¿No tienes cuenta? <a href="{{ route('register') }}">Registrate</a>
                </div>
            </div>

            <a href="/" class="home-link">← Volver al inicio</a>
        </div>

        <div class="info-panel">
            <!-- Proceso -->
            <div class="info-card">
                <h3 class="info-title">Como funciona</h3>
                <div class="process-steps">
                    <div class="process-step">
                        <div class="step-icon junior">1</div>
                        <div class="step-content">
                            <div class="step-role junior">Junior</div>
                            <div class="step-text">Consigue el lead, sube la factura de luz/gas y cierra la primera reunion</div>
                        </div>
                    </div>
                    <div class="process-step">
                        <div class="step-icon admin">2</div>
                        <div class="step-content">
                            <div class="step-role admin">Admin</div>
                            <div class="step-text">Prepara la comparativa y pone precio al ticket</div>
                        </div>
                    </div>
                    <div class="process-step">
                        <div class="step-icon senior">3</div>
                        <div class="step-content">
                            <div class="step-role senior">Senior</div>
                            <div class="step-text">Acepta el lead, presenta la comparativa al cliente y cierra la venta</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Comisiones -->
            <div class="info-card">
                <h3 class="info-title">Reparto de Comisiones</h3>
                <div class="commission-grid">
                    <div class="commission-box junior">
                        <div class="commission-percent junior">20%</div>
                        <div class="commission-label">Junior</div>
                        <div class="commission-desc">Por conseguir la reunion</div>
                    </div>
                    <div class="commission-box senior">
                        <div class="commission-percent senior">80%</div>
                        <div class="commission-label">Senior</div>
                        <div class="commission-desc">Por cerrar la venta</div>
                    </div>
                </div>
                <p class="tagline" style="margin-top: 1rem;">Cuanto mas grande la empresa, mayor el ticket</p>
            </div>
        </div>
    </div>
</body>
</html>
