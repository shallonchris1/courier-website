<?php
require_once __DIR__ . '/delivery-options-store.php';
$deliveryOptions = delivery_options_get();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Eazie Logistics — Swift. Reliable. Real‑time.</title>
  <!-- Bootstrap 5 + Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="assets/site-reveal.css">
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap" rel="stylesheet">
  <style>
    /* ============================================================
       PROFESSIONAL COLOR SYSTEM — deep teal / slate
       ============================================================ */
    :root {
      --eazie-primary: #0a3743;
      --eazie-primary-dark: #06252d;
      --eazie-primary-light: #e6f0f2;
      --eazie-accent: #c79a5b;
      --eazie-accent-light: #f5ede0;
      --eazie-ink: #1e2a32;
      --eazie-ink-light: #3e4f5a;
      --eazie-muted: #6b7b85;
      --eazie-border: #d8e0e5;           /* cool border */
      --eazie-surface: #f4f7f9;          /* off-white surface */
      --eazie-white: #ffffff;
    }

    * { font-family: 'Inter', sans-serif; }
    body {
      background: var(--eazie-surface);
      color: var(--eazie-ink);
    }

    /* ============================================================
       NAVBAR — colored, professional
       ============================================================ */
    .navbar-eazie {
      background: var(--eazie-ink);
      padding: 0.75rem 0;
      box-shadow: 0 8px 26px rgba(6, 37, 45, 0.2);
      backdrop-filter: blur(14px);
    }
    .navbar-eazie > .container { min-height: 48px; }
    .navbar-eazie .navbar-brand {
      display: inline-flex;
      align-items: center;
      gap: 0.8rem !important;
      font-weight: 800;
      font-size: 1.35rem;
      color: var(--eazie-white);
      letter-spacing: -0.5px;
      line-height: 1.05;
    }
    .navbar-brand-logo {
      display: block;
      width: 56px;
      height: 56px;
      flex: 0 0 56px;
      object-fit: contain;
    }
    .navbar-brand-copy { display: flex; flex-direction: column; white-space: nowrap; }
    .navbar-brand-name { color: var(--eazie-white); font-size: 1.16rem; }
    .navbar-brand-name > span { color: var(--eazie-accent); }
    .navbar-motto {
      display: block;
      margin-top: 0.3rem;
      color: rgba(255, 255, 255, 0.75);
      font-size: 0.62rem;
      font-weight: 500;
      letter-spacing: 0.055em;
      line-height: 1.2;
    }
    .navbar-eazie .navbar-collapse { align-items: center; }
    .navbar-eazie .navbar-nav { gap: 0.15rem !important; }
    .navbar-eazie .nav-link {
      position: relative;
      font-weight: 500;
      color: rgba(255, 255, 255, 0.85);
      padding: 0.7rem 0.8rem !important;
      font-size: 0.88rem;
      transition: color 0.2s, background 0.2s;
      border-radius: 0.5rem;
    }
    .navbar-eazie .nav-link:hover,
    .navbar-eazie .nav-link:focus {
      color: #fff;
      background: rgba(255, 255, 255, 0.1);
    }
    .navbar-eazie .navbar-toggler {
      display: grid;
      width: 44px;
      height: 44px;
      place-items: center;
      border: 1px solid rgba(255,255,255,.24);
      border-radius: 0.7rem;
      color: #fff;
    }
    .navbar-eazie .navbar-toggler:hover { background: rgba(255,255,255,.1); }
    .navbar-eazie .navbar-toggler i { font-size: 1.5rem; }
    @media (min-width: 992px) {
      .navbar-eazie .navbar-toggler { display: none; }
    }
    .btn-nav-primary {
      background: var(--eazie-accent);
      color: var(--eazie-ink);
      border-radius: 0.75rem;
      padding: 0.55rem 1.6rem;
      font-weight: 700;
      border: none;
      transition: all 0.2s;
    }
    .btn-nav-primary:hover {
      background: #b8894a;
      color: #fff;
      transform: translateY(-1px);
      box-shadow: 0 8px 18px -6px rgba(199, 154, 91, 0.6);
    }
    .btn-nav-outline {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      border: 1.5px solid var(--eazie-accent);
      color: var(--eazie-ink);
      border-radius: 0.7rem;
      padding: 0.65rem 1.1rem;
      font-weight: 600;
      font-size: 0.88rem;
      white-space: nowrap;
      background: var(--eazie-accent);
      transition: all 0.2s;
    }
    .btn-nav-outline:hover {
      background: #b8894a;
      border-color: #b8894a;
      color: #fff;
    }

    /* ============================================================
       HERO — big ship image + professional overlay
       ============================================================ */
    .hero-section {
      background:
        linear-gradient(100deg, rgba(30, 42, 50, 0.88) 0%, rgba(30, 42, 50, 0.68) 48%, rgba(30, 42, 50, 0.36) 100%),
        url("assets/hero-cargo-ship.jpg") center 55% / cover no-repeat,
        var(--eazie-ink);
      padding: 5.5rem 0 6rem;
      position: relative;
      overflow: hidden;
      min-height: 650px;
    }
    .hero-section::before {
      content: '';
      position: absolute;
      top: -120px; right: -120px;
      width: 480px; height: 480px;
      background: radial-gradient(circle, rgba(255,255,255,0.07) 0%, transparent 70%);
      border-radius: 50%;
    }
    .hero-section::after {
      content: '';
      position: absolute;
      bottom: -180px; left: -100px;
      width: 420px; height: 420px;
      background: radial-gradient(circle, rgba(255,255,255,0.05) 0%, transparent 70%);
      border-radius: 50%;
    }
    .hero-photo-credit {
      position: absolute;
      right: 1rem;
      bottom: 0.5rem;
      z-index: 2;
      color: rgba(255,255,255,0.7);
      font-size: 0.7rem;
      text-decoration: none;
    }
    .hero-photo-credit:hover { color: #fff; }
    .hero-background-credit { left: 1rem; right: auto; }
    .hero-title {
      font-weight: 800;
      font-size: clamp(2.8rem, 5.3vw, 4.5rem);
      line-height: 1.08;
      color: #fff;
      letter-spacing: -2.2px;
      max-width: 680px;
      text-wrap: balance;
    }
    .hero-title .accent { color: var(--eazie-accent); }
    .hero-copy { position: relative; }
    .hero-visual {
      position: relative;
      max-width: 500px;
      margin-left: auto;
      margin-top: -1rem;
    }
    .hero-visual img {
      display: block;
      width: 100%;
      height: 360px;
      object-fit: cover;
      object-position: center;
      border-radius: 1rem;
    }
    .hero-carousel {
      position: relative;
      height: auto;
      aspect-ratio: 16 / 9;
      overflow: hidden;
      isolation: isolate;
      border-radius: 1.25rem;
      background: var(--eazie-ink);
      box-shadow: 0 1.5rem 2rem rgba(0,0,0,.28);
    }
    .hero-carousel-slide {
      position: absolute;
      z-index: 0;
      inset: 0;
      overflow: hidden;
      border-radius: inherit;
      box-shadow: none;
      opacity: 0;
      transform: translateX(-105%);
      animation: hero-slide-right 16s linear infinite both;
      will-change: transform, opacity;
    }
    .hero-carousel-slide:nth-child(2) { animation-delay: -4s; }
    .hero-carousel-slide:nth-child(3) { animation-delay: -8s; }
    .hero-carousel-slide:nth-child(4) { animation-delay: -12s; }
    .hero-carousel.is-paused .hero-carousel-slide { animation-play-state: paused; }
    .hero-carousel-slide img {
      height: 100%;
      border-radius: 0;
      object-position: center;
      transform: none;
    }
    @keyframes hero-slide-right {
      0% { opacity: 0; transform: translateX(-105%); }
      1.5% { opacity: 1; transform: translateX(-105%); }
      5% { opacity: 1; transform: translateX(0); }
      23.5% { opacity: 1; transform: translateX(0); }
      25% { opacity: 0; transform: translateX(105%); }
      100% { opacity: 0; transform: translateX(105%); }
    }
    .hero-carousel-toggle {
      position: relative;
      display: grid;
      width: 2.5rem;
      height: 2.5rem;
      margin: .75rem 0 0 auto;
      place-items: center;
      border: 1px solid rgba(255,255,255,.65);
      border-radius: 50%;
      background: rgba(6,37,45,.72);
      color: #fff;
      font-size: 1.1rem;
    }
    .hero-carousel-toggle:hover,
    .hero-carousel-toggle:focus-visible { background: var(--eazie-accent); color: var(--eazie-ink); }
    .hero-carousel-toggle:focus-visible { outline: 3px solid #fff; outline-offset: 3px; }
    .hero-visual-caption {
      position: absolute;
      right: .85rem;
      bottom: 1rem;
      left: .85rem;
      display: flex;
      align-items: center;
      gap: .85rem;
      padding: .9rem 1.1rem;
      border-radius: 1rem;
      background: #fff;
      color: var(--eazie-ink);
      box-shadow: 0 .75rem 2rem rgba(0,0,0,.18);
      text-align: left;
    }
    .hero-visual-caption i {
      display: grid;
      width: 42px;
      height: 42px;
      place-items: center;
      border-radius: .75rem;
      background: var(--eazie-primary-light);
      color: var(--eazie-primary);
      font-size: 1.2rem;
    }
    .hero-visual-caption strong { display: block; font-size: .92rem; }
    .hero-visual-caption small { color: var(--eazie-muted); }
    .hero-subtitle {
      color: rgba(255, 255, 255, 0.86);
      font-size: 1.05rem;
      max-width: 540px;
      line-height: 1.8;
    }
    .hero-badge {
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      background: rgba(255, 255, 255, 0.09);
      border: 1px solid rgba(255, 255, 255, 0.22);
      border-radius: 999px;
      padding: 0.45rem 1.2rem;
      color: #e6f0f2;
      font-weight: 600;
      font-size: 0.82rem;
      letter-spacing: 0.01em;
      backdrop-filter: blur(4px);
    }
    .btn-hero-track {
      min-height: 3.25rem;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      background: var(--eazie-accent);
      color: #17252d;
      border-radius: 0.75rem;
      padding: 0.85rem 2rem;
      font-weight: 700;
      font-size: 1rem;
      border: none;
      transition: all 0.2s;
      box-shadow: 0 0.6rem 1.5rem rgba(0, 0, 0, 0.18);
    }
    .btn-hero-track:hover {
      background: #d7ad72;
      color: #17252d;
      transform: translateY(-2px);
      box-shadow: 0 0.8rem 1.8rem rgba(0, 0, 0, 0.24);
    }
    .btn-hero-prices {
      display: inline-flex;
      min-height: 3.25rem;
      align-items: center;
      justify-content: center;
      padding: 0.85rem 1.5rem;
      border: 1px solid rgba(255, 255, 255, 0.55);
      border-radius: 0.75rem;
      color: #fff;
      font-weight: 600;
      transition: background-color 180ms ease, border-color 180ms ease, transform 180ms ease;
    }
    .btn-hero-prices:hover {
      border-color: #fff;
      background: rgba(255, 255, 255, 0.12);
      color: #fff;
      transform: translateY(-2px);
    }
    .hero-stats {
      display: flex;
      gap: 0;
      margin-top: 2.25rem;
      padding-top: 1.4rem;
      border-top: 1px solid rgba(255, 255, 255, 0.2);
      flex-wrap: wrap;
    }
    .hero-stat-item {
      min-width: 112px;
      padding: 0 1.3rem;
      border-right: 1px solid rgba(255, 255, 255, 0.2);
    }
    .hero-stat-item:first-child { padding-left: 0; }
    .hero-stat-item:last-child { border-right: 0; }
    .hero-stat-item h4 {
      color: #fff;
      font-weight: 800;
      font-size: 1.55rem;
      letter-spacing: -0.04em;
      margin-bottom: 0.1rem;
    }
    .hero-stat-item p {
      color: rgba(255, 255, 255, 0.7);
      font-size: 0.85rem;
      font-weight: 500;
      margin-bottom: 0;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    /* ============================================================
       SECTIONS
       ============================================================ */
    .section-label {
      display: inline-block;
      background: var(--eazie-primary-light);
      color: var(--eazie-primary);
      font-weight: 700;
      font-size: 0.8rem;
      padding: 0.4rem 1.1rem;
      border-radius: 999px;
      text-transform: uppercase;
      letter-spacing: 0.08em;
      margin-bottom: 1rem;
    }
    .section-title {
      font-weight: 800;
      color: var(--eazie-ink);
      font-size: clamp(1.9rem, 3vw, 2.5rem);
      letter-spacing: -1.1px;
      line-height: 1.25;
      text-wrap: balance;
    }
    .section-desc {
      color: var(--eazie-muted);
      font-size: 1.05rem;
      max-width: 560px;
      line-height: 1.7;
    }
    #services,
    #delivery-options,
    #how-it-works { scroll-margin-top: 86px; }

    /* ============================================================
       TRUST STRIP
       ============================================================ */
    .trust-strip {
      position: relative;
      z-index: 3;
      margin-top: -2rem;
    }
    .trust-strip > div {
      min-height: 76px;
      border: 1px solid rgba(15, 76, 92, 0.12);
      border-top: 3px solid var(--eazie-primary);
      border-radius: 1rem !important;
      box-shadow: 0 0.75rem 2rem rgba(30, 42, 50, 0.08) !important;
      background: linear-gradient(180deg, #f7fbfc 0%, #fff 50%);
    }
    .trust-strip-label {
      flex: 0 0 auto;
      padding: 0.45rem 0.75rem;
      border-radius: 999px;
      background: var(--eazie-primary-light);
      color: var(--eazie-primary);
      font-size: .75rem;
      font-weight: 700;
      letter-spacing: 1px;
      text-transform: uppercase;
    }
    .trust-strip span {
      color: #697b83 !important;
      transition: color 180ms ease;
    }
    .trust-strip span:hover { color: var(--eazie-primary) !important; }
    .trust-strip .trust-marquee-group .brand-slot { color: #23408e !important; }
    .trust-strip .trust-marquee-group .brand-kusnap { color: #626b75 !important; }
    .trust-strip .trust-marquee-group .brand-ebay .ebay-e { color: #e53238 !important; }
    .trust-strip .trust-marquee-group .brand-ebay .ebay-b { color: #0064d2 !important; }
    .trust-strip .trust-marquee-group .brand-ebay .ebay-a { color: #f5af02 !important; }
    .trust-strip .trust-marquee-group .brand-ebay .ebay-y { color: #86b817 !important; }
    .trust-strip .trust-marquee-group .brand-alibaba { color: #ff6a00 !important; }
    .trust-strip .trust-marquee-group .brand-walmart { color: #0071ce !important; }
    .trust-strip .trust-marquee-group .brand-taobao { color: #ff5000 !important; }
    .trust-strip .trust-marquee-group .brand-temu { color: #fb7701 !important; }
    .trust-strip .trust-marquee-group .brand-other { color: #697b83 !important; }
    .trust-marquee {
      min-width: 0;
      overflow: hidden;
      -webkit-mask-image: linear-gradient(90deg, transparent, #000 4%, #000 96%, transparent);
      mask-image: linear-gradient(90deg, transparent, #000 4%, #000 96%, transparent);
    }
    .trust-marquee-track {
      display: flex;
      width: max-content;
      animation: trust-marquee-scroll 34s linear infinite;
    }
    .trust-marquee:hover .trust-marquee-track,
    .trust-marquee:focus-within .trust-marquee-track { animation-play-state: paused; }
    .trust-marquee-group {
      display: flex;
      flex: 0 0 auto;
      align-items: center;
      justify-content: space-around;
      gap: clamp(2rem, 5vw, 4.5rem);
      padding: 0 clamp(1.5rem, 3vw, 2.5rem);
    }
    .trust-marquee-group span { white-space: nowrap; }
    @keyframes trust-marquee-scroll {
      to { transform: translateX(-50%); }
    }
    @media (prefers-reduced-motion: reduce) {
      .trust-marquee { overflow-x: auto; }
      .trust-marquee-track { width: 100%; animation: none; }
      .trust-marquee-group { flex-wrap: wrap; justify-content: center; gap: 1rem 2rem; }
      .trust-marquee-group[aria-hidden="true"] { display: none; }
    }

    /* ============================================================
       FEATURE CARDS
       ============================================================ */
    .feature-card {
      background: #fff;
      border-radius: 1rem;
      padding: 1.8rem;
      border: 1px solid var(--eazie-border);
      box-shadow: 0 0.6rem 1.8rem rgba(33, 37, 41, 0.055);
      transition: transform 220ms ease, box-shadow 220ms ease, border-color 220ms ease;
      height: 100%;
      position: relative;
      overflow: hidden;
    }
    .feature-card::before {
      content: '';
      position: absolute;
      inset: 0 0 auto;
      height: 4px;
      background: var(--feature-accent, var(--eazie-primary));
    }
    .feature-card:hover {
      transform: translateY(-4px);
      border-color: var(--feature-accent, var(--eazie-primary));
      box-shadow: 0 1rem 2.2rem rgba(33, 37, 41, 0.11);
    }
    .feature-icon {
      width: 56px; height: 56px;
      border-radius: 0.875rem;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.5rem;
      margin-bottom: 1.3rem;
      background: var(--eazie-primary-light);
      color: var(--eazie-primary);
      transition: transform 240ms ease, box-shadow 240ms ease;
    }
    .feature-card-delivery {
      --feature-accent: #0a7c8c;
      --feature-tint: #e1f1f3;
    }
    .feature-card-freight {
      --feature-accent: #b8894a;
      --feature-tint: #f5ede0;
    }
    .feature-card-tracking {
      --feature-accent: #477a9b;
      --feature-tint: #e5eef4;
    }
    .feature-card-insured {
      --feature-accent: #42806a;
      --feature-tint: #e4f1eb;
    }
    .feature-card .feature-icon {
      background: var(--feature-tint);
      color: var(--feature-accent);
    }
    .feature-card:hover .feature-icon {
      transform: translateY(-3px) rotate(-4deg);
    }
    .feature-card h5 {
      font-weight: 700;
      color: var(--eazie-ink);
      font-size: 1.1rem;
      margin-bottom: 0.6rem;
      letter-spacing: -0.2px;
    }
    .feature-card p {
      color: var(--eazie-muted);
      font-size: 0.92rem;
      line-height: 1.65;
      margin-bottom: 0;
    }

    /* ============================================================
       DELIVERY OPTIONS
       ============================================================ */
    .delivery-options {
      padding: 4.5rem 0;
      background: linear-gradient(180deg, #edf4f6 0%, #f7fafb 100%);
      border-top: 1px solid #dfe8ec;
      border-bottom: 1px solid #dfe8ec;
    }
    .delivery-option-card {
      --option-accent: #2563eb;
      --option-tint: #eff6ff;
      position: relative;
      display: flex;
      height: 100%;
      flex-direction: column;
      overflow: hidden;
      padding: 1.8rem 1.6rem 1.55rem;
      border: 1px solid var(--eazie-border);
      border-top: 4px solid var(--option-accent);
      border-radius: .9rem;
      background: linear-gradient(145deg, #fff 0%, #f7faff 100%);
      box-shadow: 0 0.75rem 2rem rgba(30, 42, 50, 0.08);
      transition: transform 240ms ease, box-shadow 240ms ease, border-color 240ms ease;
    }
    .delivery-option-card:hover { transform: translateY(-5px); box-shadow: 0 1.15rem 2.5rem rgba(30,42,50,.13); }
    .delivery-option-express {
      --option-accent: #7c3aed;
      --option-tint: #ede9fe;
      border: 2px solid #9a55e8;
      border-top: 6px solid var(--eazie-accent);
      background: linear-gradient(145deg, #fff 0%, #f7f3ff 100%);
      box-shadow: 0 1rem 2.5rem rgba(124,58,237,.16);
    }
    .delivery-option-freight {
      --option-accent: #c2410c;
      --option-tint: #ffedd5;
      border-top-color: #1f4e68;
      background: linear-gradient(145deg, #fff 0%, #fff4ed 100%);
    }
    .option-badge {
      display: inline-flex;
      align-items: center;
      gap: 0.4rem;
      min-height: 32px;
      align-self: flex-start;
      margin-bottom: 1.1rem;
      padding: 0.35rem 0.75rem;
      border-radius: 999px;
      background: var(--option-tint);
      color: var(--option-accent);
      font-size: 0.72rem;
      font-weight: 800;
      letter-spacing: 0.06em;
      text-transform: uppercase;
    }
    .delivery-option-card h3 {
      margin-bottom: .45rem;
      color: var(--eazie-ink);
      font-size: 1.2rem;
      font-weight: 800;
    }
    .option-description {
      min-height: 3.2rem;
      margin-bottom: 1rem;
      color: var(--eazie-muted);
      font-size: 0.86rem;
      line-height: 1.55;
    }
    .option-highlight {
      display: flex;
      min-height: 3.25rem;
      align-items: center;
      gap: .6rem;
      margin-bottom: 1.1rem;
      padding: .7rem .85rem;
      border-radius: .65rem;
      background: var(--option-tint);
      color: var(--option-accent);
      font-size: .92rem;
      font-weight: 800;
    }
    .option-highlight i { font-size: 1.1rem; }
    .option-list {
      flex: 1 1 auto;
      margin: 0 0 1.25rem;
      padding: 1rem 0 0;
      border-top: 1px solid #edf1f3;
      list-style: none;
    }
    .option-list li {
      display: flex;
      align-items: flex-start;
      gap: 0.55rem;
      margin-bottom: 0.65rem;
      color: var(--eazie-ink-light);
      font-size: 0.86rem;
      line-height: 1.45;
    }
    .option-list i {
      flex: 0 0 auto;
      margin-top: 0.08rem;
      color: var(--option-accent);
    }
    .delivery-option-card .btn { min-height: 46px; border-radius: .7rem; font-weight: 700; }
    .price-enquiry-section {
      position: relative;
      overflow: hidden;
      padding: 4.5rem 0;
      border-bottom: 1px solid rgba(255,255,255,.08);
      background: var(--eazie-ink);
    }
    .price-enquiry-section .section-label { background: var(--eazie-accent); color: var(--eazie-ink); }
    .price-enquiry-copy { max-width: 500px; margin: 0; text-align: left; }
    .price-enquiry-copy .section-title { max-width: 500px; margin: 0; color: #fff; text-align: left; }
    .price-enquiry-copy > p { max-width: 500px; margin: .85rem 0 0; color: rgba(255,255,255,.82); line-height: 1.7; }
    .price-enquiry-form { width: 100%; padding: clamp(1.1rem, 3vw, 1.7rem); border: 1px solid #d3dee2; border-top: 4px solid var(--eazie-accent); border-radius: .9rem; background: linear-gradient(145deg, #fff 0%, #f9fbfc 100%); box-shadow: 0 .75rem 2rem rgba(30,42,50,.09); }
    .price-enquiry-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: .9rem 1rem; }
    .price-enquiry-field--wide { grid-column: 1 / -1; }
    .price-enquiry-form .form-label { margin-bottom: .4rem; color: var(--eazie-ink); font-size: .82rem; font-weight: 700; }
    .price-enquiry-form .form-control,
    .price-enquiry-form .form-select { min-height: 2.95rem; border-color: #d3dee2; border-radius: .65rem; }
    .price-enquiry-form textarea.form-control { min-height: 7rem; resize: none; }
    .price-enquiry-form .form-control:focus,
    .price-enquiry-form .form-select:focus { border-color: var(--eazie-primary); box-shadow: 0 0 0 .2rem rgba(10,55,67,.12); }
    .price-enquiry-actions { display: flex; align-items: center; justify-content: space-between; gap: 1rem; margin-top: 1.1rem; }
    .price-enquiry-status { display: flex; flex: 1 1 200px; align-items: flex-start; gap: .55rem; margin: 0; padding: .7rem .8rem; border: 1px solid #d8e2e5; border-radius: .6rem; background: #f5f8f9; color: #536871; font-size: .8rem; line-height: 1.5; }
    .price-enquiry-status i { flex: 0 0 auto; margin-top: .08rem; font-size: 1rem; }
    .price-enquiry-status.is-pending { border-color: #c9dce1; background: #eef5f6; color: #315d68; }
    .price-enquiry-status.is-success { border-color: #b9d8c2; background: #edf7f0; color: #276143; }
    .price-enquiry-status.is-error { border-color: #edc8c1; background: #fff2ef; color: #963f32; }
    @media (max-width: 575px) {
      .price-enquiry-grid { grid-template-columns: minmax(0, 1fr); }
      .price-enquiry-field--wide { grid-column: auto; }
      .price-enquiry-actions { align-items: stretch; flex-direction: column; }
    }

    /* ============================================================
       HOW IT WORKS
       ============================================================ */
    .process-section {
      background: linear-gradient(180deg, #f1f6f7 0%, #fff 100%);
      border-top: 1px solid #eef2f4;
      border-bottom: 1px solid #eef2f4;
      padding-top: 4.5rem !important;
      padding-bottom: 4.5rem !important;
    }
    .how-step {
      position: relative;
      text-align: left;
      padding: 1.65rem;
      border: 1px solid rgba(15, 76, 92, 0.12);
      border-top: 3px solid var(--eazie-primary);
      border-radius: 1rem;
      background: linear-gradient(145deg, #fff 0%, #fbfdfe 100%);
      height: 100%;
      box-shadow: 0 0.65rem 1.75rem rgba(30, 42, 50, 0.06);
      transition: transform 240ms ease, box-shadow 240ms ease, border-color 240ms ease;
    }
    .how-step:hover {
      transform: translateY(-6px);
      border-color: rgba(15, 76, 92, 0.25);
      box-shadow: 0 1.1rem 2.25rem rgba(30, 42, 50, 0.11);
    }
    .step-topline {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 1.35rem;
    }
    .step-icon {
      display: grid;
      width: 48px;
      height: 48px;
      justify-content: center;
      place-items: center;
      border-radius: 0.9rem;
      background: var(--eazie-primary-light);
      color: var(--eazie-primary);
      font-size: 1.25rem;
      transition: transform 240ms ease, background-color 240ms ease;
    }
    .how-step:hover .step-icon {
      transform: translateY(-2px);
      background: #e5f0f2;
    }
    .how-step .step-num {
      color: var(--eazie-muted);
      font-size: 0.72rem;
      font-weight: 800;
      letter-spacing: 0.12em;
    }
    .how-step h6 {
      font-weight: 700;
      color: var(--eazie-ink);
      font-size: 1.12rem;
      letter-spacing: -0.02em;
      margin-bottom: 0.6rem;
    }
    .how-step p {
      color: var(--eazie-muted);
      font-size: 0.92rem;
      line-height: 1.7;
      margin-bottom: 0;
    }

    /* ============================================================
       CTA BAND
       ============================================================ */
    .cta-band {
      background: var(--eazie-primary);
      border-radius: 1.25rem;
      padding: 3rem;
      position: relative;
      overflow: hidden;
      box-shadow: 0 1rem 2rem rgba(15, 76, 92, 0.2);
      transition: transform 240ms ease, box-shadow 240ms ease;
    }
    .cta-band:hover {
      transform: translateY(-3px);
      box-shadow: 0 1.25rem 2.5rem rgba(15, 76, 92, 0.25);
    }
    .cta-band::before {
      content: '';
      position: absolute;
      top: -80px; right: -80px;
      width: 280px; height: 280px;
      background: radial-gradient(circle, rgba(255,255,255,0.08) 0%, transparent 70%);
      border-radius: 50%;
    }
    .cta-band h3 {
      color: #fff;
      font-weight: 800;
      font-size: 1.9rem;
      letter-spacing: -0.5px;
    }
    .cta-band p {
      color: rgba(255, 255, 255, 0.8);
      font-size: 1.05rem;
      max-width: 480px;
    }
    .btn-cta {
      background: var(--eazie-accent);
      color: var(--eazie-ink);
      border-radius: 0.75rem;
      padding: 0.9rem 2.2rem;
      font-weight: 700;
      border: none;
      transition: all 0.2s;
    }
    .btn-cta:hover {
      background: #b8894a;
      color: #fff;
      transform: translateY(-2px);
      box-shadow: 0 0.75rem 1.75rem rgba(0, 0, 0, 0.25);
    }

    /* ============================================================
       FOOTER
       ============================================================ */
    .footer-eazie {
      background: var(--eazie-ink);
      color: #9aa8b0;
      padding: 3rem 0 1.5rem;
      margin-top: 2rem;
    }
    .footer-eazie h6 {
      color: #fff;
      font-weight: 700;
      font-size: 0.95rem;
      margin-bottom: 1rem;
    }
    .footer-eazie input::placeholder {
      color: #c1cbd0;
      opacity: 1;
    }
    .footer-eazie a {
      color: #9aa8b0;
      text-decoration: none;
      font-size: 0.9rem;
      display: block;
      margin-bottom: 0.5rem;
      transition: color 0.2s, transform 0.2s;
    }
    .footer-eazie a:hover {
      color: #fff;
      transform: translateX(3px);
    }
    .footer-bottom {
      border-top: 1px solid rgba(255, 255, 255, 0.08);
      padding-top: 1.5rem;
      margin-top: 2rem;
      font-size: 0.85rem;
      color: #7a8a93;
    }

    /* ============================================================
       MODAL
       ============================================================ */
    .modal-content {
      border-radius: 1rem !important;
    }
    .border-dashed { border-style: dashed !important; }

    /* ============================================================
       ANIMATIONS & ACCESSIBILITY
       ============================================================ */
    @keyframes hero-content-in {
      from { opacity: 0; transform: translateY(18px); }
      to { opacity: 1; transform: translateY(0); }
    }
    .hero-section .hero-copy { animation: hero-content-in 700ms ease-out both; }
    .hero-section .hero-visual { animation: hero-content-in 700ms 140ms ease-out both; }
    .hero-section .hero-stats { animation: hero-content-in 700ms 140ms ease-out both; }

    .btn-nav-primary,
    .btn-nav-outline,
    .btn-hero-track,
    .btn-cta {
      transition: color 180ms ease, background-color 180ms ease, border-color 180ms ease,
        box-shadow 180ms ease, transform 180ms ease;
    }
    .btn-nav-primary:active,
    .btn-nav-outline:active,
    .btn-hero-track:active,
    .btn-cta:active { transform: translateY(0) scale(0.98); }

    a:focus-visible,
    button:focus-visible,
    input:focus-visible {
      outline: 3px solid rgba(15, 76, 92, 0.45);
      outline-offset: 3px;
    }

    @media (prefers-reduced-motion: reduce) {
      *, *::before, *::after {
        scroll-behavior: auto !important;
        transition-duration: 0.01ms !important;
        animation-duration: 0.01ms !important;
        animation-iteration-count: 1 !important;
      }
      .hero-carousel .hero-carousel-slide {
        animation-duration: 20s !important;
        animation-iteration-count: infinite !important;
      }
    }

    /* ============================================================
       RESPONSIVE
       ============================================================ */
    @media (max-width: 991px) {
      .hero-section { min-height: auto; padding: 4rem 0 3.5rem; }
      .hero-visual { max-width: 620px; margin: -1rem auto 0; }
      .hero-carousel { height: auto; }
      .hero-stats { gap: 1.5rem; }
      .hero-title { font-size: 2.6rem; }
    }
    @media (max-width: 991px) {
      .navbar-eazie .navbar-collapse {
        margin-top: 0.75rem;
        padding: 0.75rem;
        border: 1px solid rgba(255,255,255,.1);
        border-radius: 0.9rem;
        background: rgba(3, 29, 36, 0.98);
      }
      .navbar-eazie .navbar-nav { gap: 0.2rem !important; }
      .navbar-eazie .nav-link { padding: 0.75rem 0.85rem !important; }
      .navbar-eazie .navbar-collapse > .d-flex { padding: 0.5rem 0.85rem 0.25rem; }
    }
    @media (max-width: 575px) {
      .navbar-eazie { padding: 0.6rem 0; }
      .navbar-brand-logo { width: 48px; height: 48px; flex-basis: 48px; }
      .navbar-brand-name { font-size: 1.05rem; }
      .navbar-motto { font-size: 0.57rem; }
      .hero-section { padding: 3.5rem 0 3rem; }
      .hero-title { font-size: 2.2rem; }
      .hero-visual { margin: -1rem .5rem 0 1rem; }
      .hero-carousel { height: auto; }
      .hero-visual-caption { right: .65rem; bottom: .7rem; left: .65rem; gap: .65rem; padding: .7rem .85rem; }
      .hero-stats { gap: 1.25rem; }
      .hero-stats { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 0.5rem; }
      .hero-stat-item { min-width: 0; padding: 0 0.55rem; }
      .hero-stat-item h4 { font-size: 1.45rem; }
      .trust-strip { margin-top: -1.25rem; }
      .section-title { font-size: 1.7rem; }
      .cta-band { padding: 2rem 1.5rem; }
    }
  </style>
</head>
<body id="top">

  <!-- ==================== NAVBAR (colored) ==================== -->
  <nav class="navbar navbar-expand-lg navbar-eazie sticky-top">
    <div class="container">
      <a class="navbar-brand" href="#top" aria-label="Eazie Logistics home">
        <img class="navbar-brand-logo" src="assets/uchelogo-high-contrast.png" alt="">
        <span class="navbar-brand-copy">
          <span class="navbar-brand-name">Eazie<span> Logistics</span></span>
          <small class="navbar-motto">Every mile, delivered with care.</small>
        </span>
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu" aria-controls="navMenu" aria-expanded="false" aria-label="Toggle navigation">
        <i class="bi bi-list" aria-hidden="true"></i>
      </button>
      <div class="collapse navbar-collapse" id="navMenu">
        <ul class="navbar-nav mx-auto gap-1">
          <li class="nav-item"><a class="nav-link" href="#top"><i class="bi bi-house-door me-1" aria-hidden="true"></i>Home</a></li>
          <li class="nav-item"><a class="nav-link" href="#services"><i class="bi bi-boxes me-1" aria-hidden="true"></i>Services</a></li>
          <li class="nav-item"><a class="nav-link" href="#how-it-works"><i class="bi bi-signpost-split me-1" aria-hidden="true"></i>How It Works</a></li>
          <li class="nav-item"><a class="nav-link" href="https://mail.google.com/mail/?view=cm&amp;fs=1&amp;to=Eazieimportandexport@gmail.com&amp;su=Shipment%20Enquiry" target="_blank" rel="noopener noreferrer"><i class="bi bi-envelope me-1" aria-hidden="true"></i>Contact</a></li>
          <li class="nav-item"><a class="nav-link" href="user_tracker.php"><i class="bi bi-geo-alt me-1" aria-hidden="true"></i>Track</a></li>
        </ul>
        <div class="d-flex gap-2 mt-3 mt-lg-0">
          <a href="user_tracker.php" class="btn btn-nav-outline"><i class="bi bi-search me-1" aria-hidden="true"></i>Track Package</a>
        </div>
    </div>
  </nav>

  <!-- ==================== HERO (big ship image) ==================== -->
  <section class="hero-section">
    <div class="container position-relative" style="z-index:2;">
      <div class="row align-items-center g-5">
        <!-- Left: Copy -->
        <div class="col-lg-6 hero-copy">
          <div class="hero-badge mb-4">
            <i class="bi bi-lightning-charge-fill" style="color: var(--eazie-accent);"></i>
            Fast. Reliable. Right on route.
          </div>
          <h1 class="hero-title mb-4">
            From here to there.<br>
            <span class="accent">Without the wait.</span>
          </h1>
          <p class="hero-subtitle mb-4">
            From local deliveries to international freight, we ship from China to destinations worldwide—with dependable service and clear tracking every step of the way.
          </p>
          <div class="d-flex flex-wrap gap-3">
            <a href="user_tracker.php" class="btn btn-hero-track px-4">
              <i class="bi bi-search me-2" aria-hidden="true"></i>Track a Package
            </a>
            <a href="#price-enquiry" class="btn btn-hero-prices">
              <i class="bi bi-envelope-paper me-2" aria-hidden="true"></i>Ask About Pricing
            </a>
          </div>
          <div class="hero-stats">
            <div class="hero-stat-item">
              <h4>50K+</h4>
              <p>Deliveries</p>
            </div>
            <div class="hero-stat-item">
              <h4>36</h4>
              <p>States Covered</p>
            </div>
            <div class="hero-stat-item">
              <h4>98.4%</h4>
              <p>On-time Rate</p>
            </div>
          </div>
        </div>
        <div class="col-lg-6">
          <figure class="hero-visual mb-0">
            <div class="hero-carousel" id="heroCarousel" aria-label="Eazie Logistics delivery and freight services">
              <div class="hero-carousel-slide">
                <img src="assets/eazie1.png" alt="Eazie courier riding through the city with a delivery">
                <div class="hero-visual-caption">
                  <i class="bi bi-bicycle" aria-hidden="true"></i>
                  <span><strong>Fast city deliveries</strong><small>Your local delivery, right on route.</small></span>
                </div>
              </div>
              <div class="hero-carousel-slide">
                <img src="assets/eazie2.png" alt="Eazie courier handing a parcel to a customer at home">
                <div class="hero-visual-caption">
                  <i class="bi bi-house-check" aria-hidden="true"></i>
                  <span><strong>A warm doorstep handoff</strong><small>Reliable parcel delivery, right to your door.</small></span>
                </div>
              </div>
              <div class="hero-carousel-slide">
                <img src="assets/eazie3.png" alt="Eazie freight truck moving cargo through a busy port">
                <div class="hero-visual-caption">
                  <i class="bi bi-globe-americas" aria-hidden="true"></i>
                  <span><strong>Freight that reaches further</strong><small>Moving cargo from busy ports to its next destination.</small></span>
                </div>
              </div>
              <div class="hero-carousel-slide">
                <img src="assets/eazie5.png" alt="Eazie warehouse team carefully preparing packages">
                <div class="hero-visual-caption">
                  <i class="bi bi-box-seam" aria-hidden="true"></i>
                  <span><strong>Care in every package</strong><small>Our warehouse team prepares each shipment with care.</small></span>
                </div>
              </div>
            </div>
            <button class="hero-carousel-toggle" id="heroCarouselToggle" type="button" aria-label="Pause image carousel" aria-pressed="false">
              <i class="bi bi-pause-fill" aria-hidden="true"></i>
            </button>
          </figure>
        </div>
      </div>
    </div>
    <a class="hero-photo-credit hero-background-credit" href="https://unsplash.com/license" target="_blank" rel="noopener noreferrer">
      Cargo port background via Unsplash
    </a>
  </section>

  <!-- ==================== TRUST / LOGOS STRIP ==================== -->
  <div class="container trust-strip">
    <div class="bg-white rounded-4 shadow-sm px-4 py-3 d-flex align-items-center gap-4">
      <small class="trust-strip-label">Trusted by</small>
      <div class="trust-marquee" aria-label="Slot, Kusnap, eBay, Alibaba, Walmart, Taobao, Temu, and others">
        <div class="trust-marquee-track">
          <div class="trust-marquee-group">
            <span class="fw-bold brand-slot" style="font-size:0.95rem;">Slot</span>
            <span class="fw-bold brand-kusnap" style="font-size:0.95rem;">Kusnap</span>
            <span class="fw-bold brand-ebay" style="font-size:0.95rem;"><span class="ebay-e">e</span><span class="ebay-b">b</span><span class="ebay-a">a</span><span class="ebay-y">y</span></span>
            <span class="fw-bold brand-alibaba" style="font-size:0.95rem;">Alibaba</span>
            <span class="fw-bold brand-walmart" style="font-size:0.95rem;">Walmart</span>
            <span class="fw-bold brand-taobao" style="font-size:0.95rem;">Taobao</span>
            <span class="fw-bold brand-temu" style="font-size:0.95rem;">Temu</span>
            <span class="fw-bold brand-other" style="font-size:0.95rem;">etc.</span>
          </div>
          <div class="trust-marquee-group" aria-hidden="true">
            <span class="fw-bold brand-slot" style="font-size:0.95rem;">Slot</span>
            <span class="fw-bold brand-kusnap" style="font-size:0.95rem;">Kusnap</span>
            <span class="fw-bold brand-ebay" style="font-size:0.95rem;"><span class="ebay-e">e</span><span class="ebay-b">b</span><span class="ebay-a">a</span><span class="ebay-y">y</span></span>
            <span class="fw-bold brand-alibaba" style="font-size:0.95rem;">Alibaba</span>
            <span class="fw-bold brand-walmart" style="font-size:0.95rem;">Walmart</span>
            <span class="fw-bold brand-taobao" style="font-size:0.95rem;">Taobao</span>
            <span class="fw-bold brand-temu" style="font-size:0.95rem;">Temu</span>
            <span class="fw-bold brand-other" style="font-size:0.95rem;">etc.</span>
          </div>
        </div>
    </div>
  </div>

  <!-- ==================== SERVICES ==================== -->
  <section id="services" class="container py-5" style="padding-top: 5rem !important;">
    <div class="text-center mb-5">
      <span class="section-label">What We Offer</span>
      <h2 class="section-title">Logistics built for<br>modern business</h2>
      <p class="section-desc mx-auto mt-3">From same-day city deliveries to nationwide freight — we move it all with speed and total visibility.</p>
    </div>
    <div class="row g-4">
      <div class="col-md-6 col-lg-3">
        <div class="feature-card feature-card-delivery">
          <div class="feature-icon"><i class="bi bi-lightning-charge-fill"></i></div>
          <h5>Same‑Day Delivery</h5>
          <p>Get packages across Lagos, Abuja, and Port Harcourt within hours. Perfect for urgent business needs.</p>
        </div>
      </div>
      <div class="col-md-6 col-lg-3">
        <div class="feature-card feature-card-freight">
          <div class="feature-icon"><i class="bi bi-airplane"></i></div>
          <h5>Worldwide Freight</h5>
          <p>Ship from China to destinations worldwide with reliable freight and clear tracking.</p>
        </div>
      </div>
      <div class="col-md-6 col-lg-3">
        <div class="feature-card feature-card-tracking">
          <div class="feature-icon"><i class="bi bi-geo-alt-fill"></i></div>
          <h5>Live GPS Tracking</h5>
          <p>Watch your package move on the map. Real-time status updates and delivery ETAs.</p>
        </div>
      </div>
      <div class="col-md-6 col-lg-3">
        <div class="feature-card feature-card-insured">
          <div class="feature-icon"><i class="bi bi-shield-check"></i></div>
          <h5>Insured Shipping</h5>
          <p>Every shipment is protected. Full-value insurance available at checkout for peace of mind.</p>
        </div>
      </div>
      </div>
    </div>
  </section>

  <!-- ==================== DELIVERY OPTIONS ==================== -->
  <section id="delivery-options" class="delivery-options">
    <div class="container">
      <div class="text-center mb-5">
        <span class="section-label">Delivery Options</span>
        <h2 class="section-title">Choose how your shipment moves</h2>
        <p class="section-desc mx-auto mt-3">Select the service that best fits your delivery timeline, destination, and shipment size.</p>
      </div>
      <div class="row g-4 align-items-stretch">
        <div class="col-md-6 col-lg-4">
          <article class="delivery-option-card delivery-option-standard">
            <div class="option-badge"><i class="bi bi-box-seam" aria-hidden="true"></i> <?= htmlspecialchars($deliveryOptions['standard']['badge'], ENT_QUOTES, 'UTF-8') ?></div>
            <h3><?= htmlspecialchars($deliveryOptions['standard']['title'], ENT_QUOTES, 'UTF-8') ?></h3>
            <p class="option-description"><?= htmlspecialchars($deliveryOptions['standard']['description'], ENT_QUOTES, 'UTF-8') ?></p>
            <div class="option-highlight"><i class="bi bi-clock" aria-hidden="true"></i><?= htmlspecialchars($deliveryOptions['standard']['highlight'], ENT_QUOTES, 'UTF-8') ?></div>
            <ul class="option-list">
              <?php foreach ($deliveryOptions['standard']['features'] as $feature): ?>
              <li><i class="bi bi-check-circle-fill" aria-hidden="true"></i><?= htmlspecialchars($feature, ENT_QUOTES, 'UTF-8') ?></li>
              <?php endforeach; ?>
            </ul>
          </article>
        </div>
        <div class="col-md-6 col-lg-4">
          <article class="delivery-option-card delivery-option-express">
            <div class="option-badge"><i class="bi bi-lightning-charge-fill" aria-hidden="true"></i> <?= htmlspecialchars($deliveryOptions['express']['badge'], ENT_QUOTES, 'UTF-8') ?></div>
            <h3><?= htmlspecialchars($deliveryOptions['express']['title'], ENT_QUOTES, 'UTF-8') ?></h3>
            <p class="option-description"><?= htmlspecialchars($deliveryOptions['express']['description'], ENT_QUOTES, 'UTF-8') ?></p>
            <div class="option-highlight"><i class="bi bi-lightning" aria-hidden="true"></i><?= htmlspecialchars($deliveryOptions['express']['highlight'], ENT_QUOTES, 'UTF-8') ?></div>
            <ul class="option-list">
              <?php foreach ($deliveryOptions['express']['features'] as $feature): ?>
              <li><i class="bi bi-check-circle-fill" aria-hidden="true"></i><?= htmlspecialchars($feature, ENT_QUOTES, 'UTF-8') ?></li>
              <?php endforeach; ?>
            </ul>
          </article>
        </div>
        <div class="col-md-12 col-lg-4">
          <article class="delivery-option-card delivery-option-freight">
            <div class="option-badge"><i class="bi bi-airplane" aria-hidden="true"></i> <?= htmlspecialchars($deliveryOptions['freight']['badge'], ENT_QUOTES, 'UTF-8') ?></div>
            <h3><?= htmlspecialchars($deliveryOptions['freight']['title'], ENT_QUOTES, 'UTF-8') ?></h3>
            <p class="option-description"><?= htmlspecialchars($deliveryOptions['freight']['description'], ENT_QUOTES, 'UTF-8') ?></p>
            <div class="option-highlight"><i class="bi bi-globe2" aria-hidden="true"></i><?= htmlspecialchars($deliveryOptions['freight']['highlight'], ENT_QUOTES, 'UTF-8') ?></div>
            <ul class="option-list">
              <?php foreach ($deliveryOptions['freight']['features'] as $feature): ?>
              <li><i class="bi bi-check-circle-fill" aria-hidden="true"></i><?= htmlspecialchars($feature, ENT_QUOTES, 'UTF-8') ?></li>
              <?php endforeach; ?>
            </ul>
            <button type="button" class="btn btn-outline-primary w-100 freight-inquiry-button" data-service="Freight &amp; Cargo">
              <i class="bi bi-send me-2" aria-hidden="true"></i>Ask About Freight
            </button>
          </article>
        </div>
      </div>
      </div>
    </div>
  </section>

  <!-- ==================== PRICE ENQUIRY ==================== -->
  <section id="price-enquiry" class="price-enquiry-section">
    <div class="container">
      <div class="row g-4 g-lg-5 align-items-center">
        <div class="col-lg-5">
          <header class="price-enquiry-copy">
            <span class="section-label">Price Enquiry</span>
            <h2 class="section-title">Want to confirm the price before booking?</h2>
            <p>Send your route and package details to our team. We can review the shipment and confirm the right service before you book.</p>
          </header>
        </div>
        <div class="col-lg-7">
          <form id="priceInquiryForm" class="price-enquiry-form">
            <div class="price-enquiry-grid">
              <div class="price-inquiry-honeypot visually-hidden" aria-hidden="true">
                <label for="priceInquiryWebsite">Website</label>
                <input id="priceInquiryWebsite" name="website" type="text" tabindex="-1" autocomplete="off">
              </div>
              <div class="price-enquiry-field">
                <label class="form-label" for="priceInquiryName">Your name</label>
                <input class="form-control" id="priceInquiryName" name="name" type="text" autocomplete="name" maxlength="100" required>
              </div>
              <div class="price-enquiry-field">
                <label class="form-label" for="priceInquiryEmail">Email address</label>
                <input class="form-control" id="priceInquiryEmail" name="email" type="email" autocomplete="email" maxlength="160" required>
              </div>
              <div class="price-enquiry-field">
                <label class="form-label" for="priceInquiryPhone">Phone number</label>
                <input class="form-control" id="priceInquiryPhone" name="phone" type="tel" autocomplete="tel" maxlength="40" required>
              </div>
              <div class="price-enquiry-field">
                <label class="form-label" for="priceInquiryService">Service</label>
                <select class="form-select" id="priceInquiryService" name="service" required>
                  <option value="Standard Delivery">Standard Delivery</option>
                  <option value="Express Delivery">Express Delivery</option>
                  <option value="Freight & Cargo">Freight &amp; Cargo</option>
                </select>
              </div>
              <div class="price-enquiry-field">
                <label class="form-label" for="priceInquiryOrigin">Pickup location</label>
                <input class="form-control" id="priceInquiryOrigin" name="origin" type="text" maxlength="120" required>
              </div>
              <div class="price-enquiry-field">
                <label class="form-label" for="priceInquiryDestination">Delivery location</label>
                <input class="form-control" id="priceInquiryDestination" name="destination" type="text" maxlength="120" required>
              </div>
              <div class="price-enquiry-field price-enquiry-field--wide">
                <label class="form-label" for="priceInquiryDetails">Package details or question</label>
                <textarea class="form-control" id="priceInquiryDetails" name="details" maxlength="1200" required></textarea>
              </div>
            </div>
            <div class="price-enquiry-actions">
              <p class="price-enquiry-status is-neutral" id="priceInquiryStatus" role="status" aria-live="polite"><i class="bi bi-info-circle" aria-hidden="true"></i><span>Your enquiry will be sent securely to the team.</span></p>
              <button class="btn btn-nav-primary flex-shrink-0" type="submit"><i class="bi bi-send me-2" aria-hidden="true"></i>Send Price Request</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </section>

  <!-- ==================== HOW IT WORKS ==================== -->
  <section id="how-it-works" class="process-section">
    <div class="container">
      <div class="text-center mb-5">
        <span class="section-label">Simple Process</span>
        <h2 class="section-title">Three steps to delivery</h2>
        <p class="section-desc mx-auto mt-3">From booking to delivery, we keep every step straightforward and easy to follow.</p>
      </div>
      <div class="row g-4">
        <div class="col-md-4">
          <div class="how-step">
            <div class="step-topline">
              <span class="step-icon"><i class="bi bi-clipboard-check" aria-hidden="true"></i></span>
              <span class="step-num">STEP 01</span>
            </div>
            <h6>Book your delivery</h6>
            <p>Enter the sender, recipient, and package details. Your unique tracking ID is ready as soon as you book.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="how-step">
            <div class="step-topline">
              <span class="step-icon"><i class="bi bi-box-seam" aria-hidden="true"></i></span>
              <span class="step-num">STEP 02</span>
            </div>
            <h6>We collect and deliver</h6>
            <p>A rider picks up your package from your door or a nearby hub and gets it moving on schedule.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="how-step">
            <div class="step-topline">
              <span class="step-icon"><i class="bi bi-geo-alt" aria-hidden="true"></i></span>
              <span class="step-num">STEP 03</span>
            </div>
            <h6>Track every mile</h6>
            <p>Follow delivery progress with your tracking ID and keep the recipient informed along the way.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ==================== CTA BAND ==================== -->
  <section class="container pb-5" style="padding-top: 3rem;">
    <div class="cta-band d-flex flex-column flex-lg-row align-items-center justify-content-between gap-4">
      <div>
        <h3 class="mb-2">Need an update on a delivery?</h3>
        <p class="mb-0">Look up your shipment and check its latest progress.</p>
      </div>
      <div class="d-flex gap-3 flex-shrink-0 flex-wrap">
        <a href="user_tracker.php" class="btn btn-outline-light rounded-pill px-4 fw-semibold" style="border-width:1.5px;">Track a Package</a>
        <a href="https://mail.google.com/mail/?view=cm&amp;fs=1&amp;to=Eazieimportandexport@gmail.com&amp;su=Shipment%20Enquiry" target="_blank" rel="noopener noreferrer" class="btn btn-nav-primary rounded-pill px-4 fw-semibold"><i class="bi bi-envelope me-1" aria-hidden="true"></i>Contact Us</a>
      </div>
    </div>
  </section>

  <!-- ==================== FOOTER ==================== -->
  <footer class="footer-eazie">
    <div class="container">
      <div class="row g-4">
        <div class="col-lg-4">
          <div class="d-flex align-items-center gap-2 mb-3">
            <span class="fw-bold fs-5 text-white">Eazie Logistics</span>
          </div>
          <p style="font-size:0.9rem; line-height:1.7; max-width:300px;">
            Swift, reliable, and transparent courier logistics for individuals and businesses across Nigeria.
          </p>
          <div class="d-flex gap-3 mt-3">
            <a href="#" class="fs-5"><i class="bi bi-twitter-x"></i></a>
            <a href="#" class="fs-5"><i class="bi bi-facebook"></i></a>
            <a href="https://www.instagram.com/eazie_import?rpxt=bzYxb3ppbmFweTFm&amp;utm_source=qr" class="fs-5" target="_blank" rel="noopener noreferrer" aria-label="Visit Eazie Logistics on Instagram"><i class="bi bi-instagram"></i></a>
            <a href="#" class="fs-5"><i class="bi bi-linkedin"></i></a>
          </div>
        </div>
        <div class="col-6 col-lg-2">
          <h6>Company</h6>
          <a href="#">About Us</a>
          <a href="#">Careers</a>
          <a href="#">Press</a>
          <a href="https://mail.google.com/mail/?view=cm&amp;fs=1&amp;to=Eazieimportandexport@gmail.com&amp;su=Shipment%20Enquiry" target="_blank" rel="noopener noreferrer">Contact</a>
        </div>
        <div class="col-6 col-lg-2">
          <h6>Services</h6>
          <a href="#">Same-Day</a>
          <a href="#">Freight</a>
          <a href="#">Insurance</a>
          <a href="#">API Access</a>
        </div>
        <div class="col-lg-4" id="contact">
          <h6>Contact</h6>
          <p style="font-size:0.88rem;">Send us an email for shipment enquiries, pricing, or support.</p>
          <a href="https://mail.google.com/mail/?view=cm&amp;fs=1&amp;to=Eazieimportandexport@gmail.com&amp;su=Shipment%20Enquiry" target="_blank" rel="noopener noreferrer" style="display:inline-flex; align-items:center; gap:.5rem; overflow-wrap:anywhere;"><i class="bi bi-envelope-fill" aria-hidden="true"></i>Eazieimportandexport@gmail.com</a>
        </div>
      </div>
      <div class="footer-bottom d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
        <span>&copy; 2025 Eazie Logistics. All rights reserved.</span>
        <div class="d-flex gap-3">
          <a href="#" class="d-inline">Privacy Policy</a>
          <a href="#" class="d-inline">Terms of Service</a>
        </div>
      </div>
    </div>
  </footer>

  <!-- ==================== BOOTSTRAP JS ==================== -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    (function() {
      'use strict';

      // ---- Left-to-right hero image carousel ----
      const carousel = document.getElementById('heroCarousel');
      const carouselToggle = document.getElementById('heroCarouselToggle');
      function startCarousel() {
        carousel.classList.remove('is-paused');
        carouselToggle.setAttribute('aria-label', 'Pause image carousel');
        carouselToggle.setAttribute('aria-pressed', 'false');
        carouselToggle.innerHTML = '<i class="bi bi-pause-fill" aria-hidden="true"></i>';
      }

      function pauseCarousel() {
        carousel.classList.add('is-paused');
        carouselToggle.setAttribute('aria-label', 'Play image carousel');
        carouselToggle.setAttribute('aria-pressed', 'true');
        carouselToggle.innerHTML = '<i class="bi bi-play-fill" aria-hidden="true"></i>';
      }

      carouselToggle.addEventListener('click', function() {
        if (carousel.classList.contains('is-paused')) {
          startCarousel();
        } else {
          pauseCarousel();
        }
      });
      startCarousel();

      // ---- Smooth scroll for all internal anchors ----
      document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
          const href = this.getAttribute('href');
          if (href === '#') return;
          const target = document.querySelector(href);
          if (target) {
            e.preventDefault();
            target.scrollIntoView({ behavior: 'smooth', block: 'start' });
          }
        });
      });


    })();
  </script>
  <script>
    (function() {
      'use strict';

      const form = document.getElementById('priceInquiryForm');
      const status = document.getElementById('priceInquiryStatus');
      const submitButton = form.querySelector('button[type="submit"]');
      const freightInquiryButton = document.querySelector('.freight-inquiry-button');
      const serviceSelect = document.getElementById('priceInquiryService');

      if (freightInquiryButton) {
        freightInquiryButton.addEventListener('click', function() {
          serviceSelect.value = 'Freight & Cargo';
          setPriceInquiryStatus('Freight & Cargo selected. Complete the form to send your enquiry.', 'neutral');
          document.getElementById('price-enquiry').scrollIntoView({ behavior: 'smooth', block: 'start' });
          setTimeout(function() {
            document.getElementById('priceInquiryName').focus({ preventScroll: true });
          }, 500);
        });
      }

      function setPriceInquiryStatus(message, state) {
        const statusIcon = status.querySelector('i');
        status.className = 'price-enquiry-status is-' + state;
        statusIcon.className = state === 'success'
          ? 'bi bi-check-circle-fill'
          : state === 'error'
            ? 'bi bi-exclamation-circle-fill'
            : state === 'pending'
              ? 'bi bi-arrow-repeat'
              : 'bi bi-info-circle';
        status.querySelector('span').textContent = message;
      }

      form.addEventListener('submit', async function(event) {
        event.preventDefault();
        if (!form.reportValidity()) return;

        const values = new FormData(form);
        const enquiry = {
          name: values.get('name'),
          email: values.get('email'),
          phone: values.get('phone'),
          service: values.get('service'),
          origin: values.get('origin'),
          destination: values.get('destination'),
          details: values.get('details')
        };

        submitButton.disabled = true;
        setPriceInquiryStatus('Sending your price enquiry...', 'pending');
        try {
          const response = await fetch('price-enquiries-api.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
            body: JSON.stringify({ enquiry: enquiry, website: values.get('website') })
          });
          const responseBody = await response.json();
          if (!response.ok) {
            throw new Error(responseBody.message || 'Your enquiry could not be sent.');
          }
          setPriceInquiryStatus(responseBody.message || 'Your price enquiry has been sent to the team.', 'success');
          form.reset();
        } catch (error) {
          setPriceInquiryStatus(error.message || 'Your enquiry could not be sent. Please try again.', 'error');
        } finally {
          submitButton.disabled = false;
        }
      });
    })();
  </script>
  <script src="assets/site-reveal.js"></script>
  <script src="assets/language-selector.js"></script>
</body>
</html>