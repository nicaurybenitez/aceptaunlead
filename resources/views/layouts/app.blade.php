<!DOCTYPE html>
<html lang="es">
<script>
    // Prevent flash of wrong theme
    (function() {
        const theme = localStorage.getItem('theme') || 'dark';
        document.documentElement.setAttribute('data-theme', theme);
    })();
</script>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Acepta un Lead - @yield('title', 'CRM')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* Dark Theme (default) */
        :root, [data-theme="dark"] {
            --bg-primary: #080b16;
            --bg-secondary: #0c1022;
            --bg-card: rgba(20, 28, 55, 0.55);
            --bg-card-hover: rgba(26, 35, 66, 0.75);
            --bg-input: rgba(20, 28, 55, 0.5);
            --bg-nav: rgba(8, 11, 22, 0.75);
            --bg-gradient-start: rgba(53, 69, 115, 0.3);
            --bg-gradient-end: rgba(245, 158, 11, 0.1);

            --border-primary: rgba(107, 126, 176, 0.12);
            --border-secondary: rgba(107, 126, 176, 0.18);
            --border-hover: rgba(245, 158, 11, 0.4);
            --border-glow: rgba(245, 158, 11, 0.15);

            --text-primary: #ffffff;
            --text-secondary: #b8c4e3;
            --text-muted: #6b7eb0;
            --text-inverse: #080b16;

            --navy-950: #080b16;
            --navy-900: #0c1022;
            --navy-800: #141c37;
            --navy-700: #253156;
            --navy-600: #354573;
            --navy-400: #6b7eb0;
            --navy-200: #b8c4e3;
            --navy-100: #e2e7f5;

            --amber-500: #f59e0b;
            --amber-400: #fbbf24;
            --amber-300: #fcd34d;
            --green-500: #10b981;
            --green-400: #34d399;
            --red-500: #ef4444;
            --red-400: #f87171;
            --blue-500: #3b82f6;
            --blue-400: #60a5fa;
            --purple-500: #8b5cf6;
            --teal-500: #14b8a6;
            --teal-400: #2dd4bf;
            --white: #ffffff;

            --glow-amber: 0 0 20px rgba(245, 158, 11, 0.15);
            --glow-green: 0 0 20px rgba(16, 185, 129, 0.15);
        }

        /* Light Theme */
        [data-theme="light"] {
            --bg-primary: #f8fafc;
            --bg-secondary: #ffffff;
            --bg-card: rgba(255, 255, 255, 0.95);
            --bg-card-hover: rgba(255, 255, 255, 1);
            --bg-input: rgba(241, 245, 249, 0.8);
            --bg-nav: rgba(255, 255, 255, 0.95);
            --bg-gradient-start: rgba(245, 158, 11, 0.08);
            --bg-gradient-end: rgba(59, 130, 246, 0.05);

            --border-primary: rgba(148, 163, 184, 0.3);
            --border-secondary: rgba(148, 163, 184, 0.4);
            --border-hover: rgba(245, 158, 11, 0.5);

            --text-primary: #1e293b;
            --text-secondary: #475569;
            --text-muted: #64748b;
            --text-inverse: #ffffff;

            --navy-950: #f8fafc;
            --navy-900: #f1f5f9;
            --navy-800: #e2e8f0;
            --navy-700: #cbd5e1;
            --navy-600: #94a3b8;
            --navy-400: #64748b;
            --navy-200: #475569;
            --navy-100: #334155;

            --amber-500: #d97706;
            --amber-400: #f59e0b;
            --amber-300: #fbbf24;
            --green-500: #059669;
            --green-400: #10b981;
            --red-500: #dc2626;
            --red-400: #ef4444;
            --blue-500: #2563eb;
            --blue-400: #3b82f6;
            --purple-500: #7c3aed;
            --white: #1e293b;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Outfit', sans-serif;
            background: var(--bg-primary);
            color: var(--text-primary);
            min-height: 100vh;
            line-height: 1.6;
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        .serif { font-family: 'DM Serif Display', serif; }

        /* Cosmic Background */
        .app-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            background:
                radial-gradient(ellipse 80% 50% at 20% 40%, var(--bg-gradient-start) 0%, transparent 50%),
                radial-gradient(ellipse 60% 40% at 80% 60%, var(--bg-gradient-end) 0%, transparent 50%),
                radial-gradient(ellipse 120% 60% at 50% 100%, rgba(180, 100, 20, 0.06) 0%, transparent 50%),
                var(--bg-primary);
            transition: background 0.3s ease;
        }

        [data-theme="dark"] .app-bg::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background-image:
                radial-gradient(1px 1px at 10% 20%, rgba(255,255,255,0.4) 0%, transparent 100%),
                radial-gradient(1px 1px at 30% 65%, rgba(255,255,255,0.3) 0%, transparent 100%),
                radial-gradient(1px 1px at 55% 15%, rgba(255,255,255,0.35) 0%, transparent 100%),
                radial-gradient(1px 1px at 70% 40%, rgba(255,255,255,0.25) 0%, transparent 100%),
                radial-gradient(1px 1px at 85% 75%, rgba(255,255,255,0.3) 0%, transparent 100%),
                radial-gradient(1.5px 1.5px at 20% 80%, rgba(245,158,11,0.4) 0%, transparent 100%),
                radial-gradient(1px 1px at 90% 10%, rgba(255,255,255,0.3) 0%, transparent 100%),
                radial-gradient(1px 1px at 45% 50%, rgba(255,255,255,0.2) 0%, transparent 100%),
                radial-gradient(1.5px 1.5px at 60% 85%, rgba(245,158,11,0.3) 0%, transparent 100%),
                radial-gradient(1px 1px at 5% 45%, rgba(255,255,255,0.3) 0%, transparent 100%),
                radial-gradient(1px 1px at 75% 55%, rgba(255,255,255,0.25) 0%, transparent 100%),
                radial-gradient(1px 1px at 35% 35%, rgba(255,255,255,0.2) 0%, transparent 100%),
                radial-gradient(1px 1px at 95% 90%, rgba(255,255,255,0.3) 0%, transparent 100%);
            animation: starTwinkle 8s ease-in-out infinite alternate;
        }

        @keyframes starTwinkle {
            0% { opacity: 0.6; }
            50% { opacity: 1; }
            100% { opacity: 0.7; }
        }

        /* Navigation - Glass */
        .nav {
            background: var(--bg-nav);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            border-bottom: 1px solid var(--border-primary);
            padding: 0 1.5rem;
            position: sticky;
            top: 0;
            z-index: 100;
            transition: all 0.3s ease;
        }

        .nav-container {
            max-width: 1400px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            height: 64px;
        }

        .logo {
            font-family: 'DM Serif Display', serif;
            font-size: 1.5rem;
            color: var(--text-primary);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .logo-img {
            height: 50px;
            width: auto;
            object-fit: contain;
        }

        .logo-icon {
            width: 36px;
            height: 36px;
            background: linear-gradient(135deg, var(--amber-500), var(--amber-400));
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            color: var(--text-inverse);
            font-family: 'Outfit', sans-serif;
            font-size: 1.1rem;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .nav-link {
            color: var(--text-secondary);
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            transition: all 0.2s;
        }

        .nav-link:hover, .nav-link.active {
            color: var(--text-primary);
            background: var(--bg-card);
        }

        .nav-link.active {
            background: rgba(245, 158, 11, 0.15);
            color: var(--amber-400);
        }

        .nav-user {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .user-avatar {
            width: 36px;
            height: 36px;
            background: linear-gradient(135deg, var(--amber-400), var(--amber-500));
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 0.85rem;
            color: var(--text-inverse);
        }

        .user-name {
            font-size: 0.9rem;
            color: var(--text-primary);
            font-weight: 500;
        }

        .user-role {
            font-size: 0.75rem;
            padding: 0.2rem 0.5rem;
            border-radius: 4px;
            font-weight: 600;
        }

        .role-admin { background: rgba(239, 68, 68, 0.2); color: var(--red-400); }
        .role-senior { background: rgba(59, 130, 246, 0.2); color: #60a5fa; }
        .role-junior { background: rgba(16, 185, 129, 0.2); color: var(--green-400); }

        .btn-logout {
            background: transparent;
            border: 1px solid var(--border-secondary);
            color: var(--text-secondary);
            padding: 0.5rem 1rem;
            border-radius: 8px;
            font-size: 0.85rem;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-logout:hover {
            background: rgba(239, 68, 68, 0.1);
            border-color: var(--red-400);
            color: var(--red-400);
        }

        /* Theme Toggle */
        .theme-toggle {
            background: var(--bg-card);
            border: 1px solid var(--border-secondary);
            color: var(--text-secondary);
            padding: 0.5rem;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .theme-toggle:hover {
            background: var(--bg-card-hover);
            color: var(--amber-400);
            border-color: var(--border-hover);
        }

        .theme-toggle svg {
            width: 20px;
            height: 20px;
        }

        .theme-icon-light, .theme-icon-dark { display: none; }
        [data-theme="dark"] .theme-icon-light { display: block; }
        [data-theme="dark"] .theme-icon-dark { display: none; }
        [data-theme="light"] .theme-icon-light { display: none; }
        [data-theme="light"] .theme-icon-dark { display: block; }
        :root .theme-icon-light { display: block; }
        :root .theme-icon-dark { display: none; }

        /* Main Content */
        .main-content {
            max-width: 1400px;
            margin: 0 auto;
            padding: 2rem 1.5rem;
        }

        /* Alerts */
        .alert {
            padding: 1rem 1.25rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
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

        /* Cards - Glassmorphism */
        .card {
            background: var(--bg-card);
            border: 1px solid var(--border-primary);
            border-radius: 16px;
            padding: 1.5rem;
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            transition: all 0.3s ease;
        }

        [data-theme="dark"] .card {
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.03);
        }

        [data-theme="light"] .card {
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid var(--border-primary);
        }

        .card-title {
            font-family: 'DM Serif Display', serif;
            font-size: 1.25rem;
            color: var(--text-primary);
        }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.75rem 1.5rem;
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.9rem;
            text-decoration: none;
            transition: all 0.2s;
            cursor: pointer;
            border: none;
            font-family: 'Outfit', sans-serif;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--amber-500), var(--amber-400));
            color: var(--text-inverse);
        }

        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 20px rgba(245, 158, 11, 0.3);
        }

        .btn-secondary {
            background: var(--bg-card);
            color: var(--text-primary);
            border: 1px solid var(--border-secondary);
        }

        .btn-secondary:hover {
            background: var(--bg-card-hover);
        }

        .btn-success {
            background: linear-gradient(135deg, var(--green-500), var(--teal-500, #14b8a6));
            color: #ffffff;
            box-shadow: 0 4px 15px rgba(16, 185, 129, 0.25);
        }

        .btn-success:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 25px rgba(16, 185, 129, 0.35);
        }

        .btn-danger {
            background: rgba(239, 68, 68, 0.2);
            color: var(--red-400);
            border: 1px solid rgba(239, 68, 68, 0.3);
        }

        .btn-danger:hover {
            background: rgba(239, 68, 68, 0.3);
        }

        .btn-sm {
            padding: 0.5rem 1rem;
            font-size: 0.85rem;
        }

        /* Forms */
        .form-group {
            margin-bottom: 1.25rem;
        }

        .form-label {
            display: block;
            font-size: 0.9rem;
            font-weight: 500;
            color: var(--text-secondary);
            margin-bottom: 0.5rem;
        }

        .form-input, .form-select, .form-textarea {
            width: 100%;
            padding: 0.75rem 1rem;
            background: var(--bg-input);
            border: 1px solid var(--border-secondary);
            border-radius: 10px;
            color: var(--text-primary);
            font-size: 0.95rem;
            font-family: 'Outfit', sans-serif;
            transition: all 0.2s;
        }

        .form-input:focus, .form-select:focus, .form-textarea:focus {
            outline: none;
            border-color: var(--amber-400);
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.15);
        }

        .form-input::placeholder {
            color: var(--text-muted);
        }

        .form-select {
            cursor: pointer;
        }

        .form-select option {
            background: var(--bg-secondary);
            color: var(--text-primary);
        }

        /* Tables */
        .table-container {
            overflow-x: auto;
            border-radius: 12px;
            border: 1px solid var(--border-primary);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 1rem;
            text-align: left;
        }

        th {
            background: var(--bg-input);
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--text-muted);
            border-bottom: 1px solid var(--border-primary);
        }

        td {
            border-bottom: 1px solid var(--border-primary);
            font-size: 0.9rem;
            color: var(--text-primary);
        }

        tr:last-child td {
            border-bottom: none;
        }

        tr:hover td {
            background: var(--bg-card);
        }

        /* Badges */
        .badge {
            display: inline-flex;
            align-items: center;
            padding: 0.25rem 0.75rem;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .badge-disponible { background: rgba(59, 130, 246, 0.2); color: #60a5fa; }
        .badge-asignado { background: rgba(251, 191, 36, 0.2); color: var(--amber-400); }
        .badge-documentacion_pendiente { background: rgba(245, 158, 11, 0.2); color: #f59e0b; }
        .badge-en_estudio { background: rgba(34, 211, 238, 0.2); color: #22d3ee; }
        .badge-comparativa_lista { background: rgba(20, 184, 166, 0.2); color: var(--teal-500, #14b8a6); }
        .badge-propuesta_presentada { background: rgba(99, 102, 241, 0.2); color: #818cf8; }
        .badge-aceptado { background: rgba(139, 92, 246, 0.2); color: #a78bfa; }
        .badge-en_tramite { background: rgba(167, 139, 250, 0.2); color: #c4b5fd; }
        .badge-activado { background: rgba(16, 185, 129, 0.2); color: var(--green-400); }
        .badge-perdido { background: rgba(239, 68, 68, 0.2); color: var(--red-400); }
        .badge-incidencia { background: rgba(236, 72, 153, 0.2); color: #ec4899; }

        .badge-pending { background: rgba(251, 191, 36, 0.2); color: var(--amber-400); }
        .badge-approved { background: rgba(59, 130, 246, 0.2); color: #60a5fa; }
        .badge-paid { background: rgba(16, 185, 129, 0.2); color: var(--green-400); }
        .badge-cancelled { background: rgba(239, 68, 68, 0.2); color: var(--red-400); }

        /* Grid */
        .grid { display: grid; gap: 1.5rem; }
        .grid-2 { grid-template-columns: repeat(2, 1fr); }
        .grid-3 { grid-template-columns: repeat(3, 1fr); }
        .grid-4 { grid-template-columns: repeat(4, 1fr); }
        .grid-5 { grid-template-columns: repeat(5, 1fr); }
        .grid-6 { grid-template-columns: repeat(6, 1fr); }

        @media (max-width: 1024px) {
            .grid-4 { grid-template-columns: repeat(2, 1fr); }
            .grid-3 { grid-template-columns: repeat(2, 1fr); }
            .grid-6 { grid-template-columns: repeat(3, 1fr); }
        }

        @media (max-width: 640px) {
            .grid-4, .grid-3, .grid-2, .grid-6 { grid-template-columns: 1fr; }
            .nav-links { display: none; }
            .nav { padding: 0 1rem; }
            .nav-container { height: 56px; }
            .logo-img { height: 36px; }
            .user-info > div { display: none; }
            .user-avatar { width: 32px; height: 32px; font-size: 0.75rem; }
            .nav-user { gap: 0.5rem; }
            .btn-logout { padding: 0.4rem 0.75rem; font-size: 0.8rem; }
            .theme-toggle { padding: 0.4rem; }
            .theme-toggle svg { width: 18px; height: 18px; }
            .main-content { padding: 1rem; }
            .page-header { flex-direction: column; align-items: flex-start; gap: 1rem; }
            .page-title { font-size: 1.5rem; }
        }

        /* Mobile menu */
        .mobile-menu-btn {
            display: none;
            background: var(--bg-card);
            border: 1px solid var(--border-secondary);
            color: var(--text-secondary);
            padding: 0.5rem;
            border-radius: 8px;
            cursor: pointer;
        }

        .mobile-menu-btn svg {
            width: 20px;
            height: 20px;
        }

        .mobile-menu {
            display: none;
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: var(--bg-nav);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--border-primary);
            padding: 1rem;
            flex-direction: column;
            gap: 0.5rem;
        }

        .mobile-menu.active {
            display: flex;
        }

        .mobile-menu .nav-link {
            display: block;
            padding: 0.75rem 1rem;
        }

        .mobile-user-info {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem 1rem;
            border-bottom: 1px solid var(--border-primary);
            margin-bottom: 0.5rem;
        }

        .mobile-user-info .user-name {
            font-size: 0.9rem;
        }

        .mobile-user-info .user-role {
            font-size: 0.7rem;
        }

        @media (max-width: 640px) {
            .mobile-menu-btn { display: flex; align-items: center; justify-content: center; }
            .nav { position: relative; }
            .desktop-only { display: none !important; }
        }

        @media (min-width: 641px) {
            .mobile-menu { display: none !important; }
        }

        /* Stats - Glassmorphism with colored accents */
        .stat-card {
            background: var(--bg-card);
            border: 1px solid var(--border-primary);
            border-radius: 16px;
            padding: 1.5rem;
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        [data-theme="dark"] .stat-card {
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.03);
        }

        [data-theme="light"] .stat-card {
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
        }

        .stat-card:hover {
            border-color: var(--border-hover);
            box-shadow: var(--glow-amber);
        }

        .stat-card:nth-child(1) { border-top: 2px solid var(--amber-400); }
        .stat-card:nth-child(2) { border-top: 2px solid var(--teal-500, #14b8a6); }
        .stat-card:nth-child(3) { border-top: 2px solid var(--green-400); }
        .stat-card:nth-child(4) { border-top: 2px solid var(--amber-300); }

        .stat-value {
            font-family: 'DM Serif Display', serif;
            font-size: 2.25rem;
            color: var(--amber-400);
            line-height: 1;
        }

        .stat-card:nth-child(2) .stat-value { color: var(--teal-500, #14b8a6); }
        .stat-card:nth-child(3) .stat-value { color: var(--green-400); }
        .stat-card:nth-child(4) .stat-value { color: var(--amber-300); }

        .stat-label {
            font-size: 0.85rem;
            color: var(--text-muted);
            margin-top: 0.5rem;
        }

        /* Page Header */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        .page-title {
            font-family: 'DM Serif Display', serif;
            font-size: 2rem;
            color: var(--text-primary);
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
        }

        .empty-state svg {
            width: 64px;
            height: 64px;
            color: var(--text-muted);
            margin-bottom: 1rem;
        }

        .empty-state h3 {
            font-size: 1.1rem;
            color: var(--text-primary);
            margin-bottom: 0.5rem;
        }

        .empty-state p {
            color: var(--text-muted);
            font-size: 0.9rem;
        }

        /* Lead Card - Glassmorphism */
        .lead-card {
            background: var(--bg-card);
            border: 1px solid var(--border-primary);
            border-radius: 16px;
            padding: 1.5rem;
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        [data-theme="dark"] .lead-card {
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.03);
        }

        [data-theme="light"] .lead-card {
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
        }

        .lead-card:hover {
            border-color: var(--border-hover);
            transform: translateY(-3px);
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.3), var(--glow-amber);
        }

        .lead-card-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 1rem;
        }

        .lead-card-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--text-primary);
        }

        .lead-card-title a {
            color: inherit;
            text-decoration: none;
        }

        .lead-card-title a:hover {
            color: var(--amber-400);
        }

        .lead-card-subtitle {
            font-size: 0.9rem;
            color: var(--text-muted);
        }

        .lead-card-details {
            font-size: 0.85rem;
            color: var(--text-secondary);
            margin-bottom: 1rem;
        }

        .lead-card-details p {
            margin-bottom: 0.25rem;
        }

        .lead-card-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 1rem;
            border-top: 1px solid var(--border-primary);
            font-size: 0.8rem;
            color: var(--text-muted);
        }

        /* Pagination */
        .pagination {
            display: flex;
            justify-content: center;
            margin-top: 2rem;
        }

        .pagination-nav {
            display: flex;
            justify-content: center;
        }

        .pagination-links {
            display: flex;
            align-items: center;
            gap: 0.4rem;
            flex-wrap: wrap;
            justify-content: center;
        }

        .page-item {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 38px;
            height: 38px;
            padding: 0 0.65rem;
            border-radius: 8px;
            font-size: 0.875rem;
            font-weight: 500;
            font-family: 'Outfit', sans-serif;
            text-decoration: none;
            transition: all 0.2s;
            background: var(--bg-card);
            color: var(--text-secondary);
            border: 1px solid var(--border-primary);
            cursor: pointer;
        }

        a.page-item:hover {
            background: rgba(245, 158, 11, 0.15);
            color: var(--amber-400);
            border-color: var(--border-hover);
        }

        .page-active {
            background: linear-gradient(135deg, var(--amber-500), var(--amber-400)) !important;
            color: var(--text-inverse) !important;
            border-color: transparent !important;
            font-weight: 600;
        }

        .page-disabled {
            opacity: 0.35;
            cursor: default;
        }

        .page-dots {
            border: none;
            background: transparent;
            color: var(--text-muted);
            cursor: default;
            min-width: auto;
            padding: 0 0.25rem;
        }

        /* Back Link */
        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--amber-400);
            text-decoration: none;
            font-size: 0.9rem;
            margin-bottom: 1.5rem;
        }

        .back-link:hover {
            color: var(--amber-300);
        }

        /* Flex utilities */
        .flex { display: flex; }
        .flex-wrap { flex-wrap: wrap; }
        .items-center { align-items: center; }
        .justify-between { justify-content: space-between; }
        .gap-2 { gap: 0.5rem; }
        .gap-4 { gap: 1rem; }

        /* Text utilities */
        .text-amber { color: var(--amber-400); }
        .text-muted { color: var(--text-muted); }
        .text-sm { font-size: 0.875rem; }
        .text-xs { font-size: 0.75rem; }
        .font-medium { font-weight: 500; }
        .font-semibold { font-weight: 600; }

        /* Spacing */
        .mb-2 { margin-bottom: 0.5rem; }
        .mb-4 { margin-bottom: 1rem; }
        .mb-6 { margin-bottom: 1.5rem; }
        .mt-2 { margin-top: 0.5rem; }
        .mt-4 { margin-top: 1rem; }
        .mt-6 { margin-top: 1.5rem; }
        .pt-4 { padding-top: 1rem; }

        /* Additional flex utilities */
        .justify-end { justify-content: flex-end; }
        .flex-col { flex-direction: column; }
        .gap-3 { gap: 0.75rem; }
        .inline { display: inline; }

        /* Form Sections */
        .form-section {
            padding-bottom: 1.5rem;
            margin-bottom: 1.5rem;
            border-bottom: 1px solid var(--border-primary);
        }

        .form-section-title {
            font-family: 'DM Serif Display', serif;
            font-size: 1.1rem;
            color: var(--text-primary);
            margin-bottom: 1rem;
        }

        /* File Input */
        .file-input {
            padding: 0.5rem;
        }

        .file-input::file-selector-button {
            padding: 0.5rem 1rem;
            margin-right: 1rem;
            background: linear-gradient(135deg, var(--amber-500), var(--amber-400));
            color: var(--text-inverse);
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.85rem;
            cursor: pointer;
            font-family: 'Outfit', sans-serif;
        }

        .file-input::file-selector-button:hover {
            opacity: 0.9;
        }

        /* Button Warning */
        .btn-warning {
            background: rgba(251, 191, 36, 0.2);
            color: var(--amber-400);
            border: 1px solid rgba(251, 191, 36, 0.3);
        }

        .btn-warning:hover {
            background: rgba(251, 191, 36, 0.3);
        }

        /* Button Icons */
        .btn-icon {
            padding: 0.5rem;
            background: transparent;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-icon:hover {
            background: rgba(255, 255, 255, 0.05);
        }

        /* Role badges for notes */
        .badge-admin { background: rgba(239, 68, 68, 0.2); color: var(--red-400); }
        .badge-senior { background: rgba(59, 130, 246, 0.2); color: #60a5fa; }
        .badge-junior { background: rgba(16, 185, 129, 0.2); color: var(--green-400); }

        /* Status badges */
        .badge-active { background: rgba(16, 185, 129, 0.2); color: var(--green-400); }
        .badge-inactive { background: rgba(107, 126, 176, 0.2); color: var(--navy-400); }
        .badge-info { background: rgba(34, 211, 238, 0.2); color: #22d3ee; }

        /* Text alignment */
        .text-center { text-align: center; }
        .text-2xl { font-size: 1.5rem; }
        .font-bold { font-weight: 700; }

        /* Table glassmorphism */
        [data-theme="dark"] .table-container {
            background: var(--bg-card);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
        }

        /* Enhanced page title */
        .page-subtitle {
            font-size: 1rem;
            color: var(--text-muted);
            margin-top: 0.25rem;
        }

        /* Amber text highlight for keywords */
        .text-gold { color: var(--amber-400); font-weight: 600; }
        .text-teal { color: var(--teal-500, #14b8a6); }
        .text-green { color: var(--green-400); }

    </style>
</head>
<body>
    <div class="app-bg"></div>

    @auth
    <nav class="nav">
        <div class="nav-container">
            <div class="flex items-center gap-4">
                <a href="{{ route('leads.index') }}" class="logo">
                    <img src="/images/logo.png" alt="Acepta un Lead" class="logo-img">
                </a>
                <div class="nav-links">
                    <a href="{{ route('leads.index') }}" class="nav-link {{ request()->routeIs('leads.index') ? 'active' : '' }}">Leads</a>
                    @if(auth()->user()->isJunior() || auth()->user()->isAdmin())
                    <a href="{{ route('prospects.index') }}" class="nav-link {{ request()->routeIs('prospects.*') ? 'active' : '' }}">Prospectos</a>
                    @endif
                    @if(auth()->user()->isJunior())
                    <a href="{{ route('leads.create') }}" class="nav-link {{ request()->routeIs('leads.create') ? 'active' : '' }}">Crear Lead</a>
                    @endif
                    <a href="{{ route('commissions.index') }}" class="nav-link {{ request()->routeIs('commissions.*') ? 'active' : '' }}">Mis Comisiones</a>
                    @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.*') ? 'active' : '' }}">Admin</a>
                    @endif
                </div>
            </div>
            <div class="nav-user">
                <div class="user-info">
                    <div class="user-avatar">{{ strtoupper(substr(auth()->user()->full_name, 0, 2)) }}</div>
                    <div>
                        <div class="user-name">{{ auth()->user()->full_name }}</div>
                        @foreach(auth()->user()->roleEntries as $entry)
                            <span class="user-role role-{{ $entry->role->value }}">{{ $entry->role->label() }}</span>
                        @endforeach
                    </div>
                </div>
                <button type="button" class="theme-toggle" onclick="toggleTheme()" title="Cambiar tema">
                    <svg class="theme-icon-light" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="5"/>
                        <path d="M12 1v2M12 21v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M1 12h2M21 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42"/>
                    </svg>
                    <svg class="theme-icon-dark" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/>
                    </svg>
                </button>
                <a href="{{ route('home') }}" class="btn-logout desktop-only" style="text-decoration: none;">Inicio</a>
                <form action="{{ route('logout') }}" method="POST" class="desktop-only">
                    @csrf
                    <button type="submit" class="btn-logout">Salir</button>
                </form>
                <button type="button" class="mobile-menu-btn" onclick="toggleMobileMenu()">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="3" y1="6" x2="21" y2="6"/>
                        <line x1="3" y1="12" x2="21" y2="12"/>
                        <line x1="3" y1="18" x2="21" y2="18"/>
                    </svg>
                </button>
            </div>
        </div>
        <!-- Mobile Menu -->
        <div class="mobile-menu" id="mobileMenu">
            <div class="mobile-user-info">
                <div class="user-avatar">{{ strtoupper(substr(auth()->user()->full_name, 0, 2)) }}</div>
                <div>
                    <div class="user-name">{{ auth()->user()->full_name }}</div>
                    @foreach(auth()->user()->roleEntries as $entry)
                        <span class="user-role role-{{ $entry->role->value }}">{{ $entry->role->label() }}</span>
                    @endforeach
                </div>
            </div>
            <a href="{{ route('leads.index') }}" class="nav-link {{ request()->routeIs('leads.index') ? 'active' : '' }}">Leads</a>
            @if(auth()->user()->isJunior() || auth()->user()->isAdmin())
            <a href="{{ route('prospects.index') }}" class="nav-link {{ request()->routeIs('prospects.*') ? 'active' : '' }}">Prospectos</a>
            @endif
            @if(auth()->user()->isJunior())
            <a href="{{ route('leads.create') }}" class="nav-link {{ request()->routeIs('leads.create') ? 'active' : '' }}">Crear Lead</a>
            @endif
            <a href="{{ route('commissions.index') }}" class="nav-link {{ request()->routeIs('commissions.*') ? 'active' : '' }}">Mis Comisiones</a>
            @if(auth()->user()->isAdmin())
            <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.*') ? 'active' : '' }}">Admin</a>
            @endif
            <a href="{{ route('home') }}" class="nav-link">Inicio</a>
            <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                @csrf
                <button type="submit" class="nav-link" style="width: 100%; text-align: left; background: none; border: none; cursor: pointer; color: var(--red-400);">Cerrar sesión</button>
            </form>
        </div>
    </nav>
    @endauth

    <main class="main-content">
        @if(session('success'))
        <div class="alert alert-success">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                <polyline points="22 4 12 14.01 9 11.01"/>
            </svg>
            {{ session('success') }}
        </div>
        @endif

        @if($errors->any())
        <div class="alert alert-error">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="10"/>
                <line x1="12" y1="8" x2="12" y2="12"/>
                <line x1="12" y1="16" x2="12.01" y2="16"/>
            </svg>
            <div>
                @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
                @endforeach
            </div>
        </div>
        @endif

        @yield('content')
    </main>

    <script>
        // Theme management
        function getTheme() {
            return localStorage.getItem('theme') || 'dark';
        }

        function setTheme(theme) {
            document.documentElement.setAttribute('data-theme', theme);
            localStorage.setItem('theme', theme);
        }

        function toggleTheme() {
            const currentTheme = getTheme();
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
            setTheme(newTheme);
        }

        // Mobile menu
        function toggleMobileMenu() {
            const menu = document.getElementById('mobileMenu');
            menu.classList.toggle('active');
        }

        // Close mobile menu when clicking outside
        document.addEventListener('click', function(e) {
            const menu = document.getElementById('mobileMenu');
            const btn = document.querySelector('.mobile-menu-btn');
            if (menu && btn && !menu.contains(e.target) && !btn.contains(e.target)) {
                menu.classList.remove('active');
            }
        });

        // Initialize theme on page load
        (function() {
            const savedTheme = getTheme();
            document.documentElement.setAttribute('data-theme', savedTheme);
        })();
    </script>
</body>
</html>
