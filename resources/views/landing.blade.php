<!DOCTYPE html>
<html lang="es">
<script>
    (function() {
        const theme = localStorage.getItem('theme') || 'dark';
        document.documentElement.setAttribute('data-theme', theme);
    })();
</script>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acepta un Lead - Setters y Closers trabajando juntos</title>
    <meta name="description" content="Plataforma para setters y closers freelance. Los setters consiguen reuniones, los closers cierran ventas y todos cobran comisiones importantes.">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root, [data-theme="dark"] {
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
            --teal-500: #14b8a6;
            --blue-500: #3b82f6;
            --blue-400: #60a5fa;
            --purple-500: #8b5cf6;
            --white: #ffffff;
            --bg-primary: #080b16;
            --bg-card: rgba(20, 28, 55, 0.55);
            --text-primary: #ffffff;
            --text-inverse: #080b16;
            --border-primary: rgba(107, 126, 176, 0.12);
        }

        [data-theme="light"] {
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
            --white: #1e293b;
            --bg-primary: #f8fafc;
            --bg-card: rgba(255, 255, 255, 0.9);
            --text-primary: #1e293b;
            --text-inverse: #ffffff;
            --border-primary: rgba(148, 163, 184, 0.3);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        html { scroll-behavior: smooth; }

        body {
            font-family: 'Outfit', sans-serif;
            background: var(--navy-950);
            color: var(--white);
            overflow-x: hidden;
            line-height: 1.6;
        }

        .serif { font-family: 'DM Serif Display', serif; }

        /* Cosmic Background */
        .cosmic-bg {
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            z-index: -2;
            background:
                radial-gradient(ellipse 90% 60% at 50% 40%, rgba(140, 80, 20, 0.12) 0%, transparent 60%),
                radial-gradient(ellipse 70% 50% at 20% 30%, rgba(53, 69, 115, 0.3) 0%, transparent 50%),
                radial-gradient(ellipse 60% 40% at 80% 60%, rgba(245, 158, 11, 0.08) 0%, transparent 50%),
                radial-gradient(ellipse 100% 100% at 50% 100%, rgba(180, 100, 20, 0.06) 0%, transparent 40%),
                var(--navy-950);
        }

        /* Stars */
        .stars {
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            z-index: -1;
            pointer-events: none;
        }

        [data-theme="dark"] .stars {
            background-image:
                radial-gradient(1px 1px at 10% 15%, rgba(255,255,255,0.5) 0%, transparent 100%),
                radial-gradient(1px 1px at 25% 60%, rgba(255,255,255,0.3) 0%, transparent 100%),
                radial-gradient(1.5px 1.5px at 35% 25%, rgba(245,190,70,0.5) 0%, transparent 100%),
                radial-gradient(1px 1px at 50% 80%, rgba(255,255,255,0.35) 0%, transparent 100%),
                radial-gradient(1px 1px at 65% 10%, rgba(255,255,255,0.4) 0%, transparent 100%),
                radial-gradient(1px 1px at 75% 45%, rgba(255,255,255,0.25) 0%, transparent 100%),
                radial-gradient(1.5px 1.5px at 85% 70%, rgba(245,158,11,0.35) 0%, transparent 100%),
                radial-gradient(1px 1px at 15% 85%, rgba(255,255,255,0.3) 0%, transparent 100%),
                radial-gradient(1px 1px at 40% 50%, rgba(255,255,255,0.2) 0%, transparent 100%),
                radial-gradient(1px 1px at 90% 30%, rgba(255,255,255,0.35) 0%, transparent 100%),
                radial-gradient(1px 1px at 5% 55%, rgba(255,255,255,0.3) 0%, transparent 100%),
                radial-gradient(1px 1px at 55% 40%, rgba(255,255,255,0.2) 0%, transparent 100%),
                radial-gradient(1px 1px at 95% 85%, rgba(255,255,255,0.3) 0%, transparent 100%),
                radial-gradient(1px 1px at 20% 35%, rgba(255,255,255,0.25) 0%, transparent 100%),
                radial-gradient(1.5px 1.5px at 60% 95%, rgba(245,158,11,0.3) 0%, transparent 100%),
                radial-gradient(1px 1px at 45% 5%, rgba(255,255,255,0.4) 0%, transparent 100%),
                radial-gradient(1px 1px at 80% 20%, rgba(255,255,255,0.3) 0%, transparent 100%),
                radial-gradient(1px 1px at 30% 75%, rgba(255,255,255,0.25) 0%, transparent 100%);
            animation: twinkle 6s ease-in-out infinite alternate;
        }

        @keyframes twinkle {
            0% { opacity: 0.7; }
            100% { opacity: 1; }
        }

        /* Decorative golden curve */
        .golden-curve {
            position: absolute;
            bottom: -2px;
            left: 0;
            right: 0;
            height: 200px;
            background: radial-gradient(ellipse 80% 100% at 50% 100%, rgba(245,158,11,0.08) 0%, transparent 70%);
            pointer-events: none;
        }

        /* Light theme overrides */
        [data-theme="light"] .cosmic-bg {
            background:
                radial-gradient(ellipse 80% 50% at 20% 40%, rgba(245, 158, 11, 0.08) 0%, transparent 50%),
                radial-gradient(ellipse 60% 40% at 80% 60%, rgba(59, 130, 246, 0.06) 0%, transparent 50%),
                var(--navy-950);
        }

        /* Theme Toggle */
        .theme-toggle {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.15);
            color: var(--navy-200);
            padding: 0.5rem;
            border-radius: 50%;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px; height: 40px;
        }

        .theme-toggle:hover {
            background: rgba(255, 255, 255, 0.1);
            color: var(--amber-400);
            border-color: rgba(245, 158, 11, 0.3);
        }

        .theme-toggle svg { width: 20px; height: 20px; }

        .theme-icon-light, .theme-icon-dark { display: none; }
        [data-theme="dark"] .theme-icon-light { display: block; }
        [data-theme="dark"] .theme-icon-dark { display: none; }
        [data-theme="light"] .theme-icon-light { display: none; }
        [data-theme="light"] .theme-icon-dark { display: block; }
        :root .theme-icon-light { display: block; }
        :root .theme-icon-dark { display: none; }

        [data-theme="light"] .theme-toggle {
            background: rgba(0, 0, 0, 0.05);
            border: 1px solid rgba(0, 0, 0, 0.1);
        }
        [data-theme="light"] .theme-toggle:hover {
            background: rgba(0, 0, 0, 0.1);
        }

        /* Navigation */
        .nav {
            position: fixed;
            top: 0; left: 0; right: 0;
            z-index: 100;
            padding: 1.25rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .nav.scrolled {
            background: rgba(8, 11, 22, 0.85);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            padding: 0.75rem 2rem;
            border-bottom: 1px solid rgba(107, 126, 176, 0.1);
        }

        [data-theme="light"] .nav.scrolled {
            background: rgba(255, 255, 255, 0.9);
            border-bottom: 1px solid rgba(148, 163, 184, 0.2);
        }

        .nav-inner {
            max-width: 1200px;
            margin: 0 auto;
            width: 100%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-family: 'DM Serif Display', serif;
            font-size: 1.4rem;
            color: var(--white);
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
            width: 42px; height: 42px;
            background: linear-gradient(135deg, var(--amber-500), var(--amber-300));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            color: var(--navy-950);
            font-family: 'Outfit', sans-serif;
            font-size: 1.1rem;
            box-shadow: 0 0 20px rgba(245, 158, 11, 0.25);
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 2rem;
        }

        .nav-link {
            color: var(--navy-200);
            text-decoration: none;
            font-size: 0.95rem;
            font-weight: 500;
            transition: color 0.3s;
        }
        .nav-link:hover { color: var(--white); }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.75rem 1.5rem;
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.95rem;
            text-decoration: none;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
            border: none;
            font-family: 'Outfit', sans-serif;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--amber-500), var(--amber-400));
            color: var(--navy-950);
            border: 1px solid rgba(245, 158, 11, 0.5);
            box-shadow: 0 4px 20px rgba(245, 158, 11, 0.25);
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(245, 158, 11, 0.35);
        }

        .btn-secondary {
            background: rgba(255, 255, 255, 0.05);
            color: var(--white);
            border: 1px solid rgba(255, 255, 255, 0.15);
        }
        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.1);
            border-color: rgba(255, 255, 255, 0.25);
        }

        .btn-ghost {
            background: transparent;
            color: var(--navy-200);
            padding: 0.75rem 1.25rem;
        }
        .btn-ghost:hover { color: var(--white); }

        /* HERO */
        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 8rem 2rem 4rem;
            position: relative;
            overflow: hidden;
        }

        .hero-container {
            max-width: 1200px;
            margin: 0 auto;
            width: 100%;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            align-items: center;
        }

        .hero-title {
            font-family: 'DM Serif Display', serif;
            font-size: clamp(2.5rem, 5.5vw, 4.5rem);
            line-height: 1.1;
            margin-bottom: 1.5rem;
            animation: fadeInUp 0.8s ease-out;
        }

        .hero-title em {
            font-style: italic;
            color: var(--amber-400);
        }

        .hero-title .highlight {
            background: linear-gradient(135deg, var(--amber-400), var(--amber-300));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-weight: 700;
        }

        .hero-subtitle {
            font-size: 1.05rem;
            color: var(--navy-200);
            max-width: 540px;
            margin-bottom: 1.5rem;
            animation: fadeInUp 0.8s ease-out 0.15s backwards;
        }

        .hero-checks {
            display: flex;
            gap: 1.5rem;
            margin-bottom: 2.5rem;
            flex-wrap: wrap;
            animation: fadeInUp 0.8s ease-out 0.25s backwards;
        }

        .hero-check {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.9rem;
            font-weight: 500;
        }

        .hero-check svg {
            width: 20px; height: 20px;
            color: var(--green-400);
        }

        .hero-check span { color: var(--green-400); }

        .hero-ctas {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
            animation: fadeInUp 0.8s ease-out 0.35s backwards;
        }

        .hero-visual {
            display: flex;
            justify-content: center;
            align-items: center;
            animation: fadeInUp 0.8s ease-out 0.2s backwards;
        }

        .hero-illustration {
            width: 100%;
            max-width: 480px;
            aspect-ratio: 1;
            position: relative;
        }

        .hero-glow {
            position: absolute;
            top: 50%; left: 50%;
            transform: translate(-50%, -50%);
            width: 350px; height: 350px;
            background: radial-gradient(circle, rgba(245, 158, 11, 0.15) 0%, transparent 70%);
            border-radius: 50%;
        }

        .hero-circle {
            position: absolute;
            border-radius: 50%;
            border: 1px solid rgba(245, 158, 11, 0.15);
        }

        .hero-circle-1 {
            top: 50%; left: 50%;
            transform: translate(-50%, -50%);
            width: 300px; height: 300px;
            animation: spin 40s linear infinite;
        }

        .hero-circle-2 {
            top: 50%; left: 50%;
            transform: translate(-50%, -50%);
            width: 220px; height: 220px;
            border-color: rgba(245, 158, 11, 0.2);
            animation: spin 30s linear infinite reverse;
        }

        .hero-circle-3 {
            top: 50%; left: 50%;
            transform: translate(-50%, -50%);
            width: 140px; height: 140px;
            border-color: rgba(245, 158, 11, 0.25);
        }

        .hero-dot {
            position: absolute;
            width: 10px; height: 10px;
            border-radius: 50%;
            animation: floatDot 4s ease-in-out infinite;
        }

        .hero-dot-1 { top: 15%; left: 60%; background: var(--amber-400); animation-delay: 0s; }
        .hero-dot-2 { top: 70%; left: 25%; background: var(--blue-400); animation-delay: 1s; width: 8px; height: 8px; }
        .hero-dot-3 { top: 40%; left: 80%; background: var(--green-400); animation-delay: 2s; width: 7px; height: 7px; }
        .hero-dot-4 { top: 80%; left: 70%; background: var(--purple-500); animation-delay: 0.5s; width: 6px; height: 6px; }

        .hero-center-icon {
            position: absolute;
            top: 50%; left: 50%;
            transform: translate(-50%, -50%);
            width: 80px; height: 80px;
            background: linear-gradient(135deg, var(--amber-500), var(--amber-300));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 0 40px rgba(245, 158, 11, 0.3);
        }

        .hero-center-icon svg {
            width: 40px; height: 40px;
            color: var(--navy-950);
        }

        @keyframes spin { from { transform: translate(-50%, -50%) rotate(0deg); } to { transform: translate(-50%, -50%) rotate(360deg); } }
        @keyframes floatDot { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-12px); } }
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }

        /* HERO NOTE */
        .hero-note {
            max-width: 1200px;
            margin: -2rem auto 0;
            padding: 0 2rem 4rem;
            animation: fadeInUp 0.8s ease-out 0.5s backwards;
        }

        .hero-note p {
            color: var(--navy-200);
            font-size: 0.95rem;
            line-height: 1.7;
        }

        .hero-note .text-gold { color: var(--amber-400); font-weight: 600; }

        /* ROLES SECTION */
        .roles {
            padding: 6rem 2rem;
            position: relative;
        }

        .section-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .section-header {
            text-align: center;
            margin-bottom: 4rem;
        }

        .section-title {
            font-family: 'DM Serif Display', serif;
            font-size: clamp(2rem, 4.5vw, 3rem);
            margin-bottom: 1rem;
        }

        .section-title em { font-style: italic; color: var(--amber-400); }

        .section-subtitle {
            font-size: 1.1rem;
            color: var(--navy-400);
            max-width: 600px;
            margin: 0 auto;
        }

        .roles-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.5rem;
        }

        .role-card {
            background: rgba(20, 28, 55, 0.5);
            border: 1px solid rgba(107, 126, 176, 0.12);
            border-radius: 20px;
            padding: 2rem;
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            position: relative;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .role-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 3px;
            opacity: 0;
            transition: opacity 0.4s;
        }

        .role-card:nth-child(1)::before { background: linear-gradient(90deg, #10b981, #059669); }
        .role-card:nth-child(2)::before { background: linear-gradient(90deg, #3b82f6, #2563eb); }
        .role-card:nth-child(3)::before { background: linear-gradient(90deg, #8b5cf6, #7c3aed); }

        .role-card:hover {
            transform: translateY(-6px);
            border-color: rgba(245, 158, 11, 0.25);
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3), 0 0 30px rgba(245, 158, 11, 0.08);
        }

        .role-card:hover::before { opacity: 1; }

        [data-theme="light"] .role-card {
            background: rgba(255, 255, 255, 0.9);
            border-color: rgba(148, 163, 184, 0.3);
        }

        .role-icon {
            width: 56px; height: 56px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.25rem;
        }

        .role-card:nth-child(1) .role-icon { background: linear-gradient(135deg, #10b981, #059669); }
        .role-card:nth-child(2) .role-icon { background: linear-gradient(135deg, #3b82f6, #2563eb); }
        .role-card:nth-child(3) .role-icon { background: linear-gradient(135deg, #8b5cf6, #7c3aed); }

        .role-title {
            font-family: 'DM Serif Display', serif;
            font-size: 1.6rem;
            margin-bottom: 0.25rem;
        }

        .role-subtitle {
            font-size: 0.9rem;
            color: var(--amber-400);
            font-weight: 600;
            margin-bottom: 1rem;
        }

        .role-description {
            color: var(--navy-200);
            font-size: 0.95rem;
            line-height: 1.6;
            margin-bottom: 1.25rem;
        }

        .role-features {
            list-style: none;
        }

        .role-features li {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            padding: 0.4rem 0;
            color: var(--navy-200);
            font-size: 0.9rem;
        }

        .role-features li::before {
            content: '';
            width: 18px; height: 18px;
            min-width: 18px;
            background: url("data:image/svg+xml,%3Csvg viewBox='0 0 24 24' fill='none' stroke='%23fbbf24' stroke-width='2.5' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M20 6L9 17l-5-5'/%3E%3C/svg%3E") center/contain no-repeat;
        }

        .role-cta {
            margin-top: 1.5rem;
        }

        .role-cta .btn {
            width: 100%;
            padding: 0.7rem 1.25rem;
            font-size: 0.9rem;
        }

        /* PROCESS FLOW */
        .process {
            padding: 6rem 2rem;
            position: relative;
        }

        .process-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 2rem;
            position: relative;
        }

        .process-card {
            background: rgba(20, 28, 55, 0.5);
            border: 1px solid rgba(107, 126, 176, 0.12);
            border-radius: 20px;
            padding: 2rem;
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            text-align: center;
            position: relative;
            transition: all 0.3s;
        }

        .process-card:hover {
            border-color: rgba(245, 158, 11, 0.2);
            transform: translateY(-4px);
        }

        [data-theme="light"] .process-card {
            background: rgba(255, 255, 255, 0.9);
            border-color: rgba(148, 163, 184, 0.3);
        }

        .process-step {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px; height: 40px;
            background: rgba(245, 158, 11, 0.15);
            border: 1px solid rgba(245, 158, 11, 0.3);
            border-radius: 50%;
            color: var(--amber-400);
            font-weight: 700;
            font-size: 1rem;
            margin-bottom: 1rem;
        }

        .process-icon {
            width: 56px; height: 56px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
        }

        .process-card:nth-child(1) .process-icon { background: rgba(245, 158, 11, 0.15); color: var(--amber-400); }
        .process-card:nth-child(2) .process-icon { background: rgba(20, 184, 166, 0.15); color: var(--teal-500); }
        .process-card:nth-child(3) .process-icon { background: rgba(16, 185, 129, 0.15); color: var(--green-400); }

        .process-title {
            font-family: 'DM Serif Display', serif;
            font-size: 1.3rem;
            margin-bottom: 0.5rem;
        }

        .process-description {
            color: var(--navy-200);
            font-size: 0.9rem;
            margin-bottom: 1.25rem;
        }

        .process-badge {
            display: inline-block;
            padding: 0.4rem 1rem;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 600;
            margin-bottom: 1.25rem;
        }

        .process-card:nth-child(1) .process-badge {
            background: rgba(245, 158, 11, 0.15);
            color: var(--amber-400);
            border: 1px solid rgba(245, 158, 11, 0.3);
        }

        .process-card:nth-child(2) .process-badge {
            background: rgba(20, 184, 166, 0.15);
            color: var(--teal-500);
            border: 1px solid rgba(20, 184, 166, 0.3);
        }

        .process-card:nth-child(3) .process-badge {
            background: rgba(16, 185, 129, 0.15);
            color: var(--green-400);
            border: 1px solid rgba(16, 185, 129, 0.3);
        }

        .process-features {
            list-style: none;
            text-align: left;
        }

        .process-features li {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            padding: 0.35rem 0;
            color: var(--navy-200);
            font-size: 0.85rem;
        }

        .process-features li::before {
            content: '';
            width: 16px; height: 16px;
            min-width: 16px;
            background: url("data:image/svg+xml,%3Csvg viewBox='0 0 24 24' fill='none' stroke='%23fbbf24' stroke-width='2.5' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M20 6L9 17l-5-5'/%3E%3C/svg%3E") center/contain no-repeat;
        }

        /* CTA */
        .cta {
            padding: 6rem 2rem;
            position: relative;
        }

        .cta-container {
            max-width: 900px;
            margin: 0 auto;
            text-align: center;
            position: relative;
        }

        .cta-glow {
            position: absolute;
            top: 50%; left: 50%;
            transform: translate(-50%, -50%);
            width: 120%; height: 120%;
            background: radial-gradient(ellipse at center, rgba(245, 158, 11, 0.08) 0%, transparent 60%);
            pointer-events: none;
        }

        .cta-title {
            font-family: 'DM Serif Display', serif;
            font-size: clamp(2rem, 4.5vw, 3.5rem);
            margin-bottom: 1rem;
            position: relative;
        }

        .cta-subtitle {
            font-size: 1.1rem;
            color: var(--navy-200);
            max-width: 600px;
            margin: 0 auto 2rem;
            position: relative;
        }

        .cta-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
            position: relative;
        }

        .cta-buttons .btn {
            padding: 0.9rem 2rem;
            font-size: 1rem;
        }

        /* Footer */
        .footer {
            padding: 2.5rem 2rem;
            border-top: 1px solid rgba(107, 126, 176, 0.1);
        }

        .footer-container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .footer-text {
            color: var(--navy-400);
            font-size: 0.85rem;
        }

        .footer-links {
            display: flex;
            gap: 2rem;
        }

        .footer-link {
            color: var(--navy-400);
            text-decoration: none;
            font-size: 0.85rem;
            transition: color 0.3s;
        }
        .footer-link:hover { color: var(--white); }

        /* Mobile nav */
        .nav-actions-mobile {
            display: none;
            align-items: center;
            gap: 0.75rem;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .hero-container { grid-template-columns: 1fr; text-align: center; }
            .hero-subtitle { margin-left: auto; margin-right: auto; }
            .hero-checks { justify-content: center; }
            .hero-ctas { justify-content: center; }
            .hero-visual { display: none; }
            .roles-grid { grid-template-columns: 1fr; max-width: 480px; margin: 0 auto; }
            .process-grid { grid-template-columns: 1fr; max-width: 480px; margin: 0 auto; }
        }

        @media (max-width: 768px) {
            .nav-links { display: none; }
            .nav-actions-mobile { display: flex; }
            .hero { padding: 7rem 1.5rem 3rem; }
            .footer-container { flex-direction: column; gap: 1rem; text-align: center; }
            .footer-links { flex-wrap: wrap; justify-content: center; }
        }

        /* Scroll animations */
        .reveal {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.7s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .reveal.active {
            opacity: 1;
            transform: translateY(0);
        }

        /* Decorative star element */
        .deco-star {
            position: absolute;
            width: 30px; height: 30px;
            opacity: 0.15;
        }

        .deco-star::before, .deco-star::after {
            content: '';
            position: absolute;
            background: var(--amber-400);
        }

        .deco-star::before {
            top: 0; left: 50%;
            transform: translateX(-50%);
            width: 2px; height: 100%;
        }

        .deco-star::after {
            top: 50%; left: 0;
            transform: translateY(-50%);
            width: 100%; height: 2px;
        }
    </style>
</head>
<body>
    <div class="cosmic-bg"></div>
    <div class="stars"></div>

    <!-- Navigation -->
    <nav class="nav" id="nav">
        <div class="nav-inner">
            <a href="/" class="logo">
                <img src="/images/logo.png" alt="Acepta un Lead" class="logo-img">
            </a>
            <div class="nav-actions-mobile">
                <button type="button" class="theme-toggle" onclick="toggleTheme()" title="Cambiar tema">
                    <svg class="theme-icon-light" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="5"/><path d="M12 1v2M12 21v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M1 12h2M21 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42"/></svg>
                    <svg class="theme-icon-dark" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
                </button>
                <a href="/login" class="btn btn-ghost">Entrar</a>
            </div>
            <div class="nav-links">
                <a href="#como-funciona" class="nav-link">Como Funciona</a>
                <a href="#roles" class="nav-link">Roles</a>
                <button type="button" class="theme-toggle" onclick="toggleTheme()" title="Cambiar tema">
                    <svg class="theme-icon-light" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="5"/><path d="M12 1v2M12 21v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M1 12h2M21 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42"/></svg>
                    <svg class="theme-icon-dark" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
                </button>
                <a href="/login" class="btn btn-ghost">Iniciar Sesion</a>
                <a href="/register" class="btn btn-primary">Registrate</a>
            </div>
        </div>
    </nav>

    <!-- Hero -->
    <section class="hero">
        <div class="hero-container">
            <div>
                <h1 class="hero-title">
                    <em>Setters</em> y <em>Closers</em><br>
                    trabajando juntos<br>
                    para <span class="highlight">ganar</span> dinero de verdad
                </h1>
                <p class="hero-subtitle">
                    Una plataforma para <strong>setters</strong> y <strong>closers</strong> freelance donde cada equipo de ventas juega a ganar: los setters consiguen reuniones, los closers cierran ventas y todos cobran comisiones importantes.
                </p>
                <div class="hero-checks">
                    <div class="hero-check">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 6L9 17l-5-5"/></svg>
                        <span>Comparativa gratuita</span>
                    </div>
                    <div class="hero-check">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 6L9 17l-5-5"/></svg>
                        <span>Sin permanencia</span>
                    </div>
                    <div class="hero-check">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 6L9 17l-5-5"/></svg>
                        <span>Sin compromiso</span>
                    </div>
                </div>
                <div class="hero-ctas">
                    <a href="/register" class="btn btn-primary">
                        Ver leads disponibles
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </a>
                    <a href="/login" class="btn btn-secondary">Ya soy Closer / Setter</a>
                </div>
            </div>
            <div class="hero-visual">
                <div class="hero-illustration">
                    <div class="hero-glow"></div>
                    <div class="hero-circle hero-circle-1"></div>
                    <div class="hero-circle hero-circle-2"></div>
                    <div class="hero-circle hero-circle-3"></div>
                    <div class="hero-dot hero-dot-1"></div>
                    <div class="hero-dot hero-dot-2"></div>
                    <div class="hero-dot hero-dot-3"></div>
                    <div class="hero-dot hero-dot-4"></div>
                    <div class="hero-center-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                    </div>
                </div>
            </div>
        </div>
        <div class="golden-curve"></div>
    </section>

    <!-- Hero note -->
    <div class="hero-note">
        <p>
            Las companias <span class="text-gold">suben precios</span> cuando se acaban las permanencias.
            La mayoria de empresas no revisa sus suministros... y eso les cuesta miles de euros cada ano.
            En <span class="text-gold">Acepta un Lead</span> llevamos al cliente una comparativa clara, sin compromiso y sin coste.
            <strong>El cliente gana ahorro y tranquilidad.</strong> Tu ganas comision por cerrar.
        </p>
    </div>

    <!-- Roles Section -->
    <section class="roles" id="roles">
        <div class="section-container">
            <div class="section-header reveal">
                <h2 class="section-title"><em>Setters</em> y <em>Closers</em> freelance, cada uno<br>en su rol para <span style="color: var(--amber-400);">ganar</span> en equipo</h2>
                <p class="section-subtitle">Cada rol tiene una mision clara y cobra por lo que hace mejor.</p>
            </div>

            <div class="roles-grid">
                <div class="role-card reveal">
                    <div class="role-icon">
                        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="19" y1="8" x2="19" y2="14"/><line x1="22" y1="11" x2="16" y2="11"/></svg>
                    </div>
                    <h3 class="role-title">Setter</h3>
                    <div class="role-subtitle">Consigue la factura y agenda la reunion</div>
                    <p class="role-description">
                        Llamadas en frio. Tienes el primer contacto, consigues la factura y cierras una cita para el closer.
                    </p>
                    <ul class="role-features">
                        <li>Hablas con clientes</li>
                        <li>Obtienes la factura de luz o gas</li>
                        <li>Agendas reunion cualificada</li>
                    </ul>
                    <div class="role-cta">
                        <a href="/register" class="btn btn-primary">Quiero ser Setter
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                        </a>
                    </div>
                </div>

                <div class="role-card reveal">
                    <div class="role-icon">
                        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    </div>
                    <h3 class="role-title">Closer</h3>
                    <div class="role-subtitle">Cierra las ventas y cobra la comision</div>
                    <p class="role-description">
                        Entras, eliges leads cualificados. Presentas la comparativa y cierras la venta.
                    </p>
                    <ul class="role-features">
                        <li>Leads calientes con cita agendada</li>
                        <li>Ahorro real comparado</li>
                        <li>80% comision del cierre</li>
                    </ul>
                    <div class="role-cta">
                        <a href="/register" class="btn btn-secondary">Quiero ser Closer</a>
                    </div>
                </div>

                <div class="role-card reveal">
                    <div class="role-icon">
                        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg>
                    </div>
                    <h3 class="role-title">Admin</h3>
                    <div class="role-subtitle">Analiza datos y gestiona el proceso</div>
                    <p class="role-description">
                        Optimiza contratos. Supervisa todo el flujo y define el valor de cada lead.
                    </p>
                    <ul class="role-features">
                        <li>Analiza facturas</li>
                        <li>Prepara comparativas</li>
                        <li>Calcula ofertas imbatibles</li>
                        <li>Supervisa el cierre</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Process Flow -->
    <section class="process" id="como-funciona">
        <div class="section-container">
            <div class="section-header reveal">
                <h2 class="section-title">De llamada fria a <em>dinero</em> en tu cuenta</h2>
                <p class="section-subtitle">Un sistema disenado para que cada rol haga lo que mejor sabe hacer</p>
                <p style="margin-top: 1rem; color: var(--navy-200); font-size: 0.95rem;">
                    Especializacion + <strong style="color: var(--white);">Leads calientes</strong> + Comisiones claras = <em style="color: var(--amber-400); font-family: 'DM Serif Display', serif;">Resultados reales</em>
                </p>
            </div>

            <div class="process-grid">
                <div class="process-card reveal">
                    <div class="process-step">1</div>
                    <div class="process-icon">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18"/><path d="M9 21V9"/></svg>
                    </div>
                    <h3 class="process-title">Setter - El Origen</h3>
                    <p class="process-description">Tu mision es simple: hablar con empresas, conseguir la factura, cerrar una reunion.</p>
                    <div class="process-badge">Ganas por lead cualificado</div>
                    <ul class="process-features">
                        <li>Llamadas en frio con objetivo claro</li>
                        <li>Consigues la factura de luz o gas</li>
                        <li>Agendas reunion con el closer</li>
                        <li>Cobras por cada lead valido</li>
                    </ul>
                </div>

                <div class="process-card reveal">
                    <div class="process-step">2</div>
                    <div class="process-icon">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 3v18h18"/><path d="M18.7 8l-5.1 5.2-2.8-2.7L7 14.3"/></svg>
                    </div>
                    <h3 class="process-title">Admin - El Cerebro</h3>
                    <p class="process-description">Aqui ocurre la magia invisible. Analizamos la factura, comparamos tarifas y convertimos datos en una oferta irresistible.</p>
                    <div class="process-badge">Lead preparado para cerrar</div>
                    <ul class="process-features">
                        <li>Analisis profesional de suministros</li>
                        <li>Comparativa real de ahorro</li>
                        <li>Se asigna valor economico al lead</li>
                        <li>El closer no improvisa. Entra con ventaja</li>
                    </ul>
                </div>

                <div class="process-card reveal">
                    <div class="process-step">3</div>
                    <div class="process-icon">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M16 8l-4 4-4-4"/><path d="M12 12v4"/></svg>
                    </div>
                    <h3 class="process-title">Closer - El Cierre Final</h3>
                    <p class="process-description">Aqui es donde se gana dinero de verdad. Leads calientes con factura y comparativa.</p>
                    <div class="process-badge">Ver leads disponibles</div>
                    <ul class="process-features">
                        <li>Leads calientes con factura y comparativa</li>
                        <li>Sabes cuanto vas a ganar antes de aceptar</li>
                        <li>2 reuniones: factura → cierre</li>
                    </ul>
                    <div class="role-cta" style="margin-top: 1.25rem;">
                        <a href="/register" class="btn btn-primary" style="width: 100%;">
                            Ver leads disponibles
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="cta">
        <div class="cta-glow"></div>
        <div class="cta-container reveal">
            <h2 class="cta-title">Empieza a ganar<br>comisiones hoy</h2>
            <p class="cta-subtitle">Registrate como Setter o Closer y accede a leads cualificados con comisiones claras.</p>
            <div class="cta-buttons">
                <a href="/register" class="btn btn-primary">
                    Crear cuenta gratis
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </a>
                <a href="/login" class="btn btn-secondary">Iniciar sesion</a>
            </div>
        </div>
    </section>

    <footer class="footer">
        <div class="footer-container">
            <div class="footer-text">&copy; 2026 Acepta un Lead. Todos los derechos reservados.</div>
            <div class="footer-links">
                <a href="/login" class="footer-link">Iniciar Sesion</a>
                <a href="/register" class="footer-link">Registrarse</a>
            </div>
        </div>
    </footer>

    <script>
        function getTheme() { return localStorage.getItem('theme') || 'dark'; }
        function setTheme(theme) { document.documentElement.setAttribute('data-theme', theme); localStorage.setItem('theme', theme); }
        function toggleTheme() { setTheme(getTheme() === 'dark' ? 'light' : 'dark'); }

        (function() { document.documentElement.setAttribute('data-theme', getTheme()); })();

        const nav = document.getElementById('nav');
        window.addEventListener('scroll', () => {
            nav.classList.toggle('scrolled', window.scrollY > 50);
        });

        const reveals = document.querySelectorAll('.reveal');
        const revealOnScroll = () => {
            reveals.forEach(el => {
                if (el.getBoundingClientRect().top < window.innerHeight - 120) {
                    el.classList.add('active');
                }
            });
        };
        window.addEventListener('scroll', revealOnScroll);
        window.addEventListener('load', revealOnScroll);

        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            });
        });
    </script>
</body>
</html>
