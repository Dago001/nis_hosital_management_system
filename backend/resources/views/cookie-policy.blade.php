<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cookie Policy — NIS Hospital | Nigeria Immigration Service</title>
    <link rel="icon" type="image/jpeg" href="/images/nis_logo.jpg">
    <link rel="apple-touch-icon" href="/images/nis_logo.jpg">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@500;600;700&family=Rubik:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --midnight-green: rgb(8, 82, 45);
            --ming: rgba(17, 70, 77, 1);
            --btn-bg-color: rgb(103, 243, 103);
            --alice-blue: rgba(240, 247, 247, 1);
            --independece: rgba(86, 89, 112, 1);
            --space-cadet: rgba(34, 41, 69, 1);
            --gainsboro: rgba(222, 222, 222, 1);
            --white: #ffffff;
            --ff-oswald: 'Oswald', sans-serif;
            --ff-rubik: 'Rubik', sans-serif;
            --shadow-1: 0 2px 20px rgba(0, 0, 0, 0.06);
            --transition-1: 0.25s ease;
            --cubic-out: cubic-bezier(0.05, 0.83, 0.52, 0.97);
        }
        body.hp-body {
            font-family: var(--ff-rubik);
            color: var(--independece);
            background-color: var(--alice-blue);
            line-height: 1.75;
            overflow-x: hidden;
            margin: 0;
        }
        .hp-container { width: 100%; max-width: 1180px; margin-inline: auto; padding-inline: 20px; }
        .hp-headline-lg, .hp-headline-sm { font-family: var(--ff-oswald); font-weight: 700; line-height: 1.2; }
        .hp-headline-lg { font-size: clamp(32px, 4.5vw, 48px); color: var(--white); }
        .hp-headline-sm { font-size: 22px; color: var(--midnight-green); }

        .hp-btn {
            position: relative; display: inline-flex; align-items: center; justify-content: center; gap: 8px;
            background-color: var(--btn-bg-color); color: var(--ming); font-family: var(--ff-rubik);
            font-weight: 700; font-size: 14px; padding: 11px 22px; border-radius: 8px;
            overflow: hidden; z-index: 1; border: none; cursor: pointer; text-decoration: none; white-space: nowrap;
            transition: color var(--transition-1), transform var(--transition-1);
        }
        .hp-btn::before {
            content: ""; position: absolute; inset: 0; background-color: var(--ming);
            transform: translateX(-101%); transition: transform 0.35s var(--cubic-out); z-index: -1;
        }
        .hp-btn:hover { color: var(--white); transform: translateY(-2px); }
        .hp-btn:hover::before { transform: translateX(0); }

        .hp-header {
            position: sticky; top: 0; left: 0; width: 100%; padding-block: 14px; z-index: 80;
            background-color: var(--ming); box-shadow: 0 8px 24px rgba(0, 0, 0, 0.18);
        }
        .hp-header-inner { display: flex; align-items: center; justify-content: space-between; gap: 16px; }
        .hp-logo { display: inline-flex; align-items: center; gap: 12px; text-decoration: none; }
        .hp-logo img { width: 44px; height: 44px; object-fit: contain; background: var(--white); border-radius: 10px; padding: 3px; }
        .hp-logo-text { font-family: var(--ff-oswald); font-size: 20px; font-weight: 700; color: var(--white); line-height: 1.05; }
        .hp-logo-sub { display: block; font-size: 10px; font-weight: 600; color: var(--btn-bg-color); letter-spacing: 0.14em; text-transform: uppercase; margin-top: 2px; }
        .hp-nav-list { display: none; list-style: none; margin: 0; padding: 0; gap: 24px; align-items: center; }
        @media (min-width: 992px) { .hp-nav-list { display: flex; } }
        .hp-nav-link { color: rgba(255,255,255,0.88); font-size: 14.5px; font-weight: 500; text-decoration: none; transition: color var(--transition-1); }
        .hp-nav-link:hover, .hp-nav-link.is-current { color: var(--btn-bg-color); }

        .hp-banner {
            background-color: var(--midnight-green);
            padding: 64px 0 72px;
            position: relative;
            overflow: hidden;
        }
        .hp-banner-pattern {
            position: absolute; inset: 0; pointer-events: none; opacity: 0.12;
            background-image: linear-gradient(rgba(255,255,255,0.08) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,0.08) 1px, transparent 1px);
            background-size: 48px 48px;
        }
        .hp-policy-card {
            background: var(--white);
            border: 1px solid var(--gainsboro);
            border-radius: 16px;
            padding: 40px 36px;
            box-shadow: var(--shadow-1);
            margin-top: -36px;
            position: relative;
            z-index: 2;
        }
        .hp-step-num {
            width: 30px; height: 30px; border-radius: 8px; background: var(--alice-blue);
            color: var(--midnight-green); font-family: var(--ff-oswald); font-weight: 700;
            display: inline-flex; align-items: center; justify-content: center; font-size: 15px; flex-shrink: 0;
        }
        .hp-cookie-box {
            padding: 18px 20px; border-radius: 12px; background: var(--alice-blue);
            border: 1px solid rgba(8, 82, 45, 0.1);
        }
        .hp-footer {
            background-color: var(--midnight-green); color: rgba(255,255,255,0.82);
            padding: 36px 0; margin-top: 64px;
        }
        .hp-footer a { color: rgba(255,255,255,0.85); text-decoration: none; }
        .hp-footer a:hover { color: var(--btn-bg-color); }
    </style>
</head>
<body class="hp-body min-h-screen flex flex-col justify-between">

    <!-- Public Header -->
    <header class="hp-header">
        <div class="hp-container hp-header-inner">
            <a href="/" class="hp-logo">
                <img src="/images/nis_logo.jpg" alt="NIS Hospital Crest" onerror="this.src='/favicon.svg'">
                <div>
                    <span class="hp-logo-text">NIS HOSPITAL</span>
                    <span class="hp-logo-sub">Medical Services</span>
                </div>
            </a>

            <ul class="hp-nav-list">
                <li><a href="/" class="hp-nav-link">Home</a></li>
                <li><a href="/about" class="hp-nav-link">About</a></li>
                <li><a href="/services" class="hp-nav-link">Clinical Services</a></li>
                <li><a href="/privacy-policy" class="hp-nav-link">Privacy Policy</a></li>
                <li><a href="/cookie-policy" class="hp-nav-link is-current">Cookie Policy</a></li>
            </ul>

            <a href="/login" id="portal-btn" class="hp-btn">
                <i data-lucide="lock" class="w-4 h-4"></i>
                <span>Access Portal</span>
            </a>
        </div>
    </header>

    <main class="flex-grow">
        <!-- Banner -->
        <section class="hp-banner">
            <div class="hp-banner-pattern"></div>
            <div class="hp-container relative z-10 max-w-4xl">
                <div class="text-xs font-semibold uppercase tracking-widest mb-3 flex items-center gap-2" style="color: rgba(255,255,255,0.72);">
                    <a href="/" style="color: var(--btn-bg-color); text-decoration:none;">Home</a>
                    <span>/</span>
                    <span>Cookie Policy</span>
                </div>
                <h1 class="hp-headline-lg mb-3">Cookie Policy</h1>
                <p class="text-sm sm:text-base max-w-2xl m-0" style="color: rgba(255,255,255,0.88);">
                    Explanation of how the Nigeria Immigration Service Hospital Management System (NIS-HMS) uses cookies, session tokens, and local storage to safeguard portal security and enhance user experience.
                </p>
                <p class="text-xs mt-3 m-0 font-mono" style="color: var(--btn-bg-color);">Last Updated: October 2026 &bull; Effective: Continuous</p>
            </div>
        </section>

        <!-- Policy Content -->
        <div class="hp-container max-w-4xl">
            <div class="hp-policy-card space-y-8 text-sm">
                <section class="space-y-3">
                    <h2 class="hp-headline-sm flex items-center gap-3">
                        <span class="hp-step-num">1</span>
                        What Are Cookies &amp; Web Storage?
                    </h2>
                    <p>
                        Cookies and browser local storage items are small, encrypted text strings placed on your device when you interact with the NIS Hospital Management System. They allow the application to identify authenticated medical personnel, verify session integrity, prevent Cross-Site Request Forgery (CSRF), and maintain clinical UI state across departments.
                    </p>
                </section>

                <section class="space-y-4 pt-6 border-t border-slate-200">
                    <h2 class="hp-headline-sm flex items-center gap-3">
                        <span class="hp-step-num">2</span>
                        Categories of Cookies Used in NIS-HMS
                    </h2>

                    <div class="space-y-3">
                        <div class="hp-cookie-box">
                            <div class="flex items-center justify-between gap-2 mb-1">
                                <strong style="color: var(--midnight-green);">Strictly Essential Security Cookies</strong>
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">Always Active</span>
                            </div>
                            <p class="text-xs m-0 leading-relaxed">
                                Required for signing in, managing multi-tier RBAC sessions, handling CSRF tokens (<code class="bg-white px-1.5 py-0.5 rounded font-mono">XSRF-TOKEN</code>), and preventing unauthorized session tampering.
                            </p>
                        </div>

                        <div class="hp-cookie-box">
                            <div class="flex items-center justify-between gap-2 mb-1">
                                <strong style="color: var(--midnight-green);">Functional &amp; Preference Storage</strong>
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-sky-100 text-sky-800">Functional</span>
                            </div>
                            <p class="text-xs m-0 leading-relaxed">
                                Stores UI preferences such as Dark Mode / Light Mode theme selections, notification badges, active patient lookup filters, and data consent acknowledgments.
                            </p>
                        </div>

                        <div class="hp-cookie-box">
                            <div class="flex items-center justify-between gap-2 mb-1">
                                <strong style="color: var(--midnight-green);">Clinical Telemetry &amp; Performance Monitoring</strong>
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800">Performance</span>
                            </div>
                            <p class="text-xs m-0 leading-relaxed">
                                Measures round-trip latency to the hospital server, helping IT administrators detect slow database response times or intermittent network connectivity across hospital branches.
                            </p>
                        </div>
                    </div>
                </section>

                <section class="space-y-3 pt-6 border-t border-slate-200">
                    <h2 class="hp-headline-sm flex items-center gap-3">
                        <span class="hp-step-num">3</span>
                        Managing Your Preferences
                    </h2>
                    <p>
                        You can manage or clear stored cookies through your browser settings at any time. Please note that disabling strictly necessary cookies will prevent you from signing in to the hospital workstation or accessing clinical dashboards.
                    </p>
                    <div>
                        <button type="button" onclick="localStorage.removeItem('nis_cookie_consent_choice'); alert('Your cookie preferences have been reset.'); window.location.href = '/';" class="px-4 py-2.5 rounded-lg text-xs font-bold border border-slate-300 bg-slate-100 hover:bg-slate-200 text-slate-800 transition cursor-pointer">
                            Reset Cookie Preferences
                        </button>
                    </div>
                </section>

                <section class="space-y-3 pt-6 border-t border-slate-200">
                    <h2 class="hp-headline-sm flex items-center gap-3">
                        <span class="hp-step-num">4</span>
                        Questions &amp; Assistance
                    </h2>
                    <p>
                        For technical questions regarding web security headers or cookie practices, contact the <strong style="color: var(--space-cadet);">NIS Medical Services ICT &amp; Systems Administration Unit</strong> at <strong style="color: var(--midnight-green);">medical@immigration.gov.ng</strong>.
                    </p>
                </section>

                <div class="pt-6 border-t border-slate-200 flex flex-wrap items-center justify-between gap-4">
                    <a href="/" class="hp-btn">
                        <i data-lucide="arrow-left" class="w-4 h-4"></i>
                        <span>Return to Landing Page</span>
                    </a>
                    <a href="/privacy-policy" class="text-sm font-bold underline" style="color: var(--midnight-green);">
                        View Privacy Policy &rarr;
                    </a>
                </div>
            </div>
        </div>
    </main>

    <footer class="hp-footer text-xs">
        <div class="hp-container flex flex-col sm:flex-row items-center justify-between gap-3">
            <p class="m-0">&copy; 2026 Nigeria Immigration Service Hospital | All Rights Reserved.</p>
            <div class="flex items-center gap-4">
                <a href="/">Home</a>
                <span>&bull;</span>
                <a href="/privacy-policy">Privacy Policy</a>
                <span>&bull;</span>
                <a href="/cookie-policy">Cookie Policy</a>
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const token = localStorage.getItem('nis_hms_token');
            const btn = document.getElementById('portal-btn');
            if (token && btn) {
                btn.innerHTML = `<i data-lucide="layout-dashboard" class="w-4 h-4"></i><span>Go to Dashboard</span>`;
                btn.href = '/dashboard';
            }
            if (window.lucide) lucide.createIcons();
        });
    </script>
    <script src="/assets/support-chat.js"></script>
</body>
</html>
