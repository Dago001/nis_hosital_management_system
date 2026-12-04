<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us — NIS Hospital | Nigeria Immigration Service</title>
    <link rel="icon" type="image/jpeg" href="/images/nis_logo.jpg">
    <link rel="apple-touch-icon" href="/images/nis_logo.jpg">

    <!-- Healpoint Typography: Oswald (Display) + Rubik (Body) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@500;600;700&family=Rubik:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Locally bundled Tailwind CSS + Lucide icons -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --midnight-green: rgb(8, 82, 45);
            --midnight-green_a25: rgba(5, 48, 48, 0.35);
            --ming: rgba(17, 70, 77, 1);
            --btn-bg-color: rgb(103, 243, 103);
            --alice-blue: rgba(240, 247, 247, 1);
            --independece: rgba(86, 89, 112, 1);
            --space-cadet: rgba(34, 41, 69, 1);
            --gainsboro: rgba(222, 222, 222, 1);
            --eerie-black: rgb(42, 46, 44);
            --white: #ffffff;
            --white_a20: rgba(255, 255, 255, 0.2);
            --white_a10: rgba(255, 255, 255, 0.1);

            --ff-oswald: 'Oswald', sans-serif;
            --ff-rubik: 'Rubik', sans-serif;

            --shadow-1: 0 2px 20px rgba(0, 0, 0, 0.06);
            --shadow-2: 0 12px 32px -12px rgba(8, 82, 45, 0.16);
            --radius-12: 12px;
            --transition-1: 0.25s ease;
            --cubic-out: cubic-bezier(0.05, 0.83, 0.52, 0.97);
        }

        body.hp-body {
            font-family: var(--ff-rubik);
            color: var(--independece);
            background-color: var(--white);
            line-height: 1.75;
            overflow-x: hidden;
            margin: 0;
        }
        body.hp-body.nav-active { overflow: hidden; }

        .hp-container {
            width: 100%;
            max-width: 1220px;
            margin-inline: auto;
            padding-inline: 20px;
        }

        .hp-headline-lg,
        .hp-headline-md,
        .hp-headline-sm {
            font-family: var(--ff-oswald);
            font-weight: 700;
            line-height: 1.18;
            letter-spacing: 0.01em;
        }
        .hp-headline-lg { font-size: clamp(34px, 4.8vw, 52px); color: var(--white); }
        .hp-headline-md { font-size: clamp(28px, 3.8vw, 42px); color: var(--midnight-green); }
        .hp-headline-sm { font-size: clamp(20px, 2.2vw, 24px); color: var(--midnight-green); }
        .hp-subtitle {
            font-family: var(--ff-rubik);
            font-size: 15px;
            font-weight: 500;
            color: var(--ming);
            letter-spacing: 0.02em;
        }

        /* ── Button ────────────────────────────────────────────────────────── */
        .hp-btn {
            position: relative;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            background-color: var(--btn-bg-color);
            color: var(--ming);
            font-family: var(--ff-rubik);
            font-weight: 700;
            font-size: 14.5px;
            padding: 13px 26px;
            border-radius: 8px;
            overflow: hidden;
            z-index: 1;
            border: none;
            cursor: pointer;
            text-decoration: none;
            white-space: nowrap;
            transition: color var(--transition-1), transform var(--transition-1), box-shadow var(--transition-1);
        }
        .hp-btn::before {
            content: "";
            position: absolute;
            inset: 0;
            background-color: var(--ming);
            transform: translateX(-101%);
            transition: transform 0.35s var(--cubic-out);
            z-index: -1;
        }
        .hp-btn:hover {
            color: var(--white);
            transform: translateY(-2px);
            box-shadow: 0 12px 26px -10px rgba(17, 70, 77, 0.55);
        }
        .hp-btn:hover::before { transform: translateX(0); }

        .hp-btn-outline-light {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            background: rgba(255, 255, 255, 0.12);
            color: var(--white);
            font-family: var(--ff-rubik);
            font-weight: 600;
            font-size: 14px;
            padding: 12px 24px;
            border-radius: 8px;
            border: 1px solid var(--white_a20);
            text-decoration: none;
            white-space: nowrap;
            transition: background var(--transition-1), transform var(--transition-1);
        }
        .hp-btn-outline-light:hover {
            background: rgba(255, 255, 255, 0.22);
            transform: translateY(-2px);
        }

        /* ── Header ────────────────────────────────────────────────────────── */
        .hp-header {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            padding-block: 18px;
            z-index: 80;
            transition: background-color 0.3s ease, padding 0.3s ease;
        }
        .hp-header.active {
            position: fixed;
            background-color: var(--ming);
            padding-block: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.22);
            animation: hp-headerActive 0.45s ease forwards;
        }
        @keyframes hp-headerActive {
            from { transform: translateY(-100%); }
            to { transform: translateY(0); }
        }
        .hp-header-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }
        .hp-logo {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }
        .hp-logo img {
            width: 46px;
            height: 46px;
            object-fit: contain;
            background: var(--white);
            border-radius: 10px;
            padding: 3px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }
        .hp-logo-text {
            font-family: var(--ff-oswald);
            font-size: 22px;
            font-weight: 700;
            color: var(--white);
            letter-spacing: 0.03em;
            line-height: 1.05;
        }
        .hp-logo-sub {
            display: block;
            font-family: var(--ff-rubik);
            font-size: 10px;
            font-weight: 600;
            color: var(--btn-bg-color);
            letter-spacing: 0.14em;
            text-transform: uppercase;
            margin-top: 2px;
        }

        .hp-desktop-nav { display: none; }
        .hp-nav-list {
            display: flex;
            align-items: center;
            gap: 28px;
            list-style: none;
            margin: 0;
            padding: 0;
        }
        .hp-nav-link {
            color: rgba(255, 255, 255, 0.9);
            font-size: 15px;
            font-weight: 500;
            text-decoration: none;
            position: relative;
            padding-block: 4px;
            transition: color var(--transition-1);
        }
        .hp-nav-link::after {
            content: "";
            position: absolute;
            left: 0;
            bottom: 0;
            width: 100%;
            height: 2px;
            background: var(--btn-bg-color);
            transform: scaleX(0);
            transform-origin: right;
            transition: transform 0.3s ease;
        }
        .hp-nav-link:hover,
        .hp-nav-link.is-current {
            color: var(--btn-bg-color);
        }
        .hp-nav-link:hover::after,
        .hp-nav-link.is-current::after {
            transform: scaleX(1);
            transform-origin: left;
        }

        .hp-header-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .hp-menu-btn {
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.25);
            color: var(--white);
            width: 44px;
            height: 44px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }
        .hp-mobile-drawer {
            position: fixed;
            top: 0;
            right: -320px;
            width: 300px;
            height: 100vh;
            background: var(--ming);
            color: var(--white);
            z-index: 999;
            padding: 28px 24px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: right 0.4s var(--cubic-out);
            box-shadow: -12px 0 40px rgba(0, 0, 0, 0.35);
        }
        .hp-mobile-drawer.active { right: 0; }
        .hp-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.55);
            opacity: 0;
            pointer-events: none;
            z-index: 990;
            transition: opacity 0.3s ease;
        }
        .hp-overlay.active { opacity: 1; pointer-events: auto; }

        @media (min-width: 1120px) {
            .hp-desktop-nav { display: block; }
            .hp-menu-btn { display: none; }
        }

        /* ── Hero Banner ───────────────────────────────────────────────────── */
        .hp-hero {
            position: relative;
            background-color: var(--midnight-green);
            padding: 132px 0 88px;
            overflow: hidden;
        }
        .hp-hero-bg-pattern {
            position: absolute;
            inset: 0;
            pointer-events: none;
            opacity: 0.14;
            background-image:
                radial-gradient(circle at 18% 25%, rgba(103, 243, 103, 0.35) 0%, transparent 40%),
                radial-gradient(circle at 82% 75%, rgba(17, 70, 77, 0.9) 0%, transparent 48%),
                linear-gradient(rgba(255, 255, 255, 0.06) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.06) 1px, transparent 1px);
            background-size: 100% 100%, 100% 100%, 56px 56px, 56px 56px;
        }
        .hp-hero-grid {
            position: relative;
            z-index: 2;
            display: grid;
            grid-template-columns: 1fr;
            gap: 44px;
            align-items: center;
        }
        @media (min-width: 992px) {
            .hp-hero-grid {
                grid-template-columns: 1.15fr 0.85fr;
                gap: 56px;
            }
        }
        .hp-hero-subtitle {
            display: inline-flex;
            align-items: center;
            gap: 14px;
            color: var(--white);
            font-size: 15px;
            font-weight: 500;
            margin-bottom: 14px;
        }
        .hp-hero-subtitle::before {
            content: "";
            width: 52px;
            height: 2px;
            background-color: var(--btn-bg-color);
            display: inline-block;
        }
        .hp-hero-frame {
            border-radius: 24px 24px 24px 80px;
            overflow: hidden;
            border: 4px solid rgba(103, 243, 103, 0.45);
            box-shadow: 0 28px 56px -16px rgba(0, 0, 0, 0.5);
        }
        .hp-hero-frame img {
            width: 100%;
            height: 360px;
            object-fit: cover;
            display: block;
            transition: transform 0.7s ease;
        }
        .hp-hero-frame:hover img { transform: scale(1.04); }

        /* ── Sections & Cards ──────────────────────────────────────────────── */
        .hp-section { padding-block: 80px; }
        .hp-alice-section { background-color: var(--alice-blue); }

        .hp-grid-2 {
            display: grid;
            grid-template-columns: 1fr;
            gap: 28px;
        }
        @media (min-width: 768px) { .hp-grid-2 { grid-template-columns: repeat(2, 1fr); } }

        .hp-grid-3 {
            display: grid;
            grid-template-columns: 1fr;
            gap: 24px;
        }
        @media (min-width: 768px) { .hp-grid-3 { grid-template-columns: repeat(3, 1fr); } }

        .hp-card {
            background: var(--white);
            border: 1px solid var(--gainsboro);
            border-radius: var(--radius-12);
            padding: 34px 28px;
            box-shadow: var(--shadow-1);
            transition: transform var(--transition-1), border-color var(--transition-1), box-shadow var(--transition-1);
        }
        .hp-card:hover {
            transform: translateY(-6px);
            border-color: var(--midnight-green);
            box-shadow: var(--shadow-2);
        }
        .hp-icon-badge {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: var(--alice-blue);
            color: var(--midnight-green);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 18px;
            transition: background-color var(--transition-1), color var(--transition-1);
        }
        .hp-card:hover .hp-icon-badge {
            background: var(--midnight-green);
            color: var(--btn-bg-color);
        }

        .hp-check-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 14px;
        }
        @media (min-width: 640px) { .hp-check-grid { grid-template-columns: repeat(2, 1fr); } }

        .hp-photo-card {
            border-radius: 24px;
            overflow: hidden;
            border: 6px solid var(--white);
            box-shadow: 0 24px 48px -16px rgba(17, 70, 77, 0.28);
        }
        .hp-photo-card img {
            width: 100%;
            height: 380px;
            object-fit: cover;
            display: block;
        }

        /* ── Footer ────────────────────────────────────────────────────────── */
        .hp-footer {
            background-color: var(--midnight-green);
            color: rgba(255, 255, 255, 0.85);
            padding-top: 68px;
            padding-bottom: 32px;
        }
        .hp-footer p,
        .hp-footer address,
        .hp-footer span {
            color: rgba(255, 255, 255, 0.82);
        }
        .hp-footer-brand {
            background: var(--midnight-green_a25);
            border: 1px solid var(--white_a20);
            border-radius: var(--radius-12);
            padding: 26px 30px;
            margin-bottom: 48px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
        }
        .hp-footer-contacts {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 28px;
        }
        .hp-footer-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 36px;
            padding-bottom: 44px;
            border-bottom: 1px solid var(--white_a20);
        }
        @media (min-width: 768px) { .hp-footer-grid { grid-template-columns: repeat(2, 1fr); } }
        @media (min-width: 1100px) { .hp-footer-grid { grid-template-columns: 1.2fr 0.9fr 1fr 1.2fr; } }

        .hp-footer a {
            color: rgba(255, 255, 255, 0.82);
            text-decoration: none;
            transition: color var(--transition-1);
        }
        .hp-footer a:hover { color: var(--btn-bg-color); }

        .hp-social-btn {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: var(--btn-bg-color);
            color: var(--ming) !important;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: background-color var(--transition-1), color var(--transition-1), transform var(--transition-1);
        }
        .hp-social-btn:hover {
            background: var(--ming);
            color: var(--white) !important;
            transform: translateY(-3px);
        }

        .hp-back-top {
            position: fixed;
            bottom: 24px;
            right: 92px;
            width: 46px;
            height: 46px;
            border-radius: 50%;
            background: var(--ming);
            color: var(--white);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 10px 24px rgba(0, 0, 0, 0.28);
            opacity: 0;
            visibility: hidden;
            transform: translateY(16px);
            transition: all 0.3s ease;
            z-index: 85;
            text-decoration: none;
        }
        .hp-back-top.active { opacity: 1; visibility: visible; transform: translateY(0); }
        .hp-back-top:hover { background: var(--eerie-black); }

        [data-reveal] {
            opacity: 0;
            transition: opacity 0.6s ease, transform 0.6s ease;
        }
        [data-reveal="left"] { transform: translateX(-36px); }
        [data-reveal="right"] { transform: translateX(36px); }
        [data-reveal="bottom"] { transform: translateY(36px); }
        [data-reveal].revealed { opacity: 1; transform: translate(0, 0); }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: 0.01ms !important;
                transition-duration: 0.01ms !important;
            }
            [data-reveal] { opacity: 1 !important; transform: none !important; }
        }
    </style>
</head>
<body class="hp-body" id="top">

    <!-- HEADER (Matches Landing Page) -->
    <header class="hp-header" id="hp-header">
        <div class="hp-container hp-header-inner">
            <a href="/" class="hp-logo">
                <img src="/images/nis_logo.jpg" alt="NIS Hospital Crest" onerror="this.src='/favicon.svg'">
                <div>
                    <span class="hp-logo-text">NIS HOSPITAL</span>
                    <span class="hp-logo-sub">Medical Services</span>
                </div>
            </a>

            <nav class="hp-desktop-nav" aria-label="Primary Navigation">
                <ul class="hp-nav-list">
                    <li><a href="/" class="hp-nav-link">Home</a></li>
                    <li><a href="/#services" class="hp-nav-link">Services</a></li>
                    <li><a href="/about" class="hp-nav-link is-current">About</a></li>
                    <li><a href="/services" class="hp-nav-link">Clinical Services</a></li>
                    <li><a href="/#appointment-section" class="hp-nav-link">Appointments</a></li>
                    <li><a href="#contact" class="hp-nav-link">Contact</a></li>
                </ul>
            </nav>

            <div class="hp-header-actions">
                <a href="/login" id="portal-btn" class="hp-btn">
                    <i data-lucide="lock" class="w-4 h-4"></i>
                    <span>Access Portal</span>
                </a>
                <button type="button" class="hp-menu-btn" id="hp-nav-open" aria-label="Open menu">
                    <i data-lucide="menu" class="w-5 h-5"></i>
                </button>
            </div>
        </div>
    </header>

    <!-- MOBILE SLIDE-IN DRAWER -->
    <div class="hp-overlay" id="hp-overlay"></div>
    <aside class="hp-mobile-drawer" id="hp-mobile-drawer" aria-label="Mobile Navigation">
        <div>
            <div class="flex items-center justify-between pb-5 border-b border-white/15">
                <a href="/" class="hp-logo">
                    <img src="/images/nis_logo.jpg" alt="NIS Crest" style="width:38px;height:38px;">
                    <span class="hp-logo-text" style="font-size:18px;">NIS HOSPITAL</span>
                </a>
                <button type="button" id="hp-nav-close" class="text-white/80 hover:text-white bg-transparent border-0 cursor-pointer p-1" aria-label="Close menu">
                    <i data-lucide="x" class="w-6 h-6"></i>
                </button>
            </div>
            <ul class="space-y-4 mt-6 list-none p-0 m-0">
                <li><a href="/" class="hp-nav-link block">Home</a></li>
                <li><a href="/about" class="hp-nav-link is-current block">About Us</a></li>
                <li><a href="/services" class="hp-nav-link block">Clinical Services</a></li>
                <li><a href="/#appointment-section" class="hp-nav-link block">Book Appointment</a></li>
                <li><a href="/privacy-policy" class="hp-nav-link block">Privacy Policy</a></li>
                <li><a href="/cookie-policy" class="hp-nav-link block">Cookie Policy</a></li>
            </ul>
        </div>
        <div class="pt-5 border-t border-white/15">
            <a href="/login" class="hp-btn w-full">Access Staff Portal</a>
        </div>
    </aside>

    <main>
        <!-- 1. HERO BANNER (CENTER PROFILE & STRUCTURE) -->
        <section class="hp-hero" aria-label="About NIS Medical Center">
            <div class="hp-hero-bg-pattern"></div>
            <div class="hp-container hp-hero-grid">
                <div data-reveal="left">
                    <div class="text-xs font-semibold uppercase tracking-widest mb-4 flex items-center gap-2" style="color: rgba(255,255,255,0.72);">
                        <a href="/" style="color: var(--btn-bg-color); text-decoration:none;">Home</a>
                        <span>/</span>
                        <span>About Us</span>
                    </div>

                    <p class="hp-hero-subtitle">Center Profile &amp; Structure</p>
                    <h1 class="hp-headline-lg">Nigeria Immigration Service Medical Center</h1>
                    <p class="text-sm sm:text-base mt-5 max-w-xl leading-relaxed" style="color: rgba(255,255,255,0.88);">
                        The Medical Center of the Nigeria Immigration Service (NIS) was established to cater to the health and wellness of immigration officers, their dependants, and civilian host communities across our branches in Nigeria. Operates under the supervising authority of the Comptroller General of Immigration.
                    </p>

                    <div class="flex flex-wrap items-center gap-4 mt-7">
                        <a href="/#appointment-section" class="hp-btn">
                            <i data-lucide="calendar-check" class="w-4 h-4"></i>
                            <span>Book Outpatient Visit</span>
                        </a>
                        <a href="/services" class="hp-btn-outline-light">
                            <span>Explore Clinical Services</span>
                            <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>

                <div data-reveal="right">
                    <div class="hp-hero-frame">
                        <img src="/images/nis_building_day.jpg" onerror="this.src='/images/nis_building.jpg'" alt="Nigeria Immigration Service Medical Center Headquarters">
                    </div>
                </div>
            </div>
        </section>

        <!-- 2. MISSION STATEMENT & COMMAND VISION -->
        <section class="hp-section" aria-label="Mission and Vision">
            <div class="hp-container">
                <div class="text-center max-w-2xl mx-auto mb-12" data-reveal="bottom">
                    <p class="hp-subtitle mb-2">Our Mandate</p>
                    <h2 class="hp-headline-md">Mission Statement &amp; Command Vision</h2>
                </div>

                <div class="hp-grid-2">
                    <div class="hp-card" data-reveal="left">
                        <div class="hp-icon-badge">
                            <i data-lucide="target" class="w-7 h-7"></i>
                        </div>
                        <h3 class="hp-headline-sm mb-3">Mission Statement</h3>
                        <p class="text-sm sm:text-base leading-relaxed m-0">
                            To deliver professional, highly accessible, and standardized healthcare services that support the wellness and operational effectiveness of immigration officers in defending our national borders.
                        </p>
                    </div>

                    <div class="hp-card" data-reveal="right">
                        <div class="hp-icon-badge">
                            <i data-lucide="eye" class="w-7 h-7"></i>
                        </div>
                        <h3 class="hp-headline-sm mb-3">Command Vision</h3>
                        <p class="text-sm sm:text-base leading-relaxed m-0">
                            To be a model government healthcare command that integrates advanced clinical registries and diagnostic operations, assuring wellness with supreme transparency.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- 3. CORE VALUES (ALICE BLUE SECTION) -->
        <section class="hp-section hp-alice-section" aria-label="Core Values">
            <div class="hp-container">
                <div class="text-center max-w-2xl mx-auto mb-12" data-reveal="bottom">
                    <p class="hp-subtitle mb-2">What Guides Us</p>
                    <h2 class="hp-headline-md">Our Core Institutional Values</h2>
                </div>

                <div class="hp-grid-3">
                    <div class="hp-card text-center flex flex-col items-center" data-reveal="bottom">
                        <div class="hp-icon-badge">
                            <i data-lucide="award" class="w-7 h-7"></i>
                        </div>
                        <h3 class="hp-headline-sm mb-2">Professionalism</h3>
                        <p class="text-sm leading-relaxed m-0">
                            Ensuring high-end clinical services conforming to global best practices across every consultation, surgical intervention, and laboratory test.
                        </p>
                    </div>

                    <div class="hp-card text-center flex flex-col items-center" data-reveal="bottom">
                        <div class="hp-icon-badge">
                            <i data-lucide="shield-check" class="w-7 h-7"></i>
                        </div>
                        <h3 class="hp-headline-sm mb-2">Security</h3>
                        <p class="text-sm leading-relaxed m-0">
                            Safeguarding patient records and staff credential rosters with Role-Based Access Control (RBAC) and NDPA-compliant audit trails.
                        </p>
                    </div>

                    <div class="hp-card text-center flex flex-col items-center" data-reveal="bottom">
                        <div class="hp-icon-badge">
                            <i data-lucide="network" class="w-7 h-7"></i>
                        </div>
                        <h3 class="hp-headline-sm mb-2">Connectedness</h3>
                        <p class="text-sm leading-relaxed m-0">
                            Linking front triage desks directly to clinical diagnoses, pathology labs, radiology imaging, and pharmacy dispensing gates in real time.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- 4. COMMAND OVERSIGHT & FACILITY HIGHLIGHTS -->
        <section class="hp-section" aria-label="Facility Overview">
            <div class="hp-container hp-grid-2 items-center" style="gap: 48px;">
                <div data-reveal="left">
                    <div class="hp-photo-card">
                        <img src="/images/nis_interior_lobby.jpg" onerror="this.src='/images/nis_building.jpg'" alt="NIS Hospital Reception & Clinical Concourse">
                    </div>
                </div>

                <div data-reveal="right">
                    <p class="hp-subtitle mb-2">Clinical Governance</p>
                    <h2 class="hp-headline-md mb-4">Integrated Federal Healthcare Infrastructure</h2>
                    <p class="text-sm sm:text-base leading-relaxed mb-6">
                        Operating under the Medical Services of the Nigeria Immigration Service, our Sauka Headquarters complex and regional medical formations provide seamless continuity of care — from primary triage to tertiary hospital referrals across Nigeria.
                    </p>

                    <div class="hp-check-grid mb-7">
                        <div class="flex items-center gap-2.5 text-sm font-medium" style="color: var(--space-cadet);">
                            <i data-lucide="check-circle-2" class="w-5 h-5 shrink-0" style="color: var(--midnight-green);"></i>
                            <span>Comptroller General Oversight</span>
                        </div>
                        <div class="flex items-center gap-2.5 text-sm font-medium" style="color: var(--space-cadet);">
                            <i data-lucide="check-circle-2" class="w-5 h-5 shrink-0" style="color: var(--midnight-green);"></i>
                            <span>Officer &amp; Dependant Coverage</span>
                        </div>
                        <div class="flex items-center gap-2.5 text-sm font-medium" style="color: var(--space-cadet);">
                            <i data-lucide="check-circle-2" class="w-5 h-5 shrink-0" style="color: var(--midnight-green);"></i>
                            <span>24/7 Emergency &amp; Inpatient Wards</span>
                        </div>
                        <div class="flex items-center gap-2.5 text-sm font-medium" style="color: var(--space-cadet);">
                            <i data-lucide="check-circle-2" class="w-5 h-5 shrink-0" style="color: var(--midnight-green);"></i>
                            <span>Nationwide Referral Network</span>
                        </div>
                    </div>

                    <a href="/#medical-team" class="hp-btn">
                        <span>Meet Our Medical Team</span>
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </a>
                </div>
            </div>
        </section>
    </main>

    <!-- FOOTER (Exact Match with Landing Page) -->
    <footer class="hp-footer" id="contact">
        <div class="hp-container">
            <div class="hp-footer-brand" data-reveal="bottom">
                <a href="/" class="hp-logo">
                    <img src="/images/nis_logo.jpg" alt="NIS Hospital Crest" onerror="this.src='/favicon.svg'">
                    <div>
                        <span class="hp-logo-text">NIS HOSPITAL</span>
                        <span class="hp-logo-sub">Nigeria Immigration Service</span>
                    </div>
                </a>

                <div class="hp-footer-contacts">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center" style="background: var(--white_a10); color: var(--btn-bg-color);">
                            <i data-lucide="mail" class="w-5 h-5"></i>
                        </div>
                        <div class="text-xs">
                            <span class="block text-white/65">Official Email</span>
                            <a href="mailto:medical@immigration.gov.ng" class="font-bold text-white">medical@immigration.gov.ng</a>
                        </div>
                    </div>

                    <div class="hidden sm:block" style="width:1px; height:36px; background: var(--white_a20);"></div>

                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center" style="background: var(--white_a10); color: var(--btn-bg-color);">
                            <i data-lucide="phone-call" class="w-5 h-5"></i>
                        </div>
                        <div class="text-xs">
                            <span class="block text-white/65">24/7 Emergency Line</span>
                            <a href="tel:+23492345678" class="font-bold text-white">+234 (0) 9-234-5678</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="hp-footer-grid text-sm">
                <div class="space-y-3">
                    <h4 class="hp-headline-sm" style="color: var(--white); font-size: 20px;">About NIS Hospital</h4>
                    <p class="text-xs leading-relaxed">
                        Managing federal healthcare parameters, roster queues, diagnostic approvals, and clinical care for Nigeria Immigration Service officers and civil communities.
                    </p>
                    <address class="not-italic text-xs flex items-start gap-2 pt-1">
                        <i data-lucide="map-pin" class="w-4 h-4 shrink-0 mt-0.5" style="color: var(--btn-bg-color);"></i>
                        <span>NIS Headquarters, Sauka, Airport Road, Abuja, FCT, Nigeria.</span>
                    </address>
                </div>

                <div class="space-y-3">
                    <h4 class="hp-headline-sm" style="color: var(--white); font-size: 20px;">Quick Directory</h4>
                    <ul class="space-y-2.5 list-none p-0 m-0 text-xs">
                        <li><a href="/">Home Directory</a></li>
                        <li><a href="/about">Command Profile</a></li>
                        <li><a href="/services">Healthcare Services</a></li>
                        <li><a href="/#appointment-section">Book Outpatient Visit</a></li>
                        <li><a href="/login">Staff Portal Entry</a></li>
                    </ul>
                </div>

                <div class="space-y-3">
                    <h4 class="hp-headline-sm" style="color: var(--white); font-size: 20px;">Legal Framework</h4>
                    <ul class="space-y-2.5 list-none p-0 m-0 text-xs">
                        <li><a href="/privacy-policy" class="font-bold">Privacy Policy</a></li>
                        <li><a href="/cookie-policy" class="font-bold">Cookie Policy</a></li>
                        <li>
                            <button type="button" onclick="openConsentModal()" class="text-white/80 hover:text-emerald-300 bg-transparent border-0 p-0 cursor-pointer text-xs text-left">
                                Patient Data Consent Policy
                            </button>
                        </li>
                    </ul>
                </div>

                <div class="space-y-3">
                    <h4 class="hp-headline-sm" style="color: var(--white); font-size: 20px;">Headquarters Map</h4>
                    <div class="rounded-xl overflow-hidden border border-white/20" style="height: 150px;">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3941.0562629165913!2d7.420803514785465!3d9.01284569353086!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x104e76a666e858db%3A0xe54d241ebad5ba7f!2sNigeria%20Immigration%20Service%2520Headquarters!5e0!3m2!1sen!2sng!4v1657492934241!5m2!1sen!2sng"
                                width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                    </div>
                </div>
            </div>

            <div class="pt-7 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs">
                <p class="m-0">&copy; 2026 Nigeria Immigration Service Hospital | All Rights Reserved.</p>
                <div class="flex items-center gap-3">
                    <a href="/privacy-policy" class="hp-social-btn" title="Privacy Policy"><i data-lucide="shield" class="w-4 h-4"></i></a>
                    <a href="/cookie-policy" class="hp-social-btn" title="Cookie Policy"><i data-lucide="cookie" class="w-4 h-4"></i></a>
                    <a href="tel:+23492345678" class="hp-social-btn" title="Call Emergency Desk"><i data-lucide="phone" class="w-4 h-4"></i></a>
                    <a href="/login" class="hp-social-btn" title="Staff Portal"><i data-lucide="lock" class="w-4 h-4"></i></a>
                </div>
            </div>
        </div>
    </footer>

    <a href="#top" class="hp-back-top" id="hp-back-top" aria-label="Back to top">
        <i data-lucide="chevron-up" class="w-5 h-5"></i>
    </a>

    <!-- Patient Data Consent Modal -->
    <div id="consent-modal" style="z-index: 10060;" class="hidden fixed inset-0 flex items-center justify-center p-4 bg-slate-950/75 backdrop-blur-sm">
        <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 w-full max-w-lg shadow-2xl relative my-8 flex flex-col max-h-[85vh]">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center gap-2.5" style="color: var(--midnight-green);">
                    <i data-lucide="shield-check" class="w-5 h-5"></i>
                    <h3 class="hp-headline-sm m-0" style="font-size: 20px;">Data Consent &amp; Processing Policy</h3>
                </div>
                <button type="button" onclick="closeConsentModal()" class="text-slate-400 hover:text-slate-700 bg-transparent border-0 cursor-pointer p-1" aria-label="Close">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>
            <div class="overflow-y-auto pr-2 text-xs text-slate-600 space-y-4 leading-relaxed flex-grow">
                <p><strong class="text-slate-900">1. Introduction</strong><br>
                Welcome to the Nigeria Immigration Service (NIS) Hospital Medical Portal. We safeguard your personal and health data in compliance with the Nigeria Data Protection Act (NDPA).</p>
                <p><strong class="text-slate-900">2. Information Collection &amp; Use</strong><br>
                By using this portal or requesting an outpatient appointment, you authorize the NIS Hospital Medical Center to process your personal details for diagnostic, scheduling, and billing coordination.</p>
                <p><strong class="text-slate-900">3. Data Sharing &amp; Security</strong><br>
                Your clinical records are strictly confidential and accessible only to authorized medical personnel involved directly in your clinical care path.</p>
                <p><strong class="text-slate-900">4. User Acceptance</strong><br>
                By clicking "Agree &amp; Proceed", you confirm you have read and agree to the processing of your personal health information.</p>
            </div>
            <div class="flex justify-between items-center gap-3 pt-4 mt-4 border-t border-slate-100">
                <a href="/privacy-policy" target="_blank" class="text-xs font-bold underline" style="color: var(--midnight-green);">Read Full Privacy Policy</a>
                <button type="button" onclick="acceptConsentPolicy()" class="hp-btn" style="padding: 10px 20px; font-size: 13px;">Agree &amp; Proceed</button>
            </div>
        </div>
    </div>

    <script>
        const hpHeader = document.getElementById('hp-header');
        const hpBackTop = document.getElementById('hp-back-top');
        window.addEventListener('scroll', () => {
            const scrolled = window.scrollY > 100;
            hpHeader?.classList.toggle('active', scrolled);
            hpBackTop?.classList.toggle('active', scrolled);
        }, { passive: true });

        const hpDrawer = document.getElementById('hp-mobile-drawer');
        const hpOverlay = document.getElementById('hp-overlay');
        function toggleDrawer(open) {
            hpDrawer?.classList.toggle('active', open);
            hpOverlay?.classList.toggle('active', open);
            document.body.classList.toggle('nav-active', open);
        }
        document.getElementById('hp-nav-open')?.addEventListener('click', () => toggleDrawer(true));
        document.getElementById('hp-nav-close')?.addEventListener('click', () => toggleDrawer(false));
        hpOverlay?.addEventListener('click', () => toggleDrawer(false));

        const revealElements = document.querySelectorAll('[data-reveal]');
        function revealOnScroll() {
            const triggerPoint = window.innerHeight / 1.1;
            revealElements.forEach(el => {
                if (el.getBoundingClientRect().top < triggerPoint) el.classList.add('revealed');
            });
        }
        window.addEventListener('scroll', revealOnScroll, { passive: true });
        window.addEventListener('load', revealOnScroll);

        function openConsentModal() { document.getElementById('consent-modal')?.classList.remove('hidden'); }
        function closeConsentModal() { document.getElementById('consent-modal')?.classList.add('hidden'); }
        function acceptConsentPolicy() {
            localStorage.setItem('nis_data_consent_agreed', 'true');
            closeConsentModal();
        }
        function checkAuthSession() {
            const token = localStorage.getItem('nis_hms_token');
            const btn = document.getElementById('portal-btn');
            if (token && btn) {
                btn.innerHTML = `<i data-lucide="layout-dashboard" class="w-4 h-4"></i><span>Go to Dashboard</span>`;
                btn.href = '/dashboard';
            }
        }
        document.addEventListener('DOMContentLoaded', () => {
            checkAuthSession();
            revealOnScroll();
            if (window.lucide) lucide.createIcons();
        });
    </script>
    <script src="/assets/support-chat.js"></script>
</body>
</html>
