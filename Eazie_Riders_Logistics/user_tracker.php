<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#06252d">
  <title>Track Your Shipment — Eazie Logistics</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="assets/site-reveal.css?v=<?php echo filemtime(__DIR__ . '/assets/site-reveal.css'); ?>">
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
  <link rel="stylesheet" href="assets/shipment-map.css?v=<?php echo filemtime(__DIR__ . '/assets/shipment-map.css'); ?>">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    :root {
      --primary: #0a3743;
      --primary-dark: #06252d;
      --primary-light: #e6f0f2;
      --accent: #c79a5b;
      --ink: #1e2a32;
      --muted: #6b7b85;
      --border: #d8e0e5;
      --surface: #f4f7f9;
    }
    * { font-family: Inter, sans-serif; }
    body { margin: 0; color: var(--ink); background: var(--surface); }
    .navbar-eazie {
      padding: .75rem 0;
      background: rgba(6, 37, 45, .97);
      box-shadow: 0 8px 26px rgba(6, 37, 45, .2);
      backdrop-filter: blur(14px);
    }
    .navbar-eazie > .container { min-height: 48px; }
    .navbar-eazie .navbar-brand {
      display: inline-flex;
      align-items: center;
      gap: .8rem;
      color: #fff;
      font-size: 1.35rem;
      font-weight: 800;
      letter-spacing: -.5px;
      line-height: 1.05;
    }
    .navbar-brand:hover { color: #fff; }
    .navbar-brand-logo { display: block; width: 56px; height: 56px; flex: 0 0 56px; object-fit: contain; }
    .navbar-brand-copy { display: flex; flex-direction: column; white-space: nowrap; }
    .navbar-brand-name { color: #fff; font-size: 1.16rem; }
    .navbar-brand-name > span { color: var(--accent); }
    .navbar-motto { display: block; margin-top: .3rem; color: rgba(255,255,255,.75); font-size: .62rem; font-weight: 500; letter-spacing: .055em; line-height: 1.2; }
    .brand-mark { width: 38px; height: 38px; flex: 0 0 38px; object-fit: contain; }
    .navbar-eazie .navbar-collapse { align-items: center; }
    .navbar-eazie .navbar-nav { gap: .15rem !important; }
    .navbar-eazie .nav-link { position: relative; padding: .7rem .8rem !important; border-radius: .5rem; color: rgba(255,255,255,.85); font-size: .88rem; font-weight: 500; transition: color .2s, background .2s; }
    .navbar-eazie .nav-link:hover,
    .navbar-eazie .nav-link:focus { background: rgba(255,255,255,.1); color: #fff; }
    .navbar-eazie .navbar-toggler { display: grid; width: 44px; height: 44px; place-items: center; border: 1px solid rgba(255,255,255,.24); border-radius: .7rem; color: #fff; }
    .navbar-eazie .navbar-toggler:hover { background: rgba(255,255,255,.1); }
    .navbar-eazie .navbar-toggler i { font-size: 1.5rem; }
    .btn-nav-outline { display: inline-flex; align-items: center; justify-content: center; padding: .65rem 1.1rem; border: 1.5px solid var(--accent); border-radius: .7rem; background: var(--accent); color: var(--ink); font-size: .88rem; font-weight: 600; white-space: nowrap; transition: all .2s; }
    .btn-nav-outline:hover { border-color: #b8894a; background: #b8894a; color: #fff; }
    @media (min-width: 992px) { .navbar-eazie .navbar-toggler { display: none; } }
    @media (max-width: 991px) {
      .navbar-eazie .navbar-collapse { margin-top: .75rem; padding: .75rem; border: 1px solid rgba(255,255,255,.1); border-radius: .9rem; background: rgba(3,29,36,.98); }
      .navbar-eazie .navbar-nav { gap: .2rem !important; }
      .navbar-eazie .nav-link { padding: .75rem .85rem !important; }
      .navbar-eazie .navbar-collapse > .d-flex { padding: .5rem .85rem .25rem; }
    }
    .hero {
      position: relative;
      isolation: isolate;
      display: flex;
      align-items: center;
      min-height: 650px;
      padding: 5.25rem 0;
      overflow: hidden;
      background: var(--primary-dark);
    }
    .hero::before {
      position: absolute;
      z-index: -2;
      inset: 0;
      content: "";
      background: url("assets/hero-cargo-ship.jpg") center 55% / cover no-repeat;
    }
    .hero::after {
      position: absolute;
      z-index: -1;
      inset: 0;
      content: "";
      background: linear-gradient(90deg, rgba(4, 31, 38, .88) 0%, rgba(6, 37, 45, .78) 45%, rgba(6, 37, 45, .48) 100%);
    }
    .hero-copy { max-width: 600px; color: #fff; }
    .eyebrow {
      display: inline-flex;
      align-items: center;
      gap: .5rem;
      padding: .48rem .85rem;
      border: 1px solid rgba(255,255,255,.28);
      border-radius: 999px;
      background: rgba(255,255,255,.1);
      color: #f1d8b4;
      font-size: .76rem;
      font-weight: 700;
      letter-spacing: .1em;
      text-transform: uppercase;
    }
    .hero h1 {
      max-width: 590px;
      margin: 1.2rem 0 1rem;
      color: var(--accent);
      font-size: clamp(2.7rem, 5vw, 4.4rem);
      font-weight: 800;
      letter-spacing: -.04em;
      line-height: 1.04;
    }
    .hero-copy > p { max-width: 500px; color: rgba(255,255,255,.8); font-size: 1.08rem; line-height: 1.8; }
    .hero-points { display: flex; flex-wrap: wrap; gap: .8rem 1.35rem; margin-top: 1.8rem; color: rgba(255,255,255,.9); font-size: .9rem; font-weight: 600; }
    .hero-points i { margin-right: .38rem; color: #e4bf8e; }
    .tracker-card {
      position: relative;
      overflow: hidden;
      padding: clamp(1.5rem, 4vw, 2.15rem);
      border: 1px solid rgba(255,255,255,.82);
      border-radius: 1.15rem;
      background: linear-gradient(150deg, #fff 0%, #f8fbfb 100%);
      box-shadow: 0 1.5rem 4rem rgba(0,0,0,.27), 0 0 0 1px rgba(6,37,45,.06);
    }
    .tracker-card::before {
      position: absolute;
      top: 0;
      left: 2rem;
      width: 3.5rem;
      height: 4px;
      border-radius: 0 0 4px 4px;
      background: var(--accent);
      content: "";
    }
    .tracker-card-head { display: flex; align-items: center; justify-content: space-between; gap: .75rem; }
    .tracker-card-kicker { display: inline-flex; align-items: center; gap: .4rem; color: var(--primary); font-size: .68rem; font-weight: 800; letter-spacing: .08em; }
    .tracker-card-kicker i { color: #387454; font-size: .85rem; }
    .tracker-card-icon {
      display: grid;
      width: 3.15rem;
      height: 3.15rem;
      place-items: center;
      border: 1px solid #d8e8e9;
      border-radius: .85rem;
      background: linear-gradient(145deg, #eef6f6, #e1eeee);
      color: var(--primary);
      font-size: 1.35rem;
    }
    .tracker-card h2 { margin: 1rem 0 .45rem; font-size: 1.6rem; font-weight: 800; letter-spacing: -.035em; }
    .tracker-card > p { margin-bottom: 1.3rem; color: var(--muted); font-size: .93rem; line-height: 1.65; }
    .form-label { margin-bottom: .5rem; color: var(--ink); font-size: .82rem; font-weight: 700; }
    .tracker-card .input-group { gap: .55rem; }
    .tracker-card .input-group > .tracking-input,
    .tracker-card .input-group > .btn-track { border-radius: .75rem !important; }
    .tracking-input {
      min-width: 0;
      min-height: 3.4rem;
      border: 1px solid var(--border);
      border-radius: .75rem;
      background: #fff;
      font-size: .95rem;
      transition: border-color .2s, box-shadow .2s;
    }
    .tracking-input:focus { border-color: var(--primary); box-shadow: 0 0 0 .22rem rgba(10,55,67,.13); }
    .btn-track {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      min-height: 3.4rem;
      border: 0;
      border-radius: .75rem;
      background: var(--primary);
      color: #fff;
      font-weight: 700;
      box-shadow: 0 .4rem .9rem rgba(10,55,67,.18);
      transition: background .2s, transform .2s, box-shadow .2s;
    }
    .btn-track:hover { transform: translateY(-1px); background: var(--primary-dark); color: #fff; box-shadow: 0 .6rem 1.1rem rgba(10,55,67,.24); }
    .form-hint { color: var(--muted); font-size: .75rem; line-height: 1.5; }
    .tracking-message { font-size: .88rem; line-height: 1.55; }
    .tracking-result {
      margin-top: 1.25rem;
      border: 1px solid var(--border);
      border-radius: 1rem;
      background: #fff;
      overflow: hidden;
    }
    .tracking-result-header {
      display: flex;
      align-items: flex-start;
      justify-content: space-between;
      gap: 1rem;
      padding: 1.15rem 1.2rem;
      border-bottom: 1px solid var(--border);
    }
    .result-label { color: var(--muted); font-size: .68rem; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; }
    .result-id { margin-top: .2rem; color: var(--primary); font-size: 1.2rem; font-weight: 800; letter-spacing: .04em; }
    .result-status { flex: 0 0 auto; padding: .45rem .75rem; border-radius: 999px; background: #e4f2e9; color: #23663b; font-size: .75rem; font-weight: 700; }
    .delivery-address-bar {
      display: flex;
      align-items: center;
      gap: .65rem;
      min-height: 62px;
      padding: .85rem 1.2rem;
      border-bottom: 1px solid var(--border);
      color: #4d5f64;
      font-size: .86rem;
      line-height: 1.45;
    }
    .delivery-address-bar i { flex: 0 0 auto; color: var(--ink); font-size: 1.25rem; }
    .delivery-address-bar strong { color: var(--ink); }
    .tracking-timeline {
      position: relative;
      padding: 1.15rem 1.2rem 1.25rem;
    }
    .timeline-item {
      position: relative;
      display: grid;
      grid-template-columns: 22px minmax(0, 1fr);
      gap: .75rem;
      min-height: 82px;
    }
    .timeline-item:last-child { min-height: 48px; }
    .timeline-item::before {
      position: absolute;
      top: 17px;
      bottom: -17px;
      left: 10px;
      width: 1.5px;
      background: #d0d8db;
      content: '';
    }
    .timeline-item:last-child::before { display: none; }
    .timeline-item.is-complete::before,
    .timeline-item.is-current::before { background: #69bd8a; }
    .timeline-marker {
      position: relative;
      z-index: 1;
      width: 18px;
      height: 18px;
      margin-top: 2px;
      border: 2px solid #cbd5d8;
      border-radius: 50%;
      background: #fff;
    }
    .timeline-item.is-complete .timeline-marker,
    .timeline-item.is-current .timeline-marker {
      border: 5px solid #69bd8a;
      background: #fff;
    }
    .timeline-item.is-current .timeline-marker {
      box-shadow: 0 0 0 4px rgba(105, 189, 138, .14);
    }
    .timeline-content { min-width: 0; }
    .timeline-title {
      margin: 0 0 .38rem;
      color: #7d8c90;
      font-size: 1rem;
      font-weight: 600;
    }
    .timeline-item.is-complete .timeline-title,
    .timeline-item.is-current .timeline-title {
      color: #238a4c;
    }
    .timeline-message {
      max-width: 430px;
      margin: 0;
      padding: .55rem .7rem;
      border: 1px solid #e4e9ea;
      border-radius: .45rem;
      background: #f7f9f9;
      color: #69787c;
      font-size: .82rem;
      line-height: 1.45;
    }
    .timeline-item.is-complete .timeline-message,
    .timeline-item.is-current .timeline-message {
      border-color: #d8e6dc;
      background: #f4faf6;
    }
    .timeline-time {
      display: block;
      margin-top: .25rem;
      color: #8b999c;
      font-size: .72rem;
    }
    .tracking-details-row {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: .65rem;
      padding: .85rem 1.2rem 1.1rem;
      border-top: 1px solid var(--border);
      background: #fafbfb;
    }
    .tracking-detail-chip strong { display: block; margin-top: .2rem; color: var(--ink); font-size: .82rem; }
    .trust-strip { padding: 1.2rem 0; border-bottom: 1px solid var(--border); background: #fff; }
    .trust-item { display: flex; align-items: center; justify-content: center; gap: .6rem; color: var(--muted); font-size: .82rem; font-weight: 600; }
    .trust-item i {
      display: grid;
      width: 2rem;
      height: 2rem;
      flex: 0 0 2rem;
      place-items: center;
      border-radius: .6rem;
      background: var(--trust-tint);
      color: var(--trust-color);
      font-size: 1rem;
    }
    .trust-item-lookup { --trust-color: #0d6efd; --trust-tint: #e7f1ff; }
    .trust-item-location { --trust-color: #198754; --trust-tint: #d1e7dd; }
    .trust-item-delivery { --trust-color: #b58100; --trust-tint: #fff3cd; }
    .trust-item-support { --trust-color: #0aa2c0; --trust-tint: #cff4fc; }
    .help-section { padding: 4.25rem 0 4.75rem; }
    .help-section h2 { font-size: clamp(1.65rem, 3vw, 2.15rem); font-weight: 800; letter-spacing: -.045em; }
    .help-section > .container > p { max-width: 560px; margin: .7rem auto 0; color: var(--muted); line-height: 1.7; }
    .help-card {
      --help-accent: #99703c;
      --help-tint: #f6f1e8;
      display: flex;
      min-height: 14rem;
      height: 100%;
      flex-direction: column;
      padding: 1.5rem;
      border: 1px solid var(--border);
      border-top: 3px solid var(--help-accent);
      border-radius: .75rem;
      background: linear-gradient(155deg, #fff 45%, var(--help-tint) 145%);
      box-shadow: 0 .65rem 1.75rem rgba(30,42,50,.06);
      transition: transform 220ms ease, box-shadow 220ms ease;
    }
    .help-card:hover { transform: translateY(-4px); box-shadow: 0 1rem 2rem rgba(30,42,50,.11); }
    .help-card-lookup { --help-accent: #0a6675; --help-tint: #e8f3f4; }
    .help-card-entry { --help-accent: #99703c; --help-tint: #f6f1e8; }
    .help-card-support { --help-accent: #3c7659; --help-tint: #edf4ef; }
    .help-card-head { display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.25rem; }
    .help-card-icon { display: grid; width: 2.75rem; height: 2.75rem; place-items: center; border-radius: .65rem; background: var(--help-tint); color: var(--help-accent); font-size: 1.2rem; }
    .help-card-number { color: var(--help-accent); font-size: .72rem; font-weight: 800; }
    .help-card h3 { margin: 0 0 .5rem; font-size: 1rem; font-weight: 700; }
    .help-card p { margin: 0; color: var(--muted); font-size: .86rem; line-height: 1.65; }
    .footer-eazie {
      padding: 3rem 0 1.5rem;
      margin-top: 2rem;
      background: var(--ink);
      color: #9aa8b0;
    }
    .footer-eazie h6 {
      margin-bottom: 1rem;
      color: #fff;
      font-size: .95rem;
      font-weight: 700;
    }
    .footer-eazie input::placeholder { color: #c1cbd0; opacity: 1; }
    .footer-eazie a {
      display: block;
      margin-bottom: .5rem;
      color: #9aa8b0;
      font-size: .9rem;
      text-decoration: none;
      transition: color .2s, transform .2s;
    }
    .footer-eazie a:hover { color: #fff; transform: translateX(3px); }
    .footer-eazie .footer-bottom {
      margin-top: 2rem;
      padding-top: 1.5rem;
      border-top: 1px solid rgba(255,255,255,.08);
      color: #7a8a93;
      font-size: .85rem;
    }
    .footer-eazie .footer-bottom a { margin-bottom: 0; }
    .footer-eazie .social-links a { margin-bottom: 0; }
    .footer-eazie .newsletter-form input { min-width: 0; }
    .footer-eazie .newsletter-form button {
      flex: 0 0 auto;
      border: 0;
      border-radius: .75rem;
      padding: .6rem 1.2rem;
      background: var(--accent);
      color: var(--ink);
      font-weight: 700;
    }
    .footer-eazie .newsletter-form button:hover { background: #b8894a; color: #fff; }
    @media (max-width: 991.98px) {
      .hero { min-height: auto; padding: 4rem 0; }
      .hero-copy { margin-bottom: 2rem; }
    }
    @media (max-width: 575.98px) {
      .navbar-eazie { padding: .6rem 0; }
      .navbar-brand-logo { width: 48px; height: 48px; flex-basis: 48px; }
      .navbar-brand-name { font-size: 1.05rem; }
      .navbar-motto { font-size: .57rem; }
      .hero { padding: 1.1rem 0 1.8rem; }
      .hero-copy { margin-bottom: .7rem !important; }
      .hero h1 { margin: .6rem 0 .45rem; font-size: 2.05rem; line-height: 1.08; letter-spacing: 0; }
      .hero-copy > p { font-size: .92rem; line-height: 1.48; }
      .hero-points { display: none; }
      .hero::after { background: rgba(6, 37, 45, .78); }
      .trust-item { justify-content: flex-start; font-size: .76rem; }
      .result-grid { gap: .85rem .5rem; }
      .help-card { min-height: 0; padding: 1.25rem; }
    }
    @media (prefers-reduced-motion: reduce) {
      *, *::before, *::after { scroll-behavior: auto !important; transition-duration: .01ms !important; }
    }
  </style>
</head>
<body id="top">
  <nav class="navbar navbar-expand-lg navbar-eazie sticky-top">
    <div class="container">
      <a class="navbar-brand" href="index.php#top" aria-label="Eazie Logistics home">
        <img class="navbar-brand-logo" src="assets/uchelogo-high-contrast.png" alt="">
        <span class="navbar-brand-copy">
          <span class="navbar-brand-name">Eazie<span> Logistics</span></span>
          <small class="navbar-motto">Every mile, delivered with care.</small>
        </span>
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#trackerNavMenu" aria-controls="trackerNavMenu" aria-expanded="false" aria-label="Toggle navigation">
        <i class="bi bi-list" aria-hidden="true"></i>
      </button>
      <div class="collapse navbar-collapse" id="trackerNavMenu">
        <ul class="navbar-nav mx-auto gap-1">
          <li class="nav-item"><a class="nav-link" href="index.php#top"><i class="bi bi-house-door me-1" aria-hidden="true"></i>Home</a></li>
          <li class="nav-item"><a class="nav-link" href="index.php#services"><i class="bi bi-boxes me-1" aria-hidden="true"></i>Services</a></li>
          <li class="nav-item"><a class="nav-link" href="index.php#how-it-works"><i class="bi bi-signpost-split me-1" aria-hidden="true"></i>How It Works</a></li>
          <li class="nav-item"><a class="nav-link" href="https://mail.google.com/mail/?view=cm&amp;fs=1&amp;to=Eazieimportandexport@gmail.com&amp;su=Shipment%20Enquiry" target="_blank" rel="noopener noreferrer"><i class="bi bi-envelope me-1" aria-hidden="true"></i>Contact</a></li>
        </ul>
        <div class="d-flex gap-2 mt-3 mt-lg-0">
          <a href="user_tracker.php" class="btn btn-nav-outline"><i class="bi bi-search me-1" aria-hidden="true"></i>Track Package</a>
        </div>
      </div>
    </div>
  </nav>

  <main>
    <section class="hero">
      <div class="container">
        <div class="row align-items-center g-lg-5">
          <div class="col-lg-7">
            <div class="hero-copy">
              <span class="eyebrow"><i class="bi bi-globe2" aria-hidden="true"></i> Every shipment, in view</span>
              <h1>Your delivery is going places.</h1>
              <p>From pickup to arrival, keep up with your shipment every step of the way. Enter your tracking number to see its latest details.</p>
              <div class="hero-points">
                <span><i class="bi bi-check-circle-fill" aria-hidden="true"></i>Simple tracking</span>
                <span><i class="bi bi-check-circle-fill" aria-hidden="true"></i>Clear delivery details</span>
                <span><i class="bi bi-check-circle-fill" aria-hidden="true"></i>Local and worldwide</span>
              </div>
            </div>
          </div>
          <div class="col-lg-5">
            <section class="tracker-card" aria-labelledby="trackerHeading">
              <div class="tracker-card-head">
                <span class="tracker-card-icon"><i class="bi bi-box-seam" aria-hidden="true"></i></span>
                <span class="tracker-card-kicker"><i class="bi bi-shield-check" aria-hidden="true"></i>SECURE LOOKUP</span>
              </div>
              <h2 id="trackerHeading">Track a shipment</h2>
              <p>Enter the tracking number from your shipment confirmation.</p>
              <form id="trackingForm" novalidate>
                <label class="form-label" for="trackingNumber">Tracking number</label>
                <div class="input-group">
                  <input
                    type="text"
                    id="trackingNumber"
                    class="form-control tracking-input"
                    placeholder="e.g. EAZ-123456"
                    autocomplete="off"
                    autocapitalize="characters"
                    maxlength="40"
                    aria-describedby="trackingHint trackingMessage"
                    required
                  >
                  <button type="submit" class="btn btn-track px-3 px-sm-4">
                    <i class="bi bi-search me-sm-2" aria-hidden="true"></i><span>Track package</span>
                  </button>
                </div>
                <div id="trackingHint" class="form-hint mt-2"><i class="bi bi-lock me-1" aria-hidden="true"></i>Your tracking number is only used to look up your shipment.</div>
              </form>
              <div id="trackingMessage" class="tracking-message mt-3 d-none" role="status" aria-live="polite"></div>
              <section id="trackingResult" class="tracking-result d-none" aria-label="Shipment tracking details" aria-live="polite">
                <div class="tracking-result-header">
                  <div>
                    <div class="result-label">Tracking number</div>
                    <div id="resultId" class="result-id"></div>
                  </div>
                  <span id="resultStatus" class="result-status"></span>
                </div>
                <div class="delivery-address-bar">
                  <i class="bi bi-truck" aria-hidden="true"></i>
                  <span><strong>Delivery address:</strong> <span id="resultAddress"></span></span>
                </div>
                <section class="tracking-map-card" aria-label="Current shipment location">
                  <header class="tracking-map-heading">
                    <div class="tracking-map-heading-main">
                      <span class="tracking-map-heading-icon"><i class="bi bi-map" aria-hidden="true"></i></span>
                      <div class="tracking-map-heading-copy">
                        <span class="tracking-map-kicker">Shipment location</span>
                        <h3>Current position</h3>
                        <p id="shipmentMapLocation" class="tracking-map-location">Waiting for location</p>
                      </div>
                    </div>
                    <span class="tracking-map-live"><span class="tracking-map-live-dot"></span>MAP</span>
                  </header>
                  <div id="shipmentMap" class="tracking-map" role="region" aria-label="OpenStreetMap showing the current shipment location"></div>
                  <footer class="tracking-map-footer">
                    <p id="shipmentMapStatus" class="tracking-map-status" role="status" aria-live="polite"><i class="bi bi-info-circle" aria-hidden="true"></i><span>Map position appears when the logistics team adds coordinates.</span></p>
                    <span id="shipmentMapCoordinates" class="tracking-map-coordinates"></span>
                  </footer>
                </section>
                <div class="tracking-timeline" id="trackingTimeline" aria-label="Shipment progress timeline"></div>
                <div class="tracking-details-row">
                  <div class="tracking-detail-chip"><div class="result-label">From</div><strong id="resultOrigin"></strong></div>
                  <div class="tracking-detail-chip"><div class="result-label">To</div><strong id="resultDestination"></strong></div>
                  <div class="tracking-detail-chip"><div class="result-label">Service</div><strong id="resultService"></strong></div>
                  <div class="tracking-detail-chip"><div class="result-label">Latest location</div><strong id="resultLocation"></strong></div>
                  <div class="tracking-detail-chip"><div class="result-label">Packages</div><strong id="resultPackageCount"></strong></div>
                </div>
              </section>
            </section>
          </div>
        </div>
      </div>
    </section>

    <section class="trust-strip" aria-label="Tracking benefits">
      <div class="container">
        <div class="row g-3">
          <div class="col-6 col-lg-3"><div class="trust-item trust-item-lookup"><i class="bi bi-search" aria-hidden="true"></i>Quick lookup</div></div>
          <div class="col-6 col-lg-3"><div class="trust-item trust-item-location"><i class="bi bi-geo-alt" aria-hidden="true"></i>Location at a glance</div></div>
          <div class="col-6 col-lg-3"><div class="trust-item trust-item-delivery"><i class="bi bi-shield-check" aria-hidden="true"></i>Reliable delivery</div></div>
          <div class="col-6 col-lg-3"><div class="trust-item trust-item-support"><i class="bi bi-headset" aria-hidden="true"></i>Here when you need us</div></div>
        </div>
      </div>
    </section>

    <section class="help-section text-center">
      <div class="container">
        <span class="eyebrow" style="background:var(--primary-light);border-color:var(--border);color:var(--primary);"><i class="bi bi-info-circle" aria-hidden="true"></i> Need a hand?</span>
        <h2 class="mt-3">Tracking made straightforward</h2>
        <p>Find your tracking number in the shipment confirmation, enter it above, and view the delivery information available for that shipment.</p>
        <div class="row g-3 mt-3 text-start">
          <div class="col-md-4">
            <article class="help-card help-card-lookup">
              <div class="help-card-head">
                <span class="help-card-icon"><i class="bi bi-envelope-paper" aria-hidden="true"></i></span>
                <span class="help-card-number">01</span>
              </div>
              <h3>Find your number</h3>
              <p>Your tracking ID is shown when your shipment is created. It looks like EAZ-123456.</p>
            </article>
          </div>
          <div class="col-md-4">
            <article class="help-card help-card-entry">
              <div class="help-card-head">
                <span class="help-card-icon"><i class="bi bi-search" aria-hidden="true"></i></span>
                <span class="help-card-number">02</span>
              </div>
              <h3>Enter it above</h3>
              <p>Type your tracking ID and select “Track package” to look up the shipment.</p>
            </article>
          </div>
          <div class="col-md-4">
            <article class="help-card help-card-support">
              <div class="help-card-head">
                <span class="help-card-icon"><i class="bi bi-chat-dots" aria-hidden="true"></i></span>
                <span class="help-card-number">03</span>
              </div>
              <h3>Still need help?</h3>
              <p>Check that the tracking number is correct, or contact our team for assistance.</p>
            </article>
          </div>
        </div>
      </div>
    </section>
  </main>

  <footer class="footer-eazie">
    <div class="container">
      <div class="row g-4">
        <div class="col-lg-4">
          <div class="d-flex align-items-center gap-2 mb-3">
            <img class="brand-mark" src="assets/eazie-brand-mark.svg" alt="">
            <span class="fw-bold fs-5 text-white">Eazie Logistics</span>
          </div>
          <p style="font-size:.9rem; line-height:1.7; max-width:300px;">
            Swift, reliable, and transparent courier logistics for individuals and businesses across Nigeria.
          </p>
          <div class="social-links d-flex gap-3 mt-3">
            <a href="#" class="fs-5" aria-label="Eazie Logistics on X"><i class="bi bi-twitter-x" aria-hidden="true"></i></a>
            <a href="#" class="fs-5" aria-label="Eazie Logistics on Facebook"><i class="bi bi-facebook" aria-hidden="true"></i></a>
            <a href="https://www.instagram.com/eazie_import?rpxt=bzYxb3ppbmFweTFm&amp;utm_source=qr" class="fs-5" target="_blank" rel="noopener noreferrer" aria-label="Visit Eazie Logistics on Instagram"><i class="bi bi-instagram" aria-hidden="true"></i></a>
            <a href="#" class="fs-5" aria-label="Eazie Logistics on LinkedIn"><i class="bi bi-linkedin" aria-hidden="true"></i></a>
          </div>
        </div>
        <div class="col-6 col-lg-2">
          <h6>Company</h6>
          <a href="#">About Us</a>
          <a href="#">Careers</a>
          <a href="#">Press</a>
          <a href="#">Contact</a>
        </div>
        <div class="col-6 col-lg-2">
          <h6>Services</h6>
          <a href="#">Same-Day</a>
          <a href="#">Freight</a>
          <a href="#">Insurance</a>
          <a href="#">API Access</a>
        </div>
        <div class="col-lg-4">
          <h6>Stay Updated</h6>
          <p style="font-size:.88rem;">Get delivery tips and product updates. No spam.</p>
          <div class="newsletter-form d-flex gap-2">
            <input type="email" class="form-control rounded-pill" placeholder="Your email" aria-label="Your email address" style="background:rgba(255,255,255,.07); border:1px solid rgba(255,255,255,.1); color:#fff; padding:.6rem 1.2rem;">
            <button type="button">Go</button>
          </div>
        </div>
      </div>
      <div class="footer-bottom d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
        <span>&copy; <span id="currentYear"></span> Eazie Logistics. All rights reserved.</span>
        <div class="d-flex gap-3">
          <a href="index.php" class="d-inline">Back to home</a>
          <a href="#" class="d-inline">Privacy Policy</a>
          <a href="#" class="d-inline">Terms of Service</a>
        </div>
      </div>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
  <script src="assets/shipment-map.js?v=<?php echo filemtime(__DIR__ . '/assets/shipment-map.js'); ?>"></script>
  <script>
    (function() {
      'use strict';

      const form = document.getElementById('trackingForm');
      const input = document.getElementById('trackingNumber');
      const message = document.getElementById('trackingMessage');
      const result = document.getElementById('trackingResult');
      document.getElementById('currentYear').textContent = String(new Date().getFullYear());

      function showMessage(text, type) {
        message.textContent = text;
        message.className = 'tracking-message mt-3 text-' + type;
      }

      function normalizeTrackingId(value) {
        const compactId = String(value || '').trim().toUpperCase().replace(/[\s-]/g, '');
        const match = compactId.match(/^EAZ([0-9]{6})$/);
        return match ? 'EAZ-' + match[1] : compactId;
      }

      async function trackShipment(id) {
        result.classList.add('d-none');
        let delivery = null;
        let storageUnavailable = false;
        let shipments;
        try {
          const storedShipments = localStorage.getItem('eazieShipments');
          shipments = storedShipments ? JSON.parse(storedShipments) : {};
        } catch (error) {
          storageUnavailable = true;
          shipments = {};
        }

        if (shipments && typeof shipments === 'object' && !Array.isArray(shipments)) {
          delivery = shipments[id];
        }

        if (!delivery) {
          showMessage('Searching online for your shipment...', 'secondary');
          const controller = new AbortController();
          const timeoutId = window.setTimeout(function() { controller.abort(); }, 5000);
          try {
            const response = await fetch('shipment-api.php?id=' + encodeURIComponent(id), {
              headers: { Accept: 'application/json' },
              cache: 'no-store',
              signal: controller.signal
            });
            const payload = await response.json();
            if (response.ok && payload && payload.shipment && typeof payload.shipment === 'object') {
              delivery = payload.shipment;
            }
          } catch (error) {
            delivery = null;
          } finally {
            window.clearTimeout(timeoutId);
          }
        }

        if (!delivery || typeof delivery !== 'object') {
          result.classList.add('d-none');
          showMessage(
            storageUnavailable
              ? 'Shipment data could not be read. Please try again or contact our team.'
              : 'We could not find that tracking number. Check it and try again.',
            'danger'
          );
          return;
        }

        const currentStep = Math.max(0, Math.min(4, Number(delivery.currentStep) || 0));
        const statusNames = ['Processing', 'Picked up', 'In transit', 'Out for delivery', 'Delivered'];
        document.getElementById('resultId').textContent = String(delivery.id || id);
        document.getElementById('resultStatus').textContent = statusNames[currentStep];
        document.getElementById('resultOrigin').textContent = String(delivery.origin || 'Not available');
        document.getElementById('resultDestination').textContent = String(delivery.destination || 'Not available');
        document.getElementById('resultLocation').textContent = String(delivery.currentLocation || delivery.origin || 'Processing');
        document.getElementById('resultService').textContent = String(delivery.serviceType || 'Standard delivery');
        const packageCount = Number(delivery.packageCount) || 1;
        document.getElementById('resultPackageCount').textContent = packageCount + (packageCount === 1 ? ' package' : ' packages');
        const receiver = delivery.receiver && typeof delivery.receiver === 'object' ? delivery.receiver : {};
        document.getElementById('resultAddress').textContent = String(receiver.address || delivery.destination || 'Not available');

        const timelineSteps = [
          ['Delivered', 'Your package has been delivered.', 'Delivered'],
          ['Out for delivery', 'Your package is out for delivery.', 'Out for delivery'],
          ['In transit', 'Your package is moving through the delivery network.', 'In transit'],
          ['Packaged', 'Your package has been packed and prepared for dispatch.', 'Picked up'],
          ['Shipped', 'The merchant has shipped the item and is notifying the carrier.', 'Processing']
        ];
        const timeline = document.getElementById('trackingTimeline');
        timeline.replaceChildren();
        const stepTimes = delivery.stepTimes && typeof delivery.stepTimes === 'object' ? delivery.stepTimes : {};

        timelineSteps.forEach(function(stepInfo, timelineIndex) {
          const shipmentStep = 4 - timelineIndex;
          const item = document.createElement('div');
          item.className = 'timeline-item';
          if (shipmentStep < currentStep) item.classList.add('is-complete');
          if (shipmentStep === currentStep) item.classList.add('is-current');

          const marker = document.createElement('span');
          marker.className = 'timeline-marker';
          marker.setAttribute('aria-hidden', 'true');

          const content = document.createElement('div');
          content.className = 'timeline-content';
          const title = document.createElement('h3');
          title.className = 'timeline-title';
          title.textContent = stepInfo[0];
          const message = document.createElement('p');
          message.className = 'timeline-message';
          message.textContent = stepInfo[1];
          const timeValue = stepTimes[String(shipmentStep)] || 'Pending';
          const time = document.createElement('span');
          time.className = 'timeline-time';
          time.textContent = timeValue;

          content.append(title, message, time);
          item.append(marker, content);
          timeline.appendChild(item);
        });

        showMessage('Shipment found. Here are the latest details available.', 'success');
        result.classList.remove('d-none');
        if (typeof window.updateShipmentMap === 'function') {
          window.updateShipmentMap(delivery);
        }
      }

      form.addEventListener('submit', function(event) {
        event.preventDefault();
        const id = normalizeTrackingId(input.value);
        if (!id) {
          result.classList.add('d-none');
          showMessage('Enter your tracking number to continue.', 'danger');
          input.focus();
          return;
        }
        input.value = id;
        trackShipment(id);
      });

      const queryId = new URLSearchParams(window.location.search).get('id');
      if (queryId) {
        input.value = normalizeTrackingId(queryId);
        trackShipment(input.value);
      }

    })();
  </script>
  <script src="assets/site-reveal.js?v=<?php echo filemtime(__DIR__ . '/assets/site-reveal.js'); ?>"></script>
  <script src="assets/language-selector.js"></script>
</body>
</html>
