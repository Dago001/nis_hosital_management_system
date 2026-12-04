<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nigeria Immigration Service Hospital — Center of Medical Excellence</title>
    <link rel="icon" type="image/jpeg" href="/images/nis_logo.jpg">
    <link rel="apple-touch-icon" href="/images/nis_logo.jpg">
    <!-- Typography: Outfit + Plus Jakarta Sans + Playfair Display for editorial medical authority -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Locally bundled Tailwind CSS + Lucide icons (works offline & keeps support-chat.js styled) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* =====================================================================
           NIS HOSPITAL — BESPOKE LANDING PAGE DESIGN SYSTEM & ANIMATIONS
           Scoped cleanly to welcome.blade.php; all other pages remain untouched
           ===================================================================== */
        :root {
            --nis-forest: #043927;
            --nis-deep: #022419;
            --nis-green: #006633;
            --nis-emerald: #008751;
            --nis-mint: #10b981;
            --nis-mint-soft: #ecfdf5;
            --nis-gold: #c89d42;
            --nis-ink: #0f172a;
            --nis-muted: #475569;
            --nis-surface: #ffffff;
            --nis-canvas: #f6f9f7;
            --nis-border: rgba(15, 23, 42, 0.08);
            --ease-out-expo: cubic-bezier(0.16, 1, 0.3, 1);
            --ease-smooth: cubic-bezier(0.4, 0, 0.2, 1);
        }

        body.nis-landing {
            font-family: 'Plus Jakarta Sans', 'Outfit', system-ui, -apple-system, sans-serif;
            background-color: var(--nis-canvas);
            color: var(--nis-ink);
            overflow-x: hidden;
            margin: 0;
        }

        h1, h2, h3, h4, .font-display {
            font-family: 'Outfit', system-ui, sans-serif;
        }

        /* ── Guaranteed Container, Grids & Responsive Helpers ──────────────── */
        .nis-container {
            width: 100%;
            max-width: 1280px;
            margin-left: auto;
            margin-right: auto;
            padding-left: 20px;
            padding-right: 20px;
        }
        @media (min-width: 640px) {
            .nis-container { padding-left: 28px; padding-right: 28px; }
        }
        @media (min-width: 1024px) {
            .nis-container { padding-left: 32px; padding-right: 32px; }
        }

        .nis-logo-img {
            width: 48px;
            height: 48px;
            object-fit: contain;
            border-radius: 12px;
            background: #ffffff;
            padding: 3px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.06);
            flex-shrink: 0;
        }
        .nis-footer-logo {
            width: 42px;
            height: 42px;
            object-fit: contain;
            border-radius: 10px;
            background: #ffffff;
            padding: 3px;
            flex-shrink: 0;
        }

        .nis-desktop-nav {
            display: none;
        }
        .nis-desktop-only {
            display: none;
        }
        .nis-desktop-inline {
            display: none;
        }
        .nis-sm-only {
            display: none;
        }
        @media (min-width: 640px) {
            .nis-sm-only { display: inline-flex; }
        }
        @media (min-width: 1024px) {
            .nis-desktop-nav {
                display: flex;
                align-items: center;
                gap: 22px;
            }
            .nis-desktop-only {
                display: block;
            }
            .nis-desktop-inline {
                display: inline-flex;
            }
            .nis-mobile-only {
                display: none !important;
            }
        }

        .nis-hero-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 40px;
            align-items: center;
        }
        @media (min-width: 1024px) {
            .nis-hero-grid {
                grid-template-columns: minmax(0, 1.35fr) minmax(0, 0.95fr);
                gap: 48px;
            }
        }

        .nis-hero-title {
            font-family: 'Outfit', sans-serif;
            font-size: 36px;
            font-weight: 900;
            line-height: 1.08;
            letter-spacing: -0.025em;
            color: #ffffff;
            margin: 0;
        }
        @media (min-width: 640px) { .nis-hero-title { font-size: 48px; } }
        @media (min-width: 1024px) { .nis-hero-title { font-size: 56px; } }

        .nis-grid-3 {
            display: grid;
            grid-template-columns: 1fr;
            gap: 24px;
        }
        @media (min-width: 1024px) {
            .nis-grid-3 { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        }

        .nis-grid-4 {
            display: grid;
            grid-template-columns: 1fr;
            gap: 20px;
        }
        @media (min-width: 640px) {
            .nis-grid-4 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (min-width: 1024px) {
            .nis-grid-4 { grid-template-columns: repeat(4, minmax(0, 1fr)); }
        }

        .nis-grid-metrics {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }
        @media (min-width: 1024px) {
            .nis-grid-metrics { grid-template-columns: repeat(4, minmax(0, 1fr)); }
        }

        .nis-mandate-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 48px;
            align-items: center;
        }
        @media (min-width: 1024px) {
            .nis-mandate-grid { grid-template-columns: minmax(0, 5fr) minmax(0, 7fr); }
        }

        .nis-booking-grid {
            display: grid;
            grid-template-columns: 1fr;
        }
        @media (min-width: 1024px) {
            .nis-booking-grid { grid-template-columns: minmax(0, 4fr) minmax(0, 8fr); }
        }

        .nis-form-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 20px;
        }
        @media (min-width: 768px) {
            .nis-form-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .nis-col-span-2 { grid-column: span 2 / span 2; }
        }

        .nis-location-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 32px;
            align-items: stretch;
        }
        @media (min-width: 1024px) {
            .nis-location-grid { grid-template-columns: minmax(0, 5fr) minmax(0, 7fr); }
        }

        .nis-footer-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 36px;
        }
        @media (min-width: 768px) {
            .nis-footer-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (min-width: 1024px) {
            .nis-footer-grid { grid-template-columns: 1.3fr 0.9fr 1.1fr 1fr; }
        }

        .nis-facility-photo {
            width: 100%;
            height: 420px;
            object-fit: cover;
            display: block;
        }

        /* ── Top Utility Strip ─────────────────────────────────────────────── */
        .nis-topbar {
            background: var(--nis-deep);
            color: rgba(255, 255, 255, 0.85);
            font-size: 11.5px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }
        .nis-live-dot {
            width: 8px;
            height: 8px;
            border-radius: 9999px;
            background: #22c55e;
            box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.7);
            animation: nis-pulse-ring 2s infinite;
            display: inline-block;
            flex-shrink: 0;
        }
        @keyframes nis-pulse-ring {
            0% { box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.7); }
            70% { box-shadow: 0 0 0 8px rgba(34, 197, 94, 0); }
            100% { box-shadow: 0 0 0 0 rgba(34, 197, 94, 0); }
        }

        /* ── Sticky Glassmorphic Header ────────────────────────────────────── */
        .nis-header {
            position: sticky;
            top: 0;
            z-index: 60;
            background: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border-bottom: 1px solid rgba(15, 23, 42, 0.07);
            transition: box-shadow 0.35s var(--ease-smooth), background 0.35s var(--ease-smooth);
        }
        .nis-header.is-scrolled {
            background: rgba(255, 255, 255, 0.98);
            box-shadow: 0 12px 32px -12px rgba(2, 36, 25, 0.14);
        }
        .nis-nav-link {
            position: relative;
            font-size: 13px;
            font-weight: 600;
            color: #334155;
            padding: 6px 2px;
            white-space: nowrap;
            transition: color 0.25s ease;
        }
        .nis-nav-link::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 100%;
            height: 2px;
            background: var(--nis-emerald);
            transform: scaleX(0);
            transform-origin: right;
            transition: transform 0.32s var(--ease-out-expo);
            border-radius: 2px;
        }
        .nis-nav-link:hover,
        .nis-nav-link.active {
            color: var(--nis-green);
        }
        .nis-nav-link:hover::after,
        .nis-nav-link.active::after {
            transform: scaleX(1);
            transform-origin: left;
        }

        /* ── Buttons ───────────────────────────────────────────────────────── */
        .nis-btn-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            white-space: nowrap;
            background: linear-gradient(135deg, var(--nis-emerald) 0%, var(--nis-green) 100%);
            color: #ffffff;
            font-family: 'Outfit', sans-serif;
            font-weight: 700;
            font-size: 13px;
            padding: 11px 22px;
            border-radius: 9999px;
            box-shadow: 0 10px 24px -8px rgba(0, 102, 51, 0.55);
            transition: transform 0.28s var(--ease-out-expo), box-shadow 0.28s var(--ease-out-expo), filter 0.25s ease;
            cursor: pointer;
            border: none;
            text-decoration: none;
        }
        .nis-btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 16px 32px -8px rgba(0, 102, 51, 0.65);
            filter: brightness(1.06);
        }
        .nis-btn-primary:active {
            transform: translateY(0);
        }

        .nis-btn-glass {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            background: rgba(255, 255, 255, 0.12);
            color: #ffffff;
            font-family: 'Outfit', sans-serif;
            font-weight: 700;
            font-size: 13px;
            padding: 12px 24px;
            border-radius: 9999px;
            border: 1px solid rgba(255, 255, 255, 0.28);
            backdrop-filter: blur(8px);
            transition: background 0.25s ease, transform 0.28s var(--ease-out-expo), border-color 0.25s ease;
            text-decoration: none;
        }
        .nis-btn-glass:hover {
            background: rgba(255, 255, 255, 0.22);
            border-color: rgba(255, 255, 255, 0.55);
            transform: translateY(-2px);
        }

        .nis-btn-outline {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            white-space: nowrap;
            background: #ffffff;
            color: var(--nis-forest);
            font-family: 'Outfit', sans-serif;
            font-weight: 700;
            font-size: 13px;
            padding: 10px 18px;
            border-radius: 9999px;
            border: 1.5px solid rgba(4, 57, 39, 0.2);
            transition: all 0.25s var(--ease-smooth);
            text-decoration: none;
        }
        .nis-btn-outline:hover {
            border-color: var(--nis-emerald);
            background: var(--nis-mint-soft);
            color: var(--nis-green);
            transform: translateY(-1px);
        }

        /* ── Full-Bleed Animated Ken Burns Hero Slideshow ──────────────────── */
        .nis-hero {
            position: relative;
            min-height: 620px;
            display: flex;
            align-items: center;
            background: var(--nis-deep);
            overflow: hidden;
            padding: 76px 0 132px;
        }
        .nis-hero-slides {
            position: absolute;
            inset: 0;
            z-index: 0;
        }
        .nis-hero-slide {
            position: absolute;
            inset: 0;
            opacity: 0;
            transition: opacity 1.3s var(--ease-smooth);
            overflow: hidden;
        }
        .nis-hero-slide.is-active {
            opacity: 1;
        }
        .nis-hero-slide img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transform: scale(1);
            transition: transform 8s ease-out;
        }
        .nis-hero-slide.is-active img {
            transform: scale(1.09);
        }
        .nis-hero-overlay {
            position: absolute;
            inset: 0;
            z-index: 1;
            background:
                linear-gradient(102deg, rgba(2, 32, 20, 0.93) 0%, rgba(4, 57, 39, 0.78) 48%, rgba(2, 24, 16, 0.42) 100%),
                linear-gradient(180deg, rgba(2, 24, 16, 0.25) 0%, rgba(2, 24, 16, 0.65) 100%);
        }
        .nis-hero-content {
            position: relative;
            z-index: 2;
        }
        .nis-hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 7px 16px;
            border-radius: 9999px;
            background: rgba(16, 185, 129, 0.14);
            border: 1px solid rgba(52, 211, 153, 0.35);
            color: #a7f3d0;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            backdrop-filter: blur(8px);
        }
        .nis-flag-bar {
            display: inline-flex;
            width: 24px;
            height: 6px;
            border-radius: 3px;
            overflow: hidden;
        }
        .nis-flag-bar span:nth-child(1),
        .nis-flag-bar span:nth-child(3) {
            flex: 1;
            background: #00a859;
        }
        .nis-flag-bar span:nth-child(2) {
            flex: 1;
            background: #ffffff;
        }

        /* Hero Glass Status Panel */
        .nis-hero-panel {
            background: rgba(6, 40, 27, 0.68);
            border: 1px solid rgba(255, 255, 255, 0.16);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border-radius: 24px;
            padding: 26px;
            color: #ffffff;
            box-shadow: 0 28px 64px -16px rgba(0, 0, 0, 0.55);
            animation: nis-float-gentle 6s ease-in-out infinite;
        }
        @keyframes nis-float-gentle {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-7px); }
        }

        /* Slideshow Controls */
        .nis-slide-dot {
            width: 34px;
            height: 4px;
            border-radius: 4px;
            background: rgba(255, 255, 255, 0.28);
            overflow: hidden;
            cursor: pointer;
            border: none;
            padding: 0;
            position: relative;
            transition: background 0.3s ease;
        }
        .nis-slide-dot.is-active {
            background: rgba(255, 255, 255, 0.35);
        }
        .nis-slide-dot.is-active::after {
            content: '';
            position: absolute;
            inset: 0;
            background: #34d399;
            transform-origin: left;
            animation: nis-slide-progress 6.5s linear forwards;
        }
        @keyframes nis-slide-progress {
            from { transform: scaleX(0); }
            to { transform: scaleX(1); }
        }

        /* ── Kelina-Inspired Hover-Reveal Feature Cards ────────────────────── */
        .nis-overlap-section {
            position: relative;
            z-index: 10;
            margin-top: -78px;
        }
        .nis-reveal-card {
            position: relative;
            height: 360px;
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 20px 44px -16px rgba(2, 36, 25, 0.28);
            cursor: pointer;
            background: var(--nis-deep);
        }
        .nis-reveal-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.8s var(--ease-out-expo);
        }
        .nis-reveal-card:hover img {
            transform: scale(1.09);
        }
        .nis-reveal-card-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(2, 36, 25, 0.12) 0%, rgba(2, 36, 25, 0.65) 55%, rgba(2, 36, 25, 0.95) 100%);
            transition: background 0.45s ease;
        }
        .nis-reveal-card:hover .nis-reveal-card-overlay {
            background: linear-gradient(180deg, rgba(2, 36, 25, 0.35) 0%, rgba(4, 57, 39, 0.88) 50%, rgba(2, 24, 16, 0.97) 100%);
        }
        .nis-reveal-card-body {
            position: absolute;
            inset: 0;
            padding: 28px;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            color: #ffffff;
        }
        .nis-reveal-card-extra {
            max-height: 0;
            opacity: 0;
            overflow: hidden;
            transform: translateY(14px);
            transition: max-height 0.5s var(--ease-out-expo), opacity 0.4s ease, transform 0.5s var(--ease-out-expo);
        }
        .nis-reveal-card:hover .nis-reveal-card-extra,
        .nis-reveal-card:focus-within .nis-reveal-card-extra {
            max-height: 180px;
            opacity: 1;
            transform: translateY(0);
        }

        .nis-welcome-panel {
            background: #ffffff;
            border-radius: 22px;
            padding: 32px;
            height: 360px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            box-shadow: 0 20px 44px -16px rgba(2, 36, 25, 0.14);
            border: 1px solid rgba(4, 57, 39, 0.08);
            border-top: 4px solid var(--nis-emerald);
        }

        /* ── Metrics Band ──────────────────────────────────────────────────── */
        .nis-metrics-band {
            background: linear-gradient(135deg, var(--nis-deep) 0%, var(--nis-forest) 55%, #065f46 100%);
            position: relative;
            overflow: hidden;
        }
        .nis-metrics-band::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image: radial-gradient(rgba(255, 255, 255, 0.08) 1px, transparent 1px);
            background-size: 26px 26px;
            pointer-events: none;
        }
        .nis-metric-item {
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 20px;
            padding: 24px 20px;
            backdrop-filter: blur(8px);
            transition: transform 0.35s var(--ease-out-expo), background 0.3s ease;
        }
        .nis-metric-item:hover {
            transform: translateY(-4px);
            background: rgba(255, 255, 255, 0.11);
        }

        /* ── Interactive Specialty Tabs & Cards ────────────────────────────── */
        .nis-filter-tab {
            padding: 9px 20px;
            border-radius: 9999px;
            font-size: 12.5px;
            font-weight: 700;
            color: #475569;
            background: #ffffff;
            border: 1px solid rgba(15, 23, 42, 0.1);
            cursor: pointer;
            transition: all 0.28s var(--ease-smooth);
        }
        .nis-filter-tab:hover {
            border-color: var(--nis-emerald);
            color: var(--nis-green);
        }
        .nis-filter-tab.is-active {
            background: var(--nis-forest);
            color: #ffffff;
            border-color: var(--nis-forest);
            box-shadow: 0 8px 20px -6px rgba(4, 57, 39, 0.45);
        }

        .nis-specialty-card {
            background: #ffffff;
            border: 1px solid rgba(15, 23, 42, 0.08);
            border-radius: 20px;
            padding: 24px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: transform 0.35s var(--ease-out-expo), box-shadow 0.35s var(--ease-out-expo), border-color 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        .nis-specialty-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--nis-emerald), #34d399);
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.4s var(--ease-out-expo);
        }
        .nis-specialty-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 22px 44px -18px rgba(4, 57, 39, 0.18);
            border-color: rgba(0, 135, 81, 0.28);
        }
        .nis-specialty-card:hover::before {
            transform: scaleX(1);
        }
        .nis-specialty-card.is-hidden {
            display: none;
        }
        .nis-specialty-icon {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: transform 0.35s var(--ease-out-expo);
        }
        .nis-specialty-card:hover .nis-specialty-icon {
            transform: scale(1.08) rotate(-3deg);
        }

        /* ── Philosophy / Mission Accent Cards ─────────────────────────────── */
        .nis-pillar-row {
            padding: 20px 22px;
            border-radius: 18px;
            background: #ffffff;
            border: 1px solid rgba(15, 23, 42, 0.07);
            border-left: 4px solid #cbd5e1;
            transition: all 0.32s var(--ease-out-expo);
        }
        .nis-pillar-row:hover {
            border-left-color: var(--nis-emerald);
            box-shadow: 0 14px 30px -14px rgba(4, 57, 39, 0.16);
            transform: translateX(4px);
        }

        /* ── Patient Journey Steps ─────────────────────────────────────────── */
        .nis-step-card {
            position: relative;
            background: #ffffff;
            border: 1px solid rgba(15, 23, 42, 0.08);
            border-radius: 20px;
            padding: 26px 22px;
            transition: transform 0.35s var(--ease-out-expo), box-shadow 0.35s var(--ease-out-expo);
        }
        .nis-step-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 18px 36px -14px rgba(4, 57, 39, 0.15);
        }
        .nis-step-num {
            font-family: 'Outfit', sans-serif;
            font-size: 32px;
            font-weight: 900;
            line-height: 1;
            color: rgba(0, 135, 81, 0.18);
            transition: color 0.3s ease;
        }
        .nis-step-card:hover .nis-step-num {
            color: var(--nis-emerald);
        }

        /* ── Appointment Form Split Container ──────────────────────────────── */
        .nis-booking-shell {
            background: #ffffff;
            border-radius: 28px;
            overflow: hidden;
            box-shadow: 0 28px 64px -22px rgba(2, 36, 25, 0.18);
            border: 1px solid rgba(15, 23, 42, 0.08);
        }
        .nis-booking-aside {
            background: linear-gradient(155deg, var(--nis-deep) 0%, var(--nis-forest) 65%, #065f46 100%);
            color: #ffffff;
            position: relative;
            overflow: hidden;
        }
        .nis-booking-aside::after {
            content: '';
            position: absolute;
            width: 280px;
            height: 280px;
            border-radius: 9999px;
            background: radial-gradient(circle, rgba(52, 211, 153, 0.18) 0%, transparent 70%);
            bottom: -90px;
            right: -90px;
            pointer-events: none;
        }
        .nis-input {
            width: 100%;
            padding: 12px 15px;
            border-radius: 12px;
            border: 1.5px solid #e2e8f0;
            background: #f8fafc;
            font-size: 13px;
            color: #0f172a;
            outline: none;
            transition: border-color 0.25s ease, background 0.25s ease, box-shadow 0.25s ease;
        }
        .nis-input:focus {
            border-color: var(--nis-emerald);
            background: #ffffff;
            box-shadow: 0 0 0 4px rgba(0, 135, 81, 0.12);
        }

        /* ── Interactive FAQ Accordion ─────────────────────────────────────── */
        .nis-faq-item {
            background: #ffffff;
            border: 1px solid rgba(15, 23, 42, 0.08);
            border-radius: 16px;
            overflow: hidden;
            transition: border-color 0.25s ease, box-shadow 0.25s ease;
        }
        .nis-faq-item.is-open {
            border-color: rgba(0, 135, 81, 0.35);
            box-shadow: 0 12px 28px -14px rgba(4, 57, 39, 0.16);
        }
        .nis-faq-trigger {
            width: 100%;
            text-align: left;
            padding: 18px 22px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            background: transparent;
            border: none;
            cursor: pointer;
            font-family: 'Outfit', sans-serif;
            font-size: 14.5px;
            font-weight: 700;
            color: #0f172a;
        }
        .nis-faq-chevron {
            transition: transform 0.32s var(--ease-out-expo);
            color: var(--nis-emerald);
            flex-shrink: 0;
        }
        .nis-faq-item.is-open .nis-faq-chevron {
            transform: rotate(180deg);
        }
        .nis-faq-body {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.38s var(--ease-out-expo);
        }
        .nis-faq-item.is-open .nis-faq-body {
            max-height: 260px;
        }

        /* ── Scroll-Reveal Animation System ────────────────────────────────── */
        .reveal {
            opacity: 0;
            transform: translateY(28px);
            transition: opacity 0.75s var(--ease-out-expo), transform 0.75s var(--ease-out-expo);
            will-change: opacity, transform;
        }
        .reveal.is-visible {
            opacity: 1;
            transform: translateY(0);
        }
        .reveal-delay-1 { transition-delay: 0.08s; }
        .reveal-delay-2 { transition-delay: 0.16s; }
        .reveal-delay-3 { transition-delay: 0.24s; }
        .reveal-delay-4 { transition-delay: 0.32s; }

        /* ── Footer ────────────────────────────────────────────────────────── */
        .nis-footer {
            background: #071912;
            color: rgba(255, 255, 255, 0.72);
            border-top: 3px solid var(--nis-emerald);
        }
        .nis-footer a {
            transition: color 0.2s ease, transform 0.2s ease;
        }
        .nis-footer a:hover {
            color: #34d399;
        }

        /* ── Cookie Banner (Bottom-Left so it NEVER overlaps chat bubble) ──── */
        .nis-cookie-banner {
            position: fixed;
            bottom: 24px;
            left: 24px;
            max-width: 390px;
            width: calc(100vw - 96px);
            z-index: 95;
            background: rgba(7, 25, 18, 0.96);
            color: #ffffff;
            border: 1px solid rgba(52, 211, 153, 0.25);
            border-radius: 20px;
            padding: 18px 20px;
            box-shadow: 0 24px 48px -12px rgba(0, 0, 0, 0.45);
            backdrop-filter: blur(12px);
            animation: nis-slide-up-in 0.55s var(--ease-out-expo) both;
        }
        @keyframes nis-slide-up-in {
            from { opacity: 0; transform: translateY(24px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* ── Mobile Drawer ─────────────────────────────────────────────────── */
        .nis-mobile-drawer {
            display: none;
        }
        .nis-mobile-drawer.is-open {
            display: block;
        }

        /* ── Accessibility: Respect Reduced Motion ─────────────────────────── */
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
                scroll-behavior: auto !important;
            }
            .reveal {
                opacity: 1 !important;
                transform: none !important;
            }
        }
    </style>
</head>
<body class="nis-landing min-h-screen flex flex-col justify-between">

@if(\App\Models\Setting::getVal('maintenance_mode', '0') === '1')
    <!-- Maintenance Mode Page -->
    <div class="min-h-screen flex flex-col justify-between bg-cover bg-center relative w-full" style="background-image: url('/images/nis_building.jpg');">
        <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm pointer-events-none"></div>
        <div class="h-1.5 w-full bg-gradient-to-r from-emerald-600 via-white to-emerald-600 relative z-10"></div>
        <div class="flex-grow flex items-center justify-center py-16 px-4 relative z-10">
            <div class="max-w-xl w-full text-center space-y-8 bg-white border border-slate-200/80 p-8 rounded-3xl shadow-2xl">
                <div class="flex flex-col items-center justify-center gap-3">
                    <img src="/images/nis_logo.jpg" alt="NIS Logo" onerror="this.src='/favicon.svg'" class="h-16 w-16 object-contain bg-white rounded-2xl p-1 border border-slate-200/80 shadow-md">
                </div>
                <div class="space-y-2">
                    <span class="text-[10px] font-black text-emerald-600 tracking-widest uppercase">Nigeria Immigration Service</span>
                    <h1 class="text-xl font-extrabold text-slate-900 tracking-tight">System Under Maintenance</h1>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        The NIS Medical Services Portal (NIS-MSP) is currently undergoing scheduled system optimization, database migrations, and security updates.
                    </p>
                </div>
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 text-left text-xs text-slate-700 space-y-3">
                    <div class="flex gap-2.5 items-start">
                        <i data-lucide="clock" class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5"></i>
                        <div>
                            <b class="text-slate-900 block mb-0.5">Estimated Downtime:</b>
                            <span class="text-slate-600">Usually resolved in less than 2 hours. We appreciate your patience.</span>
                        </div>
                    </div>
                    <div class="flex gap-2.5 items-start border-t border-slate-200/60 pt-2.5">
                        <i data-lucide="activity" class="w-4 h-4 text-amber-600 shrink-0 mt-0.5"></i>
                        <div>
                            <b class="text-slate-900 block mb-0.5">Emergency Operations:</b>
                            <span class="text-slate-600">Hospital walk-in emergency units and triage teams are fully active. Please consult the physical facility reception desk directly.</span>
                        </div>
                    </div>
                </div>
                <div class="pt-2">
                    <a href="/login" class="nis-btn-primary">
                        <i data-lucide="lock" class="w-4 h-4"></i> Access Staff Portal
                    </a>
                </div>
            </div>
        </div>
        <footer class="py-6 border-t border-white/10 text-center text-[11px] text-slate-300 relative z-10">
            &copy; 2026 Nigeria Immigration Service Medical Unit. All rights reserved.
        </footer>
    </div>
@else

    <!-- 1. TOP UTILITY BAR -->
    <div class="nis-topbar">
        <div class="nis-container py-2.5 flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-5">
                <span class="inline-flex items-center gap-2 font-semibold text-emerald-300">
                    <span class="nis-live-dot"></span>
                    24/7 Emergency &amp; Trauma Active
                </span>
                <span class="nis-desktop-inline items-center gap-1.5 text-slate-300">
                    <i data-lucide="map-pin" class="w-3.5 h-3.5 text-emerald-400"></i>
                    NIS Headquarters Complex, Sauka, Airport Road, Abuja
                </span>
            </div>
            <div class="flex items-center gap-4">
                <a href="tel:+23492345678" class="inline-flex items-center gap-1.5 text-slate-200 hover:text-emerald-300 transition font-semibold">
                    <i data-lucide="phone-call" class="w-3.5 h-3.5 text-emerald-400"></i>
                    +234 (0) 9-234-5678
                </a>
                <span class="text-white/20 nis-sm-only">|</span>
                <a href="mailto:medical@immigration.gov.ng" class="nis-sm-only items-center gap-1.5 text-slate-300 hover:text-emerald-300 transition">
                    <i data-lucide="mail" class="w-3.5 h-3.5 text-emerald-400"></i>
                    medical@immigration.gov.ng
                </a>
            </div>
        </div>
    </div>

    <!-- 2. STICKY GLASSMORPHIC NAVIGATION HEADER -->
    <header id="nis-main-header" class="nis-header">
        <div class="nis-container h-20 flex items-center justify-between gap-4">
            <!-- Brand Crest -->
            <a href="/" class="flex items-center gap-3.5 shrink-0" style="text-decoration:none;">
                <img src="/images/nis_logo.jpg" alt="Nigeria Immigration Service Crest" onerror="this.src='/favicon.svg'" class="nis-logo-img">
                <div>
                    <span class="font-display text-sm sm:text-base font-extrabold tracking-tight uppercase block leading-none" style="color: var(--nis-forest);">
                        NIS Hospital
                    </span>
                    <span class="text-[10px] font-bold uppercase tracking-widest text-slate-500 block mt-1">
                        Nigeria Immigration Service Medical Directorate
                    </span>
                </div>
            </a>

            <!-- Desktop Navigation -->
            <nav class="nis-desktop-nav" aria-label="Primary Navigation">
                <a href="/" class="nis-nav-link active">Home</a>
                <a href="/about" class="nis-nav-link">About Us</a>
                <a href="#specialties-section" class="nis-nav-link">Specialties</a>
                <a href="/services" class="nis-nav-link">Clinical Services</a>
                <a href="#appointment-section" class="nis-nav-link">Appointments</a>
                <a href="#location-section" class="nis-nav-link">Contact</a>
            </nav>

            <!-- Action Buttons -->
            <div class="flex items-center gap-2.5">
                <a href="#appointment-section" class="nis-btn-outline nis-sm-only">
                    <i data-lucide="calendar-plus" class="w-4 h-4"></i>
                    Book Visit
                </a>
                <a href="/login" id="portal-btn" class="nis-btn-primary">
                    <i data-lucide="lock" class="w-4 h-4"></i>
                    <span>Access Portal</span>
                </a>
                <!-- Mobile Menu Toggle -->
                <button type="button" id="mobile-menu-toggle" class="nis-mobile-only p-2.5 rounded-xl border border-slate-200 text-slate-700 hover:bg-slate-100 transition" aria-label="Toggle Menu">
                    <i data-lucide="menu" class="w-5 h-5"></i>
                </button>
            </div>
        </div>

        <!-- Mobile Drawer -->
        <div id="mobile-menu-drawer" class="nis-mobile-drawer nis-mobile-only bg-white border-t border-slate-200 px-6 py-4 space-y-3 shadow-lg">
            <a href="/" class="block py-2 text-sm font-bold text-emerald-700">Home</a>
            <a href="/about" class="block py-2 text-sm font-semibold text-slate-700">About Us</a>
            <a href="#specialties-section" class="block py-2 text-sm font-semibold text-slate-700">Specialties</a>
            <a href="/services" class="block py-2 text-sm font-semibold text-slate-700">Clinical Services</a>
            <a href="#appointment-section" class="block py-2 text-sm font-semibold text-slate-700">Book Appointment</a>
            <a href="#location-section" class="block py-2 text-sm font-semibold text-slate-700">Location &amp; Contact</a>
            <div class="pt-2 border-t border-slate-100 flex items-center gap-4 text-xs text-slate-500">
                <a href="/privacy-policy" class="underline">Privacy Policy</a>
                <a href="/cookie-policy" class="underline">Cookie Policy</a>
            </div>
        </div>
    </header>

    <main class="flex-grow">

        <!-- 3. FULL-BLEED ANIMATED KEN BURNS HERO SLIDESHOW -->
        <section class="nis-hero" aria-label="Hospital Showcase">
            <!-- Slideshow Background Images (Real NIS Facility Photos) -->
            <div class="nis-hero-slides" id="hero-slides">
                <div class="nis-hero-slide is-active" data-caption="NIS Headquarters Medical Complex — Abuja">
                    <img src="/images/nis_building.jpg" alt="NIS Hospital Exterior at Dusk">
                </div>
                <div class="nis-hero-slide" data-caption="Daytime Outpatient & Surgical Wing — Sauka">
                    <img src="/images/nis_building_day.jpg" alt="NIS Hospital Daytime Architecture">
                </div>
                <div class="nis-hero-slide" data-caption="Patient Reception & Digital Triage Lobby">
                    <img src="/images/nis_interior_lobby.jpg" alt="NIS Hospital Interior Reception Lobby">
                </div>
                <div class="nis-hero-slide" data-caption="Clinical Consultation & Diagnostic Concourse">
                    <img src="/images/nis_interior_hall.jpg" alt="NIS Hospital Clinical Hall">
                </div>
            </div>

            <div class="nis-hero-overlay"></div>

            <div class="nis-hero-content nis-container">
                <div class="nis-hero-grid">
                    <!-- Hero Editorial Copy -->
                    <div class="space-y-6 text-white">
                        <div class="nis-hero-badge">
                            <span class="nis-flag-bar"><span></span><span></span><span></span></span>
                            Federal Republic of Nigeria &bull; Medical Directorate
                        </div>

                        <h1 class="nis-hero-title">
                            Advancing Clinical Excellence &amp; Compassionate Care.
                        </h1>

                        <p class="text-sm sm:text-base text-slate-200 leading-relaxed max-w-2xl">
                            The Nigeria Immigration Service Hospital delivers comprehensive outpatient, surgical, diagnostic, and 24/7 emergency healthcare for NIS officers, accredited dependants, and civilian patients — powered by a unified Electronic Medical Record (EMR) system.
                        </p>

                        <div class="flex flex-wrap items-center gap-3.5 pt-2">
                            <a href="#appointment-section" class="nis-btn-primary" style="padding: 14px 28px; font-size: 13.5px;">
                                <i data-lucide="calendar-check" class="w-4 h-4"></i>
                                Request Appointment
                            </a>
                            <a href="/login" class="nis-btn-glass" style="padding: 14px 26px; font-size: 13.5px;">
                                <i data-lucide="shield-check" class="w-4 h-4 text-emerald-300"></i>
                                Staff Systems Portal
                            </a>
                        </div>

                        <!-- Slideshow Controls & Active Caption -->
                        <div class="pt-5 flex flex-wrap items-center gap-4">
                            <div class="flex items-center gap-2" id="hero-dots" role="tablist" aria-label="Hero Slides">
                                <button type="button" class="nis-slide-dot is-active" data-slide="0" aria-label="Slide 1"></button>
                                <button type="button" class="nis-slide-dot" data-slide="1" aria-label="Slide 2"></button>
                                <button type="button" class="nis-slide-dot" data-slide="2" aria-label="Slide 3"></button>
                                <button type="button" class="nis-slide-dot" data-slide="3" aria-label="Slide 4"></button>
                            </div>
                            <span id="hero-slide-caption" class="text-[11px] font-semibold tracking-wide text-emerald-200/90 uppercase">
                                NIS Headquarters Medical Complex — Abuja
                            </span>
                        </div>
                    </div>

                    <!-- Right Floating Live Hospital Status Panel -->
                    <div class="nis-desktop-only">
                        <div class="nis-hero-panel space-y-5">
                            <div class="flex items-center justify-between border-b border-white/15 pb-4">
                                <div>
                                    <span class="text-[10px] font-bold uppercase tracking-widest text-emerald-300 block">Live Facility Status</span>
                                    <h3 class="font-display text-lg font-extrabold text-white mt-0.5">NIS Medical Command</h3>
                                </div>
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-extrabold bg-emerald-500/20 text-emerald-200 border border-emerald-400/30">
                                    <span class="nis-live-dot"></span> OPERATIONAL
                                </span>
                            </div>

                            <div class="space-y-3.5 text-xs">
                                <div class="flex items-start gap-3 p-3 rounded-2xl bg-white/5 border border-white/10">
                                    <div class="p-2 rounded-xl bg-red-500/20 text-red-300 shrink-0">
                                        <i data-lucide="ambulance" class="w-4 h-4"></i>
                                    </div>
                                    <div>
                                        <p class="font-bold text-white">Accident &amp; Emergency Triage</p>
                                        <p class="text-[11px] text-slate-300 mt-0.5">Open 24 Hours Daily &bull; Direct Line: +234 (0) 9-234-5678</p>
                                    </div>
                                </div>

                                <div class="flex items-start gap-3 p-3 rounded-2xl bg-white/5 border border-white/10">
                                    <div class="p-2 rounded-xl bg-emerald-500/20 text-emerald-300 shrink-0">
                                        <i data-lucide="clock" class="w-4 h-4"></i>
                                    </div>
                                    <div>
                                        <p class="font-bold text-white">Outpatient Clinic Hours (OPD)</p>
                                        <p class="text-[11px] text-slate-300 mt-0.5">Mon – Fri: 08:00 AM – 05:00 PM &bull; Sat: 09:00 AM – 02:00 PM</p>
                                    </div>
                                </div>

                                <div class="flex items-start gap-3 p-3 rounded-2xl bg-white/5 border border-white/10">
                                    <div class="p-2 rounded-xl bg-sky-500/20 text-sky-300 shrink-0">
                                        <i data-lucide="activity" class="w-4 h-4"></i>
                                    </div>
                                    <div>
                                        <p class="font-bold text-white">Integrated Clinical Workflow</p>
                                        <p class="text-[11px] text-slate-300 mt-0.5">SOAP EMR, Pathology Lab, Digital Radiology &amp; Pharmacy</p>
                                    </div>
                                </div>
                            </div>

                            <div class="pt-1 flex items-center justify-between text-[11px] text-emerald-200/90">
                                <span>NDPA Compliant Health Records</span>
                                <a href="#appointment-section" class="font-bold text-white hover:text-emerald-300 inline-flex items-center gap-1">
                                    Book Now <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 4. KELINA-INSPIRED OVERLAPPING 3-COLUMN SHOWCASE (2 HOVER-REVEAL PHOTO CARDS + WELCOME PANEL) -->
        <section class="nis-overlap-section nis-container">
            <div class="nis-grid-3">
                <!-- Photo Hover-Reveal Card 1: Abuja HQ -->
                <article class="nis-reveal-card reveal" tabindex="0">
                    <img src="/images/nis_building_day.jpg" alt="Abuja HQ Medical Complex">
                    <div class="nis-reveal-card-overlay"></div>
                    <div class="nis-reveal-card-body">
                        <span class="text-[10px] font-extrabold uppercase tracking-widest text-emerald-300 mb-1.5">Flagship Formation</span>
                        <h3 class="font-display text-2xl font-extrabold text-white leading-tight">Abuja HQ Complex</h3>
                        <p class="text-xs text-slate-200 mt-1.5">Sauka, Airport Road, FCT Abuja</p>
                        <div class="nis-reveal-card-extra pt-4">
                            <p class="text-xs text-slate-200/90 leading-relaxed mb-4">
                                Full-service tertiary medical center featuring emergency resuscitation bays, inpatient wards, surgical theatres, and automated diagnostics.
                            </p>
                            <a href="#location-section" class="inline-flex items-center gap-1.5 text-xs font-bold text-emerald-300 hover:text-white transition">
                                Get Directions &amp; Contacts <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                            </a>
                        </div>
                    </div>
                </article>

                <!-- Photo Hover-Reveal Card 2: Clinical Wing -->
                <article class="nis-reveal-card reveal reveal-delay-1" tabindex="0">
                    <img src="/images/nis_interior_lobby.jpg" alt="Modern Clinical Wing and Patient Lobby">
                    <div class="nis-reveal-card-overlay"></div>
                    <div class="nis-reveal-card-body">
                        <span class="text-[10px] font-extrabold uppercase tracking-widest text-emerald-300 mb-1.5">Patient Experience</span>
                        <h3 class="font-display text-2xl font-extrabold text-white leading-tight">Digital Outpatient Wing</h3>
                        <p class="text-xs text-slate-200 mt-1.5">Streamlined Triage, Labs &amp; Pharmacy</p>
                        <div class="nis-reveal-card-extra pt-4">
                            <p class="text-xs text-slate-200/90 leading-relaxed mb-4">
                                Paperless patient registration, live queue monitoring, consultant SOAP rooms, and batch-tracked NAFDAC-verified pharmacy dispensing.
                            </p>
                            <a href="/services" class="inline-flex items-center gap-1.5 text-xs font-bold text-emerald-300 hover:text-white transition">
                                Explore Clinical Services <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                            </a>
                        </div>
                    </div>
                </article>

                <!-- Welcome Editorial Card 3 -->
                <div class="nis-welcome-panel reveal reveal-delay-2">
                    <div class="space-y-3">
                        <span class="text-[10px] font-extrabold uppercase tracking-widest" style="color: var(--nis-emerald);">Welcome to NIS Hospital</span>
                        <h2 class="font-display text-2xl font-black text-slate-900 leading-tight">
                            Built for Precision, Dignity &amp; Rapid Recovery.
                        </h2>
                        <p class="text-xs text-slate-600 leading-relaxed">
                            Our medical directorate unites board-certified consultants, nursing specialists, laboratory scientists, and pharmacists under a unified clinical platform — delivering dignified, timely care to officers, families, and citizens.
                        </p>
                    </div>
                    <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                        <a href="/about" class="nis-btn-primary" style="padding: 10px 20px; font-size: 12.5px;">
                            About Our Hospital <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                        </a>
                        <span class="text-[11px] font-bold text-slate-400">Est. Federal Standard</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- 5. ANIMATED IMPACT METRICS BAND -->
        <section class="nis-metrics-band py-16 mt-20">
            <div class="nis-container relative z-10">
                <div class="nis-grid-metrics">
                    <div class="nis-metric-item text-center reveal">
                        <div class="font-display text-3xl sm:text-4xl font-black text-white">
                            <span class="nis-counter" data-target="50000" data-suffix="+">0</span>
                        </div>
                        <p class="text-xs font-semibold text-emerald-200/90 mt-2 uppercase tracking-wider">Patients Served</p>
                    </div>
                    <div class="nis-metric-item text-center reveal reveal-delay-1">
                        <div class="font-display text-3xl sm:text-4xl font-black text-white">
                            <span class="nis-counter" data-target="120" data-suffix="+">0</span>
                        </div>
                        <p class="text-xs font-semibold text-emerald-200/90 mt-2 uppercase tracking-wider">Medical Personnel</p>
                    </div>
                    <div class="nis-metric-item text-center reveal reveal-delay-2">
                        <div class="font-display text-3xl sm:text-4xl font-black text-white">
                            <span class="nis-counter" data-target="12" data-suffix="+">0</span>
                        </div>
                        <p class="text-xs font-semibold text-emerald-200/90 mt-2 uppercase tracking-wider">Clinical Departments</p>
                    </div>
                    <div class="nis-metric-item text-center reveal reveal-delay-3">
                        <div class="font-display text-3xl sm:text-4xl font-black text-emerald-300">24/7</div>
                        <p class="text-xs font-semibold text-emerald-200/90 mt-2 uppercase tracking-wider">Emergency &amp; IPD Care</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- 6. INTERACTIVE CLINICAL SPECIALTIES & DEPARTMENTS SHOWCASE -->
        <section id="specialties-section" class="py-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
                <!-- Section Header + Filter Pills -->
                <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 reveal">
                    <div class="max-w-2xl space-y-2.5">
                        <span class="text-[11px] font-extrabold uppercase tracking-widest" style="color: var(--nis-emerald);">Clinical Specialties</span>
                        <h2 class="font-display text-3xl sm:text-4xl font-black text-slate-900 tracking-tight">
                            Specialized Medical Care Under One Roof
                        </h2>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Filter our departments below or select any clinic to pre-fill an outpatient consultation request.
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2" id="specialty-filters" role="tablist" aria-label="Filter Specialties">
                        <button type="button" class="nis-filter-tab is-active" data-filter="all">All Clinics</button>
                        <button type="button" class="nis-filter-tab" data-filter="surgical">Surgical &amp; ER</button>
                        <button type="button" class="nis-filter-tab" data-filter="family">Maternal &amp; Family</button>
                        <button type="button" class="nis-filter-tab" data-filter="diagnostics">Diagnostics &amp; Pharmacy</button>
                    </div>
                </div>

                <!-- Specialties Grid -->
                <div class="nis-grid-4" id="specialties-grid">
                    <!-- 1 -->
                    <div class="nis-specialty-card reveal" data-category="surgical">
                        <div class="space-y-4">
                            <div class="nis-specialty-icon bg-red-50 text-red-600">
                                <i data-lucide="ambulance" class="w-6 h-6"></i>
                            </div>
                            <div>
                                <h3 class="font-display text-base font-extrabold text-slate-900">Accident &amp; Emergency</h3>
                                <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">Rapid triage, trauma stabilization, resuscitation bays, and immediate inpatient ward transfer.</p>
                            </div>
                        </div>
                        <div class="pt-5 mt-5 border-t border-slate-100 flex items-center justify-between">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-red-600">24/7 Active</span>
                            <button type="button" onclick="selectClinicForBooking('Accident & Emergency Follow-up')" class="text-xs font-bold text-emerald-700 hover:underline inline-flex items-center gap-1 cursor-pointer bg-transparent border-0 p-0">
                                Book Clinic <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                            </button>
                        </div>
                    </div>

                    <!-- 2 -->
                    <div class="nis-specialty-card reveal reveal-delay-1" data-category="surgical">
                        <div class="space-y-4">
                            <div class="nis-specialty-icon bg-emerald-50 text-emerald-700">
                                <i data-lucide="activity" class="w-6 h-6"></i>
                            </div>
                            <div>
                                <h3 class="font-display text-base font-extrabold text-slate-900">General &amp; Minimal Surgery</h3>
                                <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">Equipped modern operating theatres for elective, laparoscopic, and post-operative surgical care.</p>
                            </div>
                        </div>
                        <div class="pt-5 mt-5 border-t border-slate-100 flex items-center justify-between">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Consultant Led</span>
                            <button type="button" onclick="selectClinicForBooking('General Surgery Consultation')" class="text-xs font-bold text-emerald-700 hover:underline inline-flex items-center gap-1 cursor-pointer bg-transparent border-0 p-0">
                                Book Clinic <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                            </button>
                        </div>
                    </div>

                    <!-- 3 -->
                    <div class="nis-specialty-card reveal reveal-delay-2" data-category="family">
                        <div class="space-y-4">
                            <div class="nis-specialty-icon bg-sky-50 text-sky-600">
                                <i data-lucide="baby" class="w-6 h-6"></i>
                            </div>
                            <div>
                                <h3 class="font-display text-base font-extrabold text-slate-900">Pediatrics &amp; Neonatal</h3>
                                <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">Dedicated child wellness clinics, routine immunizations, growth monitoring, and acute pediatric care.</p>
                            </div>
                        </div>
                        <div class="pt-5 mt-5 border-t border-slate-100 flex items-center justify-between">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Mon – Sat</span>
                            <button type="button" onclick="selectClinicForBooking('Pediatrics Clinic')" class="text-xs font-bold text-emerald-700 hover:underline inline-flex items-center gap-1 cursor-pointer bg-transparent border-0 p-0">
                                Book Clinic <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                            </button>
                        </div>
                    </div>

                    <!-- 4 -->
                    <div class="nis-specialty-card reveal reveal-delay-3" data-category="family">
                        <div class="space-y-4">
                            <div class="nis-specialty-icon bg-rose-50 text-rose-600">
                                <i data-lucide="heart-pulse" class="w-6 h-6"></i>
                            </div>
                            <div>
                                <h3 class="font-display text-base font-extrabold text-slate-900">Obstetrics &amp; Gynaecology</h3>
                                <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">Comprehensive antenatal care, safe maternity delivery suites, and women's reproductive health.</p>
                            </div>
                        </div>
                        <div class="pt-5 mt-5 border-t border-slate-100 flex items-center justify-between">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">24/7 Maternity</span>
                            <button type="button" onclick="selectClinicForBooking('Obstetrics & Gynaecology Clinic')" class="text-xs font-bold text-emerald-700 hover:underline inline-flex items-center gap-1 cursor-pointer bg-transparent border-0 p-0">
                                Book Clinic <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                            </button>
                        </div>
                    </div>

                    <!-- 5 -->
                    <div class="nis-specialty-card reveal" data-category="family">
                        <div class="space-y-4">
                            <div class="nis-specialty-icon bg-indigo-50 text-indigo-600">
                                <i data-lucide="stethoscope" class="w-6 h-6"></i>
                            </div>
                            <div>
                                <h3 class="font-display text-base font-extrabold text-slate-900">Internal Medicine &amp; OPD</h3>
                                <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">Primary family medicine, hypertension &amp; diabetes management, and officer fitness medicals.</p>
                            </div>
                        </div>
                        <div class="pt-5 mt-5 border-t border-slate-100 flex items-center justify-between">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Daily OPD</span>
                            <button type="button" onclick="selectClinicForBooking('Internal Medicine / General OPD')" class="text-xs font-bold text-emerald-700 hover:underline inline-flex items-center gap-1 cursor-pointer bg-transparent border-0 p-0">
                                Book Clinic <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                            </button>
                        </div>
                    </div>

                    <!-- 6 -->
                    <div class="nis-specialty-card reveal reveal-delay-1" data-category="diagnostics">
                        <div class="space-y-4">
                            <div class="nis-specialty-icon bg-purple-50 text-purple-600">
                                <i data-lucide="flask-conical" class="w-6 h-6"></i>
                            </div>
                            <div>
                                <h3 class="font-display text-base font-extrabold text-slate-900">Pathology &amp; Laboratory</h3>
                                <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">Automated hematology, clinical chemistry, and microbiology with rapid verified digital results.</p>
                            </div>
                        </div>
                        <div class="pt-5 mt-5 border-t border-slate-100 flex items-center justify-between">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Rapid Turnaround</span>
                            <button type="button" onclick="selectClinicForBooking('Laboratory & Diagnostic Screening')" class="text-xs font-bold text-emerald-700 hover:underline inline-flex items-center gap-1 cursor-pointer bg-transparent border-0 p-0">
                                Book Clinic <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                            </button>
                        </div>
                    </div>

                    <!-- 7 -->
                    <div class="nis-specialty-card reveal reveal-delay-2" data-category="diagnostics">
                        <div class="space-y-4">
                            <div class="nis-specialty-icon bg-amber-50 text-amber-600">
                                <i data-lucide="scan" class="w-6 h-6"></i>
                            </div>
                            <div>
                                <h3 class="font-display text-base font-extrabold text-slate-900">Digital Radiology</h3>
                                <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">High-definition ultrasound scanning, digital X-ray, and specialist diagnostic imaging reports.</p>
                            </div>
                        </div>
                        <div class="pt-5 mt-5 border-t border-slate-100 flex items-center justify-between">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Digital Imaging</span>
                            <button type="button" onclick="selectClinicForBooking('Radiology / Ultrasound Scan')" class="text-xs font-bold text-emerald-700 hover:underline inline-flex items-center gap-1 cursor-pointer bg-transparent border-0 p-0">
                                Book Clinic <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                            </button>
                        </div>
                    </div>

                    <!-- 8 -->
                    <div class="nis-specialty-card reveal reveal-delay-3" data-category="diagnostics">
                        <div class="space-y-4">
                            <div class="nis-specialty-icon bg-teal-50 text-teal-600">
                                <i data-lucide="pill" class="w-6 h-6"></i>
                            </div>
                            <div>
                                <h3 class="font-display text-base font-extrabold text-slate-900">Clinical Pharmacy</h3>
                                <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">NAFDAC-verified drug inventory with automated prescription fulfillment and expiry batch tracking.</p>
                            </div>
                        </div>
                        <div class="pt-5 mt-5 border-t border-slate-100 flex items-center justify-between">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">24/7 Dispensary</span>
                            <a href="/services" class="text-xs font-bold text-emerald-700 hover:underline inline-flex items-center gap-1">
                                Learn More <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 7. MISSION, OBJECTIVE & CLINICAL INFRASTRUCTURE (ASYMMETRIC EDITORIAL BAND) -->
        <section class="py-20 bg-white border-y border-slate-200/70">
            <div class="nis-container">
                <div class="nis-mandate-grid">
                    <!-- Left Facility Visual -->
                    <div class="relative reveal">
                        <div class="rounded-3xl overflow-hidden shadow-2xl border border-slate-200/80">
                            <img src="/images/nis_interior_hall.jpg" alt="NIS Hospital Clinical Facility" class="nis-facility-photo">
                        </div>
                        <div class="absolute -bottom-6 right-5 left-5 sm:left-auto sm:w-72 rounded-2xl p-5 shadow-2xl text-white" style="background: var(--nis-forest); border: 1px solid rgba(52,211,153,0.3);">
                            <div class="flex items-center gap-3">
                                <div class="p-2.5 rounded-xl bg-emerald-500/20 text-emerald-300 shrink-0">
                                    <i data-lucide="shield-check" class="w-5 h-5"></i>
                                </div>
                                <div>
                                    <p class="font-display text-sm font-extrabold">NDPA Data Protected</p>
                                    <p class="text-[11px] text-emerald-200/90 mt-0.5">Role-based EMR &amp; immutable clinical audit trail.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Philosophy Pillars -->
                    <div class="space-y-6 reveal reveal-delay-1">
                        <div class="space-y-2.5">
                            <span class="text-[11px] font-extrabold uppercase tracking-widest" style="color: var(--nis-emerald);">Our Healthcare Mandate</span>
                            <h2 class="font-display text-3xl sm:text-4xl font-black text-slate-900 tracking-tight leading-tight">
                                Institutional Integrity Meets Modern Clinical Care
                            </h2>
                            <p class="text-sm text-slate-600 leading-relaxed">
                                Designed to uphold the highest federal healthcare standards, NIS Hospital pairs compassionate clinicians with a fully digital hospital management infrastructure.
                            </p>
                        </div>

                        <div class="space-y-3.5 pt-2">
                            <div class="nis-pillar-row">
                                <div class="flex items-start gap-3.5">
                                    <div class="p-2 rounded-xl bg-emerald-50 text-emerald-700 shrink-0 mt-0.5">
                                        <i data-lucide="heart" class="w-4 h-4"></i>
                                    </div>
                                    <div>
                                        <h3 class="font-display text-sm font-extrabold text-slate-900">Our Mission</h3>
                                        <p class="text-xs text-slate-600 mt-1 leading-relaxed">
                                            To promote, preserve, and restore individual and family health by delivering expert medical, diagnostic, and surgical care within a dignified, modern environment.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="nis-pillar-row">
                                <div class="flex items-start gap-3.5">
                                    <div class="p-2 rounded-xl bg-emerald-50 text-emerald-700 shrink-0 mt-0.5">
                                        <i data-lucide="target" class="w-4 h-4"></i>
                                    </div>
                                    <div>
                                        <h3 class="font-display text-sm font-extrabold text-slate-900">Our Objective</h3>
                                        <p class="text-xs text-slate-600 mt-1 leading-relaxed">
                                            To operate as a benchmark federal center of excellence in outpatient, inpatient, and referral coordination across Nigeria's premier teaching hospitals.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="nis-pillar-row">
                                <div class="flex items-start gap-3.5">
                                    <div class="p-2 rounded-xl bg-emerald-50 text-emerald-700 shrink-0 mt-0.5">
                                        <i data-lucide="award" class="w-4 h-4"></i>
                                    </div>
                                    <div>
                                        <h3 class="font-display text-sm font-extrabold text-slate-900">Our Clinical Ethics</h3>
                                        <p class="text-xs text-slate-600 mt-1 leading-relaxed">
                                            Uncompromising patient confidentiality, evidence-based medical practice, transparent invoicing, and round-the-clock emergency readiness.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 8. PATIENT JOURNEY / HOW IT WORKS (4-STEP TIMELINE) -->
        <section class="py-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
                <div class="text-center max-w-2xl mx-auto space-y-2.5 reveal">
                    <span class="text-[11px] font-extrabold uppercase tracking-widest" style="color: var(--nis-emerald);">Seamless Patient Journey</span>
                    <h2 class="font-display text-3xl sm:text-4xl font-black text-slate-900 tracking-tight">
                        From Appointment to Full Recovery
                    </h2>
                    <p class="text-sm text-slate-600">
                        Our integrated digital workflow minimizes waiting times and connects every department in real time.
                    </p>
                </div>

                <div class="nis-grid-4">
                    <div class="nis-step-card reveal">
                        <div class="flex items-center justify-between mb-4">
                            <span class="nis-step-num">01</span>
                            <div class="p-2.5 rounded-xl bg-emerald-50 text-emerald-700"><i data-lucide="calendar-plus" class="w-5 h-5"></i></div>
                        </div>
                        <h3 class="font-display text-base font-extrabold text-slate-900">Book Online or Walk In</h3>
                        <p class="text-xs text-slate-600 mt-2 leading-relaxed">Request an outpatient slot online or check in directly at our Front Desk with your NIS Hospital Code.</p>
                    </div>

                    <div class="nis-step-card reveal reveal-delay-1">
                        <div class="flex items-center justify-between mb-4">
                            <span class="nis-step-num">02</span>
                            <div class="p-2.5 rounded-xl bg-emerald-50 text-emerald-700"><i data-lucide="thermometer" class="w-5 h-5"></i></div>
                        </div>
                        <h3 class="font-display text-base font-extrabold text-slate-900">Nursing Vitals &amp; Triage</h3>
                        <p class="text-xs text-slate-600 mt-2 leading-relaxed">Certified nurses record your vital signs and triage priority directly into your electronic chart.</p>
                    </div>

                    <div class="nis-step-card reveal reveal-delay-2">
                        <div class="flex items-center justify-between mb-4">
                            <span class="nis-step-num">03</span>
                            <div class="p-2.5 rounded-xl bg-emerald-50 text-emerald-700"><i data-lucide="stethoscope" class="w-5 h-5"></i></div>
                        </div>
                        <h3 class="font-display text-base font-extrabold text-slate-900">Consultant &amp; Diagnostics</h3>
                        <p class="text-xs text-slate-600 mt-2 leading-relaxed">Meet your assigned physician with instant digital orders sent to Pathology Lab and Radiology.</p>
                    </div>

                    <div class="nis-step-card reveal reveal-delay-3">
                        <div class="flex items-center justify-between mb-4">
                            <span class="nis-step-num">04</span>
                            <div class="p-2.5 rounded-xl bg-emerald-50 text-emerald-700"><i data-lucide="pill" class="w-5 h-5"></i></div>
                        </div>
                        <h3 class="font-display text-base font-extrabold text-slate-900">Pharmacy &amp; Follow-Up</h3>
                        <p class="text-xs text-slate-600 mt-2 leading-relaxed">Collect verified medications from the dispensary and receive clear discharge or referral instructions.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- 9. OUTPATIENT APPOINTMENT BOOKING SECTION (ROBUST SPLIT LAYOUT) -->
        <section id="appointment-section" class="py-12">
            <div class="nis-container">
                <div class="nis-booking-shell nis-booking-grid reveal">
                    <!-- Left Branded Info Column -->
                    <div class="nis-booking-aside p-8 sm:p-10 flex flex-col justify-between gap-8">
                        <div class="space-y-4 relative z-10">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-widest bg-white/10 text-emerald-200 border border-white/15">
                                <i data-lucide="calendar-check" class="w-3.5 h-3.5"></i> Outpatient Desk
                            </span>
                            <h2 class="font-display text-2xl sm:text-3xl font-black text-white leading-tight">
                                Schedule Your Consultation
                            </h2>
                            <p class="text-xs text-emerald-100/85 leading-relaxed">
                                Submit your preferred date and time. Our Front Desk Records team reviews every request and sends an email confirmation once assigned.
                            </p>
                        </div>

                        <div class="space-y-4 relative z-10 text-xs">
                            <div class="flex items-start gap-3">
                                <i data-lucide="id-card" class="w-4 h-4 text-emerald-300 shrink-0 mt-0.5"></i>
                                <div>
                                    <p class="font-bold text-white">NIS Officers &amp; Dependants</p>
                                    <p class="text-[11px] text-emerald-100/80 mt-0.5">Include your Hospital Code (NIS/PAT/...) if already registered for faster verification.</p>
                                </div>
                            </div>
                            <div class="flex items-start gap-3">
                                <i data-lucide="alert-circle" class="w-4 h-4 text-amber-300 shrink-0 mt-0.5"></i>
                                <div>
                                    <p class="font-bold text-white">Medical Emergency?</p>
                                    <p class="text-[11px] text-emerald-100/80 mt-0.5">Do not wait for online booking. Call <strong class="text-white">+234 (0) 9-234-5678</strong> or proceed straight to Emergency Triage.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Interactive Booking Form -->
                    <div class="p-8 sm:p-10 lg:p-12 bg-white">
                        <form id="appointment-booking-form" class="nis-form-grid">
                            <div>
                                <label for="apt-first-name" class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1.5">First Name <span class="text-red-500">*</span></label>
                                <input type="text" id="apt-first-name" required placeholder="e.g. Ibrahim" class="nis-input">
                            </div>
                            <div>
                                <label for="apt-last-name" class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1.5">Last Name <span class="text-red-500">*</span></label>
                                <input type="text" id="apt-last-name" required placeholder="e.g. Musa" class="nis-input">
                            </div>
                            <div>
                                <label for="apt-email" class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1.5">Email Address <span class="text-red-500">*</span></label>
                                <input type="email" id="apt-email" required placeholder="patient@example.com" class="nis-input">
                            </div>
                            <div>
                                <label for="apt-phone" class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1.5">Phone Number <span class="text-red-500">*</span></label>
                                <input type="tel" id="apt-phone" required placeholder="080XXXXXXXX" class="nis-input">
                            </div>
                            <div>
                                <label for="apt-date" class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1.5">Preferred Date <span class="text-red-500">*</span></label>
                                <input type="date" id="apt-date" required class="nis-input">
                            </div>
                            <div>
                                <label for="apt-time" class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1.5">Preferred Time <span class="text-red-500">*</span></label>
                                <input type="time" id="apt-time" required class="nis-input">
                            </div>
                            <div class="nis-col-span-2">
                                <label for="apt-service-number" class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1.5">Hospital Code / Service Number (Optional)</label>
                                <input type="text" id="apt-service-number" placeholder="NIS/PAT/XXXXXX" class="nis-input">
                            </div>
                            <div class="nis-col-span-2">
                                <label for="apt-notes" class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1.5">Clinic / Chief Complaint / Notes</label>
                                <textarea id="apt-notes" rows="2" placeholder="Briefly describe your symptoms or preferred specialty clinic..." class="nis-input"></textarea>
                            </div>

                            <div class="nis-col-span-2 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 pt-3 border-t border-slate-100">
                                <p class="text-[11px] text-slate-500 leading-relaxed">
                                    By submitting, you agree to our
                                    <a href="/privacy-policy" target="_blank" class="text-emerald-700 underline font-bold">Privacy Policy</a> &amp;
                                    <a href="/cookie-policy" target="_blank" class="text-emerald-700 underline font-bold">Cookie Policy</a>.
                                </p>
                                <button type="submit" class="nis-btn-primary shrink-0">
                                    <i data-lucide="send" class="w-4 h-4"></i>
                                    Submit Appointment Request
                                </button>
                            </div>
                        </form>

                        <!-- Notification Banner -->
                        <div id="booking-alert" class="hidden mt-5 p-4 rounded-2xl text-xs font-bold"></div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 10. INTERACTIVE FAQ ACCORDION -->
        <section class="py-20">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
                <div class="text-center space-y-2 reveal">
                    <span class="text-[11px] font-extrabold uppercase tracking-widest" style="color: var(--nis-emerald);">Patient Guide</span>
                    <h2 class="font-display text-3xl font-black text-slate-900 tracking-tight">Frequently Asked Questions</h2>
                </div>

                <div class="space-y-3 reveal" id="nis-faq-list">
                    <div class="nis-faq-item is-open">
                        <button type="button" class="nis-faq-trigger" aria-expanded="true">
                            <span>Who is eligible to receive care at the NIS Hospital?</span>
                            <i data-lucide="chevron-down" class="w-5 h-5 nis-faq-chevron"></i>
                        </button>
                        <div class="nis-faq-body">
                            <p class="px-6 pb-5 text-xs text-slate-600 leading-relaxed">
                                Services are available to serving and retired Nigeria Immigration Service officers, their accredited dependants (spouse and up to three children), as well as civilian patients seeking outpatient, diagnostic, or emergency care.
                            </p>
                        </div>
                    </div>

                    <div class="nis-faq-item">
                        <button type="button" class="nis-faq-trigger" aria-expanded="false">
                            <span>How do NIS officers register their dependants?</span>
                            <i data-lucide="chevron-down" class="w-5 h-5 nis-faq-chevron"></i>
                        </button>
                        <div class="nis-faq-body">
                            <p class="px-6 pb-5 text-xs text-slate-600 leading-relaxed">
                                Present the sponsor officer's Immigration Service Number at the Front Desk Medical Records unit. Eligible dependants (one spouse and up to three children) are linked to the sponsor's record and issued unique NIS/DEP hospital codes.
                            </p>
                        </div>
                    </div>

                    <div class="nis-faq-item">
                        <button type="button" class="nis-faq-trigger" aria-expanded="false">
                            <span>Are Emergency and Inpatient services open on weekends and public holidays?</span>
                            <i data-lucide="chevron-down" class="w-5 h-5 nis-faq-chevron"></i>
                        </button>
                        <div class="nis-faq-body">
                            <p class="px-6 pb-5 text-xs text-slate-600 leading-relaxed">
                                Yes. Our Accident &amp; Emergency triage bays, inpatient wards, maternity suite, and on-call medical officers operate 24 hours a day, 7 days a week, including public holidays.
                            </p>
                        </div>
                    </div>

                    <div class="nis-faq-item">
                        <button type="button" class="nis-faq-trigger" aria-expanded="false">
                            <span>How is my personal and medical data protected?</span>
                            <i data-lucide="chevron-down" class="w-5 h-5 nis-faq-chevron"></i>
                        </button>
                        <div class="nis-faq-body">
                            <p class="px-6 pb-5 text-xs text-slate-600 leading-relaxed">
                                All clinical records are safeguarded under strict Role-Based Access Control (RBAC), encrypted transport, and immutable audit logging in compliance with the Nigeria Data Protection Act (NDPA). Read our full <a href="/privacy-policy" class="text-emerald-700 font-bold underline">Privacy Policy</a>.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 11. LOCATION & INTERACTIVE MAP SECTION -->
        <section id="location-section" class="py-16 bg-white border-t border-slate-200/70">
            <div class="nis-container nis-location-grid">
                <div class="flex flex-col justify-between space-y-6 reveal">
                    <div class="space-y-3">
                        <span class="text-[11px] font-extrabold uppercase tracking-widest" style="color: var(--nis-emerald);">Visit Our Facility</span>
                        <h2 class="font-display text-3xl font-black text-slate-900 tracking-tight">Hospital Headquarters &amp; Contact Desk</h2>
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                            Located along the Nnamdi Azikiwe International Airport Expressway in Sauka, Abuja, with coordinated referral links to federal teaching hospitals nationwide.
                        </p>
                    </div>

                    <div class="space-y-3.5">
                        <div class="flex items-start gap-3.5 p-4 rounded-2xl bg-slate-50 border border-slate-200/70">
                            <div class="p-2.5 rounded-xl bg-emerald-100 text-emerald-800 shrink-0">
                                <i data-lucide="map-pin" class="w-4 h-4"></i>
                            </div>
                            <div>
                                <p class="text-xs font-extrabold text-slate-900">Physical Address</p>
                                <p class="text-xs text-slate-600 mt-0.5">NIS Headquarters Medical Complex, Sauka, Airport Road, Abuja, FCT.</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3.5 p-4 rounded-2xl bg-slate-50 border border-slate-200/70">
                            <div class="p-2.5 rounded-xl bg-emerald-100 text-emerald-800 shrink-0">
                                <i data-lucide="phone" class="w-4 h-4"></i>
                            </div>
                            <div>
                                <p class="text-xs font-extrabold text-slate-900">Emergency &amp; Helpdesk Lines</p>
                                <p class="text-xs text-slate-600 mt-0.5">+234 (0) 9-234-5678 &bull; +234 (0) 803-123-4567</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3.5 p-4 rounded-2xl bg-slate-50 border border-slate-200/70">
                            <div class="p-2.5 rounded-xl bg-emerald-100 text-emerald-800 shrink-0">
                                <i data-lucide="mail" class="w-4 h-4"></i>
                            </div>
                            <div>
                                <p class="text-xs font-extrabold text-slate-900">Official Correspondence</p>
                                <p class="text-xs text-slate-600 mt-0.5">medical@immigration.gov.ng &bull; support@immigration.gov.ng</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="reveal reveal-delay-1">
                    <div class="bg-slate-100 border border-slate-200 rounded-3xl p-2.5 shadow-lg h-full min-h-[360px]">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3941.0562629165913!2d7.420803514785465!3d9.01284569353086!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x104e76a666e858db%3A0xe54d241ebad5ba7f!2sNigeria%20Immigration%20Service%2520Headquarters!5e0!3m2!1sen!2sng!4v1657492934241!5m2!1sen!2sng"
                                width="100%" height="100%" style="border:0; min-height: 340px;" allowfullscreen="" loading="lazy" class="rounded-2xl"></iframe>
                    </div>
                </div>
            </div>
        </section>

    </main>

    <!-- 12. EXECUTIVE DARK FOOTER WITH PRIVACY & COOKIE POLICIES -->
    <footer class="nis-footer pt-16 pb-8 text-xs">
        <div class="nis-container">
            <div class="nis-footer-grid pb-12 border-b border-white/10">
                <!-- Col 1 -->
                <div class="space-y-4">
                    <div class="flex items-center gap-3">
                        <img src="/images/nis_logo.jpg" alt="NIS Logo" onerror="this.src='/favicon.svg'" class="nis-footer-logo">
                        <div>
                            <span class="font-display font-extrabold text-white text-sm tracking-wide block">NIS HOSPITAL</span>
                            <span class="text-[10px] text-emerald-400 font-bold uppercase tracking-widest">Medical Directorate</span>
                        </div>
                    </div>
                    <p class="text-xs text-slate-400 leading-relaxed">
                        Coordinating primary, specialist, surgical, and emergency healthcare for Nigeria Immigration Service personnel, dependants, and the wider community.
                    </p>
                </div>

                <!-- Col 2 -->
                <div class="space-y-3.5">
                    <h4 class="font-display font-bold text-white text-xs uppercase tracking-widest">Quick Directory</h4>
                    <ul class="space-y-2.5 text-slate-400">
                        <li><a href="/">Hospital Home</a></li>
                        <li><a href="/about">About Our Mandate</a></li>
                        <li><a href="/services">Clinical Services</a></li>
                        <li><a href="#appointment-section">Book Outpatient Visit</a></li>
                        <li><a href="/login">Staff Portal Login</a></li>
                    </ul>
                </div>

                <!-- Col 3 -->
                <div class="space-y-3.5">
                    <h4 class="font-display font-bold text-white text-xs uppercase tracking-widest">Legal &amp; Compliance</h4>
                    <ul class="space-y-2.5 text-slate-300">
                        <li>
                            <a href="/privacy-policy" class="inline-flex items-center gap-2 font-semibold">
                                <i data-lucide="shield" class="w-3.5 h-3.5 text-emerald-400"></i> Privacy Policy
                            </a>
                        </li>
                        <li>
                            <a href="/cookie-policy" class="inline-flex items-center gap-2 font-semibold">
                                <i data-lucide="cookie" class="w-3.5 h-3.5 text-amber-400"></i> Cookie Policy
                            </a>
                        </li>
                        <li>
                            <button type="button" onclick="openConsentModal()" class="inline-flex items-center gap-2 text-slate-300 hover:text-emerald-400 transition cursor-pointer bg-transparent border-0 p-0 text-xs">
                                <i data-lucide="file-check" class="w-3.5 h-3.5 text-sky-400"></i> Patient Data Consent Policy
                            </button>
                        </li>
                        <li class="text-[11px] text-slate-500 pt-1">Nigeria Data Protection Act (NDPA) Compliant</li>
                    </ul>
                </div>

                <!-- Col 4 -->
                <div class="space-y-3.5">
                    <h4 class="font-display font-bold text-white text-xs uppercase tracking-widest">Headquarters Desk</h4>
                    <ul class="space-y-2 text-slate-400">
                        <li>NIS HQ, Sauka, Airport Road, Abuja.</li>
                        <li>Hotline: +234 (0) 9-234-5678</li>
                        <li>Email: medical@immigration.gov.ng</li>
                        <li class="text-emerald-400 font-bold pt-1">Emergency &amp; Wards: Open 24/7</li>
                    </ul>
                </div>
            </div>

            <div class="pt-7 flex flex-col sm:flex-row items-center justify-between gap-3 text-[11px] text-slate-500">
                <span>&copy; 2026 Nigeria Immigration Service Hospital — All rights reserved.</span>
                <div class="flex items-center gap-4">
                    <a href="/privacy-policy">Privacy Policy</a>
                    <span>&bull;</span>
                    <a href="/cookie-policy">Cookie Policy</a>
                    <span>&bull;</span>
                    <a href="/login">Access Portal</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Patient Data Consent Modal -->
    <div id="consent-modal" class="hidden fixed inset-0 z-[100] flex items-center justify-center p-4 bg-slate-950/75 backdrop-blur-sm">
        <div class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 w-full max-w-lg shadow-2xl relative my-8 flex flex-col max-h-[85vh]">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center gap-2.5 text-emerald-700">
                    <i data-lucide="shield-check" class="w-5 h-5"></i>
                    <h3 class="font-display text-base font-extrabold text-slate-900">Data Consent &amp; Processing Policy</h3>
                </div>
                <button type="button" onclick="closeConsentModal()" class="text-slate-400 hover:text-slate-700 p-1 cursor-pointer bg-transparent border-0" aria-label="Close modal">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <div class="overflow-y-auto pr-2 text-xs text-slate-600 space-y-4 leading-relaxed flex-grow">
                <p><strong class="text-slate-900">1. Introduction</strong><br>
                Welcome to the Nigeria Immigration Service (NIS) Hospital Medical Portal. We are committed to safeguarding your personal and health data in compliance with the Nigeria Data Protection Act (NDPA) and other applicable federal health guidelines.</p>

                <p><strong class="text-slate-900">2. Information Collection &amp; Use</strong><br>
                By using this portal, registering for care, or requesting an outpatient appointment, you authorize the NIS Hospital Medical Center to collect, store, and process your personal details (Name, Service Number, Phone, Email, Address, and clinical encounter notes) for diagnostic, scheduling, and billing coordination.</p>

                <p><strong class="text-slate-900">3. Data Sharing &amp; Security</strong><br>
                Your clinical data is strictly confidential. It is only accessible to authorized medical personnel (Front Desk records staff, Nursing staff, Assigned Physicians, Pathology Lab scientists, Pharmacists, and Cashiers) involved directly in your clinical care path. No data is shared with external third parties without your explicit consent, except as required by federal law.</p>

                <p><strong class="text-slate-900">4. User Acceptance</strong><br>
                By clicking "Agree &amp; Proceed", you confirm you have read, understood, and voluntarily agree to the collection and processing of your personal health metrics by the NIS Hospital Medical Center.</p>
            </div>

            <div class="flex justify-between items-center gap-3 pt-4 mt-4 border-t border-slate-100">
                <a href="/privacy-policy" target="_blank" class="text-xs font-bold text-emerald-700 underline">Read Full Privacy Policy</a>
                <button type="button" onclick="acceptConsentPolicy()" class="nis-btn-primary" style="padding: 10px 22px; font-size: 12.5px;">
                    Agree &amp; Proceed
                </button>
            </div>
        </div>
    </div>

    <!-- Floating Cookie Notice Banner (Bottom-Left: Zero overlap with Support Chat on Bottom-Right) -->
    <div id="cookie-banner" class="hidden nis-cookie-banner">
        <div class="flex items-start gap-3">
            <div class="p-2 rounded-xl bg-amber-500/20 text-amber-300 shrink-0">
                <i data-lucide="cookie" class="w-5 h-5"></i>
            </div>
            <div class="space-y-1">
                <p class="font-display text-xs font-extrabold text-white">Cookie &amp; Privacy Notice</p>
                <p class="text-[11px] text-slate-300 leading-relaxed">
                    We use essential cookies and encrypted tokens to keep portal sessions secure and save your preferences under NDPA rules.
                </p>
            </div>
        </div>
        <div class="flex items-center justify-end gap-3 pt-3 mt-3 border-t border-white/10">
            <a href="/cookie-policy" class="text-[11px] text-slate-300 hover:text-white underline font-semibold">Cookie Policy</a>
            <button type="button" onclick="acceptCookies()" class="nis-btn-primary" style="padding: 7px 18px; font-size: 11.5px;">
                Accept Cookies
            </button>
        </div>
    </div>

    <!-- Interactive Landing Page Scripts -->
    <script>
        let pendingSubmit = false;

        // ── 1. Sticky Header Elevation on Scroll ────────────────────────────
        const headerEl = document.getElementById('nis-main-header');
        window.addEventListener('scroll', () => {
            if (!headerEl) return;
            headerEl.classList.toggle('is-scrolled', window.scrollY > 24);
        }, { passive: true });

        // ── 2. Mobile Navigation Drawer ─────────────────────────────────────
        const mobileToggle = document.getElementById('mobile-menu-toggle');
        const mobileDrawer = document.getElementById('mobile-menu-drawer');
        mobileToggle?.addEventListener('click', () => {
            mobileDrawer?.classList.toggle('is-open');
        });
        mobileDrawer?.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => mobileDrawer.classList.remove('is-open'));
        });

        // ── 3. Ken Burns Hero Slideshow ─────────────────────────────────────
        (function initHeroSlideshow() {
            const slides = Array.from(document.querySelectorAll('#hero-slides .nis-hero-slide'));
            const dots = Array.from(document.querySelectorAll('#hero-dots .nis-slide-dot'));
            const captionEl = document.getElementById('hero-slide-caption');
            if (slides.length < 2) return;

            let current = 0;
            let timer = null;

            function goTo(index) {
                slides[current].classList.remove('is-active');
                dots[current]?.classList.remove('is-active');
                current = (index + slides.length) % slides.length;
                slides[current].classList.add('is-active');
                // Retrigger progress bar animation cleanly
                if (dots[current]) {
                    void dots[current].offsetWidth;
                    dots[current].classList.add('is-active');
                }
                if (captionEl) {
                    captionEl.textContent = slides[current].dataset.caption || '';
                }
            }

            function startAuto() {
                clearInterval(timer);
                timer = setInterval(() => goTo(current + 1), 6500);
            }

            dots.forEach((dot, idx) => {
                dot.addEventListener('click', () => {
                    goTo(idx);
                    startAuto();
                });
            });

            startAuto();
        })();

        // ── 4. Scroll-Reveal & Animated Metric Counters ─────────────────────
        (function initScrollAnimations() {
            const revealEls = document.querySelectorAll('.reveal');
            const counterEls = document.querySelectorAll('.nis-counter');

            if (!('IntersectionObserver' in window)) {
                revealEls.forEach(el => el.classList.add('is-visible'));
                counterEls.forEach(el => {
                    el.textContent = Number(el.dataset.target).toLocaleString() + (el.dataset.suffix || '');
                });
                return;
            }

            const revealObserver = new IntersectionObserver((entries, obs) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        obs.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.05, rootMargin: '0px 0px -10px 0px' });

            revealEls.forEach(el => revealObserver.observe(el));

            const counterObserver = new IntersectionObserver((entries, obs) => {
                entries.forEach(entry => {
                    if (!entry.isIntersecting) return;
                    const el = entry.target;
                    const target = parseInt(el.dataset.target || '0', 10);
                    const suffix = el.dataset.suffix || '';
                    const duration = 1400;
                    const start = performance.now();

                    function tick(now) {
                        const progress = Math.min((now - start) / duration, 1);
                        const eased = 1 - Math.pow(1 - progress, 3);
                        el.textContent = Math.floor(target * eased).toLocaleString() + suffix;
                        if (progress < 1) requestAnimationFrame(tick);
                    }
                    requestAnimationFrame(tick);
                    obs.unobserve(el);
                });
            }, { threshold: 0.4 });

            counterEls.forEach(el => counterObserver.observe(el));
        })();

        // ── 5. Interactive Specialty Filter Tabs ────────────────────────────
        (function initSpecialtyFilter() {
            const tabs = document.querySelectorAll('#specialty-filters .nis-filter-tab');
            const cards = document.querySelectorAll('#specialties-grid .nis-specialty-card');

            tabs.forEach(tab => {
                tab.addEventListener('click', () => {
                    const filter = tab.dataset.filter;
                    tabs.forEach(t => t.classList.remove('is-active'));
                    tab.classList.add('is-active');

                    cards.forEach(card => {
                        const match = filter === 'all' || card.dataset.category === filter;
                        card.classList.toggle('is-hidden', !match);
                        if (match) card.classList.add('is-visible');
                    });
                });
            });
        })();

        // Helper: Scroll to booking form & pre-fill chosen clinic
        function selectClinicForBooking(clinicName) {
            const notes = document.getElementById('apt-notes');
            if (notes) {
                notes.value = `Preferred Clinic: ${clinicName} — `;
                notes.focus();
            }
            document.getElementById('appointment-section')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }

        // ── 6. Interactive FAQ Accordion ────────────────────────────────────
        document.querySelectorAll('#nis-faq-list .nis-faq-trigger').forEach(btn => {
            btn.addEventListener('click', () => {
                const item = btn.closest('.nis-faq-item');
                const isOpen = item.classList.contains('is-open');
                document.querySelectorAll('#nis-faq-list .nis-faq-item').forEach(other => {
                    other.classList.remove('is-open');
                    other.querySelector('.nis-faq-trigger')?.setAttribute('aria-expanded', 'false');
                });
                if (!isOpen) {
                    item.classList.add('is-open');
                    btn.setAttribute('aria-expanded', 'true');
                }
            });
        });

        // ── 7. Consent Modal, Cookie Banner & Auth Session ──────────────────
        function openConsentModal() {
            document.getElementById('consent-modal')?.classList.remove('hidden');
        }
        function closeConsentModal() {
            document.getElementById('consent-modal')?.classList.add('hidden');
        }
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
                btn.innerHTML = `<i data-lucide="layout-dashboard" class="w-4 h-4"></i><span>Go to Dashboard</span>`;
                btn.href = '/dashboard';
            }
        }

        // ── 8. Appointment Booking Submission ───────────────────────────────
        document.getElementById('appointment-booking-form')?.addEventListener('submit', async (e) => {
            e.preventDefault();
            if (localStorage.getItem('nis_data_consent_agreed') !== 'true') {
                pendingSubmit = true;
                openConsentModal();
                const alertEl = document.getElementById('booking-alert');
                alertEl.className = 'mt-5 p-4 rounded-2xl text-xs font-bold bg-amber-50 text-amber-800 border border-amber-200';
                alertEl.innerText = 'Please read and agree to our Data Consent Policy to complete your appointment request.';
                alertEl.classList.remove('hidden');
                return;
            }
            submitAppointmentRequest();
        });

        async function submitAppointmentRequest() {
            const alertEl = document.getElementById('booking-alert');
            alertEl.className = 'mt-5 p-4 rounded-2xl text-xs font-bold bg-emerald-50 text-emerald-800 border border-emerald-200';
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
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(payload)
                });
                const data = await res.json();
                if (res.ok) {
                    alertEl.className = 'mt-5 p-4 rounded-2xl text-xs font-bold bg-emerald-100 text-emerald-900 border border-emerald-300';
                    alertEl.innerText = data.message || 'Appointment request submitted successfully!';
                    document.getElementById('appointment-booking-form').reset();
                } else {
                    alertEl.className = 'mt-5 p-4 rounded-2xl text-xs font-bold bg-red-50 text-red-800 border border-red-200';
                    alertEl.innerText = data.message || 'Verification failed. Please check your inputs.';
                }
            } catch (error) {
                alertEl.className = 'mt-5 p-4 rounded-2xl text-xs font-bold bg-red-50 text-red-800 border border-red-200';
                alertEl.innerText = 'Error connecting to servers. Please try again.';
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            checkAuthSession();
            checkCookieBanner();
            if (window.lucide) {
                lucide.createIcons();
            }
        });
    </script>
    <script src="/assets/support-chat.js"></script>
@endif
</body>
</html>
