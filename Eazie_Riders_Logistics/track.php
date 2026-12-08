<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Track a Delivery — Eazie Logistics</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="assets/site-reveal.css?v=<?php echo filemtime(__DIR__ . '/assets/site-reveal.css'); ?>">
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
    body { background: var(--surface); color: var(--ink); }
    .navbar-eazie { background: var(--primary-dark); padding: .85rem 0; box-shadow: 0 4px 24px rgba(6, 37, 45, .32); }
    .navbar-brand { color: #fff; font-weight: 800; font-size: 1.35rem; }
    .brand-mark {
      display: inline-block;
      width: 38px;
      height: 38px;
      object-fit: contain;
    }
    .navbar-brand span { color: var(--accent); }
    .nav-back { color: rgba(255,255,255,.9); text-decoration: none; font-weight: 600; }
    .nav-back:hover { color: #fff; }
    main { min-height: calc(100vh - 68px); padding: 4rem 0; }
    .tracking-wrap { max-width: 760px; margin: 0 auto; }
    .tracking-card {
      background: #fff;
      border: 1px solid var(--border);
      border-radius: 1.25rem;
      padding: clamp(1.5rem, 4vw, 2.5rem);
      box-shadow: 0 .75rem 2.5rem rgba(30,42,50,.08);
    }
    .tracking-label {
      display: inline-block;
      background: var(--primary-light);
      color: var(--primary);
      border-radius: .5rem;
      padding: .4rem 1rem;
      font-size: .78rem;
      font-weight: 700;
      letter-spacing: .08em;
      text-transform: uppercase;
    }
    .tracking-wrap h1 { font-size: clamp(2rem, 4vw, 2.75rem); font-weight: 800; letter-spacing: -1px; }
    .tracking-wrap > p { color: var(--muted); line-height: 1.7; }
    .form-control { min-height: 3.25rem; border-color: var(--border); border-radius: .75rem; }
    .form-control:focus { border-color: var(--primary); box-shadow: 0 0 0 .25rem rgba(15,76,92,.14); }
    .btn-track { min-height: 3.25rem; background: var(--primary); color: #fff; border: 0; border-radius: .75rem; font-weight: 700; }
    .btn-track:hover { background: var(--primary-dark); color: #fff; }
    .tracking-result { background: var(--primary-light); border: 1px solid var(--border); border-radius: 1rem; }
    .tracking-id { color: var(--primary); font-size: 1.3rem; font-weight: 800; letter-spacing: .04em; }
    .tracking-detail { color: var(--muted); }
    .tracking-process {
      padding: 4rem 0;
      border-top: 1px solid var(--border);
      background: linear-gradient(180deg, #fff 0%, var(--surface) 100%);
    }
    .tracking-process h2 { font-size: clamp(1.7rem, 3vw, 2.2rem); font-weight: 800; }
    .tracking-process > .container > header > p { color: var(--muted); }
    .how-step {
      height: 100%;
      padding: 1.5rem;
      border: 1px solid var(--border);
      border-top: 3px solid var(--primary);
      border-radius: .75rem;
      background: #fff;
      box-shadow: 0 .65rem 1.75rem rgba(30,42,50,.06);
    }
    .step-topline { display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.25rem; }
    .step-icon { display: grid; width: 3rem; height: 3rem; place-items: center; border-radius: .75rem; background: var(--primary-light); color: var(--primary); font-size: 1.25rem; }
    .step-num { color: var(--muted); font-size: .72rem; font-weight: 800; letter-spacing: .1em; }
    .how-step h3 { margin-bottom: .5rem; font-size: 1.1rem; font-weight: 700; }
    .how-step p { margin: 0; color: var(--muted); line-height: 1.65; }
    @media (max-width: 575px) { main { padding: 2.5rem 0; } }
  </style>
</head>
<body>
  <nav class="navbar navbar-eazie">
    <div class="container d-flex justify-content-between align-items-center">
      <a class="navbar-brand text-decoration-none" href="index.php">
        <img class="brand-mark me-2" src="assets/eazie-brand-mark.svg" alt="">Eazie<span> Logistics</span>
      </a>
      <a class="nav-back" href="index.php"><i class="bi bi-arrow-left me-1"></i>Back to home</a>
    </div>
  </nav>

  <main>
    <div class="container tracking-wrap">
      <header class="text-center mb-4">
        <span class="tracking-label mb-3">Delivery Tracking</span>
        <h1>Track your delivery</h1>
        <p>Enter your tracking number to check the latest delivery details.</p>
      </header>

      <section class="tracking-card" aria-label="Track a delivery">
        <form id="trackingForm" class="d-flex flex-column flex-sm-row gap-2">
          <label class="visually-hidden" for="trackingNumber">Tracking number</label>
          <input type="text" id="trackingNumber" class="form-control" placeholder="e.g. EAZ-100001" required>
          <button type="submit" class="btn btn-track flex-shrink-0 px-4"><i class="bi bi-search me-2"></i>Track</button>
        </form>
        <div id="trackingMessage" class="mt-3 small d-none" role="status" aria-live="polite"></div>
        <div id="trackingResult" class="tracking-result mt-4 p-4 d-none" aria-live="polite">
          <div class="d-flex flex-column flex-sm-row justify-content-between gap-2 mb-3">
            <div>
              <div class="small text-uppercase fw-semibold tracking-detail">Tracking number</div>
              <div id="resultId" class="tracking-id"></div>
            </div>
            <span id="resultStatus" class="badge rounded-pill text-bg-success align-self-start"></span>
          </div>
          <hr>
          <div class="row g-3">
            <div class="col-sm-6"><div class="small tracking-detail">From</div><div id="resultOrigin" class="fw-semibold"></div></div>
            <div class="col-sm-6"><div class="small tracking-detail">To</div><div id="resultDestination" class="fw-semibold"></div></div>
            <div class="col-sm-6"><div class="small tracking-detail">Current location</div><div id="resultLocation" class="fw-semibold"></div></div>
            <div class="col-sm-6"><div class="small tracking-detail">Service</div><div id="resultService" class="fw-semibold"></div></div>
            <div class="col-sm-6"><div class="small tracking-detail">Packages</div><div id="resultPackageCount" class="fw-semibold"></div></div>
          </div>
        </div>
      </section>
    </div>
  </main>

  <section class="tracking-process" aria-labelledby="tracking-process-title">
    <div class="container">
      <header class="text-center mb-5">
        <span class="tracking-label mb-3">Simple Process</span>
        <h2 id="tracking-process-title">How tracking works</h2>
        <p>Get the latest details about your delivery in a few steps.</p>
      </header>
      <div class="row g-3">
        <div class="col-md-4">
          <article class="how-step">
            <div class="step-topline">
              <span class="step-icon"><i class="bi bi-upc-scan" aria-hidden="true"></i></span>
              <span class="step-num">STEP 01</span>
            </div>
            <h3>Enter your tracking number</h3>
            <p>Use the ID from your shipment confirmation to find your delivery.</p>
          </article>
        </div>
        <div class="col-md-4">
          <article class="how-step">
            <div class="step-topline">
              <span class="step-icon"><i class="bi bi-search" aria-hidden="true"></i></span>
              <span class="step-num">STEP 02</span>
            </div>
            <h3>Check the latest status</h3>
            <p>See whether your shipment is processing or currently in transit.</p>
          </article>
        </div>
        <div class="col-md-4">
          <article class="how-step">
            <div class="step-topline">
              <span class="step-icon"><i class="bi bi-geo-alt" aria-hidden="true"></i></span>
              <span class="step-num">STEP 03</span>
            </div>
            <h3>Review delivery details</h3>
            <p>View the origin, destination, current location, and service type.</p>
          </article>
        </div>
      </div>
    </div>
  </section>

  <script>
    (function() {
      'use strict';

      const form = document.getElementById('trackingForm');
      const input = document.getElementById('trackingNumber');
      const message = document.getElementById('trackingMessage');
      const result = document.getElementById('trackingResult');
      const shipments = JSON.parse(localStorage.getItem('eazieShipments') || '{}');
      shipments['EAZ-100001'] = shipments['EAZ-100001'] || {
        id: 'EAZ-100001',
        origin: 'Lagos',
        destination: 'Abuja',
        currentLocation: 'Ibadan Express',
        currentStep: 2,
        packageCount: 1,
        serviceType: 'Standard Ground'
      };

      const queryId = new URLSearchParams(window.location.search).get('id');
      if (queryId) input.value = queryId.trim().toUpperCase();

      form.addEventListener('submit', function(event) {
        event.preventDefault();
        const id = input.value.trim().toUpperCase();
        const delivery = shipments[id];
        result.classList.add('d-none');
        message.classList.remove('d-none', 'text-danger', 'text-success');

        if (!delivery) {
          message.textContent = 'We could not find that tracking number. Please check it and try again.';
          message.classList.add('text-danger');
          return;
        }

        const inTransit = Number(delivery.currentStep) >= 2;
        document.getElementById('resultId').textContent = delivery.id || id;
        document.getElementById('resultStatus').textContent = inTransit ? 'In transit' : 'Processing';
        document.getElementById('resultStatus').className = 'badge rounded-pill align-self-start ' + (inTransit ? 'text-bg-primary' : 'text-bg-success');
        document.getElementById('resultOrigin').textContent = delivery.origin || 'Not available';
        document.getElementById('resultDestination').textContent = delivery.destination || 'Not available';
        document.getElementById('resultLocation').textContent = delivery.currentLocation || delivery.origin || 'Processing';
        document.getElementById('resultService').textContent = delivery.serviceType || 'Standard delivery';
        const packageCount = Number(delivery.packageCount) || 1;
        document.getElementById('resultPackageCount').textContent = packageCount + (packageCount === 1 ? ' package' : ' packages');
        message.textContent = 'Delivery found.';
        message.classList.add('text-success');
        result.classList.remove('d-none');
      });

      if (queryId) form.requestSubmit();
    })();
  </script>
  <script src="assets/site-reveal.js?v=<?php echo filemtime(__DIR__ . '/assets/site-reveal.js'); ?>"></script>
  <script src="assets/language-selector.js"></script>
</body>
</html>
