<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NIS Hospital — Nigeria Immigration Service Medical Services Portal</title>
    <link rel="icon" type="image/jpeg" href="/images/nis_logo.jpg">
    <link rel="apple-touch-icon" href="/images/nis_logo.jpg">

    <!-- Healpoint Typography: Oswald (Display) + Rubik (Body) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@500;600;700&family=Rubik:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Locally bundled Tailwind CSS + Lucide icons (keeps support-chat.js & modals styled) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* =====================================================================
           HEALPOINT DESIGN SYSTEM ADAPTED FOR NIS HOSPITAL (NIGERIA IMMIGRATION)
           Scoped cleanly to welcome.blade.php — all other app pages untouched
           ===================================================================== */
        :root {
            --midnight-green: rgb(8, 82, 45);
            --midnight-green-dark: rgb(5, 56, 30);
            --midnight-green_a25: rgba(5, 48, 48, 0.35);
            --ming: rgba(17, 70, 77, 1);
            --btn-bg-color: rgb(103, 243, 103);
            --alice-blue: rgba(240, 247, 247, 1);
            --independece: rgba(86, 89, 112, 1);
            --space-cadet: rgba(34, 41, 69, 1);
            --gainsboro: rgba(222, 222, 222, 1);
            --middle-blue-green_40: rgba(102, 221, 202, 0.45);
            --eerie-black: rgb(42, 46, 44);
            --white: #ffffff;
            --white_a20: rgba(255, 255, 255, 0.2);
            --white_a10: rgba(255, 255, 255, 0.1);

            --ff-oswald: 'Oswald', sans-serif;
            --ff-rubik: 'Rubik', sans-serif;

            --shadow-1: 0 2px 20px rgba(0, 0, 0, 0.06);
            --shadow-2: 0 12px 32px -12px rgba(8, 82, 45, 0.16);
            --radius-12: 12px;
            --radius-16: 16px;
            --radius-circle: 50%;
            --transition-1: 0.25s ease;
            --transition-2: 0.5s ease;
            --cubic-in: cubic-bezier(0.51, 0.03, 0.64, 0.28);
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
        body.hp-body.nav-active {
            overflow: hidden;
        }

        .hp-container {
            width: 100%;
            max-width: 1220px;
            margin-inline: auto;
            padding-inline: 20px;
        }

        /* Typography */
        .hp-headline-lg,
        .hp-headline-md,
        .hp-headline-sm {
            font-family: var(--ff-oswald);
            font-weight: 700;
            line-height: 1.18;
            letter-spacing: 0.01em;
        }
        .hp-headline-lg {
            font-size: clamp(36px, 5.2vw, 56px);
            color: var(--white);
        }
        .hp-headline-md {
            font-size: clamp(28px, 4vw, 44px);
            color: var(--midnight-green);
        }
        .hp-headline-sm {
            font-size: clamp(20px, 2.2vw, 24px);
            color: var(--midnight-green);
        }
        .hp-subtitle {
            font-family: var(--ff-rubik);
            font-size: 16px;
            font-weight: 500;
            color: var(--ming);
            letter-spacing: 0.02em;
        }

        /* ── 1. PRELOADER ──────────────────────────────────────────────────── */
        .hp-preloader {
            position: fixed;
            inset: 0;
            background-color: var(--midnight-green);
            display: grid;
            place-items: center;
            z-index: 99999;
            transition: opacity 0.45s ease, visibility 0.45s ease;
        }
        .hp-preloader.loaded {
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
        }
        .hp-preloader .circle {
            width: 52px;
            height: 52px;
            border-radius: 50%;
            border: 4px solid rgba(255, 255, 255, 0.25);
            border-top-color: var(--btn-bg-color);
            animation: hp-rotate360 0.9s linear infinite;
        }
        @keyframes hp-rotate360 {
            to { transform: rotate(360deg); }
        }

        /* ── 2. HEALPOINT BUTTON WITH SLIDING WIPE ─────────────────────────── */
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
        .hp-btn:hover::before {
            transform: translateX(0);
        }

        .hp-btn-circle {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background-color: var(--btn-bg-color);
            color: var(--ming);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: none;
            cursor: pointer;
            transition: background-color var(--transition-1), color var(--transition-1), transform var(--transition-1);
            text-decoration: none;
        }
        .hp-btn-circle:hover {
            background-color: var(--ming);
            color: var(--white);
            transform: translateX(3px);
        }

        /* ── 3. HEADER & STICKY NAVIGATION ─────────────────────────────────── */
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

        .hp-desktop-nav {
            display: none;
        }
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
        .hp-nav-link:hover {
            color: var(--btn-bg-color);
        }
        .hp-nav-link:hover::after {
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

        /* Mobile Slide-In Drawer (300px right) */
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
        .hp-mobile-drawer.active {
            right: 0;
        }
        .hp-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.55);
            opacity: 0;
            pointer-events: none;
            z-index: 990;
            transition: opacity 0.3s ease;
        }
        .hp-overlay.active {
            opacity: 1;
            pointer-events: auto;
        }

        @media (min-width: 1120px) {
            .hp-desktop-nav { display: block; }
            .hp-menu-btn { display: none; }
        }

        /* ── 4. HERO SECTION ───────────────────────────────────────────────── */
        .hp-hero {
            position: relative;
            background-color: var(--midnight-green);
            padding: 136px 0 96px;
            overflow: hidden;
        }
        /* Subtle ECG + Hexagon geometric SVG background pattern like Healpoint hero-bg.png */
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
            gap: 48px;
            align-items: center;
        }
        @media (min-width: 992px) {
            .hp-hero-grid {
                grid-template-columns: 1.08fr 0.92fr;
                gap: 64px;
            }
        }
        .hp-hero-subtitle {
            display: inline-flex;
            align-items: center;
            gap: 14px;
            color: var(--white);
            font-size: 16px;
            font-weight: 500;
            margin-bottom: 18px;
        }
        .hp-hero-subtitle::before {
            content: "";
            width: 56px;
            height: 2px;
            background-color: var(--btn-bg-color);
            display: inline-block;
        }

        /* Healpoint Hero Search / Quick-Book Card */
        .hp-hero-card {
            background-color: var(--midnight-green_a25);
            border: 1px solid var(--white_a20);
            border-radius: var(--radius-12);
            padding: 24px 26px;
            margin-top: 32px;
            backdrop-filter: blur(10px);
        }
        .hp-hero-card-title {
            color: var(--white);
            font-size: 15px;
            font-weight: 500;
            margin: 0 0 18px;
            padding-bottom: 14px;
            border-bottom: 1px solid var(--white_a20);
        }
        .hp-hero-card-row {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }
        @media (min-width: 640px) {
            .hp-hero-card-row {
                flex-direction: row;
                align-items: center;
            }
        }
        .hp-hero-input-wrap {
            flex: 1;
            position: relative;
            display: flex;
            align-items: center;
            border-bottom: 1.5px solid var(--white_a20);
            padding-bottom: 8px;
        }
        .hp-hero-input {
            width: 100%;
            background: transparent;
            border: none;
            outline: none;
            color: var(--white);
            font-size: 14.5px;
            padding-right: 28px;
        }
        .hp-hero-input::placeholder {
            color: rgba(255, 255, 255, 0.72);
        }

        /* Healpoint Hero Right Visual Frame (Nigerian Doctors Photo) */
        .hp-hero-visual {
            position: relative;
            display: flex;
            justify-content: center;
        }
        .hp-hero-frame {
            position: relative;
            width: 100%;
            max-width: 500px;
            border-radius: 24px 24px 24px 96px;
            overflow: hidden;
            border: 4px solid rgba(103, 243, 103, 0.45);
            box-shadow: 0 32px 64px -16px rgba(0, 0, 0, 0.55);
            background: var(--ming);
        }
        .hp-hero-frame img {
            width: 100%;
            height: 440px;
            object-fit: cover;
            object-position: center top;
            display: block;
            transition: transform 0.8s ease;
        }
        .hp-hero-frame:hover img {
            transform: scale(1.04);
        }
        .hp-hero-float-badge {
            position: absolute;
            bottom: 22px;
            left: -16px;
            background: var(--white);
            color: var(--midnight-green);
            padding: 14px 18px;
            border-radius: 14px;
            box-shadow: 0 18px 36px rgba(0, 0, 0, 0.28);
            display: flex;
            align-items: center;
            gap: 12px;
            animation: hp-float 5s ease-in-out infinite;
        }
        @keyframes hp-float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-8px); }
        }
        .hp-live-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: #16a34a;
            box-shadow: 0 0 0 0 rgba(22, 163, 74, 0.7);
            animation: hp-pulse 2s infinite;
        }
        @keyframes hp-pulse {
            0% { box-shadow: 0 0 0 0 rgba(22, 163, 74, 0.7); }
            70% { box-shadow: 0 0 0 10px rgba(22, 163, 74, 0); }
            100% { box-shadow: 0 0 0 0 rgba(22, 163, 74, 0); }
        }

        /* ── NHIS POWERED SLOW-BREATHING APPROVAL BADGE ────────────────────── */
        .hp-nhis-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 24px;
            border-radius: 8px;
            background-color: var(--btn-bg-color);
            color: var(--ming);
            font-family: var(--ff-oswald);
            font-size: 15px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            white-space: nowrap;
            border: 1.5px solid rgba(255, 255, 255, 0.35);
            animation: hp-nhis-breathe 3.6s ease-in-out infinite;
            user-select: none;
            cursor: default;
        }
        @keyframes hp-nhis-breathe {
            0%, 100% {
                transform: scale(1);
                box-shadow: 0 0 0 0 rgba(103, 243, 103, 0.45), 0 4px 16px rgba(103, 243, 103, 0.28);
                filter: brightness(1);
            }
            50% {
                transform: scale(1.06);
                box-shadow: 0 0 0 12px rgba(103, 243, 103, 0), 0 8px 30px rgba(103, 243, 103, 0.65);
                filter: brightness(1.08);
            }
        }

        /* ── 5. SERVICES SECTION (4-COLUMN CARDS) ──────────────────────────── */
        .hp-section {
            padding-block: 88px;
        }
        .hp-services-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 24px;
            margin-top: 48px;
        }
        @media (min-width: 640px) { .hp-services-grid { grid-template-columns: repeat(2, 1fr); } }
        @media (min-width: 1100px) { .hp-services-grid { grid-template-columns: repeat(4, 1fr); } }

        .hp-service-card {
            background: var(--white);
            border: 1px solid var(--gainsboro);
            border-radius: var(--radius-12);
            padding: 40px 26px 32px;
            text-align: center;
            box-shadow: var(--shadow-1);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            transition: transform var(--transition-1), border-color var(--transition-1), box-shadow var(--transition-1);
        }
        .hp-service-card:hover {
            transform: translateY(-6px);
            border-color: var(--midnight-green);
            box-shadow: var(--shadow-2);
        }
        .hp-service-icon {
            width: 78px;
            height: 78px;
            border-radius: 50%;
            background: var(--alice-blue);
            color: var(--midnight-green);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background-color var(--transition-1), color var(--transition-1);
        }
        .hp-service-card:hover .hp-service-icon {
            background: var(--midnight-green);
            color: var(--btn-bg-color);
        }

        /* ── 6. ABOUT US WITH INTERACTIVE TABS (VISION / MISSION / STRATEGY) ─ */
        .hp-about {
            background-color: var(--alice-blue);
        }
        .hp-about-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 48px;
            align-items: center;
        }
        @media (min-width: 992px) {
            .hp-about-grid {
                grid-template-columns: 1.05fr 0.95fr;
                gap: 64px;
            }
        }
        .hp-tab-list {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin: 26px 0 20px;
            list-style: none;
            padding: 0;
        }
        .hp-tab-btn {
            padding: 10px 26px;
            border-radius: 8px;
            font-family: var(--ff-rubik);
            font-size: 14.5px;
            font-weight: 600;
            background: var(--white);
            color: var(--midnight-green);
            border: 1px solid var(--gainsboro);
            cursor: pointer;
            transition: all var(--transition-1);
        }
        .hp-tab-btn.active,
        .hp-tab-btn:hover {
            background: var(--ming);
            color: var(--white);
            border-color: var(--ming);
        }
        .hp-tab-text {
            font-size: 15px;
            color: var(--independece);
            min-height: 78px;
            animation: hp-tabSlide 0.45s var(--cubic-out);
        }
        @keyframes hp-tabSlide {
            from { opacity: 0; transform: translateX(40px); }
            to { opacity: 1; transform: translateX(0); }
        }
        .hp-check-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 12px;
            margin-top: 22px;
        }
        @media (min-width: 576px) {
            .hp-check-grid { grid-template-columns: repeat(2, 1fr); }
        }
        .hp-check-item {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
            font-weight: 500;
            color: var(--space-cadet);
        }
        .hp-about-photo {
            position: relative;
            border-radius: 28px;
            overflow: hidden;
            box-shadow: 0 26px 56px -18px rgba(17, 70, 77, 0.35);
            border: 6px solid var(--white);
        }
        .hp-about-photo img {
            width: 100%;
            height: 460px;
            object-fit: cover;
            object-position: center top;
            display: block;
        }

        /* ── 7. WHY CHOOSE US (3-COLUMN FLANKING CENTER DOCTOR PORTRAIT) ───── */
        .hp-why-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 32px;
            align-items: center;
            margin-top: 48px;
        }
        @media (min-width: 992px) {
            .hp-why-grid {
                grid-template-columns: 1fr 0.9fr 1fr;
                gap: 36px;
            }
        }
        .hp-feature-col {
            display: flex;
            flex-direction: column;
            gap: 24px;
        }
        .hp-feature-card {
            background: var(--white);
            border: 1px solid var(--gainsboro);
            border-radius: var(--radius-12);
            padding: 26px 24px;
            box-shadow: var(--shadow-1);
            display: flex;
            align-items: flex-start;
            gap: 18px;
            transition: transform var(--transition-1), border-color var(--transition-1), box-shadow var(--transition-1);
        }
        .hp-feature-card:hover {
            transform: translateY(-6px);
            border-color: var(--midnight-green);
            box-shadow: var(--shadow-2);
        }
        .hp-feature-icon {
            width: 56px;
            height: 56px;
            border-radius: 50%;
            background: var(--ming);
            color: var(--btn-bg-color);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .hp-why-center {
            border-radius: 180px 180px 28px 28px;
            overflow: hidden;
            border: 6px solid var(--alice-blue);
            box-shadow: 0 24px 48px -16px rgba(8, 82, 45, 0.25);
        }
        .hp-why-center img {
            width: 100%;
            height: 440px;
            object-fit: cover;
            object-position: center top;
            display: block;
        }

        /* ── 8. SPECIALISTS / DOCTORS LISTING (HEALPOINT 3-COL GRID) ──────── */
        .hp-listing {
            background-color: var(--alice-blue);
        }
        .hp-listing-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 22px;
        }
        @media (min-width: 768px) { .hp-listing-grid { grid-template-columns: repeat(2, 1fr); } }
        @media (min-width: 1120px) { .hp-listing-grid { grid-template-columns: repeat(3, 1fr); } }

        .hp-listing-card {
            background: var(--white);
            border: 1px solid var(--gainsboro);
            border-radius: var(--radius-12);
            padding: 24px;
            display: flex;
            align-items: center;
            gap: 18px;
            cursor: pointer;
            transition: transform var(--transition-1), border-color var(--transition-1), box-shadow var(--transition-1);
        }
        .hp-listing-card:hover {
            transform: translateY(-6px);
            border-color: var(--midnight-green);
            box-shadow: var(--shadow-2);
        }
        .hp-listing-icon {
            width: 60px;
            height: 60px;
            border-radius: 14px;
            background: var(--alice-blue);
            color: var(--midnight-green);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            transition: background-color var(--transition-1), color var(--transition-1);
        }
        .hp-listing-card:hover .hp-listing-icon {
            background: var(--midnight-green);
            color: var(--btn-bg-color);
        }

        /* ── 9. MEET OUR NIGERIAN MEDICAL TEAM GALLERY ─────────────────────── */
        .hp-team-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 24px;
            margin-top: 44px;
        }
        @media (min-width: 640px) { .hp-team-grid { grid-template-columns: repeat(2, 1fr); } }
        @media (min-width: 1024px) { .hp-team-grid { grid-template-columns: repeat(4, 1fr); } }

        .hp-doc-card {
            background: var(--white);
            border: 1px solid var(--gainsboro);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: var(--shadow-1);
            transition: transform var(--transition-1), box-shadow var(--transition-1), border-color var(--transition-1);
        }
        .hp-doc-card:hover {
            transform: translateY(-6px);
            border-color: var(--midnight-green);
            box-shadow: var(--shadow-2);
        }
        .hp-doc-photo {
            width: 100%;
            height: 270px;
            overflow: hidden;
            position: relative;
        }
        .hp-doc-photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center top;
            transition: transform 0.6s ease;
        }
        .hp-doc-card:hover .hp-doc-photo img {
            transform: scale(1.06);
        }

        /* ── 10. BLOG / CLINICAL ADVISORIES (HEALPOINT CURTAIN-REVEAL CARDS) ─ */
        .hp-blog {
            background: linear-gradient(to bottom, var(--alice-blue) 60%, var(--white) 60%);
        }
        .hp-blog-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 28px;
            margin-top: 48px;
        }
        @media (min-width: 900px) { .hp-blog-grid { grid-template-columns: repeat(3, 1fr); } }

        .hp-blog-card {
            position: relative;
            border-radius: var(--radius-12);
            padding: 44px 30px 36px;
            border: 1px solid var(--gainsboro);
            box-shadow: var(--shadow-1);
            overflow: hidden;
            z-index: 1;
            background-size: cover;
            background-position: center;
            transition: transform var(--transition-1), box-shadow var(--transition-1);
        }
        .hp-blog-card::before {
            content: "";
            position: absolute;
            inset: 0;
            background: rgba(8, 82, 45, 0.88);
            z-index: -2;
        }
        .hp-blog-card::after {
            content: "";
            position: absolute;
            inset: 0;
            background: var(--white);
            z-index: -1;
            transition: transform 0.45s var(--cubic-out);
        }
        .hp-blog-card:hover {
            transform: translateY(-6px);
            box-shadow: var(--shadow-2);
        }
        .hp-blog-card:hover::after {
            transform: translateY(100%);
        }
        .hp-blog-card .hp-blog-meta,
        .hp-blog-card .hp-blog-title,
        .hp-blog-card .hp-blog-date,
        .hp-blog-card .hp-blog-text,
        .hp-blog-card .hp-blog-link {
            transition: color 0.35s ease;
        }
        .hp-blog-card:hover .hp-blog-meta,
        .hp-blog-card:hover .hp-blog-title,
        .hp-blog-card:hover .hp-blog-date,
        .hp-blog-card:hover .hp-blog-text {
            color: var(--white);
        }
        .hp-blog-card:hover .hp-blog-link {
            color: var(--btn-bg-color);
        }

        /* ── 11. APPOINTMENT BOOKING SHELL ─────────────────────────────────── */
        .hp-booking-shell {
            background: var(--white);
            border: 1px solid var(--gainsboro);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: var(--shadow-2);
            display: grid;
            grid-template-columns: 1fr;
        }
        @media (min-width: 992px) {
            .hp-booking-shell { grid-template-columns: 0.9fr 1.5fr; }
        }
        .hp-booking-aside p,
        .hp-booking-aside span {
            color: rgba(255, 255, 255, 0.85);
        }
        .hp-booking-aside strong {
            color: #ffffff;
        }
        .hp-footer p,
        .hp-footer address,
        .hp-footer span {
            color: rgba(255, 255, 255, 0.82);
        }
        .hp-booking-aside {
            background: linear-gradient(155deg, var(--midnight-green) 0%, var(--ming) 100%);
            color: var(--white);
            padding: 40px 32px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 28px;
        }
        .hp-form-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 18px;
        }
        @media (min-width: 640px) {
            .hp-form-grid { grid-template-columns: repeat(2, 1fr); }
            .hp-col-2 { grid-column: span 2 / span 2; }
        }
        .hp-input {
            width: 100%;
            padding: 12px 14px;
            border-radius: 8px;
            border: 1.5px solid var(--gainsboro);
            background: var(--alice-blue);
            font-family: var(--ff-rubik);
            font-size: 14px;
            color: var(--space-cadet);
            outline: none;
            transition: border-color var(--transition-1), background-color var(--transition-1);
        }
        .hp-input:focus {
            border-color: var(--midnight-green);
            background: var(--white);
        }

        /* ── 12. FOOTER (HEALPOINT SIGNATURE STRUCTURE) ────────────────────── */
        .hp-footer {
            background-color: var(--midnight-green);
            color: rgba(255, 255, 255, 0.85);
            padding-top: 72px;
            padding-bottom: 32px;
            position: relative;
            overflow: hidden;
        }
        .hp-footer-brand {
            background: var(--midnight-green_a25);
            border: 1px solid var(--white_a20);
            border-radius: var(--radius-12);
            padding: 28px 32px;
            margin-bottom: 52px;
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
            padding-bottom: 48px;
            border-bottom: 1px solid var(--white_a20);
        }
        @media (min-width: 768px) { .hp-footer-grid { grid-template-columns: repeat(2, 1fr); } }
        @media (min-width: 1100px) { .hp-footer-grid { grid-template-columns: 1.2fr 0.9fr 1fr 1.2fr; } }

        .hp-footer a {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: color var(--transition-1);
        }
        .hp-footer a:hover {
            color: var(--btn-bg-color);
        }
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

        /* ── BACK TO TOP & COOKIE BANNER (NO OVERLAP WITH SUPPORT CHAT) ────── */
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
        .hp-back-top.active {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }
        .hp-back-top:hover {
            background: var(--eerie-black);
        }

        .hp-cookie-banner {
            position: fixed;
            bottom: 24px;
            left: 24px;
            max-width: 380px;
            width: calc(100vw - 110px);
            z-index: 95;
            background: var(--ming);
            color: var(--white);
            border: 1px solid rgba(103, 243, 103, 0.35);
            border-radius: 16px;
            padding: 18px 20px;
            box-shadow: 0 20px 44px rgba(0, 0, 0, 0.38);
        }

        /* ── HEALPOINT SCROLL REVEAL ([data-reveal]) ───────────────────────── */
        [data-reveal] {
            opacity: 0;
            transition: opacity 0.6s ease, transform 0.6s ease;
        }
        [data-reveal="left"] { transform: translateX(-40px); }
        [data-reveal="right"] { transform: translateX(40px); }
        [data-reveal="bottom"] { transform: translateY(40px); }
        [data-reveal].revealed {
            opacity: 1;
            transform: translate(0, 0);
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
            [data-reveal] { opacity: 1 !important; transform: none !important; }
        }
    </style>
</head>
<body class="hp-body" id="top">

@if(\App\Models\Setting::getVal('maintenance_mode', '0') === '1')
    <!-- Maintenance Mode Page -->
    <div class="min-h-screen flex flex-col justify-between bg-cover bg-center relative w-full" style="background-image: url('/images/nis_building.jpg');">
        <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm pointer-events-none"></div>
        <div class="h-1.5 w-full bg-gradient-to-r from-emerald-600 via-white to-emerald-600 relative z-10"></div>
        <div class="flex-grow flex items-center justify-center py-16 px-4 relative z-10">
            <div class="max-w-xl w-full text-center space-y-8 bg-white border border-slate-200/80 p-8 rounded-3xl shadow-2xl">
                <div class="flex flex-col items-center justify-center gap-3">
                    <img src="/images/nis_logo.jpg" alt="NIS Logo" onerror="this.src='/favicon.svg'" style="width:64px;height:64px;object-fit:contain;" class="bg-white rounded-2xl p-1 border border-slate-200 shadow-md">
                </div>
                <div class="space-y-2">
                    <span class="text-xs font-bold text-emerald-700 tracking-widest uppercase">Nigeria Immigration Service</span>
                    <h1 class="hp-headline-sm">System Under Maintenance</h1>
                    <p class="text-sm text-slate-600">
                        The NIS Medical Services Portal (NIS-MSP) is currently undergoing scheduled system optimization. Emergency walk-in triage remains 24/7 active.
                    </p>
                </div>
                <div class="pt-2">
                    <a href="/login" class="hp-btn">
                        <i data-lucide="lock" class="w-4 h-4"></i> Access Staff Portal
                    </a>
                </div>
            </div>
        </div>
        <footer class="py-6 border-t border-white/10 text-center text-xs text-slate-300 relative z-10">
            &copy; 2026 Nigeria Immigration Service Medical Unit. All rights reserved.
        </footer>
    </div>
@else

    <!-- PRELOADER -->
    <div class="hp-preloader" id="hp-preloader" aria-hidden="true">
        <div class="circle"></div>
    </div>

    <!-- HEADER (HEALPOINT TRANSPARENT -> STICKY --MING) -->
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
                    <li><a href="#home" class="hp-nav-link">Home</a></li>
                    <li><a href="#services" class="hp-nav-link">Services</a></li>
                    <li><a href="/about" class="hp-nav-link">About</a></li>
                    <li><a href="#doctors" class="hp-nav-link">Specialists</a></li>
                    <li><a href="#appointment-section" class="hp-nav-link">Appointments</a></li>
                    <li><a href="#contact" class="hp-nav-link">Contact</a></li>
                    <li><a href="/login" id="portal-btn" class="hp-nav-link">Staff Portal</a></li>
                </ul>
            </nav>

            <div class="hp-header-actions">
                <div class="hp-nhis-badge" role="status" title="NHIS Approved Healthcare Facility" aria-label="NHIS Powered — NHIS Approved Facility">
                    <i data-lucide="shield-check" class="w-4 h-4"></i>
                    <span>NHIS POWERED</span>
                </div>
                <button type="button" class="hp-menu-btn" id="hp-nav-open" aria-label="Open navigation menu">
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
                <li><a href="#home" class="hp-nav-link block">Home</a></li>
                <li><a href="#services" class="hp-nav-link block">Services</a></li>
                <li><a href="#about-us" class="hp-nav-link block">About Us</a></li>
                <li><a href="#doctors" class="hp-nav-link block">Specialists &amp; Team</a></li>
                <li><a href="#appointment-section" class="hp-nav-link block">Book Appointment</a></li>
                <li><a href="/privacy-policy" class="hp-nav-link block">Privacy Policy</a></li>
                <li><a href="/cookie-policy" class="hp-nav-link block">Cookie Policy</a></li>
            </ul>
        </div>
        <div class="pt-5 border-t border-white/15 space-y-3">
            <a href="/login" class="hp-btn w-full">Access Staff Portal</a>
            <p class="text-[11px] text-white/65 text-center">24/7 Emergency: +234 (0) 9-234-5678</p>
        </div>
    </aside>

    <main>
        <article>

            <!-- 1. HERO SECTION (HEALPOINT LAYOUT + NIGERIAN CLINICIANS PHOTO) -->
            <section class="hp-hero" id="home" aria-label="Hero">
                <div class="hp-hero-bg-pattern"></div>
                <div class="hp-container hp-hero-grid">
                    <!-- Left Copy + Translucent Search / Quick-Book Card -->
                    <div data-reveal="left">
                        <p class="hp-hero-subtitle">Welcome To NIS Hospital</p>
                        <h1 class="hp-headline-lg">
                            Book Appointments With Certified Nigerian Doctors.
                        </h1>
                        <p class="text-sm sm:text-base mt-5 max-w-xl leading-relaxed" style="color: rgba(255, 255, 255, 0.88);">
                            Dedicated federal healthcare for Nigeria Immigration Service officers, accredited dependants, and civilian patients — backed by 24/7 emergency triage, specialist clinics, and NDPA-compliant Electronic Medical Records.
                        </p>

                        <!-- Healpoint Translucent Hero Card -->
                        <div class="hp-hero-card">
                            <p class="hp-hero-card-title">Search clinics, specialists, diagnostics, or jump straight to booking.</p>
                            <div class="hp-hero-card-row">
                                <div class="hp-hero-input-wrap">
                                    <input type="text" id="hero-clinic-search" class="hp-hero-input" placeholder="e.g. Pediatrics, General Surgery, Lab Test, OPD...">
                                    <i data-lucide="map-pin" class="w-4 h-4 text-emerald-300 shrink-0"></i>
                                </div>
                                <button type="button" onclick="heroQuickBook()" class="hp-btn">
                                    <i data-lucide="search" class="w-4 h-4"></i>
                                    <span>Find &amp; Book</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Right Angled Visual Frame (Verified Unsplash Photo: Smiling African Female Doctor in White Coat & Stethoscope) -->
                    <div class="hp-hero-visual" data-reveal="right">
                        <div class="hp-hero-frame">
                            <img src="https://images.unsplash.com/photo-1678695972687-033fa0bdbac9?auto=format&fit=crop&w=1200&q=80"
                                 onerror="this.src='/images/nis_building.jpg'"
                                 alt="Smiling Nigerian female doctor in white lab coat with stethoscope">
                        </div>
                        <div class="hp-hero-float-badge">
                            <span class="hp-live-dot"></span>
                            <div>
                                <p class="text-xs font-extrabold m-0" style="color: var(--midnight-green);">24/7 Emergency Active</p>
                                <p class="text-[11px] m-0" style="color: var(--independece);">Sauka HQ, Airport Rd, Abuja</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- 2. SERVICES SECTION (4-COLUMN HEALPOINT CARDS) -->
            <section class="hp-section" id="services" aria-label="Services">
                <div class="hp-container">
                    <div class="text-center max-w-2xl mx-auto" data-reveal="bottom">
                        <p class="hp-subtitle mb-2">Our Services</p>
                        <h2 class="hp-headline-md">Excellence in Every Clinical Service</h2>
                    </div>

                    <div class="hp-services-grid">
                        <div class="hp-service-card" data-reveal="bottom">
                            <div class="hp-service-icon">
                                <i data-lucide="ambulance" class="w-8 h-8"></i>
                            </div>
                            <div>
                                <h3 class="hp-headline-sm mb-2">Emergency &amp; Trauma</h3>
                                <p class="text-sm leading-relaxed m-0">24/7 acute triage, resuscitation bays, and rapid inpatient ward admission for urgent cases.</p>
                            </div>
                            <button type="button" onclick="selectClinicForBooking('Accident & Emergency Care')" class="hp-btn-circle" aria-label="Book Emergency Care">
                                <i data-lucide="arrow-right" class="w-5 h-5"></i>
                            </button>
                        </div>

                        <div class="hp-service-card" data-reveal="bottom">
                            <div class="hp-service-icon">
                                <i data-lucide="heart-pulse" class="w-8 h-8"></i>
                            </div>
                            <div>
                                <h3 class="hp-headline-sm mb-2">Obstetrics &amp; Gynae</h3>
                                <p class="text-sm leading-relaxed m-0">Compassionate antenatal care, safe maternity delivery suites, and women's wellness clinics.</p>
                            </div>
                            <button type="button" onclick="selectClinicForBooking('Obstetrics & Gynaecology')" class="hp-btn-circle" aria-label="Book Obstetrics">
                                <i data-lucide="arrow-right" class="w-5 h-5"></i>
                            </button>
                        </div>

                        <div class="hp-service-card" data-reveal="bottom">
                            <div class="hp-service-icon">
                                <i data-lucide="flask-conical" class="w-8 h-8"></i>
                            </div>
                            <div>
                                <h3 class="hp-headline-sm mb-2">Pathology &amp; Imaging</h3>
                                <p class="text-sm leading-relaxed m-0">Automated hematology, clinical chemistry, digital X-ray, and ultrasound diagnostics.</p>
                            </div>
                            <button type="button" onclick="selectClinicForBooking('Pathology & Laboratory Diagnostics')" class="hp-btn-circle" aria-label="Book Diagnostics">
                                <i data-lucide="arrow-right" class="w-5 h-5"></i>
                            </button>
                        </div>

                        <div class="hp-service-card" data-reveal="bottom">
                            <div class="hp-service-icon">
                                <i data-lucide="baby" class="w-8 h-8"></i>
                            </div>
                            <div>
                                <h3 class="hp-headline-sm mb-2">Pediatrics &amp; Family</h3>
                                <p class="text-sm leading-relaxed m-0">Dedicated child healthcare, immunizations, and family medicine for officers &amp; dependants.</p>
                            </div>
                            <button type="button" onclick="selectClinicForBooking('Pediatrics & Family Medicine')" class="hp-btn-circle" aria-label="Book Pediatrics">
                                <i data-lucide="arrow-right" class="w-5 h-5"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </section>

            <!-- 3. ABOUT US SECTION WITH VISION / MISSION / STRATEGY TABS -->
            <section class="hp-section hp-about" id="about-us" aria-label="About Us">
                <div class="hp-container hp-about-grid">
                    <div data-reveal="left">
                        <p class="hp-subtitle mb-2">About Us</p>
                        <h2 class="hp-headline-md mb-4">Experienced Nigerian Medical Professionals</h2>
                        <p class="text-sm sm:text-base leading-relaxed">
                            The Nigeria Immigration Service Hospital Medical Services brings together senior consultants, resident doctors, certified nurses, laboratory scientists, and clinical pharmacists in a unified federal healthcare center.
                        </p>

                        <!-- Interactive Healpoint Tab Switcher -->
                        <ul class="hp-tab-list" role="tablist">
                            <li><button type="button" class="hp-tab-btn active" data-tab="vision">Vision</button></li>
                            <li><button type="button" class="hp-tab-btn" data-tab="mission">Mission</button></li>
                            <li><button type="button" class="hp-tab-btn" data-tab="strategy">Strategy</button></li>
                        </ul>

                        <p class="hp-tab-text" id="hp-tab-content">
                            To stand as Nigeria's benchmark federal medical facility — delivering world-class clinical outcomes, zero-delay emergency care, and seamlessly connected electronic health records across all formations.
                        </p>

                        <!-- 2x2 Checklist -->
                        <div class="hp-check-grid">
                            <div class="hp-check-item">
                                <i data-lucide="check-circle-2" class="w-5 h-5 shrink-0" style="color: var(--midnight-green);"></i>
                                <span>Board-Certified Medical Officers</span>
                            </div>
                            <div class="hp-check-item">
                                <i data-lucide="check-circle-2" class="w-5 h-5 shrink-0" style="color: var(--midnight-green);"></i>
                                <span>NDPA-Compliant Digital EMR</span>
                            </div>
                            <div class="hp-check-item">
                                <i data-lucide="check-circle-2" class="w-5 h-5 shrink-0" style="color: var(--midnight-green);"></i>
                                <span>NAFDAC-Verified Dispensary</span>
                            </div>
                            <div class="hp-check-item">
                                <i data-lucide="check-circle-2" class="w-5 h-5 shrink-0" style="color: var(--midnight-green);"></i>
                                <span>Federal Tertiary Referral Network</span>
                            </div>
                        </div>
                    </div>

                    <!-- Right Photo: Verified Unsplash Senior African Male Doctor -->
                    <div data-reveal="right">
                        <div class="hp-about-photo">
                            <img src="https://images.unsplash.com/photo-1666887360361-d4e8487f0026?auto=format&fit=crop&w=1000&q=80"
                                 onerror="this.src='/images/nis_interior_lobby.jpg'"
                                 alt="Senior Nigerian consultant physician in white lab coat with stethoscope">
                        </div>
                    </div>
                </div>
            </section>

            <!-- 4. WHY CHOOSE US (3-COLUMN HEALPOINT LAYOUT FLANKING CENTER DOCTOR PORTRAIT) -->
            <section class="hp-section" id="why-choose-us" aria-label="Why Choose Us">
                <div class="hp-container">
                    <div class="text-center max-w-2xl mx-auto" data-reveal="bottom">
                        <p class="hp-subtitle mb-2">Why Choose Us</p>
                        <h2 class="hp-headline-md">Compassionate Care You Can Trust</h2>
                    </div>

                    <div class="hp-why-grid">
                        <!-- Left Feature Column -->
                        <div class="hp-feature-col" data-reveal="left">
                            <div class="hp-feature-card">
                                <div class="hp-feature-icon">
                                    <i data-lucide="award" class="w-6 h-6"></i>
                                </div>
                                <div>
                                    <h3 class="hp-headline-sm mb-1.5" style="font-size:20px;">Qualified Doctors</h3>
                                    <p class="text-sm m-0 leading-relaxed">Licensed Nigerian consultants and specialists dedicated to accurate diagnosis and dignified care.</p>
                                </div>
                            </div>

                            <div class="hp-feature-card">
                                <div class="hp-feature-icon">
                                    <i data-lucide="microscope" class="w-6 h-6"></i>
                                </div>
                                <div>
                                    <h3 class="hp-headline-sm mb-1.5" style="font-size:20px;">Modern Equipment</h3>
                                    <p class="text-sm m-0 leading-relaxed">Automated pathology analyzers, digital radiology scanners, and fully equipped surgical theatres.</p>
                                </div>
                            </div>
                        </div>

                        <!-- Center Portrait: Verified Unsplash Smiling Black Female Doctor -->
                        <div data-reveal="bottom">
                            <div class="hp-why-center">
                                <img src="https://images.unsplash.com/photo-1643297654416-05795d62e39c?auto=format&fit=crop&w=900&q=80"
                                     onerror="this.src='/images/nis_interior_hall.jpg'"
                                     alt="Smiling Nigerian female doctor holding stethoscope at clinic entrance">
                            </div>
                        </div>

                        <!-- Right Feature Column -->
                        <div class="hp-feature-col" data-reveal="right">
                            <div class="hp-feature-card">
                                <div class="hp-feature-icon">
                                    <i data-lucide="clock" class="w-6 h-6"></i>
                                </div>
                                <div>
                                    <h3 class="hp-headline-sm mb-1.5" style="font-size:20px;">24/7 Emergency Care</h3>
                                    <p class="text-sm m-0 leading-relaxed">Continuous emergency triage, on-call surgical teams, and inpatient monitoring every day of the year.</p>
                                </div>
                            </div>

                            <div class="hp-feature-card">
                                <div class="hp-feature-icon">
                                    <i data-lucide="shield-check" class="w-6 h-6"></i>
                                </div>
                                <div>
                                    <h3 class="hp-headline-sm mb-1.5" style="font-size:20px;">Patient-Centered EMR</h3>
                                    <p class="text-sm m-0 leading-relaxed">Encrypted digital medical files, transparent invoicing, and rapid officer &amp; dependant registration.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- 5. DOCTORS / SPECIALISTS DIRECTORY (HEALPOINT 3-COL LISTING) -->
            <section class="hp-section hp-listing" id="doctors" aria-label="Specialists Listing">
                <div class="hp-container">
                    <div class="hp-listing-grid">
                        <!-- Cell 1: Heading -->
                        <div class="flex flex-col justify-center pr-4" data-reveal="left">
                            <p class="hp-subtitle mb-2">Clinical Directory</p>
                            <h2 class="hp-headline-md mb-3">Browse By Specialist</h2>
                            <p class="text-sm m-0">Click any specialist clinic below to request an outpatient consultation immediately.</p>
                        </div>

                        <div class="hp-listing-card" onclick="selectClinicForBooking('General Surgery')" data-reveal="bottom">
                            <div class="hp-listing-icon"><i data-lucide="activity" class="w-7 h-7"></i></div>
                            <div>
                                <h3 class="hp-headline-sm mb-1" style="font-size:20px;">General Surgery</h3>
                                <p class="text-xs m-0">Elective, emergency &amp; minimal-access surgical procedures.</p>
                            </div>
                        </div>

                        <div class="hp-listing-card" onclick="selectClinicForBooking('Obstetrics & Gynaecology')" data-reveal="bottom">
                            <div class="hp-listing-icon"><i data-lucide="heart" class="w-7 h-7"></i></div>
                            <div>
                                <h3 class="hp-headline-sm mb-1" style="font-size:20px;">Gynaecology</h3>
                                <p class="text-xs m-0">Antenatal clinics, maternity wards &amp; reproductive care.</p>
                            </div>
                        </div>

                        <div class="hp-listing-card" onclick="selectClinicForBooking('Internal Medicine')" data-reveal="bottom">
                            <div class="hp-listing-icon"><i data-lucide="stethoscope" class="w-7 h-7"></i></div>
                            <div>
                                <h3 class="hp-headline-sm mb-1" style="font-size:20px;">Internal Medicine</h3>
                                <p class="text-xs m-0">Chronic care, cardiology screening &amp; officer medicals.</p>
                            </div>
                        </div>

                        <div class="hp-listing-card" onclick="selectClinicForBooking('Pediatrics')" data-reveal="bottom">
                            <div class="hp-listing-icon"><i data-lucide="baby" class="w-7 h-7"></i></div>
                            <div>
                                <h3 class="hp-headline-sm mb-1" style="font-size:20px;">Pediatrics</h3>
                                <p class="text-xs m-0">Child wellness, vaccinations &amp; acute pediatric clinics.</p>
                            </div>
                        </div>

                        <div class="hp-listing-card" onclick="selectClinicForBooking('ENT & Ophthalmology')" data-reveal="bottom">
                            <div class="hp-listing-icon"><i data-lucide="eye" class="w-7 h-7"></i></div>
                            <div>
                                <h3 class="hp-headline-sm mb-1" style="font-size:20px;">ENT &amp; Eye Clinic</h3>
                                <p class="text-xs m-0">Ear, nose, throat &amp; specialist vision diagnostics.</p>
                            </div>
                        </div>

                        <div class="hp-listing-card" onclick="selectClinicForBooking('Pathology & Lab')" data-reveal="bottom">
                            <div class="hp-listing-icon"><i data-lucide="flask-conical" class="w-7 h-7"></i></div>
                            <div>
                                <h3 class="hp-headline-sm mb-1" style="font-size:20px;">Pathology &amp; Lab</h3>
                                <p class="text-xs m-0">Rapid hematology, microbiology &amp; chemical pathology.</p>
                            </div>
                        </div>

                        <div class="hp-listing-card" onclick="selectClinicForBooking('Clinical Pharmacy')" data-reveal="bottom">
                            <div class="hp-listing-icon"><i data-lucide="pill" class="w-7 h-7"></i></div>
                            <div>
                                <h3 class="hp-headline-sm mb-1" style="font-size:20px;">Clinical Pharmacy</h3>
                                <p class="text-xs m-0">Batch-tracked verified medications &amp; patient counseling.</p>
                            </div>
                        </div>

                        <div class="hp-listing-card" onclick="selectClinicForBooking('Digital Radiology')" data-reveal="bottom">
                            <div class="hp-listing-icon"><i data-lucide="scan" class="w-7 h-7"></i></div>
                            <div>
                                <h3 class="hp-headline-sm mb-1" style="font-size:20px;">Digital Radiology</h3>
                                <p class="text-xs m-0">Ultrasound scanning &amp; high-definition diagnostic imaging.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- 6. MEET OUR NIGERIAN MEDICAL TEAM (DYNAMIC FROM BACKEND SETTINGS) -->
            @php
                $medicalTeamMembers = \App\Models\MedicalTeamMember::active()->ordered()->get();
            @endphp
            @if($medicalTeamMembers->count() > 0)
            <section class="hp-section" id="medical-team" aria-label="Medical Team">
                <div class="hp-container">
                    <div class="text-center max-w-2xl mx-auto" data-reveal="bottom">
                        <p class="hp-subtitle mb-2">Our Healthcare Heroes</p>
                        <h2 class="hp-headline-md">Dedicated Nigerian Doctors &amp; Health Workers</h2>
                    </div>

                    <div class="hp-team-grid">
                        @foreach($medicalTeamMembers as $member)
                        <div class="hp-doc-card" data-reveal="bottom">
                            <div class="hp-doc-photo">
                                <img src="{{ $member->photo_url ?: '/images/nis_logo.jpg' }}"
                                     onerror="this.src='/images/nis_logo.jpg'"
                                     alt="{{ $member->name }}">
                            </div>
                            <div class="p-5">
                                <span class="text-[11px] font-bold uppercase tracking-wider" style="color: var(--ming);">{{ $member->title }}</span>
                                <h3 class="hp-headline-sm mt-1 mb-1" style="font-size:20px;">{{ $member->name }}</h3>
                                <p class="text-xs m-0">{{ $member->department }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </section>
            @endif

            <!-- 7. HEALTH UPDATES & ADVISORIES (HEALPOINT CURTAIN-REVEAL BLOG CARDS) -->
            <section class="hp-section hp-blog" id="blog" aria-label="Health Advisories">
                <div class="hp-container">
                    <div class="text-center max-w-2xl mx-auto" data-reveal="bottom">
                        <p class="hp-subtitle mb-2">News &amp; Clinical Advisories</p>
                        <h2 class="hp-headline-md">Latest From NIS Medical Services</h2>
                    </div>

                    <div class="hp-blog-grid">
                        <article class="hp-blog-card" style="background-image: url('https://images.unsplash.com/photo-1769072610024-5b8a50f05c73?auto=format&fit=crop&w=900&q=80');" data-reveal="bottom">
                            <div class="hp-blog-meta flex items-center gap-4 text-xs font-medium mb-4" style="color: var(--ming);">
                                <span class="inline-flex items-center gap-1"><i data-lucide="user" class="w-3.5 h-3.5"></i> Medical Admin</span>
                                <span class="inline-flex items-center gap-1"><i data-lucide="folder" class="w-3.5 h-3.5"></i> Emergency</span>
                            </div>
                            <h3 class="hp-headline-sm hp-blog-title mb-2">24/7 Surgical &amp; Emergency Triage Upgrades</h3>
                            <time class="hp-blog-date block text-xs font-semibold uppercase tracking-wider mb-3" style="color: rgba(34,41,69,0.55);">October 2026</time>
                            <p class="hp-blog-text text-sm leading-relaxed mb-5">
                                Enhanced resuscitation bays and direct digital ward admissions now ensure faster stabilization for critical patients at Sauka HQ.
                            </p>
                            <button type="button" onclick="openAdvisoryPost('emergency')" class="hp-blog-link text-sm font-bold inline-flex items-center gap-1.5 bg-transparent border-0 p-0 cursor-pointer" style="color: var(--midnight-green);">
                                Read More <i data-lucide="arrow-right" class="w-4 h-4"></i>
                            </button>
                        </article>

                        <article class="hp-blog-card" style="background-image: url('https://images.unsplash.com/photo-1536064479547-7ee40b74b807?auto=format&fit=crop&w=900&q=80');" data-reveal="bottom">
                            <div class="hp-blog-meta flex items-center gap-4 text-xs font-medium mb-4" style="color: var(--ming);">
                                <span class="inline-flex items-center gap-1"><i data-lucide="user" class="w-3.5 h-3.5"></i> Records Unit</span>
                                <span class="inline-flex items-center gap-1"><i data-lucide="folder" class="w-3.5 h-3.5"></i> Family Care</span>
                            </div>
                            <h3 class="hp-headline-sm hp-blog-title mb-2">Streamlined Officer &amp; Dependant Registration</h3>
                            <time class="hp-blog-date block text-xs font-semibold uppercase tracking-wider mb-3" style="color: rgba(34,41,69,0.55);">October 2026</time>
                            <p class="hp-blog-text text-sm leading-relaxed mb-5">
                                NIS officers can now register their spouse and up to three children in a single streamlined visit with instant NIS/DEP hospital codes.
                            </p>
                            <button type="button" onclick="openAdvisoryPost('dependants')" class="hp-blog-link text-sm font-bold inline-flex items-center gap-1.5 bg-transparent border-0 p-0 cursor-pointer" style="color: var(--midnight-green);">
                                Read More <i data-lucide="arrow-right" class="w-4 h-4"></i>
                            </button>
                        </article>

                        <article class="hp-blog-card" style="background-image: url('https://images.unsplash.com/photo-1691139601099-932c01ec198b?auto=format&fit=crop&w=900&q=80');" data-reveal="bottom">
                            <div class="hp-blog-meta flex items-center gap-4 text-xs font-medium mb-4" style="color: var(--ming);">
                                <span class="inline-flex items-center gap-1"><i data-lucide="user" class="w-3.5 h-3.5"></i> Data Office</span>
                                <span class="inline-flex items-center gap-1"><i data-lucide="folder" class="w-3.5 h-3.5"></i> Compliance</span>
                            </div>
                            <h3 class="hp-headline-sm hp-blog-title mb-2">NDPA Privacy &amp; Patient Record Protection</h3>
                            <time class="hp-blog-date block text-xs font-semibold uppercase tracking-wider mb-3" style="color: rgba(34,41,69,0.55);">October 2026</time>
                            <p class="hp-blog-text text-sm leading-relaxed mb-5">
                                Learn how role-based access control and encrypted clinical workflows keep your laboratory, radiology, and consultation records private.
                            </p>
                            <button type="button" onclick="openAdvisoryPost('ndpa')" class="hp-blog-link text-sm font-bold inline-flex items-center gap-1.5 bg-transparent border-0 p-0 cursor-pointer" style="color: var(--midnight-green);">
                                Read More <i data-lucide="arrow-right" class="w-4 h-4"></i>
                            </button>
                        </article>
                    </div>
                </div>
            </section>

            <!-- 8. OUTPATIENT APPOINTMENT BOOKING SECTION (FUNCTIONAL API INTEGRATION) -->
            <section class="hp-section" id="appointment-section" aria-label="Book Appointment">
                <div class="hp-container">
                    <div class="hp-booking-shell" data-reveal="bottom">
                        <div class="hp-booking-aside">
                            <div>
                                <p class="text-xs font-bold uppercase tracking-widest mb-2" style="color: var(--btn-bg-color);">Outpatient Desk</p>
                                <h2 class="hp-headline-md mb-3" style="color: var(--white); font-size: 32px;">Book an Outpatient Appointment</h2>
                                <p class="text-sm text-white/85 leading-relaxed">
                                    Submit your preferred date and time. Our Front Desk team reviews every request and sends an email confirmation once a physician is assigned.
                                </p>
                            </div>

                            <div class="space-y-4 text-sm">
                                <div class="flex items-start gap-3">
                                    <i data-lucide="phone-call" class="w-5 h-5 shrink-0 mt-0.5" style="color: var(--btn-bg-color);"></i>
                                    <div>
                                        <strong class="block text-white">24/7 Emergency Hotline</strong>
                                        <span class="text-white/80 text-xs">+234 (0) 9-234-5678 &bull; +234 (0) 803-123-4567</span>
                                    </div>
                                </div>
                                <div class="flex items-start gap-3">
                                    <i data-lucide="clock" class="w-5 h-5 shrink-0 mt-0.5" style="color: var(--btn-bg-color);"></i>
                                    <div>
                                        <strong class="block text-white">Outpatient Hours</strong>
                                        <span class="text-white/80 text-xs">Mon – Fri: 8:00 AM – 5:00 PM &bull; Sat: 9:00 AM – 2:00 PM</span>
                                    </div>
                                </div>
                                <div class="flex items-start gap-3">
                                    <i data-lucide="map-pin" class="w-5 h-5 shrink-0 mt-0.5" style="color: var(--btn-bg-color);"></i>
                                    <div>
                                        <strong class="block text-white">Headquarters Complex</strong>
                                        <span class="text-white/80 text-xs">Sauka, Airport Road, Abuja, FCT, Nigeria.</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="p-8 sm:p-10 bg-white">
                            <form id="appointment-booking-form" class="hp-form-grid">
                                <div>
                                    <label for="apt-first-name" class="block text-xs font-bold uppercase tracking-wider mb-1.5" style="color: var(--space-cadet);">First Name *</label>
                                    <input type="text" id="apt-first-name" required placeholder="e.g. Ibrahim" class="hp-input">
                                </div>
                                <div>
                                    <label for="apt-last-name" class="block text-xs font-bold uppercase tracking-wider mb-1.5" style="color: var(--space-cadet);">Last Name *</label>
                                    <input type="text" id="apt-last-name" required placeholder="e.g. Musa" class="hp-input">
                                </div>
                                <div>
                                    <label for="apt-email" class="block text-xs font-bold uppercase tracking-wider mb-1.5" style="color: var(--space-cadet);">Email Address *</label>
                                    <input type="email" id="apt-email" required placeholder="patient@example.com" class="hp-input">
                                </div>
                                <div>
                                    <label for="apt-phone" class="block text-xs font-bold uppercase tracking-wider mb-1.5" style="color: var(--space-cadet);">Phone Number *</label>
                                    <input type="tel" id="apt-phone" required placeholder="080XXXXXXXX" class="hp-input">
                                </div>
                                <div>
                                    <label for="apt-date" class="block text-xs font-bold uppercase tracking-wider mb-1.5" style="color: var(--space-cadet);">Preferred Date *</label>
                                    <input type="date" id="apt-date" required class="hp-input">
                                </div>
                                <div>
                                    <label for="apt-time" class="block text-xs font-bold uppercase tracking-wider mb-1.5" style="color: var(--space-cadet);">Preferred Time *</label>
                                    <input type="time" id="apt-time" required class="hp-input">
                                </div>
                                <div class="hp-col-2">
                                    <label for="apt-service-number" class="block text-xs font-bold uppercase tracking-wider mb-1.5" style="color: var(--space-cadet);">Hospital Code / Service Number (Optional)</label>
                                    <input type="text" id="apt-service-number" placeholder="NIS/PAT/XXXXXX" class="hp-input">
                                </div>
                                <div class="hp-col-2">
                                    <label for="apt-notes" class="block text-xs font-bold uppercase tracking-wider mb-1.5" style="color: var(--space-cadet);">Clinic / Chief Complaint / Notes</label>
                                    <textarea id="apt-notes" rows="2" placeholder="Briefly describe your symptoms or preferred specialty clinic..." class="hp-input"></textarea>
                                </div>
                                <div class="hp-col-2 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 pt-2">
                                    <p class="text-xs m-0" style="color: var(--independece);">
                                        By booking, you agree to our
                                        <a href="/privacy-policy" target="_blank" class="font-bold underline" style="color: var(--midnight-green);">Privacy Policy</a> &amp;
                                        <a href="/cookie-policy" target="_blank" class="font-bold underline" style="color: var(--midnight-green);">Cookie Policy</a>.
                                    </p>
                                    <button type="submit" class="hp-btn">
                                        <i data-lucide="calendar-check" class="w-4 h-4"></i>
                                        <span>Submit Request</span>
                                    </button>
                                </div>
                            </form>

                            <div id="booking-alert" class="hidden mt-5 p-4 rounded-xl text-xs font-bold"></div>
                        </div>
                    </div>
                </div>
            </section>

        </article>
    </main>

    <!-- 9. HEALPOINT SIGNATURE FOOTER -->
    <footer class="hp-footer" id="contact">
        <div class="hp-container">
            <!-- Top Contact Banner (.footer-brand) -->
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

            <!-- 4-Column Footer Grid -->
            <div class="hp-footer-grid text-sm">
                <div class="space-y-3">
                    <h4 class="hp-headline-sm" style="color: var(--white); font-size: 20px;">About NIS Hospital</h4>
                    <p class="text-xs text-white/75 leading-relaxed">
                        Federal medical complex coordinating primary, surgical, diagnostic, and inpatient care for Nigeria Immigration Service officers, dependants, and civilian patients.
                    </p>
                    <address class="not-italic text-xs text-white/80 flex items-start gap-2 pt-1">
                        <i data-lucide="map-pin" class="w-4 h-4 shrink-0 mt-0.5" style="color: var(--btn-bg-color);"></i>
                        <span>NIS Headquarters, Sauka, Airport Road, Abuja, FCT, Nigeria.</span>
                    </address>
                </div>

                <div class="space-y-3">
                    <h4 class="hp-headline-sm" style="color: var(--white); font-size: 20px;">Services</h4>
                    <ul class="space-y-2.5 list-none p-0 m-0 text-xs">
                        <li><a href="#services">Emergency &amp; Trauma</a></li>
                        <li><a href="#services">Obstetrics &amp; Gynaecology</a></li>
                        <li><a href="#services">Pathology &amp; Radiology</a></li>
                        <li><a href="#doctors">Pediatrics &amp; Family Medicine</a></li>
                        <li><a href="/services">All Clinical Services</a></li>
                    </ul>
                </div>

                <div class="space-y-3">
                    <h4 class="hp-headline-sm" style="color: var(--white); font-size: 20px;">Legal &amp; Portal</h4>
                    <ul class="space-y-2.5 list-none p-0 m-0 text-xs">
                        <li><a href="/privacy-policy" class="font-bold">Privacy Policy</a></li>
                        <li><a href="/cookie-policy" class="font-bold">Cookie Policy</a></li>
                        <li>
                            <button type="button" onclick="openConsentModal()" class="text-white/80 hover:text-emerald-300 bg-transparent border-0 p-0 cursor-pointer text-xs text-left">
                                Patient Data Consent Policy
                            </button>
                        </li>
                        <li><a href="/about">Command Profile</a></li>
                        <li><a href="/login">Staff Portal Login</a></li>
                    </ul>
                </div>

                <div class="space-y-3">
                    <h4 class="hp-headline-sm" style="color: var(--white); font-size: 20px;">Find Us in Abuja</h4>
                    <div class="rounded-xl overflow-hidden border border-white/20" style="height: 155px;">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3941.0562629165913!2d7.420803514785465!3d9.01284569353086!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x104e76a666e858db%3A0xe54d241ebad5ba7f!2sNigeria%20Immigration%20Service%2520Headquarters!5e0!3m2!1sen!2sng!4v1657492934241!5m2!1sen!2sng"
                                width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                    </div>
                </div>
            </div>

            <!-- Footer Bottom -->
            <div class="pt-7 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-white/75">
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

    <!-- Back to Top Button (Positioned cleanly left of Support Chat) -->
    <a href="#top" class="hp-back-top" id="hp-back-top" aria-label="Back to top">
        <i data-lucide="chevron-up" class="w-5 h-5"></i>
    </a>

    <!-- Full Clinical Advisory / Post Reader Modal -->
    <div id="advisory-modal" style="z-index: 10050; position: fixed; inset: 0; padding: 16px; background: rgba(2, 6, 23, 0.78); backdrop-filter: blur(6px); align-items: center; justify-content: center;" class="hidden flex" onclick="if(event.target === this) closeAdvisoryPost()">
        <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 18px; width: 100%; max-width: 680px; max-height: 86vh; display: flex; flex-direction: column; overflow: hidden; box-shadow: 0 28px 60px rgba(0, 0, 0, 0.45); position: relative;">
            <!-- Hero Image Banner -->
            <div style="position: relative; height: 210px; flex-shrink: 0; background: var(--midnight-green); overflow: hidden;">
                <img id="advisory-img" src="" alt="Advisory Cover" style="width: 100%; height: 100%; object-fit: cover; object-position: center top; display: block;">
                <div style="position: absolute; inset: 0; background: linear-gradient(180deg, rgba(8,82,45,0.22) 0%, rgba(5,56,30,0.92) 100%);"></div>
                <button type="button" onclick="closeAdvisoryPost()" style="position: absolute; top: 14px; right: 14px; width: 36px; height: 36px; border-radius: 9999px; background: rgba(0,0,0,0.55); color: #ffffff; display: flex; align-items: center; justify-content: center; border: 1px solid rgba(255,255,255,0.25); cursor: pointer;" aria-label="Close post">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
                <div style="position: absolute; bottom: 16px; left: 24px; right: 24px; color: #ffffff;">
                    <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 8px; font-size: 11px; font-weight: 700; margin-bottom: 6px; color: var(--btn-bg-color);">
                        <span id="advisory-category" style="text-transform: uppercase; letter-spacing: 0.08em;"></span>
                        <span>&bull;</span>
                        <span id="advisory-author" style="color: rgba(255,255,255,0.92);"></span>
                        <span>&bull;</span>
                        <span id="advisory-date" style="color: rgba(255,255,255,0.85);"></span>
                    </div>
                    <h3 id="advisory-title" class="hp-headline-sm" style="margin: 0; color: #ffffff; font-size: 24px; line-height: 1.2;"></h3>
                </div>
            </div>

            <!-- Scrollable Full Post Body -->
            <div id="advisory-body" style="overflow-y: auto; padding: 24px 28px; font-size: 14px; color: #334155; line-height: 1.75; flex: 1 1 auto;" class="space-y-4"></div>

            <!-- Modal Footer -->
            <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; padding: 14px 24px; background: #f8fafc; border-top: 1px solid #e2e8f0; flex-shrink: 0;">
                <div id="advisory-extra-link"></div>
                <div style="display: flex; align-items: center; gap: 10px; margin-left: auto;">
                    <button type="button" onclick="closeAdvisoryPost()" style="padding: 9px 18px; border-radius: 8px; font-size: 13px; font-weight: 700; color: #334155; background: #ffffff; border: 1px solid #cbd5e1; cursor: pointer;">
                        Close
                    </button>
                    <button type="button" onclick="closeAdvisoryPost(); document.getElementById('appointment-section')?.scrollIntoView({behavior:'smooth'});" class="hp-btn" style="padding: 9px 18px; font-size: 13px;">
                        <i data-lucide="calendar-check" class="w-4 h-4"></i>
                        <span>Book Appointment</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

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

    <!-- Floating Cookie Consent Banner (Bottom-Left) -->
    <div id="cookie-banner" class="hidden hp-cookie-banner">
        <div class="flex items-start gap-3">
            <div class="p-2 rounded-xl shrink-0" style="background: rgba(103, 243, 103, 0.16); color: var(--btn-bg-color);">
                <i data-lucide="cookie" class="w-5 h-5"></i>
            </div>
            <div>
                <p class="text-xs font-bold text-white m-0 mb-1">Cookie &amp; Privacy Notice</p>
                <p class="text-[11px] text-white/80 leading-relaxed m-0">
                    We use essential cookies and encrypted tokens to secure portal sessions and save your preferences under NDPA rules.
                </p>
            </div>
        </div>
        <div class="flex items-center justify-end gap-3 pt-3 mt-3 border-t border-white/15">
            <a href="/cookie-policy" class="text-[11px] text-white/80 hover:text-white underline font-semibold">Cookie Policy</a>
            <button type="button" onclick="acceptCookies()" class="hp-btn" style="padding: 7px 16px; font-size: 12px;">Accept</button>
        </div>
    </div>

    <!-- HEALPOINT INTERACTIVE JS + NIS HOSPITAL APPOINTMENT API -->
    <script>
        let pendingSubmit = false;

        // 1. Dismiss Preloader
        window.addEventListener('load', () => {
            document.getElementById('hp-preloader')?.classList.add('loaded');
        });
        setTimeout(() => {
            document.getElementById('hp-preloader')?.classList.add('loaded');
        }, 1200);

        // 2. Sticky Header & Back-to-Top on Scroll
        const hpHeader = document.getElementById('hp-header');
        const hpBackTop = document.getElementById('hp-back-top');
        window.addEventListener('scroll', () => {
            const scrolled = window.scrollY > 100;
            hpHeader?.classList.toggle('active', scrolled);
            hpBackTop?.classList.toggle('active', scrolled);
        }, { passive: true });

        // 3. Mobile Drawer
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
        hpDrawer?.querySelectorAll('a').forEach(a => a.addEventListener('click', () => toggleDrawer(false)));

        // 4. About Us Vision / Mission / Strategy Tab Switcher
        const tabCopy = {
            vision: "To stand as Nigeria's benchmark federal medical facility — delivering world-class clinical outcomes, zero-delay emergency care, and seamlessly connected electronic health records across all formations.",
            mission: "To promote, preserve, and restore the health of Nigeria Immigration Service personnel, their dependants, and civilian patients through compassionate, evidence-based medical and surgical practice.",
            strategy: "Combining certified Nigerian medical specialists, automated pathology & digital radiology, NAFDAC-verified pharmacy supply chains, and an NDPA-compliant digital hospital management platform."
        };
        document.querySelectorAll('.hp-tab-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('.hp-tab-btn').forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                const contentEl = document.getElementById('hp-tab-content');
                if (contentEl) {
                    contentEl.style.animation = 'none';
                    void contentEl.offsetWidth;
                    contentEl.textContent = tabCopy[btn.dataset.tab] || '';
                    contentEl.style.animation = 'hp-tabSlide 0.45s cubic-bezier(0.05, 0.83, 0.52, 0.97)';
                }
            });
        });

        // 5. Healpoint Scroll Reveal ([data-reveal])
        const revealElements = document.querySelectorAll('[data-reveal]');
        function revealOnScroll() {
            const triggerPoint = window.innerHeight / 1.12;
            revealElements.forEach(el => {
                if (el.getBoundingClientRect().top < triggerPoint) {
                    el.classList.add('revealed');
                }
            });
        }
        window.addEventListener('scroll', revealOnScroll, { passive: true });
        window.addEventListener('load', revealOnScroll);

        // 6. Hero Quick-Search & Clinic Pre-Fill Helpers
        function selectClinicForBooking(clinicName) {
            const notes = document.getElementById('apt-notes');
            if (notes) {
                notes.value = `Preferred Clinic: ${clinicName} — `;
                notes.focus();
            }
            document.getElementById('appointment-section')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
        function heroQuickBook() {
            const query = document.getElementById('hero-clinic-search')?.value?.trim();
            if (query) {
                selectClinicForBooking(query);
            } else {
                document.getElementById('appointment-section')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        }

        // 7. Full Clinical Advisory Post Reader Modal
        const advisoryPosts = {
            emergency: {
                title: '24/7 Surgical & Emergency Triage Upgrades',
                category: 'Emergency & Trauma',
                author: 'Medical Admin',
                date: 'October 2026',
                image: 'https://images.unsplash.com/photo-1769072610024-5b8a50f05c73?auto=format&fit=crop&w=1000&q=80',
                extraLink: '<a href="/services" class="text-xs font-bold underline" style="color: var(--midnight-green);">Explore All Clinical Services &rarr;</a>',
                body: `
                    <p>The Nigeria Immigration Service Hospital at Sauka Headquarters has completed a major modernization of its Accident &amp; Emergency (A&amp;E) and Surgical Triage wing to deliver faster stabilization for critical patients.</p>
                    <p><strong>Key Enhancements Now Live:</strong></p>
                    <ul class="list-disc pl-5 space-y-2">
                        <li><strong>Dedicated Resuscitation &amp; Acute Triage Bays:</strong> Immediate vital-sign monitoring, oxygen delivery, and trauma stabilization upon arrival without administrative bottlenecks.</li>
                        <li><strong>Direct Digital Ward Admissions:</strong> Emergency physicians and ward managers can now admit stabilized patients directly into available Inpatient Department (IPD) beds with real-time bed occupancy tracking.</li>
                        <li><strong>24/7 On-Call Surgical &amp; Specialist Coverage:</strong> Board-certified Nigerian surgeons, medical officers, and trauma nurses remain on active duty round the clock, including weekends and public holidays.</li>
                        <li><strong>Coordinated Tertiary Referrals:</strong> Seamless electronic referrals to major Federal Medical Centres and University Teaching Hospitals across Nigeria when specialized tertiary escalation is required.</li>
                    </ul>
                    <p>For urgent medical emergencies, proceed directly to the Sauka HQ Emergency Entrance or call our 24/7 Emergency Hotline on <strong>+234 (0) 9-234-5678</strong>.</p>
                `
            },
            dependants: {
                title: 'Streamlined Officer & Dependant Registration',
                category: 'Family Care & Records',
                author: 'Medical Records Unit',
                date: 'October 2026',
                image: 'https://images.unsplash.com/photo-1536064479547-7ee40b74b807?auto=format&fit=crop&w=1000&q=80',
                extraLink: '<a href="/about" class="text-xs font-bold underline" style="color: var(--midnight-green);">Read About NIS Medical Services &rarr;</a>',
                body: `
                    <p>To make healthcare enrollment faster and more convenient for Nigeria Immigration Service families, the Medical Records Unit has launched an upgraded multi-dependant registration workflow under our NHIS-approved platform.</p>
                    <p><strong>How Officer &amp; Dependant Registration Works:</strong></p>
                    <ul class="list-disc pl-5 space-y-2">
                        <li><strong>Single Sponsor Lookup:</strong> Front Desk officers verify the serving NIS officer using their Immigration Service Number, automatically linking contact and sponsor records.</li>
                        <li><strong>Up to 4 Accredited Dependants:</strong> Each sponsor officer is eligible to register <strong>one spouse (Wife)</strong> and up to <strong>three children</strong> under their NHIS-powered family medical coverage.</li>
                        <li><strong>Instant Unique Hospital Codes:</strong> Every registered dependant is immediately issued a unique <code>NIS/DEP/XXXXX</code> hospital file number for rapid check-in at outpatient clinics, pathology labs, and pharmacy dispensaries.</li>
                        <li><strong>Zero Repeat Paperwork:</strong> Once enrolled, family members can book outpatient consultations online or walk in directly for triage using their hospital code.</li>
                    </ul>
                    <p>Visit the Front Desk Medical Records Office at NIS Headquarters, Sauka, Abuja with your Service Number to complete or update your family registration.</p>
                `
            },
            ndpa: {
                title: 'NDPA Privacy & Patient Record Protection',
                category: 'Data Compliance & Security',
                author: 'Data Protection Office',
                date: 'October 2026',
                image: 'https://images.unsplash.com/photo-1691139601099-932c01ec198b?auto=format&fit=crop&w=1000&q=80',
                extraLink: '<a href="/privacy-policy" class="text-xs font-bold underline" style="color: var(--midnight-green);">Read Complete Privacy Policy &rarr;</a>',
                body: `
                    <p>Patient confidentiality is a foundational pillar of NIS Medical Services. Our Electronic Medical Record (EMR) system is engineered from the ground up to comply with the <strong>Nigeria Data Protection Act (NDPA)</strong> and federal healthcare privacy regulations.</p>
                    <p><strong>How Your Health Information Is Safeguarded:</strong></p>
                    <ul class="list-disc pl-5 space-y-2">
                        <li><strong>Strict Role-Based Access Control (RBAC):</strong> Only authorized clinical personnel directly involved in your care (your assigned physician, nursing triage team, laboratory scientist, or dispensing pharmacist) can access relevant medical records. Non-clinical departments are strictly blocked from viewing patient health data.</li>
                        <li><strong>Immutable Clinical Audit Trail:</strong> Every record lookup, diagnostic upload, prescription, and billing transaction is permanently logged with timestamp and user accountability.</li>
                        <li><strong>Encrypted Sessions &amp; Token Expiration:</strong> All staff sessions use secure bearer tokens with automatic expiry and optional Multi-Factor Authentication (MFA).</li>
                        <li><strong>Informed Patient Consent:</strong> Patients review and accept our Data Consent &amp; Processing Policy before booking outpatient appointments or authorizing inter-facility referrals.</li>
                    </ul>
                    <p>For privacy inquiries or records requests, contact our Data Compliance Unit at <strong>medical@immigration.gov.ng</strong>.</p>
                `
            }
        };

        function openAdvisoryPost(key) {
            const post = advisoryPosts[key];
            if (!post) return;
            document.getElementById('advisory-img').src = post.image;
            document.getElementById('advisory-category').textContent = post.category;
            document.getElementById('advisory-author').textContent = post.author;
            document.getElementById('advisory-date').textContent = post.date;
            document.getElementById('advisory-title').textContent = post.title;
            document.getElementById('advisory-body').innerHTML = post.body;
            document.getElementById('advisory-extra-link').innerHTML = post.extraLink || '';
            document.getElementById('advisory-modal').classList.remove('hidden');
            document.body.classList.add('nav-active');
            if (window.lucide) lucide.createIcons();
        }

        function closeAdvisoryPost() {
            document.getElementById('advisory-modal')?.classList.add('hidden');
            document.body.classList.remove('nav-active');
        }

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closeAdvisoryPost();
                closeConsentModal();
            }
        });

        // 8. Consent Modal, Cookie Banner & Auth Session
        function openConsentModal() { document.getElementById('consent-modal')?.classList.remove('hidden'); }
        function closeConsentModal() { document.getElementById('consent-modal')?.classList.add('hidden'); }
        function acceptConsentPolicy() {
            localStorage.setItem('nis_data_consent_agreed', 'true');
            closeConsentModal();
            if (pendingSubmit) {
                pendingSubmit = false;
                submitAppointmentRequest();
            }
        }
        function acceptCookies() {
            localStorage.setItem('nis_cookie_consent_choice', 'accepted');
            document.getElementById('cookie-banner')?.classList.add('hidden');
        }
        function checkCookieBanner() {
            if (!localStorage.getItem('nis_cookie_consent_choice')) {
                document.getElementById('cookie-banner')?.classList.remove('hidden');
            }
        }
        function checkAuthSession() {
            const token = localStorage.getItem('nis_hms_token');
            const btn = document.getElementById('portal-btn');
            if (token && btn) {
                btn.textContent = 'Dashboard';
                btn.href = '/dashboard';
            }
        }

        // 8. Outpatient Appointment Booking API
        document.getElementById('appointment-booking-form')?.addEventListener('submit', async (e) => {
            e.preventDefault();
            if (localStorage.getItem('nis_data_consent_agreed') !== 'true') {
                pendingSubmit = true;
                openConsentModal();
                const alertEl = document.getElementById('booking-alert');
                alertEl.className = 'mt-5 p-4 rounded-xl text-xs font-bold bg-amber-50 text-amber-800 border border-amber-200';
                alertEl.innerText = 'Please read and agree to our Data Consent Policy to complete your appointment request.';
                alertEl.classList.remove('hidden');
                return;
            }
            submitAppointmentRequest();
        });

        async function submitAppointmentRequest() {
            const alertEl = document.getElementById('booking-alert');
            alertEl.className = 'mt-5 p-4 rounded-xl text-xs font-bold bg-emerald-50 text-emerald-800 border border-emerald-200';
            alertEl.innerText = 'Submitting appointment request...';
            alertEl.classList.remove('hidden');

            const payload = {
                first_name: document.getElementById('apt-first-name').value,
                last_name: document.getElementById('apt-last-name').value,
                email: document.getElementById('apt-email').value,
                phone: document.getElementById('apt-phone').value,
                appointment_date: document.getElementById('apt-date').value,
                appointment_time: document.getElementById('apt-time').value,
                immigration_service_number: document.getElementById('apt-service-number').value || null,
                notes: document.getElementById('apt-notes').value || null
            };

            try {
                const res = await fetch('/api/appointments/request', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify(payload)
                });
                const data = await res.json();
                if (res.ok) {
                    alertEl.className = 'mt-5 p-4 rounded-xl text-xs font-bold bg-emerald-100 text-emerald-900 border border-emerald-300';
                    alertEl.innerText = data.message || 'Appointment request submitted successfully!';
                    document.getElementById('appointment-booking-form').reset();
                } else {
                    alertEl.className = 'mt-5 p-4 rounded-xl text-xs font-bold bg-red-50 text-red-800 border border-red-200';
                    alertEl.innerText = data.message || 'Verification failed. Please check your inputs.';
                }
            } catch (error) {
                alertEl.className = 'mt-5 p-4 rounded-xl text-xs font-bold bg-red-50 text-red-800 border border-red-200';
                alertEl.innerText = 'Error connecting to servers. Please try again.';
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            checkAuthSession();
            checkCookieBanner();
            revealOnScroll();
            if (window.lucide) {
                lucide.createIcons();
            }
        });
    </script>
    <script src="/assets/support-chat.js"></script>
@endif
</body>
</html>
