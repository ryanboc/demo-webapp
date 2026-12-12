<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="light">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="color-scheme" content="light dark" />
    <meta name="theme-color" content="#f8fafc" media="(prefers-color-scheme: light)" />
    <meta name="theme-color" content="#0f172a" media="(prefers-color-scheme: dark)" />
    <script>
      // Apply the saved/system theme before first paint to avoid a light-mode flash.
      (function () {
        try {
          var t = localStorage.getItem('theme') ||
            (window.matchMedia && matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
          document.documentElement.setAttribute('data-theme', t);
        } catch (e) {}
      })();
    </script>
    <title>{{ config('portfolio.name', 'Portfolio') }} — Remote Laravel Developer & Linux Sysadmin</title>
    <meta name="description" content="Senior remote Laravel developer and Linux systems administrator with 15+ years’ experience. Laravel upgrades, API and hardware integrations, server hardening and ongoing support." />
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&family=JetBrains+Mono:wght@400;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="icon" href="{{ asset('favicon.ico') }}">

    <meta property="og:type" content="website">
    <meta property="og:title" content="Ryan Boc — Laravel Developer & Linux Systems Administrator">
    <meta property="og:description" content="Production Laravel systems, barcode traceability, APIs, reporting and Linux infrastructure.">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset(ltrim(config('portfolio.photo', '/img/8053598.jpeg'), '/')) }}">

        <link
            rel="icon"
            type="image/png"
            sizes="32x32"
            href="{{ asset('img/favicon-32x32.png') }}"
        >

        <link
            rel="icon"
            type="image/png"
            sizes="192x192"
            href="{{ asset('img/favicon-192x192.png') }}"
        >

        <link
            rel="apple-touch-icon"
            sizes="180x180"
            href="{{ asset('img/apple-touch-icon.png') }}"
        >

    <meta name="twitter:card" content="summary">

    <script type="application/ld+json">
    {!! json_encode([
        '@'.'context' => 'https://schema.org',
        '@type' => 'Person',
        'name' => config('portfolio.name'),
        'jobTitle' => config('portfolio.headline'),
        'url' => url('/'),
        'image' => asset(ltrim(config('portfolio.photo', '/img/8053598.jpeg'), '/')),
        'address' => ['@type' => 'PostalAddress', 'addressRegion' => 'QLD', 'addressCountry' => 'AU'],
        'knowsAbout' => ['Laravel', 'PHP', 'MySQL', 'REST APIs', 'Linux system administration', 'Nginx', 'GS1 barcodes', 'Warehouse traceability'],
        'sameAs' => array_values(array_filter([config('portfolio.linkedin'), config('portfolio.github')])),
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}
    </script>

    <style>
      :root,
      html[data-theme="light"] {
        color-scheme: light;
        --font-main: "Inter", system-ui, sans-serif;
        --font-mono: "JetBrains Mono", monospace;
        --container: 1200px;
        --radius: 14px;
        --space-lg: 88px;
        --space-xl: 104px;
        --bg: #f8fafc;
        --bg-alt: #f1f5f9;
        --bg-card: #ffffff;
        --fg: #0f172a;
        --muted: #475569;
        --muted-2: #64748b;
        --border: #dbe3ee;
        --brand: #2563eb;
        --brand-hover: #1d4ed8;
        --shadow-sm: 0 2px 8px rgba(15, 23, 42, 0.08);
        --shadow-md: 0 14px 30px rgba(15, 23, 42, 0.12);
        --shadow-lg: 0 24px 60px rgba(15, 23, 42, 0.14);
        --modal-background: #ffffff;
        --modal-panel: #f6f8fb;
        --modal-text: #172033;
        --modal-muted: #526072;
        --modal-border: #dce2ea;
        --modal-backdrop: rgba(15, 23, 42, 0.55);
      }

      html[data-theme="dark"] {
        color-scheme: dark;
        --bg: #0f172a;
        --bg-alt: #1e293b;
        --bg-card: #1e293b;
        --fg: #f8fafc;
        --muted: #cbd5e1;
        --muted-2: #94a3b8;
        --border: #334155;
        --brand: #3b82f6;
        --brand-hover: #60a5fa;
        --shadow-sm: 0 2px 8px rgba(0, 0, 0, 0.18);
        --shadow-md: 0 14px 30px rgba(0, 0, 0, 0.25);
        --shadow-lg: 0 24px 60px rgba(0, 0, 0, 0.32);
        --modal-background: #172235;
        --modal-panel: #111b2c;
        --modal-text: #f1f5f9;
        --modal-muted: #b5c0d0;
        --modal-border: #334155;
        --modal-backdrop: rgba(3, 10, 24, 0.82);
      }

      /* Global Reset */
      * { box-sizing: border-box; margin: 0; padding: 0; }
      html { scroll-behavior: smooth; }

      body {
        font-family: var(--font-main);
        background: var(--bg);
        color: var(--fg);
        line-height: 1.6;
        transition: background 0.3s, color 0.3s;
      }

      a { text-decoration: none; color: inherit; transition: color 0.2s; }
      ul { list-style: none; }

      .container {
        width: min(var(--container), calc(100% - 40px));
        margin: 0 auto;
      }

      /* === Typography === */
      h1, h2, h3 { line-height: 1.1; font-weight: 800; letter-spacing: -0.02em; color: var(--fg); }
      h1 { font-size: clamp(2rem, 5vw, 3.5rem); }
      h2 { font-size: clamp(1.5rem, 3vw, 2.25rem); margin-bottom: 10px; }
      p { color: var(--muted); margin-bottom: 20px; font-size: 1.05rem; }
      
      .text-mono { font-family: var(--font-mono); }
      .text-brand { color: var(--brand); }

      /* === Buttons === */
      .btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 12px 24px;
        border-radius: var(--radius);
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
        border: 1px solid transparent;
        font-family: inherit;
        font-size: 0.95rem;
        line-height: 1.2;
      }
      button { font-family: inherit; }
      .btn-primary { background: var(--brand); color: white; box-shadow: var(--shadow-sm); }
      .btn-primary:hover { background: var(--brand-hover); transform: translateY(-1px); }
      
      .btn-outline { border-color: var(--border); background: transparent; color: var(--fg); }
      .btn-outline:hover { border-color: var(--muted); background: var(--bg-alt); }
      
      .btn-sm { padding: 8px 16px; font-size: 0.85rem; }

      /* === Header === */
      .site-header {
        position: sticky; top: 0; z-index: 100;
        background: rgba(255, 255, 255, 0.85);
        backdrop-filter: blur(12px);
        border-bottom: 1px solid var(--border);
      }
      [data-theme="dark"] .site-header { background: rgba(15, 23, 42, 0.85); }
      
      .nav-inner { display: flex; justify-content: space-between; align-items: center; height: 70px; }
      .logo { font-weight: 800; font-size: 1.25rem; display: flex; align-items: center; gap: 8px; }
      
      .nav-links { display: flex; gap: 30px; }
      .nav-links a { font-weight: 500; font-size: 0.95rem; color: var(--muted); }
      .nav-links a:hover { color: var(--brand); }
      
      @media (max-width: 768px) { .nav-links { display: none; } }

      /* === Hero Section (Dot Pattern) === */
      @keyframes hero-aurora {
        0%, 100% { background-position: 50% 0%, 0 0; }
        50% { background-position: 58% 42px, 12px 18px; }
      }

      @keyframes ambient-flow {
        0%, 100% { background-position: 0 0, 50% 0; }
        50% { background-position: 30px 36px, 38% 100%; }
      }

      @keyframes profile-sheen {
        0%, 18% { background-position: 180% 0; }
        62%, 100% { background-position: -80% 0; }
      }

      @keyframes accent-sweep {
        0%, 100% { transform: scaleX(0.58); opacity: 0.55; }
        50% { transform: scaleX(1); opacity: 1; }
      }

      .hero {
        padding: var(--space-xl) 0;
        background-image:
          radial-gradient(ellipse at 78% 24%, color-mix(in srgb, var(--brand) 13%, transparent), transparent 42%),
          radial-gradient(var(--muted-2) 1px, transparent 1px);
        background-size: 145% 150%, 30px 30px;
        background-position: 50% 0, 0 0;
        animation: hero-aurora 9s ease-in-out infinite;
        border-bottom: 1px solid var(--border);
        will-change: background-position;
      }

      .hero-grid { display: grid; grid-template-columns: 1.2fr 0.8fr; gap: var(--space-lg); align-items: center; }
      
      .status-pill {
        display: inline-flex; align-items: center; gap: 8px;
        padding: 6px 12px; border-radius: 50px;
        background: var(--bg-card); border: 1px solid var(--border);
        font-size: 0.85rem; font-weight: 600; color: var(--muted);
        margin-bottom: 24px; box-shadow: var(--shadow-sm);
      }
      .dot { width: 8px; height: 8px; background: #22c55e; border-radius: 50%; box-shadow: 0 0 0 2px rgba(34, 197, 94, 0.2); }

      /* Profile Card */
      .profile-card {
        position: relative;
        isolation: isolate;
        background: var(--bg-card); border: 1px solid var(--border);
        padding: 30px; border-radius: var(--radius);
        box-shadow: var(--shadow-lg), 0 0 28px color-mix(in srgb, var(--brand) 18%, transparent);
        text-align: center;
      }
      .profile-card::after {
        position: absolute;
        inset: -2px;
        border-radius: inherit;
        content: "";
        pointer-events: none;
      }
      .profile-card::after {
        z-index: 0;
        background: linear-gradient(112deg, transparent 34%, color-mix(in srgb, white 32%, transparent) 48%, transparent 62%);
        background-size: 240% 100%;
        animation: profile-sheen 7s ease-in-out infinite;
      }
      .profile-card > * { position: relative; z-index: 1; }
      .profile-image {
        width: 100px; height: 100px; border-radius: 50%;
        display: block; margin: 0 auto 20px; object-fit: cover;
        border: 4px solid var(--bg-alt);
      }
      .profile-stats {
        display: flex; justify-content: space-around;
        margin-top: 20px; padding-top: 20px;
        border-top: 1px solid var(--border);
        gap: 16px;
      }
      .profile-stat { flex: 1; }
      .profile-stat strong { display: block; font-size: 1.1rem; color: var(--fg); }
      .profile-stat span { display: block; font-size: 0.72rem; text-transform: uppercase; color: var(--muted-2); letter-spacing: 0.08em; font-weight: 600; }

      /* === Projects (Grid) === */
      .section { padding: var(--space-lg) 0; }
      main > section:not(.hero),
      footer {
        position: relative;
        isolation: isolate;
        overflow: hidden;
      }
      main > section:not(.hero)::before,
      footer::before {
        position: absolute;
        inset: 0;
        z-index: 0;
        content: "";
        pointer-events: none;
        opacity: 0.78;
        background-image:
          radial-gradient(circle, color-mix(in srgb, var(--brand) 38%, transparent) 1px, transparent 1.5px),
          radial-gradient(circle at 78% 52%, color-mix(in srgb, var(--brand) 28%, transparent) 0, transparent 42%);
        background-repeat: repeat, no-repeat;
        background-size: 34px 34px, 145% 145%;
        background-position: 0 0, 50% 0;
        animation: ambient-flow 10s ease-in-out infinite;
      }
      main > section:nth-of-type(3n + 1)::before { animation-delay: -7s; }
      main > section:nth-of-type(3n + 2)::before { animation-delay: -15s; }
      main > section:not(.hero) > *,
      footer > * { position: relative; z-index: 1; }
      html.reveal-ready [data-reveal] {
        opacity: 0;
        transition: opacity 800ms ease, transform 800ms cubic-bezier(0.2, 0.75, 0.25, 1);
        transition-delay: var(--reveal-delay, 0ms);
        will-change: opacity, transform;
      }
      html.reveal-ready [data-reveal="left"] { transform: translate3d(-64px, 0, 0); }
      html.reveal-ready [data-reveal="right"] { transform: translate3d(64px, 0, 0); }
      html.reveal-ready [data-reveal="up"] { transform: translate3d(0, 42px, 0); }
      html.reveal-ready [data-reveal].is-revealed { opacity: 1; transform: translate3d(0, 0, 0); }
      .section-header { display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 40px; }
      .section-header h2::after,
      #services h2::after,
      #process h2::after,
      #stack h2::after,
      #contact h2::after {
        display: block;
        width: 54px;
        height: 3px;
        margin-top: 12px;
        border-radius: 99px;
        content: "";
        background: linear-gradient(90deg, var(--brand), #38bdf8, #a78bfa);
        transform-origin: left center;
        animation: accent-sweep 3.6s ease-in-out infinite;
      }
      
      .grid-4 {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
      }

      /* Make the 4 columns responsive */
      @media (max-width: 1100px) {
        .grid-4 {
          grid-template-columns: repeat(2, 1fr); /* 2 columns on laptops/tablets */
        }
      }

      @media (max-width: 600px) {
        .grid-4 {
          grid-template-columns: 1fr; /* 1 column on mobile */
        }
      }
      
      .card {
        background: var(--bg-card); border: 1px solid var(--border);
        border-radius: var(--radius); overflow: hidden;
        transition: transform 0.2s, box-shadow 0.2s;
        height: 100%; display: flex; flex-direction: column;
      }
      .card:hover { transform: translateY(-5px); box-shadow: var(--shadow-md); border-color: var(--brand); }

      /* Terminal Thumbnails */
      .terminal-thumb {
        height: 160px; background: #1e293b; /* Dark bg always */
        display: flex; align-items: center; justify-content: center;
        flex-direction: column; border-bottom: 1px solid var(--border);
        font-family: var(--font-mono); color: #94a3b8;
      }
      .terminal-thumb i { font-size: 3rem; margin-bottom: 10px; color: #e2e8f0; }
      .terminal-thumb span { font-size: 0.9rem; background: rgba(255,255,255,0.1); padding: 2px 8px; border-radius: 4px; }

      .card-body { padding: 24px; flex: 1; display: flex; flex-direction: column; }
      .card-body h3 { font-size: 1.25rem; margin-bottom: 12px; }
      
      .tags { display: flex; gap: 8px; flex-wrap: wrap; margin-top: auto; }
      .tag {
        font-size: 0.75rem; padding: 4px 10px; border-radius: 6px;
        background: var(--bg-alt); border: 1px solid var(--border);
        color: var(--muted); font-family: var(--font-mono); font-weight: 600;
      }

      /* === Services (Split) === */
      .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 40px; }
      .service-item {
        position: relative;
        padding: 20px;
        border: 1px solid var(--border);
        border-radius: var(--radius);
        background: color-mix(in srgb, var(--bg-card) 72%, transparent);
      }
      .service-item ul { margin-top: 16px; }
      .service-item li { margin-bottom: 10px; display: flex; align-items: center; gap: 10px; color: var(--muted); }
      .service-item li i { color: var(--brand); font-size: 0.8rem; }

      /* === Tech Stack (Pills) === */
      .stack-container {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 12px;
        max-width: 920px;
        margin: 28px auto 0;
      }
      .stack-pill {
        display: flex; align-items: center; gap: 8px;
        padding: 8px 16px; background: var(--bg-card);
        border: 1px solid var(--border); border-radius: 8px;
        font-weight: 500; color: var(--fg);
        transition: transform 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
      }
      .stack-pill i { color: var(--muted); }
      .stack-pill:hover { transform: translateY(-3px); border-color: var(--brand); box-shadow: var(--shadow-sm); }

      /* === Contact Form === */
      .contact-box {
        background: var(--bg-card); border: 1px solid var(--border);
        border-radius: var(--radius); padding: 40px;
        display: grid; grid-template-columns: 1fr 1.5fr; gap: 60px;
      }
      
      input, textarea {
        width: 100%; padding: 12px; margin-bottom: 16px;
        background: var(--bg-alt); border: 1px solid var(--border);
        border-radius: 8px; color: var(--fg); font-family: inherit;
        transition: border-color 0.2s;
      }
      input:focus, textarea:focus { outline: none; border-color: var(--brand); box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1); }

      /* === Footer === */
      footer { border-top: 1px solid var(--border); padding: 40px 0; background: var(--bg-alt); color: var(--muted); font-size: 0.9rem; margin-top: var(--space-xl); }

      /* === Mobile Tweak === */
      @media (max-width: 900px) {
        .hero-grid, .grid-2, .contact-box { grid-template-columns: 1fr; gap: 30px; }
      }

      /* === Utilities === */
      .toast {
        position: fixed; bottom: 20px; left: 50%; transform: translateX(-50%) translateY(20px);
        background: #1e293b; color: #fff; padding: 10px 20px; border-radius: 50px;
        opacity: 0; pointer-events: none; transition: 0.3s; z-index: 200; font-size: 0.9rem;
      }
      .toast.show { opacity: 1; transform: translateX(-50%) translateY(0); }

      .grid-3 {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 24px;
    }

    .grid-3 > .case-study-trigger {
        display: block;
        min-width: 0;
        color: inherit;
        text-decoration: none;
    }

    .grid-3 .card {
        height: 100%;
        display: flex;
        flex-direction: column;
        overflow: hidden;
    }

    .grid-3 .card-body {
        display: flex;
        flex: 1;
        flex-direction: column;
    }

    .grid-3 .tags {
        margin-top: auto;
        padding-top: 20px;
    }

    .case-study-link {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-top: 18px;
        color: var(--brand);
        font-size: 0.9rem;
        font-weight: 700;
    }

    .case-study-link i {
        font-size: 0.75rem;
        transition: transform 0.2s ease;
    }

    .case-study-trigger:hover .case-study-link i {
        transform: translateX(4px);
    }

    @media (max-width: 992px) {
        .grid-3 {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 700px) {
        .grid-3 {
            grid-template-columns: 1fr;
        }
    }
    .case-study-trigger {
    display: block;
    width: 100%;
    min-width: 0;
    padding: 0;
    border: 0;
    background: transparent;
    color: inherit;
    font: inherit;
    text-align: left;
    cursor: pointer;
    }

    .case-study-trigger .card {
        height: 100%;
    }

    .case-study-trigger:focus-visible {
        border-radius: 14px;
        outline: 3px solid var(--brand);
        outline-offset: 4px;
    }

    .case-study-modal {
        position: fixed;
        inset: 0;
        width: min(960px, calc(100% - 32px));
        max-height: calc(100vh - 40px);
        margin: auto;
        padding: 0;
        border: 1px solid var(--modal-border);
        border-radius: 18px;
        background: var(--modal-background);
        color: var(--modal-text);
        box-shadow: 0 30px 80px rgba(0, 0, 0, 0.35);
        overflow: hidden;
        z-index: 1000;
    }

    .case-study-modal[open] {
        animation: modal-in 0.2s ease-out;
    }

    .case-study-modal::backdrop {
        background: var(--modal-backdrop);
        backdrop-filter: blur(6px);
    }

    .case-study-modal-container {
        max-height: calc(100vh - 40px);
        overflow-y: auto;
        overscroll-behavior: contain;
    }

    .case-study-modal-header {
        position: sticky;
        top: 0;
        z-index: 2;
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 24px;
        padding: 28px 32px;
        background: var(--modal-background);
        border-bottom: 1px solid var(--modal-border);
    }

    .case-study-modal-header h2 {
        margin: 8px 0 0;
        font-size: clamp(1.6rem, 4vw, 2.3rem);
        line-height: 1.2;
        color: var(--modal-text);
    }

    .case-study-category {
        color: var(--brand);
        font-family: var(--font-mono);
        font-size: 0.8rem;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
    }

    .case-study-close {
        display: grid;
        width: 42px;
        height: 42px;
        flex: 0 0 auto;
        place-items: center;
        border: 1px solid var(--modal-border);
        border-radius: 10px;
        background: transparent;
        color: var(--modal-text);
        cursor: pointer;
        transition: background 0.2s, border-color 0.2s, color 0.2s;
    }

    .case-study-close:hover {
        border-color: var(--brand);
        background: var(--modal-panel);
        color: var(--brand);
    }

    .case-study-close:focus-visible {
        outline: 3px solid color-mix(in srgb, var(--brand) 35%, transparent);
        outline-offset: 2px;
    }

    .case-study-modal-body {
        padding: 32px;
    }

    .case-study-summary {
        max-width: 800px;
        margin: 0;
        color: var(--modal-muted);
        font-size: 1.05rem;
        line-height: 1.75;
    }

    .case-study-modal-tags {
        margin: 24px 0 32px;
    }

    .case-study-content-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
        margin-bottom: 20px;
    }

    .case-study-modal-body > .case-study-content-section + .case-study-content-section {
        margin-top: 20px;
    }

    .case-study-content-section {
        padding: 24px;
        border-radius: 14px;
        background: var(--modal-panel);
        border: 1px solid var(--modal-border);
    }

    .case-study-content-section p {
        margin: 0;
        color: var(--modal-muted);
        line-height: 1.7;
    }

    .case-study-section-heading {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 14px;
    }

    .case-study-section-heading i {
        color: var(--brand);
    }

    .case-study-section-heading h3 {
        margin: 0;
        font-size: 1rem;
        color: var(--modal-text);
    }

    .case-study-feature-list {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px 24px;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .case-study-feature-list li {
        position: relative;
        padding-left: 24px;
        color: var(--modal-muted);
        line-height: 1.55;
    }

    .case-study-feature-list li::before {
        position: absolute;
        top: 0;
        left: 0;
        color: var(--brand);
        content: "✓";
        font-weight: 700;
    }

    .case-study-outcome {
        margin-top: 20px;
        border-color: color-mix(in srgb, var(--brand) 40%, var(--modal-border));
    }

    .case-study-note {
        margin-top: 20px;
        padding: 16px 18px;
        border: 1px solid var(--modal-border);
        border-radius: 12px;
        background: color-mix(in srgb, var(--brand) 7%, var(--modal-background));
    }

    .case-study-note p { margin: 0; color: var(--modal-muted); font-size: 0.9rem; }
    .case-study-note i { margin-right: 8px; color: var(--brand); }

    .case-study-confidentiality {
        margin: 12px 0 0;
        color: var(--modal-muted);
        font-size: 0.8rem;
        line-height: 1.6;
        text-align: center;
    }

    .case-study-confidentiality i {
        margin-right: 6px;
    }

    body.modal-open {
        overflow: hidden;
    }

    @keyframes modal-in {
        from { opacity: 0; transform: translateY(14px) scale(0.985); }
        to { opacity: 1; transform: translateY(0) scale(1); }
    }

    @media (prefers-reduced-motion: reduce) {
        html { scroll-behavior: auto; }
        *, *::before, *::after { scroll-behavior: auto !important; transition-duration: 0.01ms !important; animation: none !important; }
        html.reveal-ready [data-reveal] { opacity: 1; transform: none; transition: none; }
    }

    @media (max-width: 700px) {
        .case-study-modal {
            width: calc(100% - 20px);
            max-height: calc(100vh - 20px);
        }

        .case-study-modal-container {
            max-height: calc(100vh - 20px);
        }

        .case-study-modal-header,
        .case-study-modal-body {
            padding: 22px;
        }

        .case-study-content-grid,
        .case-study-feature-list {
            grid-template-columns: 1fr;
        }
    }

    /* === Hero eyebrow / trust strip === */
    .hero-eyebrow {
        display: block; margin-bottom: 14px;
        font-family: var(--font-mono); font-size: 0.85rem; font-weight: 700;
        letter-spacing: 0.06em; text-transform: uppercase; color: var(--brand);
    }
    .hero .lead { margin-top: 20px; font-size: 1.15rem; max-width: 640px; }
    .trust-list { display: flex; flex-wrap: wrap; gap: 10px 22px; margin-top: 26px; }
    .trust-list li { display: flex; align-items: center; gap: 8px; font-size: 0.92rem; font-weight: 600; color: var(--fg); }
    .trust-list i { color: #22c55e; }

    /* === Offers === */
    .section-intro { max-width: 680px; }
    .offer-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 20px; margin-top: 36px; }
    .offer {
        display: flex; flex-direction: column;
        padding: 26px; border: 1px solid var(--border); border-radius: var(--radius);
        background: var(--bg-card); box-shadow: var(--shadow-sm);
        transition: transform 0.2s, border-color 0.2s, box-shadow 0.2s;
    }
    .offer:hover { transform: translateY(-4px); border-color: var(--brand); box-shadow: var(--shadow-md); }
    .offer-icon {
        display: grid; place-items: center; width: 44px; height: 44px; margin-bottom: 16px;
        border-radius: 10px; color: var(--brand);
        background: color-mix(in srgb, var(--brand) 12%, transparent);
    }
    .offer h3 { font-size: 1.2rem; margin-bottom: 10px; }
    .offer p { font-size: 0.98rem; margin-bottom: 14px; }
    .offer ul { margin-bottom: 18px; }
    .offer li { display: flex; gap: 10px; margin-bottom: 8px; color: var(--muted); font-size: 0.95rem; }
    .offer li i { margin-top: 6px; color: var(--brand); font-size: 0.75rem; }
    .offer-fit {
        margin-top: auto; padding-top: 14px; border-top: 1px dashed var(--border);
        font-size: 0.88rem; color: var(--muted-2);
    }
    .offer-fit strong { color: var(--fg); }

    /* === How I work === */
    .process-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 20px; margin-top: 36px; counter-reset: step; }
    .process-step {
        position: relative; padding: 24px; border: 1px solid var(--border);
        border-radius: var(--radius); background: var(--bg-card);
    }
    .process-step::before {
        counter-increment: step; content: "0" counter(step);
        display: block; margin-bottom: 10px;
        font-family: var(--font-mono); font-weight: 700; color: var(--brand);
    }
    .process-step h3 { font-size: 1.05rem; margin-bottom: 8px; }
    .process-step p { margin: 0; font-size: 0.93rem; }
    .remote-facts { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 20px; margin-top: 20px; }
    .remote-fact {
        display: flex; gap: 14px; align-items: flex-start; padding: 20px;
        border: 1px solid var(--border); border-radius: var(--radius);
        background: color-mix(in srgb, var(--bg-card) 72%, transparent);
    }
    .remote-fact i { margin-top: 4px; color: var(--brand); font-size: 1.1rem; }
    .remote-fact strong { display: block; color: var(--fg); margin-bottom: 4px; }
    .remote-fact span { color: var(--muted); font-size: 0.93rem; }
    @media (max-width: 1000px) {
        .process-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .remote-facts { grid-template-columns: 1fr; }
    }
    @media (max-width: 700px) {
        .offer-grid, .process-grid { grid-template-columns: 1fr; }
    }

    /* === Contact extras === */
    label { display: block; margin-bottom: 6px; font-size: 0.9rem; font-weight: 600; color: var(--fg); }
    select {
        width: 100%; padding: 12px; margin-bottom: 16px;
        background: var(--bg-alt); border: 1px solid var(--border);
        border-radius: 8px; color: var(--fg); font-family: inherit;
    }
    select:focus { outline: none; border-color: var(--brand); box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1); }
    .hp-field { position: absolute; left: -9999px; width: 1px; height: 1px; overflow: hidden; }
    .contact-points { margin-top: 24px; }
    .contact-points li { display: flex; gap: 10px; margin-bottom: 10px; color: var(--muted); }
    .contact-points i { margin-top: 5px; color: var(--brand); }

    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr; 
        gap: 20px;
    }

    /* Add this to your mobile media query */
    @media (max-width: 900px) {
        .form-grid {
            grid-template-columns: 1fr; /* Stacks Name and Email vertically on phones */
            row-gap: 0; /* inputs already carry a bottom margin */
        }
    }

    /* =========================================================
       Mobile & UX refinements
       ========================================================= */

    /* Reveal animations translate content sideways: never let that create horizontal scroll. */
    html, body { overflow-x: clip; }
    body { -webkit-text-size-adjust: 100%; text-rendering: optimizeLegibility; }

    /* Anchor links land below the sticky header instead of under it. */
    main section[id] { scroll-margin-top: 78px; }

    :focus-visible { outline: 3px solid color-mix(in srgb, var(--brand) 55%, transparent); outline-offset: 2px; }

    .skip-link {
        position: absolute; left: 12px; top: -60px; z-index: 300;
        padding: 10px 16px; border-radius: 8px;
        background: var(--brand); color: #fff; font-weight: 700;
    }
    .skip-link:focus { top: 12px; }

    /* Header actions + active link state */
    .nav-actions { display: flex; align-items: center; gap: 10px; }
    .nav-links a { position: relative; }
    .nav-links a.is-active { color: var(--fg); }
    .nav-links a.is-active::after {
        position: absolute; left: 0; right: 0; bottom: -6px; height: 2px;
        border-radius: 2px; background: var(--brand); content: "";
    }

    /* Mobile menu toggle (hidden on desktop) */
    .menu-toggle { display: none; width: 40px; height: 38px; padding: 0; justify-content: center; }
    .menu-toggle .bars { position: relative; display: block; width: 18px; height: 2px; border-radius: 2px; background: currentColor; transition: background 0.2s; }
    .menu-toggle .bars::before,
    .menu-toggle .bars::after {
        position: absolute; left: 0; width: 18px; height: 2px; border-radius: 2px;
        background: currentColor; content: ""; transition: transform 0.25s ease;
    }
    .menu-toggle .bars::before { top: -6px; }
    .menu-toggle .bars::after { top: 6px; }
    .menu-toggle[aria-expanded="true"] .bars { background: transparent; }
    .menu-toggle[aria-expanded="true"] .bars::before { transform: translateY(6px) rotate(45deg); }
    .menu-toggle[aria-expanded="true"] .bars::after { transform: translateY(-6px) rotate(-45deg); }

    .mobile-menu {
        display: none;
        border-top: 1px solid var(--border);
        background: var(--bg-card);
        box-shadow: var(--shadow-md);
    }
    .mobile-menu nav { display: grid; padding: 8px 0 16px; }
    .mobile-menu nav a {
        display: flex; align-items: center; justify-content: space-between;
        min-height: 48px; padding: 0 4px;
        border-bottom: 1px solid var(--border);
        font-weight: 600; color: var(--fg);
    }
    .mobile-menu nav a i { color: var(--muted-2); font-size: 0.8rem; }
    .mobile-menu .mobile-menu-cta { display: grid; gap: 10px; padding: 4px 0 18px; }
    .mobile-menu .btn { justify-content: center; min-height: 48px; }

    @media (max-width: 768px) {
        .menu-toggle { display: inline-flex; }
        .site-header.menu-open .mobile-menu { display: block; animation: menu-in 0.18s ease-out; }
    }
    @keyframes menu-in { from { opacity: 0; transform: translateY(-6px); } to { opacity: 1; transform: none; } }

    /* Hero meta row */
    .hero-actions { display: flex; gap: 16px; margin-top: 30px; flex-wrap: wrap; }
    .hero-meta {
        display: flex; gap: 12px 20px; align-items: center; flex-wrap: wrap;
        margin-top: 40px; font-size: 0.9rem; color: var(--muted-2);
    }
    .hero-meta a:hover { color: var(--brand); }
    .local-time { font-variant-numeric: tabular-nums; }

    /* Contact form feedback */
    .form-status { display: none; margin-top: 14px; padding: 12px 14px; border-radius: 10px; font-size: 0.93rem; font-weight: 600; }
    .form-status.is-success { display: block; color: #166534; background: #dcfce7; border: 1px solid #86efac; }
    .form-status.is-error { display: block; color: #991b1b; background: #fee2e2; border: 1px solid #fca5a5; }
    .field-error { display: block; margin: -10px 0 14px; color: #dc2626; font-size: 0.85rem; font-weight: 600; }
    [data-theme="dark"] .field-error { color: #f87171; }
    input[aria-invalid="true"], textarea[aria-invalid="true"] { border-color: #dc2626; }
    .email-row { display: flex; gap: 10px; }
    .email-row input { margin: 0; flex: 1; min-width: 0; }

    .footer-inner { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px; }
    .footer-links { display: flex; gap: 20px; flex-wrap: wrap; }

    /* Touch devices: no sticky hover lifts, comfortable tap targets. */
    @media (hover: none) {
        .card:hover, .offer:hover, .stack-pill:hover, .btn-primary:hover { transform: none; }
    }
    @media (pointer: coarse) {
        .btn { min-height: 44px; }
        .btn-sm { min-height: 40px; }
    }

    /* Grid children must be allowed to shrink below their min-content width. */
    .hero-grid > *, .grid-2 > *, .contact-box > *, .form-grid > * { min-width: 0; }

    /* Tablet */
    @media (max-width: 900px) {
        .hero-grid, .grid-2, .contact-box { grid-template-columns: minmax(0, 1fr); }
        .hero-grid { gap: 40px; }
        .profile-card { max-width: 520px; width: 100%; margin: 0 auto; }
    }

    /* Phones */
    @media (max-width: 700px) {
        :root, html[data-theme="light"], html[data-theme="dark"] { --space-lg: 56px; --space-xl: 64px; }
        .container { width: calc(100% - 32px); }
        p { font-size: 1rem; }
        h1 { font-size: clamp(1.9rem, 8.4vw, 2.5rem); }
        .hero { padding: 40px 0 48px; }
        .hero .lead { font-size: 1.05rem; }
        .status-pill { font-size: 0.78rem; margin-bottom: 18px; }
        .hero-eyebrow { font-size: 0.75rem; }
        .hero-meta { margin-top: 28px; }
        .section-header { flex-direction: column; align-items: flex-start; gap: 16px; margin-bottom: 28px; }
        .terminal-thumb { height: 104px; }
        .terminal-thumb i { font-size: 2.1rem; margin-bottom: 8px; }
        .card-body { padding: 20px; }
        .card-body p { margin-bottom: 14px; }
        .offer { padding: 22px; }
        .offer-grid, .process-grid { margin-top: 26px; gap: 14px; }
        .remote-facts { gap: 14px; }
        .contact-box { padding: 22px; gap: 28px; }
        .stack-pill { padding: 7px 12px; font-size: 0.92rem; }
        .profile-card { padding: 24px 18px; }
        .profile-stats { gap: 8px; }
        .profile-stat span { font-size: 0.66rem; letter-spacing: 0.04em; }
        footer { margin-top: 0; padding: 28px 0 calc(28px + env(safe-area-inset-bottom)); }
        .footer-inner { flex-direction: column; align-items: flex-start; }

        /* Shorter reveal travel so motion stays subtle on small screens. */
        html.reveal-ready [data-reveal="left"] { transform: translate3d(-24px, 0, 0); }
        html.reveal-ready [data-reveal="right"] { transform: translate3d(24px, 0, 0); }
        html.reveal-ready [data-reveal="up"] { transform: translate3d(0, 24px, 0); }

        /* Save battery: stop the continuous background animations on phones. */
        .hero, main > section:not(.hero)::before, footer::before { animation: none; }
    }

    @media (max-width: 520px) {
        .hero-actions { flex-direction: column; gap: 12px; }
        .hero-actions .btn { width: 100%; justify-content: center; }
        .nav-actions .hire-btn { display: none; } /* the menu carries the CTA on small phones */
        .logo { font-size: 1.1rem; }
    }

    /* Stop iOS Safari zooming the page when a field is focused (needs >= 16px). */
    input, textarea, select { font-size: 16px; }

    /* Case study dialog: full-height sheet on phones, dynamic viewport units for mobile browsers. */
    .case-study-modal, .case-study-modal-container { max-height: calc(100dvh - 40px); }
    @media (max-width: 700px) {
        .case-study-modal {
            width: 100%; max-width: 100%;
            height: 100dvh; max-height: 100dvh;
            margin: 0; border: 0; border-radius: 0;
        }
        .case-study-modal-container { height: 100%; max-height: 100dvh; }
        .case-study-modal-header { padding: 16px 18px; padding-top: calc(16px + env(safe-area-inset-top)); }
        .case-study-modal-body { padding: 18px 18px calc(28px + env(safe-area-inset-bottom)); }
        .case-study-content-section { padding: 18px; }
        .case-study-modal-tags { margin: 18px 0 22px; }
    }

        </style>
      </head>

      <body>
        <a class="skip-link" href="#main">Skip to content</a>

        <header class="site-header" id="siteHeader">
          <div class="container nav-inner">
            <a href="#top" class="logo">
              <i class="fas fa-server text-brand" aria-hidden="true"></i> {{ config('portfolio.name', 'Portfolio') }}
            </a>

            <nav class="nav-links" aria-label="Primary">
              <a href="#services">Services</a>
              <a href="#projects">Work</a>
              <a href="#process">How I Work</a>
              <a href="#stack">Stack</a>
              <a href="#contact">Contact</a>
            </nav>

            <div class="nav-actions">
              <button type="button" class="btn btn-outline btn-sm" id="themeBtn" aria-label="Switch to dark theme" aria-pressed="false">
                <i class="fas fa-moon" aria-hidden="true"></i>
              </button>
              <a class="btn btn-primary btn-sm hire-btn" href="#contact">Hire Me</a>
              <button type="button" class="btn btn-outline btn-sm menu-toggle" id="menuToggle" aria-controls="mobileMenu" aria-expanded="false" aria-label="Open menu">
                <span class="bars" aria-hidden="true"></span>
              </button>
            </div>
          </div>

          <div class="mobile-menu" id="mobileMenu">
            <div class="container">
              <nav aria-label="Mobile">
                <a href="#services">Services <i class="fas fa-chevron-right" aria-hidden="true"></i></a>
                <a href="#projects">Case Studies <i class="fas fa-chevron-right" aria-hidden="true"></i></a>
                <a href="#demos">Technical Demos <i class="fas fa-chevron-right" aria-hidden="true"></i></a>
                <a href="#process">How I Work <i class="fas fa-chevron-right" aria-hidden="true"></i></a>
                <a href="#stack">Stack <i class="fas fa-chevron-right" aria-hidden="true"></i></a>
                <a href="#contact">Contact <i class="fas fa-chevron-right" aria-hidden="true"></i></a>
              </nav>
              <div class="mobile-menu-cta">
                @if (config('portfolio.booking_url'))
                  <a class="btn btn-primary" href="{{ config('portfolio.booking_url') }}" target="_blank" rel="noopener noreferrer">
                    <i class="fas fa-calendar-check" aria-hidden="true"></i> Book a Free 30-min Call
                  </a>
                @else
                  <a class="btn btn-primary" href="#contact">
                    <i class="fas fa-paper-plane" aria-hidden="true"></i> Start a Project
                  </a>
                @endif
                <a class="btn btn-outline" href="{{ asset('documents/Ryan-Boc-CV.pdf') }}" target="_blank" rel="noopener noreferrer">
                  <i class="fas fa-file-arrow-down" aria-hidden="true"></i> Download CV
                </a>
              </div>
            </div>
          </div>
        </header>

        <main id="top">
          <span id="main" tabindex="-1"></span>
          
          <section class="hero">
            <div class="container hero-grid">
              <div>
                  <span class="status-pill">
                      <span class="dot" aria-hidden="true"></span>
                      {{ config('portfolio.availability', 'Available for remote contracts') }}
                      · {{ config('portfolio.timezone', 'AEST (UTC+10)') }}
                  </span>

                  <span class="hero-eyebrow">
                      {{ config('portfolio.headline', 'Senior Laravel Developer & Linux Systems Administrator') }}
                  </span>

                  <h1>
                      {{ config('portfolio.tagline', 'I build, fix and run the Laravel systems your operations depend on.') }}
                  </h1>

                  <p class="lead">
                      I’m <strong>{{ config('portfolio.name', 'Ryan Boc') }}</strong>.
                      For 15+ years I’ve built and operated production systems for warehouses,
                      manufacturing and agriculture—barcode traceability, reporting, APIs,
                      automation and the Linux servers they run on. One senior engineer,
                      from the database to the deployment.
                  </p>

                  <ul class="trust-list">
                      <li><i class="fas fa-circle-check"></i> Code and servers in one contractor</li>
                      <li><i class="fas fa-circle-check"></i> Fixed-scope quotes or retainers</li>
                      <li><i class="fas fa-circle-check"></i> Written weekly updates</li>
                  </ul>

                  <div class="hero-actions">
                      @if (config('portfolio.booking_url'))
                          <a class="btn btn-primary" href="{{ config('portfolio.booking_url') }}" target="_blank" rel="noopener noreferrer">
                              <i class="fas fa-calendar-check"></i>
                              Book a Free 30-min Call
                          </a>
                      @else
                          <a class="btn btn-primary" href="#contact">
                              <i class="fas fa-paper-plane"></i>
                              Start a Project
                          </a>
                      @endif

                      <a class="btn btn-outline" href="#projects">
                          View Case Studies
                      </a>

                      <a
                          class="btn btn-outline"
                          href="{{ asset('documents/Ryan-Boc-CV.pdf') }}"
                          target="_blank"
                          rel="noopener noreferrer"
                      >
                          <i class="fas fa-file-arrow-down"></i>
                          Download CV
                      </a>
                  </div>

                  <div class="hero-meta">
                      <span>
                          <i class="fas fa-map-marker-alt" aria-hidden="true"></i>
                          {{ config('portfolio.location', 'Brisbane / Toowoomba / Remote') }}
                      </span>

                      <span>
                          <i class="fas fa-clock" aria-hidden="true"></i>
                          <span class="local-time" data-local-time>AEST</span>
                      </span>

                      <a
                          href="{{ config('portfolio.linkedin') }}"
                          target="_blank"
                          rel="noopener noreferrer"
                      >
                          <i class="fab fa-linkedin"></i>
                          LinkedIn
                      </a>

                      <a
                          href="{{ config('portfolio.github') }}"
                          target="_blank"
                          rel="noopener noreferrer"
                      >
                          <i class="fab fa-github"></i>
                          GitHub
                      </a>
                  </div>
              </div>

              <aside class="profile-card">
    <img
        src="{{ asset('img/8053598.jpeg') }}"
        alt="{{ config('portfolio.name', 'Ryan Boc') }}"
        class="profile-image"
        width="100"
        height="100"
        decoding="async"
    >

    <h3>Backend & Infrastructure Specialist</h3>

    <p>
        From application architecture and database design to deployment,
        automation and production support.
    </p>

    <div class="profile-stats">
        <div class="profile-stat">
            <strong>15+</strong>
            <span>Years Experience</span>
        </div>

        <div class="profile-stat">
            <strong>Laravel</strong>
            <span>Backend Systems</span>
        </div>

        <div class="profile-stat">
            <strong>Linux</strong>
            <span>Infrastructure</span>
        </div>
    </div>
</aside>
            </div>
          </section>

        <section id="services" class="section">
          <div class="container">
            <div class="section-intro">
              <h2>How I Can Help</h2>
              <p>
                Most clients come to me with one of these four problems. If yours is
                different, <a href="#contact" class="text-brand">tell me about it</a>.
              </p>
            </div>

            <div class="offer-grid">
              <article class="offer">
                <div class="offer-icon"><i class="fab fa-laravel"></i></div>
                <h3>Laravel Upgrades &amp; Code Rescue</h3>
                <p>Take over an inherited, outdated or half-finished PHP/Laravel application and make it stable again.</p>
                <ul>
                  <li><i class="fas fa-check"></i> Version upgrades and dependency clean-up</li>
                  <li><i class="fas fa-check"></i> Bug fixing, slow-query and performance work</li>
                  <li><i class="fas fa-check"></i> Legacy PHP refactored into maintainable Laravel</li>
                </ul>
                <div class="offer-fit"><strong>Good fit:</strong> the original developer has gone and the app is business-critical.</div>
              </article>

              <article class="offer">
                <div class="offer-icon"><i class="fas fa-plug"></i></div>
                <h3>APIs, Integrations &amp; Automation</h3>
                <p>Connect your systems, devices and third-party services so data stops being re-keyed by hand.</p>
                <ul>
                  <li><i class="fas fa-check"></i> REST APIs, webhooks and queue workers</li>
                  <li><i class="fas fa-check"></i> Barcode scanners, label printers and floor devices</li>
                  <li><i class="fas fa-check"></i> Scheduled Excel/PDF reports and email alerts</li>
                </ul>
                <div class="offer-fit"><strong>Good fit:</strong> warehouses, manufacturers, agriculture and logistics teams.</div>
              </article>

              <article class="offer">
                <div class="offer-icon"><i class="fab fa-linux"></i></div>
                <h3>Server Setup, Audit &amp; Hardening</h3>
                <p>Production-ready Linux hosting for PHP applications, or a review of the servers you already have.</p>
                <ul>
                  <li><i class="fas fa-check"></i> Ubuntu/Debian VPS provisioning, Nginx and PHP-FPM</li>
                  <li><i class="fas fa-check"></i> Firewall, SSH, TLS, backups and monitoring</li>
                  <li><i class="fas fa-check"></i> DNS, Cloudflare Tunnels and zero-downtime deploys</li>
                </ul>
                <div class="offer-fit"><strong>Good fit:</strong> agencies and startups without an in-house sysadmin.</div>
              </article>

              <article class="offer">
                <div class="offer-icon"><i class="fas fa-life-ring"></i></div>
                <h3>Ongoing Maintenance Retainer</h3>
                <p>A monthly block of hours for updates, fixes, small features and keeping the servers healthy.</p>
                <ul>
                  <li><i class="fas fa-check"></i> Security patches and framework updates</li>
                  <li><i class="fas fa-check"></i> Agreed response times for production issues</li>
                  <li><i class="fas fa-check"></i> Monthly summary of work done and risks found</li>
                </ul>
                <div class="offer-fit"><strong>Good fit:</strong> businesses that need a reliable developer on call, not a full-time hire.</div>
              </article>
            </div>
          </div>
        </section>

          <section id="projects" class="section" style="background: var(--bg-alt);">
            <div class="container">
                <div class="section-header">
                    <div>
                        <h2>Featured Case Studies</h2>

                        <p style="margin-bottom: 0;">
                            Production systems I have designed, developed and maintained
                            across warehouse operations, agricultural management and
                            workforce integrations.
                        </p>
                    </div>
                </div>

                <div class="grid-3">

                {{-- Ishida Barcode and Shipping Label Case Study --}}
                    <button
                            type="button"
                            class="case-study-trigger"
                            data-case-study="production-barcode"
                            aria-haspopup="dialog"
                            aria-label="Open Production Barcode, Labelling & Traceability case study"
                        >
                        <article class="card">
                            <div class="terminal-thumb">
                                <i class="fas fa-qrcode"></i>

                                <span class="text-mono">
                                    case-study/production-barcodes
                                </span>
                            </div>

                            <div class="card-body">
                                <h3>Production Barcode, Labelling & Traceability</h3>

                                <p>
                                    A production barcode system that scans 1D and 2D GS1
                                    barcodes, validates product information, generates
                                    shipping labels and stores production records for
                                    end-to-end traceability.
                                </p>

                                <div class="tags">
                                    <span class="tag">Laravel</span>
                                    <span class="tag">1D / 2D</span>
                                    <span class="tag">GS1</span>
                                    <span class="tag">Ishida</span>
                                    <span class="tag">Label Printing</span>
                                </div>

                                <div class="case-study-link">
                                    View Case Study
                                    <i class="fas fa-arrow-right"></i>
                                </div>
                            </div>
                        </article>
                    </button>

                    {{-- Warehouse Case Study --}}
                    <button
                          type="button"
                          class="case-study-trigger"
                          data-case-study="warehouse"
                          aria-haspopup="dialog"
                          aria-label="Open Warehouse Barcode and Pallet Traceability case study"
                      >
                        <article class="card">
                            <div class="terminal-thumb">
                                <i class="fas fa-barcode"></i>

                                <span class="text-mono">
                                    case-study/warehouse
                                </span>
                            </div>

                            <div class="card-body">
                                <h3>Warehouse Barcode & Pallet Traceability</h3>

                                <p>
                                    A Laravel-based warehouse system for tracing products
                                    and pallets through receiving, storage, transfer and
                                    dispatch using GS1 barcodes and Honeywell scanning
                                    equipment.
                                </p>

                                <div class="tags">
                                    <span class="tag">Laravel</span>
                                    <span class="tag">MySQL</span>
                                    <span class="tag">GS1-128</span>
                                    <span class="tag">Honeywell</span>
                                </div>

                                <div class="case-study-link">
                                    View Case Study
                                    <i class="fas fa-arrow-right"></i>
                                </div>
                            </div>
                        </article>
                    </button>

                    {{-- Plant and Farm Operations Case Study --}}
                    <button
                          type="button"
                          class="case-study-trigger"
                          data-case-study="operations"
                          aria-haspopup="dialog"
                          aria-label="Open Plant & Farm Operations case study"
                      >
                        <article class="card">
                            <div class="terminal-thumb">
                                <i class="fas fa-seedling"></i>

                                <span class="text-mono">
                                    case-study/operations
                                </span>
                            </div>

                            <div class="card-body">
                                <h3>Plant & Farm Operations Platform</h3>

                                <p>
                                    A collection of production systems supporting orders,
                                    inventory, invoicing, livestock records, operational
                                    reporting and automated business rules across plant
                                    and farm environments.
                                </p>

                                <div class="tags">
                                    <span class="tag">PHP</span>
                                    <span class="tag">MySQL</span>
                                    <span class="tag">Reporting</span>
                                </div>

                                <div class="case-study-link">
                                    View Case Study
                                    <i class="fas fa-arrow-right"></i>
                                </div>
                            </div>
                        </article>
                    </button>

                    {{-- Workforce Integration Case Study --}}
              <button
                  type="button"
                  class="case-study-trigger"
                  data-case-study="workforce-api"
                  aria-haspopup="dialog"
                  aria-label="Open Workforce Event API Integration case study"
              >
                  <article class="card">
                      <div class="terminal-thumb">
                          <i class="fas fa-exchange-alt"></i>

                          <span class="text-mono">
                              case-study/workforce-api
                          </span>
                      </div>

                      <div class="card-body">
                          <h3>Workforce Event API Integration</h3>

                          <p>
                              A Laravel REST API integration that receives workforce
                              clocking events, retrieves employee information and connects
                              production-floor attendance devices with internal systems.
                          </p>

                          <div class="tags">
                              <span class="tag">Laravel</span>
                              <span class="tag">REST API</span>
                              <span class="tag">Webhooks</span>
                              <span class="tag">Cloudflare</span>
                          </div>

                          <div class="case-study-link">
                              View Case Study
                              <i class="fas fa-arrow-right"></i>
                          </div>
                      </div>
                  </article>
              </button>

                    

                </div>

                <p class="case-study-note">
                    Case studies are presented at a high level to protect confidential
                    company information, customer data and proprietary source code.
                </p>
            </div>
        </section>

{{-- Add this section here --}}
<section id="demos" class="section">
    <div class="container">
        <div class="section-header">
            <div>
                <h2>Technical Demos</h2>

                <p style="margin-bottom: 0;">
                    Smaller applications demonstrating Laravel fundamentals,
                    API integration, validation and database operations.
                </p>
            </div>

            <a
                href="{{ config('portfolio.github') }}"
                class="btn btn-outline btn-sm"
                target="_blank"
                rel="noopener noreferrer"
            >
                View GitHub
                <i class="fas fa-arrow-up-right-from-square"></i>
            </a>
        </div>

        <div class="grid-2">
            {{-- Edamam API --}}
            <article class="card">
                <div class="terminal-thumb">
                    <i class="fas fa-utensils"></i>
                    <span class="text-mono">demo/nutrition-api</span>
                </div>

                <div class="card-body">
                    <h3>Nutrition API Integration</h3>

                    <p>
                        A Laravel application that retrieves nutrition information
                        from the Edamam API, processes the response and presents
                        ingredient and daily-value information.
                    </p>

                    <div class="tags">
                        <span class="tag">Laravel</span>
                        <span class="tag">REST API</span>
                        <span class="tag">Edamam</span>
                        <span class="tag">JSON</span>
                        <span class="tag">Caching</span>
                    </div>

                    <a class="case-study-link" href="{{ url('/test-nutrition') }}">
                        Open Demo
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </article>

            {{-- CRUD Demo --}}
            <article class="card">
                <div class="terminal-thumb">
                    <i class="fas fa-list-check"></i>
                    <span class="text-mono">demo/task-manager</span>
                </div>

                <div class="card-body">
                    <h3>Laravel Task Manager</h3>

                    <p>
                        A database-backed task manager demonstrating create,
                        read, update and delete operations with validation,
                        Eloquent models and Laravel routing.
                    </p>

                    <div class="tags">
                        <span class="tag">Laravel</span>
                        <span class="tag">CRUD</span>
                        <span class="tag">MySQL</span>
                        <span class="tag">Eloquent</span>
                        <span class="tag">Validation</span>
                    </div>

                    <a class="case-study-link" href="{{ url('/todos') }}">
                        Open Demo
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </article>
        </div>
    </div>
</section>

        <dialog id="caseStudyModal" class="case-study-modal" aria-labelledby="caseStudyTitle" aria-describedby="caseStudySummary">
        <div class="case-study-modal-container">
            <header class="case-study-modal-header">
                <div>
                    <span id="caseStudyCategory" class="case-study-category">
                        Case Study
                    </span>

                    <h2 id="caseStudyTitle"></h2>
                </div>

                <button
                    type="button"
                    class="case-study-close"
                    aria-label="Close case study"
                >
                    <i class="fas fa-times"></i>
                </button>
            </header>

            <div class="case-study-modal-body">
                <p id="caseStudySummary" class="case-study-summary"></p>

                <div id="caseStudyTags" class="tags case-study-modal-tags"></div>

                <div class="case-study-content-grid">
                    <section class="case-study-content-section">
                        <div class="case-study-section-heading">
                            <i class="fas fa-circle-exclamation"></i>
                            <h3>The Challenge</h3>
                        </div>

                        <p id="caseStudyChallenge"></p>
                    </section>

                    <section class="case-study-content-section">
                        <div class="case-study-section-heading">
                            <i class="fas fa-lightbulb"></i>
                            <h3>The Solution</h3>
                        </div>

                        <p id="caseStudySolution"></p>
                    </section>
                </div>

                <section class="case-study-content-section">
                    <div class="case-study-section-heading">
                        <i class="fas fa-list-check"></i>
                        <h3>Key Capabilities</h3>
                    </div>

                    <ul id="caseStudyFeatures" class="case-study-feature-list"></ul>
                </section>

                <section class="case-study-content-section">
                    <div class="case-study-section-heading">
                        <i class="fas fa-user-gear"></i>
                        <h3>My Responsibilities</h3>
                    </div>

                    <ul id="caseStudyResponsibilities"
                        class="case-study-feature-list"></ul>
                </section>

                <section class="case-study-content-section case-study-outcome">
                    <div class="case-study-section-heading">
                        <i class="fas fa-chart-line"></i>
                        <h3>Outcome</h3>
                    </div>

                    <p id="caseStudyOutcome"></p>
                </section>

                <p class="case-study-confidentiality">
                    <i class="fas fa-lock"></i>

                    This case study is presented at a high level to protect
                    confidential company information, customer data and
                    proprietary source code.
                </p>
            </div>
        </div>
    </dialog>

      <section id="process" class="section" style="background: var(--bg-alt);">
        <div class="container">
          <div class="section-intro">
            <h2>How I Work With Remote Clients</h2>
            <p>
              Clear scope, regular written updates and no surprises. You always know
              what is being built, what it costs and what happens next.
            </p>
          </div>

          <div class="process-grid">
            <div class="process-step">
              <h3>Discovery call</h3>
              <p>A free 30-minute call to understand the problem, the current system and what “done” looks like.</p>
              @if (config('portfolio.booking_url'))
                <a class="case-study-link" href="{{ config('portfolio.booking_url') }}" target="_blank" rel="noopener noreferrer">Book a time <i class="fas fa-arrow-right"></i></a>
              @endif
            </div>
            <div class="process-step">
              <h3>Written proposal</h3>
              <p>A fixed-scope quote with milestones, or a paid audit first when the codebase or servers are unknown.</p>
            </div>
            <div class="process-step">
              <h3>Build in the open</h3>
              <p>Work lands in your Git repository with weekly written progress notes and staging demos.</p>
            </div>
            <div class="process-step">
              <h3>Handover &amp; support</h3>
              <p>Deployment, documentation and a support window, with an optional monthly maintenance retainer.</p>
            </div>
          </div>

          <div class="remote-facts">
            <div class="remote-fact">
              <i class="fas fa-clock"></i>
              <div>
                <strong>{{ config('portfolio.timezone', 'AEST (UTC+10)') }}</strong>
                <span class="local-time" data-local-time data-local-time-long style="display:block; margin-bottom:4px; color: var(--fg);"></span>
                <span>Live overlap with Australia, NZ, Asia and US West Coast afternoons; async-first for Europe.</span>
              </div>
            </div>
            <div class="remote-fact">
              <i class="fas fa-comments"></i>
              <div>
                <strong>Async-friendly</strong>
                <span>Slack, Teams, email, GitHub/GitLab issues or Jira—I work inside your existing tools.</span>
              </div>
            </div>
            <div class="remote-fact">
              <i class="fas fa-shield-halved"></i>
              <div>
                <strong>Confidential by default</strong>
                <span>Happy to sign an NDA. Least-privilege access, and credentials are handed back at the end.</span>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section id="stack" class="section">
        <div class="container">
          <h2 style="text-align: center;">Technical Stack</h2>
          <div class="stack-container">
            <div class="stack-pill"><i class="fab fa-php"></i> PHP</div>
            <div class="stack-pill"><i class="fab fa-laravel"></i> Laravel</div>
            <div class="stack-pill"><i class="fab fa-css3"></i> CSS</div>
            <div class="stack-pill"><i class="fab fa-html5"></i> HTML</div>
            <div class="stack-pill"><i class="fab fa-css3"></i> Tailwind CSS</div>
            <div class="stack-pill"><i class="fas fa-database"></i> MySQL / MariaDB</div>
            <div class="stack-pill"><i class="fas fa-server"></i> Nginx</div>
            <div class="stack-pill"><i class="fab fa-linux"></i> Linux</div>
            <div class="stack-pill"><i class="fas fa-terminal"></i> Bash Scripting</div>
            <div class="stack-pill"><i class="fab fa-git-alt"></i> Git</div>
            <div class="stack-pill"><i class="fas fa-house-signal"></i> Homelabbing</div>
            <div class="stack-pill"><i class="fas fa-microchip"></i> ESP32</div>
            <div class="stack-pill"><i class="fab fa-docker"></i> Docker</div>
            <div class="stack-pill"><i class="fas fa-network-wired"></i> DNS & Networking</div>
            <div class="stack-pill"><i class="fas fa-gears"></i> Server Automation</div>
          </div>
        </div>
      </section>

      <section id="contact" class="section">
        <div class="container">
          <div class="contact-box">
            <div>
              <h2>Let's Work Together</h2>
              <p>Tell me what you're trying to fix or build. I'll reply within one business day with next steps or honest advice if I'm not the right fit.</p>

              <ul class="contact-points">
                <li><i class="fas fa-check"></i> Free 30-minute discovery call</li>
                <li><i class="fas fa-check"></i> Fixed-scope quotes, hourly or monthly retainer</li>
                <li><i class="fas fa-check"></i> NDA on request</li>
              </ul>

              @if (config('portfolio.booking_url'))
                <a href="{{ config('portfolio.booking_url') }}" class="btn btn-primary" style="width: 100%; justify-content: center; margin-top: 10px;" target="_blank" rel="noopener noreferrer">
                  <i class="fas fa-calendar-check"></i> Book a Free 30-min Call
                </a>
              @endif

              <div style="margin-top: 30px;">
                <p class="mb-2"><strong>Email Me:</strong></p>
                <div class="email-row">
                  <input type="text" value="{{ config('portfolio.email') }}" readonly id="emailInput" aria-label="Email address">
                  <button type="button" class="btn btn-primary" id="copyEmailBtn">Copy</button>
                </div>
              </div>
              
              <div style="margin-top: 30px;">
                <a href="{{ config('portfolio.linkedin') }}" class="btn btn-outline" style="width: 100%; justify-content: center;" target="_blank" rel="noopener noreferrer">
                  <i class="fab fa-linkedin"></i> Connect on LinkedIn
                </a>
              </div>
            </div>

            <form id="contactForm">
              <div class="hp-field" aria-hidden="true">
                <label for="contact-website">Website</label>
                <input id="contact-website" type="text" name="website" tabindex="-1" autocomplete="off">
              </div>
              <div class="form-grid">
                <div>
                  <label for="contact-name">Name</label>
                    <input
                        id="contact-name"
                        type="text"
                        name="name"
                        autocomplete="name"
                        placeholder="John Doe"
                        maxlength="255"
                        required
                    >
                </div>
                <div>
                  <label for="contact-email">Email</label>
                  <input
                      id="contact-email"
                      type="email"
                      name="email"
                      autocomplete="email"
                      inputmode="email"
                      maxlength="255"
                      required
                      placeholder="john@company.com"
                  >
                </div>
              </div>
              <label for="contact-project-type">What do you need help with?</label>
              <select id="contact-project-type" name="project_type">
                <option value="">Choose one (optional)</option>
                @foreach (\App\Http\Controllers\ContactController::PROJECT_TYPES as $value => $label)
                  <option value="{{ $value }}">{{ $label }}</option>
                @endforeach
              </select>
              <label for="contact-message">Project Details</label>
              <textarea id="contact-message" name="message" rows="5" maxlength="5000" required placeholder="What does the system do today, what needs to change, and is there a deadline?"></textarea>
              <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center;">Send Message</button>
              <div id="formStatus" class="form-status" role="status" aria-live="polite"></div>
            </form>
          </div>
        </div>
      </section>

    </main>

    <footer>
      <div class="container footer-inner">
        <div>
          &copy; <span id="year"></span> {{ config('portfolio.name') }}.
          <span style="opacity: 0.75;">Laravel Developer and Linux Server Administrator.</span>
        </div>
        <div class="footer-links">
           <a href="#top">Back to Top</a>
           <a href="{{ config('portfolio.linkedin') }}" target="_blank" rel="noopener noreferrer">LinkedIn</a>
           <a href="{{ config('portfolio.github') }}" target="_blank" rel="noopener noreferrer">GitHub</a>
        </div>
      </div>
    </footer>

    <div id="toast" class="toast"></div>

    <script>
      (function() {
        const EMAIL = @json(config('portfolio.email'));
        
        // --- Theme Logic ---
        const themeBtn = document.getElementById('themeBtn');
        const themeIcon = themeBtn.querySelector('i');
        
        function setTheme(theme) {
          document.documentElement.setAttribute('data-theme', theme);
          localStorage.setItem('theme', theme);
          themeIcon.className = theme === 'light' ? 'fas fa-moon' : 'fas fa-sun';
          themeBtn.setAttribute('aria-pressed', theme === 'dark' ? 'true' : 'false');
          themeBtn.setAttribute('aria-label', theme === 'light' ? 'Switch to dark theme' : 'Switch to light theme');
        }
        
        // The <head> script already applied the theme; sync the button state without persisting.
        const initialTheme = document.documentElement.getAttribute('data-theme') || 'light';
        themeIcon.className = initialTheme === 'light' ? 'fas fa-moon' : 'fas fa-sun';
        themeBtn.setAttribute('aria-pressed', initialTheme === 'dark' ? 'true' : 'false');
        themeBtn.setAttribute('aria-label', initialTheme === 'light' ? 'Switch to dark theme' : 'Switch to light theme');

        themeBtn.addEventListener('click', () => {
          const cur = document.documentElement.getAttribute('data-theme') || 'light';
          setTheme(cur === 'light' ? 'dark' : 'light');
        });

        // --- Mobile menu ---
        const header = document.getElementById('siteHeader');
        const menuToggle = document.getElementById('menuToggle');
        const mobileMenu = document.getElementById('mobileMenu');

        function setMenu(open) {
          header.classList.toggle('menu-open', open);
          menuToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
          menuToggle.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
        }

        menuToggle.addEventListener('click', () => setMenu(!header.classList.contains('menu-open')));
        mobileMenu.querySelectorAll('a').forEach(link => link.addEventListener('click', () => setMenu(false)));
        document.addEventListener('keydown', (e) => {
          if (e.key === 'Escape' && header.classList.contains('menu-open')) {
            setMenu(false);
            menuToggle.focus();
          }
        });
        document.addEventListener('click', (e) => {
          if (header.classList.contains('menu-open') && !header.contains(e.target)) setMenu(false);
        });
        window.matchMedia('(min-width: 769px)').addEventListener('change', (e) => { if (e.matches) setMenu(false); });

        // --- Highlight the nav link for the section in view ---
        const navLinks = document.querySelectorAll('.nav-links a[href^="#"]');
        if ('IntersectionObserver' in window && navLinks.length) {
          const linkFor = id => document.querySelector(`.nav-links a[href="#${id}"]`);
          const sectionObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
              if (!entry.isIntersecting) return;
              const link = linkFor(entry.target.id === 'demos' ? 'projects' : entry.target.id);
              if (!link) return;
              navLinks.forEach(a => { a.classList.remove('is-active'); a.removeAttribute('aria-current'); });
              link.classList.add('is-active');
              link.setAttribute('aria-current', 'true');
            });
          }, { rootMargin: '-45% 0px -50% 0px' });
          document.querySelectorAll('main section[id]').forEach(s => sectionObserver.observe(s));
        }

        // --- Local time in Brisbane: tells remote clients when to expect a reply ---
        const timeEls = document.querySelectorAll('[data-local-time]');
        function renderLocalTime() {
          try {
            const now = new Date();
            const time = new Intl.DateTimeFormat('en-AU', { timeZone: 'Australia/Brisbane', hour: 'numeric', minute: '2-digit' }).format(now);
            const hour = Number(new Intl.DateTimeFormat('en-AU', { timeZone: 'Australia/Brisbane', hour: 'numeric', hourCycle: 'h23' }).format(now));
            const day = new Intl.DateTimeFormat('en-AU', { timeZone: 'Australia/Brisbane', weekday: 'short' }).format(now);
            const working = hour >= 8 && hour < 18 && !['Sat', 'Sun'].includes(day);
            timeEls.forEach(el => {
              el.textContent = el.hasAttribute('data-local-time-long')
                ? `It's ${time} ${day} in Brisbane: ${working ? 'usually replying now' : 'reply next business morning'}`
                : `${time} in Brisbane`;
            });
          } catch (e) { /* Older browsers keep the static fallback text. */ }
        }
        renderLocalTime();
        setInterval(renderLocalTime, 30000);

        // Scroll reveals: keep content visible without JavaScript or reduced motion.
        const revealGroups = [
          ['.hero-grid > div:first-child', 'left'],
          ['.profile-card', 'right'],
          ['#projects .section-header', 'up'],
          ['#projects .case-study-trigger', 'side'],
          ['#projects .case-study-note', 'up'],
          ['#demos .section-header', 'up'],
          ['#demos .grid-2 > .card', 'side'],
          ['#services .section-intro', 'up'],
          ['#services .offer', 'side'],
          ['#process .section-intro', 'up'],
          ['#process .process-step', 'up'],
          ['#process .remote-fact', 'up'],
          ['#stack > .container > h2', 'up'],
          ['#stack .stack-pill', 'up'],
          ['#contact .contact-box', 'up'],
          ['footer .container', 'up'],
        ];
        const revealMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

        if ('IntersectionObserver' in window && !revealMotion.matches) {
          const revealTargets = [];

          revealGroups.forEach(([selector, direction]) => {
            document.querySelectorAll(selector).forEach((element, index) => {
              const resolvedDirection = direction === 'side'
                ? (index % 2 === 0 ? 'left' : 'right')
                : direction;
              element.dataset.reveal = resolvedDirection;
              element.style.setProperty('--reveal-delay', `${Math.min(index * 100, 400)}ms`);
              revealTargets.push(element);
            });
          });

          if (revealTargets.length) {
            document.documentElement.classList.add('reveal-ready');
            const revealObserver = new IntersectionObserver((entries, observer) => {
              entries.forEach(entry => {
                if (entry.isIntersecting) {
                  entry.target.classList.add('is-revealed');
                  observer.unobserve(entry.target);
                }
              });
            }, { threshold: 0.14, rootMargin: '0px 0px -7% 0px' });

            revealTargets.forEach(element => revealObserver.observe(element));
          }
        }

        // --- Utilities ---
        document.getElementById('year').textContent = new Date().getFullYear();
        
        const toast = document.getElementById('toast');
        function showToast(msg) {
          toast.textContent = msg;
          toast.classList.add('show');
          setTimeout(() => toast.classList.remove('show'), 2500);
        }

        // --- Copy Email ---
        document.getElementById('copyEmailBtn').addEventListener('click', async () => {
          try {
            await navigator.clipboard.writeText(EMAIL);
            showToast('Email copied to clipboard!');
          } catch (error) {
            document.getElementById('emailInput').select();
            showToast('Select the email address and copy it manually.');
          }
        });

        // --- Form Handler (Mailto Fallback) ---
        const form = document.getElementById('contactForm');
        const submitBtn = form.querySelector('button[type="submit"]');
        const formStatus = document.getElementById('formStatus');

        function setStatus(type, message) {
          formStatus.className = 'form-status' + (type ? ` is-${type}` : '');
          formStatus.textContent = message || '';
        }

        function clearFieldErrors() {
          form.querySelectorAll('.field-error').forEach(el => el.remove());
          form.querySelectorAll('[aria-invalid]').forEach(el => {
            el.removeAttribute('aria-invalid');
            el.removeAttribute('aria-describedby');
          });
        }

        function showFieldErrors(errors) {
          let first = null;
          Object.entries(errors || {}).forEach(([name, messages]) => {
            const field = form.elements[name];
            if (!field || !field.id) return;
            const msg = document.createElement('span');
            msg.className = 'field-error';
            msg.id = `${field.id}-error`;
            msg.textContent = messages[0];
            field.setAttribute('aria-invalid', 'true');
            field.setAttribute('aria-describedby', msg.id);
            field.insertAdjacentElement('afterend', msg);
            first = first || field;
          });
          if (first) first.focus();
        }

        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            clearFieldErrors();
            setStatus(null, '');

            // Disable button and show loading state
            submitBtn.disabled = true;
            submitBtn.textContent = "Sending...";

            const formData = new FormData(form);

            try {
                const response = await fetch('/contact-submit', {
                    method: 'POST',
                    headers: {
                        // Laravel needs this CSRF token to allow the request
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: formData
                });

                if (response.status === 422) {
                    const data = await response.json();
                    showFieldErrors(data.errors);
                    setStatus('error', 'Please check the highlighted fields.');
                    return;
                }

                if (response.status === 429) {
                    setStatus('error', `Too many messages in a short time. Please wait a minute, or email ${EMAIL} directly.`);
                    return;
                }

                if (response.status === 419) {
                    setStatus('error', 'This page has expired. Please refresh and send again.');
                    return;
                }

                if (!response.ok) {
                    throw new Error(`HTTP ${response.status}`);
                }

                setStatus('success', 'Thanks, your message has been sent. I’ll reply within one business day.');
                showToast('Message sent!');
                form.reset();

            } catch (error) {
                setStatus('error', `Something went wrong sending your message. Please email ${EMAIL} directly.`);
                console.error('Error:', error);
            } finally {
                // Reset button
                submitBtn.disabled = false;
                submitBtn.textContent = "Send Message";
            }
        });
      })();
    </script>
    <script>
document.addEventListener('DOMContentLoaded', function () {
    const caseStudies = {
        warehouse: {
            category: 'Warehouse Operations',
            title: 'Warehouse Barcode & Pallet Traceability',

            summary: `
                A Laravel-based warehouse system that traces products
                and pallets through receiving, freezer storage, internal
                transfers and dispatch.
            `,

            tags: [
                'Laravel',
                'MySQL',
                'GS1-128',
                'Honeywell',
                'Warehouse Operations'
            ],

            challenge: `
                Warehouse staff needed to manage products belonging to
                multiple customers while preventing duplicate scans,
                incorrect pallet assignments and inaccurate stock records.
                Each customer could also have different rules governing
                product and pallet movement.
            `,

            solution: `
                I developed a centralised barcode and pallet-management
                workflow that validates scanned products, identifies
                existing pallet relationships and applies configurable
                customer-specific transfer rules.
            `,

            features: [
                'Product and pallet receiving workflows',
                'GS1 barcode parsing and validation',
                'Duplicate barcode detection',
                'Customer-specific pallet-transfer rules',
                'Freezer location and stock tracking',
                'Stock-on-hand Excel reports',
                'Goods-stored reporting',
                'Scheduled customer email reports'
            ],

            responsibilities: [
                'Laravel backend development',
                'MySQL database design and troubleshooting',
                'Barcode parsing and validation logic',
                'JavaScript scanning workflows',
                'Excel and PDF report generation',
                'SMTP and scheduled-report configuration',
                'Linux and Nginx deployment',
                'Production support for warehouse users'
            ],

            outcome: `
                The system provides warehouse staff with one traceable
                workflow for receiving, storing, transferring and
                dispatching customer products while giving management
                access to current operational reports.
            `
        },

        'production-barcode': {
            category: 'Production Traceability',
            title: 'Production Barcode, Labelling & Traceability',

            summary: `
                A production system that scans 1D and 2D GS1
                barcodes, validates product data, generates shipping
                labels and stores production records for traceability.
            `,

            tags: [
                'Laravel',
                'Ishida',
                '1D / 2D',
                'GS1',
                'Label Printing',
                'MySQL'
            ],

            challenge: `
                Production and dispatch teams needed to process different
                barcode formats, consistently generate shipping labels
                and retain the scanned information for future product
                investigations and traceability.
            `,

            solution: `
                I built a barcode-processing workflow that identifies the
                scanned format, extracts the available product information,
                validates it against production rules, saves the record and
                produces a correctly formatted shipping label.
            `,

            features: [
                'Standard 1D barcode scanning',
                'GS1 2D barcode scanning',
                'GTIN extraction and validation',
                'Weight extraction from GS1 data',
                'Best-before date extraction',
                'Product-rule validation',
                'Shipping-label generation',
                'Production-history reporting'
            ],

            responsibilities: [
                'Barcode parsing implementation',
                'Laravel application development',
                'Ishida workflow integration',
                'Honeywell scanner testing',
                'Industrial label-printer integration',
                'Custom label-size configuration',
                'Database storage and traceability',
                'Linux CUPS printing configuration'
            ],

            outcome: `
                Production barcode information is captured consistently,
                shipping labels are generated from validated data and
                historical records remain available for operational
                reporting and product traceability.
            `
        },

        operations: {
            category: 'Business Operations',
            title: 'Plant & Farm Operations Platform',

            summary: `
                A collection of production systems supporting orders,
                inventory, invoicing, farm records, operational reporting
                and business-rule automation.
            `,

            tags: [
                'PHP',
                'Laravel',
                'MariaDB',
                'Reporting',
                'Automation',
                'Linux'
            ],

            challenge: `
                Plant and farm teams required systems capable of supporting
                specialised operational rules that could not be handled
                effectively through generic off-the-shelf software.
            `,

            solution: `
                I developed and maintained interconnected business
                applications covering production, sales, stock,
                livestock records and management reporting while
                progressively improving legacy functionality.
            `,

            features: [
                'Order and invoice processing',
                'Stock and location management',
                'Production reporting',
                'Mortality and livestock records',
                'Bird-weight analysis',
                'Harvest documentation',
                'Excel and PDF exports',
                'Automated operational alerts'
            ],

            responsibilities: [
                'PHP and Laravel development',
                'Legacy-code maintenance',
                'Business-rule implementation',
                'Database query optimisation',
                'Report design and generation',
                'Scheduled email automation',
                'User support and troubleshooting',
                'Linux server administration'
            ],

            outcome: `
                The platforms provide operations, finance and management
                teams with systems tailored to their actual workflows,
                reducing reliance on disconnected manual processes.
            `
        },

        'workforce-api': {
            category: 'API Integration',
            title: 'Workforce Event API Integration',

            summary: `
                A Laravel REST API integration connecting production-floor
                attendance devices with internal workforce systems.
            `,

            tags: [
                'Laravel',
                'REST API',
                'Webhooks',
                'JSON',
                'Cloudflare',
                'Nginx'
            ],

            challenge: `
                Workforce clocking events from production-floor devices
                needed to be received reliably and made available to
                internal systems without exposing the application server
                directly to the public internet.
            `,

            solution: `
                I created a Laravel API that receives event notifications,
                validates and logs the payloads, provides employee lookup
                endpoints and operates through a secured Cloudflare
                connection.
            `,

            features: [
                'Event-notification webhook',
                'Clock-in and clock-out events',
                'Break event processing',
                'Employee-list endpoint',
                'Individual employee lookup',
                'JSON request logging',
                'Public API routing',
                'Cloudflare-secured connectivity'
            ],

            responsibilities: [
                'REST endpoint development',
                'Webhook payload handling',
                'API testing and validation',
                'Laravel logging configuration',
                'Nginx and PHP-FPM configuration',
                'Cloudflare Tunnel deployment',
                'Production-device testing',
                'Integration troubleshooting'
            ],

            outcome: `
                Attendance events can be received and investigated
                centrally, providing the foundation for connecting
                production-floor activity with internal workforce
                reporting.
            `
        }
    };

    const modal = document.getElementById('caseStudyModal');
    const closeButton = modal.querySelector('.case-study-close');
    const triggers = document.querySelectorAll('.case-study-trigger');

    const categoryElement =
        document.getElementById('caseStudyCategory');

    const titleElement =
        document.getElementById('caseStudyTitle');

    const summaryElement =
        document.getElementById('caseStudySummary');

    const tagsElement =
        document.getElementById('caseStudyTags');

    const challengeElement =
        document.getElementById('caseStudyChallenge');

    const solutionElement =
        document.getElementById('caseStudySolution');

    const featuresElement =
        document.getElementById('caseStudyFeatures');

    const responsibilitiesElement =
        document.getElementById('caseStudyResponsibilities');

    const outcomeElement =
        document.getElementById('caseStudyOutcome');

    let activeTrigger = null;

    function createTag(tag) {
        const element = document.createElement('span');
        element.className = 'tag';
        element.textContent = tag;

        return element;
    }

    function createListItem(content) {
        const element = document.createElement('li');
        element.textContent = content;

        return element;
    }

    function openCaseStudy(caseStudyKey, trigger) {
        const caseStudy = caseStudies[caseStudyKey];

        if (!caseStudy) {
            return;
        }

        activeTrigger = trigger;

        categoryElement.textContent = caseStudy.category;
        titleElement.textContent = caseStudy.title;
        summaryElement.textContent = caseStudy.summary.trim();
        challengeElement.textContent = caseStudy.challenge.trim();
        solutionElement.textContent = caseStudy.solution.trim();
        outcomeElement.textContent = caseStudy.outcome.trim();

        tagsElement.replaceChildren(
            ...caseStudy.tags.map(createTag)
        );

        featuresElement.replaceChildren(
            ...caseStudy.features.map(createListItem)
        );

        responsibilitiesElement.replaceChildren(
            ...caseStudy.responsibilities.map(createListItem)
        );

        document.body.classList.add('modal-open');
        modal.showModal();
    }

    function closeCaseStudy() {
        modal.close();
    }

    triggers.forEach(function (trigger) {
        trigger.addEventListener('click', function () {
            openCaseStudy(
                trigger.dataset.caseStudy,
                trigger
            );
        });
    });

    closeButton.addEventListener('click', closeCaseStudy);

    modal.addEventListener('click', function (event) {
        if (event.target === modal) {
            closeCaseStudy();
        }
    });

    modal.addEventListener('close', function () {
        document.body.classList.remove('modal-open');

        if (activeTrigger) {
            activeTrigger.focus();
        }
    });
});
</script>
  </body>
</html>
