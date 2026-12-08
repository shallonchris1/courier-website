<?php
session_start();
if (empty($_SESSION['shipment_email_csrf'])) {
  $_SESSION['shipment_email_csrf'] = bin2hex(random_bytes(32));
}
$shipmentEmailCsrf = json_encode($_SESSION['shipment_email_csrf']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Create a Delivery — Eazie Logistics</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    :root {
      --eazie-primary: #0a3743;
      --eazie-primary-dark: #06252d;
      --eazie-primary-light: #e6f0f2;
      --eazie-accent: #c79a5b;
      --eazie-accent-dark: #b8894a;
      --eazie-ink: #1e2a32;
      --eazie-muted: #6b7b85;
      --eazie-border: #d8e0e5;
      --eazie-surface: #f4f7f9;
    }
    * { font-family: Inter, sans-serif; }
    body { background: var(--eazie-surface); color: var(--eazie-ink); }

    /* ---------- NAVBAR ---------- */
    .navbar-eazie {
      background: var(--eazie-primary-dark);
      padding: 0.85rem 0;
      box-shadow: 0 4px 24px rgba(6, 37, 45, 0.32);
    }
    .navbar-brand {
      color: #fff;
      font-size: 1.35rem;
      font-weight: 800;
      letter-spacing: -0.5px;
    }
    .brand-mark {
      display: inline-block;
      width: 38px;
      height: 38px;
      object-fit: contain;
    }
    .navbar-brand span { color: var(--eazie-accent); }
    .nav-back { color: rgba(255,255,255,.9); text-decoration: none; font-weight: 600; }
    .nav-back:hover { color: #fff; }

    /* ---------- LAYOUT ---------- */
    .shipment-main { min-height: calc(100vh - 72px); padding: 3rem 0 4rem; }
    .shipment-heading { max-width: 680px; margin: 0 auto 2.25rem; text-align: center; }
    .section-label {
      display: inline-block;
      background: var(--eazie-primary-light);
      color: var(--eazie-primary);
      border-radius: .5rem;
      padding: .4rem 1rem;
      font-size: .78rem;
      font-weight: 700;
      letter-spacing: .08em;
      text-transform: uppercase;
    }
    .shipment-heading h1 { font-size: clamp(2rem, 4vw, 2.75rem); font-weight: 800; letter-spacing: -1px; }
    .shipment-heading p { color: var(--eazie-muted); line-height: 1.7; }

    /* ---------- FORM CARD ---------- */
    .shipment-card {
      max-width: 860px;
      margin: 0 auto;
      padding: clamp(1.5rem, 4vw, 2.75rem);
      border: 1px solid var(--eazie-border);
      border-radius: 1.25rem;
      background: #fff;
      box-shadow: 0 .75rem 2.5rem rgba(30, 42, 50, .08);
    }

    /* Section dividers inside the form */
    .form-section {
      padding-bottom: 1.5rem;
      margin-bottom: 1.5rem;
      border-bottom: 1px solid #eef2f4;
    }
    .form-section:last-of-type { border-bottom: none; margin-bottom: 0; padding-bottom: 0; }
    .form-section-title {
      display: flex;
      align-items: center;
      gap: .6rem;
      font-size: .95rem;
      font-weight: 700;
      color: var(--eazie-primary);
      text-transform: uppercase;
      letter-spacing: .06em;
      margin-bottom: 1.25rem;
    }
    .form-section-title i { font-size: 1.15rem; color: var(--eazie-accent); }

    .form-label { color: #495057; font-weight: 600; font-size: .9rem; margin-bottom: .4rem; }
    .form-control, .form-select {
      min-height: 3.15rem;
      border-color: var(--eazie-border);
      border-radius: .75rem;
      font-size: .95rem;
    }
    .form-control:focus, .form-select:focus {
      border-color: var(--eazie-primary);
      box-shadow: 0 0 0 .25rem rgba(15, 76, 92, .14);
    }
    .form-control::placeholder { color: #a3b1b9; font-weight: 400; }

    /* ---------- BUTTONS ---------- */
    .btn-create {
      min-height: 3.4rem;
      border: 0;
      border-radius: .85rem;
      background: var(--eazie-primary);
      color: #fff;
      font-weight: 700;
      font-size: 1rem;
      letter-spacing: .01em;
      box-shadow: 0 .5rem 1.25rem rgba(15, 76, 92, .25);
      transition: background .18s ease, transform .18s ease, box-shadow .18s ease;
    }
    .btn-create:hover {
      background: var(--eazie-primary-dark);
      color: #fff;
      transform: translateY(-2px);
      box-shadow: 0 .75rem 1.75rem rgba(15, 76, 92, .3);
    }
    .btn-create:active { transform: translateY(0) scale(.99); }

    /* ---------- RESULT BOX ---------- */
    .shipment-result {
      max-width: 760px;
      margin-right: auto;
      margin-left: auto;
      padding: 0 !important;
      border: 0;
      background: transparent;
      box-shadow: none;
    }
    #deliverySuccessMessage {
      display: flex;
      width: fit-content;
      align-items: center;
      justify-content: center;
      gap: .45rem;
      padding: .65rem 1rem;
      margin: 0 auto 1rem;
      border: 1px solid #cce5d3;
      border-radius: 999px;
      background: #f0f8f2;
      color: #267047 !important;
      font-size: .83rem;
    }
    #deliverySuccessMessage.text-danger {
      border-color: #f0d2cf;
      background: #fff4f2;
      color: #a63c32 !important;
    }
    .invoice-sheet {
      overflow: hidden;
      border: 1px solid #dce6e9;
      border-radius: 1rem;
      background: #fff;
      text-align: left;
      box-shadow: 0 1rem 2.5rem rgba(10, 55, 67, .11), 0 2px 6px rgba(10,55,67,.04);
    }
    .invoice-heading {
      position: relative;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 1rem;
      padding: 1.45rem 1.6rem;
      background:
        radial-gradient(circle at 92% -45%, rgba(199,154,91,.38), transparent 38%),
        linear-gradient(115deg, #062a34 0%, #0a3743 58%, #14505d 100%);
      color: #fff;
    }
    .invoice-brand { display: flex; align-items: center; gap: .8rem; }
    .invoice-brand-mark { display: block; width: 118px; height: 58px; flex: 0 0 118px; object-fit: contain; }
    .invoice-brand-name { margin: 0 0 .2rem; color: #fff; font-size: .95rem; font-weight: 800; letter-spacing: .01em; }
    .invoice-brand p { margin: 0; color: rgba(255,255,255,.72); font-size: .76rem; font-weight: 600; }
    .invoice-header-meta { display: grid; gap: .35rem; justify-items: end; }
    .invoice-tag {
      padding: .35rem .7rem;
      border: 1px solid rgba(227,189,131,.5);
      border-radius: 99px;
      background: rgba(227,189,131,.1);
      color: #f2d5a5;
      font-size: .67rem;
      font-weight: 800;
      letter-spacing: .08em;
      text-transform: uppercase;
      white-space: nowrap;
    }
    .invoice-date { color: rgba(255,255,255,.7); font-size: .7rem; }
    .invoice-content { padding: 1.4rem 1.6rem 1.5rem; }
    .invoice-tracking {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 1.25rem;
      padding: 1.1rem 1.2rem;
      margin-bottom: 1.3rem;
      border: 1px solid #d7e8eb;
      border-radius: .8rem;
      background: linear-gradient(120deg, #f3f9fa, #f8fbfb);
    }
    .invoice-eyebrow { display: block; margin-bottom: .38rem; color: #70848d; font-size: .65rem; font-weight: 800; letter-spacing: .12em; text-transform: uppercase; }
    .shipment-id { color: var(--eazie-primary); font-size: clamp(1.35rem, 3vw, 1.85rem); font-weight: 800; letter-spacing: .075em; line-height: 1.2; overflow-wrap: anywhere; }
    .invoice-tracking-note { max-width: 185px; margin: 0; color: #70848d; font-size: .74rem; line-height: 1.55; text-align: right; }
    .invoice-details-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: .9rem; }
    .invoice-detail {
      min-width: 0;
      padding: 1.05rem;
      border: 1px solid #e5ecef;
      border-radius: .8rem;
      background: #fff;
    }
    .invoice-detail h3 {
      display: flex;
      align-items: center;
      gap: .55rem;
      padding-bottom: .72rem;
      margin: 0 0 .75rem;
      border-bottom: 1px solid #edf1f3;
      color: #174855;
      font-size: .78rem;
      font-weight: 800;
      letter-spacing: .015em;
    }
    .invoice-detail h3 i {
      display: grid;
      width: 29px;
      height: 29px;
      flex: 0 0 29px;
      place-items: center;
      border-radius: .55rem;
      background: #f7f0e5;
      color: #a87938;
      font-size: .9rem;
    }
    .invoice-detail p { display: grid; grid-template-columns: minmax(62px, .42fr) minmax(0, 1fr); gap: .5rem; margin: 0 0 .55rem; font-size: .75rem; line-height: 1.5; }
    .invoice-detail p:last-child { margin-bottom: 0; }
    .invoice-detail p strong { color: #788a92; font-size: .7rem; font-weight: 600; }
    .invoice-detail p span { color: #243941; font-weight: 600; overflow-wrap: anywhere; }
    .invoice-detail--delivery { grid-column: 1 / -1; }
    .invoice-route { display: grid; grid-template-columns: minmax(0, 1fr) 32px minmax(0, 1fr); align-items: center; gap: .65rem; padding: .8rem; margin-bottom: .85rem; border: 1px solid #edf1f3; border-radius: .7rem; background: #f8fafb; }
    .invoice-route-point { display: flex; min-width: 0; align-items: flex-start; gap: .55rem; }
    .invoice-route-point > i { flex: 0 0 auto; margin-top: .1rem; color: #a87938; font-size: .9rem; }
    .invoice-route-point > span { min-width: 0; color: #243941; font-size: .76rem; font-weight: 700; line-height: 1.45; overflow-wrap: anywhere; }
    .invoice-route-point small { display: block; margin-bottom: .15rem; color: #788a92; font-size: .61rem; font-weight: 800; letter-spacing: .09em; text-transform: uppercase; }
    .invoice-route-arrow { color: #a87938; text-align: center; }
    .invoice-service-summary { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: .6rem; }
    .invoice-service-item { padding: .65rem .75rem; border-radius: .6rem; background: #f8fafb; }
    .invoice-service-item small { display: block; margin-bottom: .2rem; color: #788a92; font-size: .61rem; font-weight: 800; letter-spacing: .08em; text-transform: uppercase; }
    .invoice-service-item strong { display: block; color: #243941; font-size: .75rem; font-weight: 700; overflow-wrap: anywhere; }
    .invoice-footer { display: flex; align-items: center; justify-content: space-between; gap: .75rem; padding: .8rem 1.6rem; border-top: 1px solid #e9eef0; background: #fbfcfc; color: #82939a; font-size: .65rem; }
    .invoice-footer strong { color: #49646d; font-weight: 700; }
    .invoice-actions { margin-top: 1rem; }
    .invoice-actions .btn { min-height: 42px; border-radius: .7rem; font-size: .82rem; font-weight: 700; }
    .invoice-share-note { max-width: 560px; margin: .65rem auto 0; color: var(--eazie-muted); font-size: .72rem; line-height: 1.5; text-align: center; }
    .btn-accent {
      background: var(--eazie-accent);
      color: var(--eazie-ink);
      font-weight: 700;
      border: none;
      border-radius: .75rem;
    }
    .btn-accent:hover { background: var(--eazie-accent-dark); color: #fff; }

    /* ---------- ACCESSIBILITY ---------- */
    a:focus-visible, button:focus-visible, input:focus-visible, select:focus-visible {
      outline: 3px solid rgba(15, 76, 92, .4);
      outline-offset: 3px;
    }

    @media (max-width: 575px) {
      .shipment-main { padding: 2.25rem 0 3rem; }
      .form-section-title { font-size: .88rem; }
      .invoice-heading { align-items: flex-start; padding: 1rem; }
      .invoice-header-meta { justify-items: start; }
      .invoice-content { padding: .9rem; }
      .invoice-details-grid { grid-template-columns: 1fr; }
      .invoice-detail--delivery { grid-column: auto; }
      .invoice-tracking { align-items: flex-start; flex-direction: column; }
      .invoice-tracking-note { max-width: none; text-align: left; }
      .invoice-service-summary { grid-template-columns: 1fr; }
      .invoice-footer { align-items: flex-start; flex-direction: column; padding: .8rem .9rem; }
      .invoice-actions { display: grid !important; grid-template-columns: 1fr 1fr; }
      .invoice-actions .btn { width: 100%; padding-right: .55rem; padding-left: .55rem; }
    }
    @media (prefers-reduced-motion: reduce) {
      *, *::before, *::after { scroll-behavior: auto !important; transition-duration: .01ms !important; }
    }
  </style>
</head>
<body>
  <!-- ==================== NAVBAR ==================== -->
  <nav class="navbar navbar-eazie">
    <div class="container d-flex justify-content-between align-items-center">
      <a class="navbar-brand text-decoration-none" href="index.php">
        <img class="brand-mark me-2" src="assets/eazie-brand-mark.svg" alt="">Eazie<span> Logistics</span>
      </a>
      <a class="nav-back" href="index.php"><i class="bi bi-arrow-left me-1"></i>Back to home</a>
    </div>
  </nav>

  <!-- ==================== MAIN ==================== -->
  <main class="shipment-main">
    <div class="container">
      <header class="shipment-heading">
        <span class="section-label mb-3">New Delivery</span>
        <h1>Create a Delivery</h1>
        <p>Fill in the sender, receiver, and delivery details below. We'll generate a unique tracking number instantly.</p>
      </header>

      <section class="shipment-card" aria-label="Delivery details">
        <form id="shipmentForm" novalidate>

          <!-- ========== SENDER INFORMATION ========== -->
          <div class="form-section">
            <div class="form-section-title">
              <i class="bi bi-person-fill"></i> Sender Information
            </div>
            <div class="row g-3">
              <div class="col-md-4">
                <label class="form-label" for="senderName">Full Name <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="senderName" value="jude ode" autocomplete="name" required>
              </div>
              <div class="col-md-4">
                <label class="form-label" for="senderEmail">Email <span id="senderEmailRequired" class="text-danger d-none">*</span></label>
                <input type="email" class="form-control" id="senderEmail" value="joe@gmail.com" autocomplete="email" required>
                <div id="senderEmailHelp" class="form-text">Required for international deliveries.</div>
              </div>
              <div class="col-md-4">
                <label class="form-label" for="senderPhone">Phone Number <span class="text-danger">*</span></label>
                <input type="tel" class="form-control" id="senderPhone" value="90784673354" autocomplete="tel" required>
              </div>
            </div>
          </div>

          <!-- ========== RECEIVER INFORMATION ========== -->
          <div class="form-section">
            <div class="form-section-title">
              <i class="bi bi-person-badge-fill"></i> Receiver Information
            </div>
            <div class="row g-3">
              <div class="col-md-4">
                <label class="form-label" for="receiverName">Receiver Name <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="receiverName" value="joe young" required>
              </div>
              <div class="col-md-4">
                <label class="form-label" for="receiverEmail">Receiver Email <span id="receiverEmailRequired" class="text-danger d-none">*</span></label>
                <input type="email" class="form-control" id="receiverEmail" autocomplete="email">
                <div id="receiverEmailHelp" class="form-text">Optional for domestic deliveries.</div>
              </div>
              <div class="col-md-4">
                <label class="form-label" for="receiverPhone">Receiver Phone <span class="text-danger">*</span></label>
                <input type="tel" class="form-control" id="receiverPhone" value="90784673354" required>
              </div>
              <div class="col-md-4">
                <label class="form-label" for="deliveryAddress">Delivery Address <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="deliveryAddress" value="no 4 suncity layout" required>
              </div>
            </div>
          </div>

          <!-- ========== DELIVERY DETAILS ========== -->
          <div class="form-section">
            <div class="form-section-title">
              <i class="bi bi-box-seam-fill"></i> Delivery Details
            </div>
            <div class="row g-3">
              <div class="col-md-6 col-lg-3">
                <label class="form-label" for="originCity">Origin City <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="originCity" value="enugu" required>
              </div>
              <div class="col-md-6 col-lg-3">
                <label class="form-label" for="originCountry">Origin Country <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="originCountry" value="Nigeria" autocomplete="country-name" required>
              </div>
              <div class="col-md-6 col-lg-3">
                <label class="form-label" for="destinationCity">Destination City <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="destinationCity" value="abuja" required>
              </div>
              <div class="col-md-6 col-lg-3">
                <label class="form-label" for="destinationCountry">Destination Country <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="destinationCountry" value="Nigeria" autocomplete="country-name" required>
              </div>
              <div class="col-md-6 col-lg-3">
                <label class="form-label" for="weight">Weight (kg) <span class="text-danger">*</span></label>
                <input type="number" class="form-control" id="weight" value="333" min="0.1" step="0.1" required>
              </div>
              <div class="col-md-6 col-lg-3">
                <label class="form-label" for="packageCount">Number of Packages <span class="text-danger">*</span></label>
                <input type="number" class="form-control" id="packageCount" value="1" min="1" step="1" required>
                <div class="form-text">Enter the total parcels in this delivery.</div>
              </div>
              <div class="col-md-6 col-lg-3">
                <label class="form-label" for="serviceType">Service Type <span class="text-danger">*</span></label>
                <select class="form-select" id="serviceType" required>
                  <option value="Standard Ground" selected>Standard Ground</option>
                  <option value="Express Delivery">Express Delivery</option>
                  <option value="Same-Day Delivery">Same-Day Delivery</option>
                  <option value="Freight">Freight</option>
                </select>
              </div>
            </div>
          </div>

          <!-- Submit button -->
          <button type="submit" class="btn btn-create w-100 mt-4">
            <i class="bi bi-upc-scan me-2"></i>Generate Tracking Number &amp; Create Delivery
          </button>
        </form>

        <!-- ========== RESULT ========== -->
        <div id="generatedIdContainer" class="shipment-result mt-4 p-4 text-center d-none" role="status" aria-live="polite">
          <p id="deliverySuccessMessage" class="text-success fw-bold mb-3">
            <i class="bi bi-check-circle-fill me-2" aria-hidden="true"></i>
            <span id="deliverySuccessText">Delivery created successfully!</span>
          </p>
          <button type="button" class="btn btn-outline-warning btn-sm mb-3 d-none" id="createDuplicateShipmentBtn">
            Create a new tracking number for another package
          </button>
          <div id="trackingNumberDetails" class="d-none">
            <div class="invoice-sheet mb-4" id="invoiceSheet">
              <header class="invoice-heading">
                <div class="invoice-brand">
                  <img class="invoice-brand-mark" src="assets/uchelogo-high-contrast.png" alt="Eazie Logistics">
                  <span>
                    <h2 class="invoice-brand-name">Eazie Logistics</h2>
                    <p>Shipment invoice</p>
                  </span>
                </div>
                <div class="invoice-header-meta">
                  <span class="invoice-tag">Shipment record</span>
                  <span class="invoice-date">Prepared <time id="invoicePreparedDate"></time></span>
                </div>
              </header>
              <div class="invoice-content">
                <div class="invoice-tracking">
                  <div>
                    <span class="invoice-eyebrow">Tracking number</span>
                    <div class="shipment-id" id="displayShipmentId"></div>
                  </div>
                  <p class="invoice-tracking-note">Keep this number safe to track your delivery.</p>
                </div>
                <div class="invoice-details-grid">
                  <section class="invoice-detail">
                    <h3><i class="bi bi-person-badge" aria-hidden="true"></i>Sender information</h3>
                    <p><strong>Name</strong><span id="resultSenderName"></span></p>
                    <p><strong>Email</strong><span id="resultSenderEmail"></span></p>
                    <p><strong>Phone</strong><span id="resultSenderPhone"></span></p>
                  </section>
                  <section class="invoice-detail">
                    <h3><i class="bi bi-person-check" aria-hidden="true"></i>Recipient information</h3>
                    <p><strong>Name</strong><span id="resultReceiverName"></span></p>
                    <p><strong>Email</strong><span id="resultReceiverEmail"></span></p>
                    <p><strong>Phone</strong><span id="resultReceiverPhone"></span></p>
                    <p><strong>Address</strong><span id="resultReceiverAddress"></span></p>
                  </section>
                  <section class="invoice-detail invoice-detail--delivery">
                    <h3><i class="bi bi-truck" aria-hidden="true"></i>Delivery information</h3>
                    <div class="invoice-route">
                      <div class="invoice-route-point">
                        <i class="bi bi-geo-alt" aria-hidden="true"></i>
                        <span><small>Origin</small><span id="resultOrigin"></span></span>
                      </div>
                      <i class="bi bi-arrow-right invoice-route-arrow" aria-hidden="true"></i>
                      <div class="invoice-route-point">
                        <i class="bi bi-geo-alt-fill" aria-hidden="true"></i>
                        <span><small>Destination</small><span id="resultDestination"></span></span>
                      </div>
                    </div>
                    <div class="invoice-service-summary">
                      <div class="invoice-service-item"><small>Service</small><strong id="resultServiceType"></strong></div>
                      <div class="invoice-service-item"><small>Total weight</small><strong id="resultWeight"></strong></div>
                      <div class="invoice-service-item"><small>Packages</small><strong id="resultPackageCount"></strong></div>
                    </div>
                  </section>
                </div>
              </div>
              <footer class="invoice-footer">
                <span><strong>Eazie Logistics</strong> · Shipment details for your records</span>
                <span>Use the tracking number above for delivery updates.</span>
              </footer>
            </div>
            <div class="invoice-actions d-flex flex-wrap justify-content-center gap-2">
              <button type="button" class="btn btn-accent px-4" id="downloadInvoiceBtn" title="Download the complete invoice as a PDF file">
                <i class="bi bi-download me-1" aria-hidden="true"></i>Download Invoice
              </button>
              <button type="button" class="btn btn-outline-secondary px-4" id="shareInvoiceBtn">
                <i class="bi bi-share me-1" aria-hidden="true"></i>Share Invoice PDF
              </button>
              <button type="button" class="btn btn-accent px-4" id="copyIdBtn"><i class="bi bi-clipboard me-1"></i>Copy Number</button>
              <button type="button" class="btn btn-outline-secondary px-4" id="emailDetailsBtn">
                <i class="bi bi-envelope me-1"></i>Email Delivery Details
              </button>
              <a class="btn btn-outline-secondary px-4" id="goTrackBtn" href="index.php"><i class="bi bi-search me-1"></i>Track Delivery</a>
              <button type="button" class="btn btn-outline-danger px-4" id="closeInvoiceBtn" aria-label="Close delivery invoice">
                <i class="bi bi-x-circle me-1" aria-hidden="true"></i>Cancel
              </button>
            </div>
            <p class="invoice-share-note">Share sends the complete invoice as a PDF attachment where supported. Otherwise, download the PDF and attach it in your preferred app.</p>
            <p id="emailDetailsStatus" class="small mt-3 mb-0" role="status" aria-live="polite"></p>
          </div>
        </div>
      </section>
    </div>
  </main>

  <script src="https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/jspdf@2.5.2/dist/jspdf.umd.min.js"></script>
  <!-- ==================== SCRIPT ==================== -->
  <script>
    (function() {
      'use strict';

      const shipmentForm = document.getElementById('shipmentForm');
      const result = document.getElementById('generatedIdContainer');
      const trackingNumberDetails = document.getElementById('trackingNumberDetails');
      const displayShipmentId = document.getElementById('displayShipmentId');
      const goTrackBtn = document.getElementById('goTrackBtn');
      const downloadInvoiceBtn = document.getElementById('downloadInvoiceBtn');
      const shareInvoiceBtn = document.getElementById('shareInvoiceBtn');
      const emailDetailsBtn = document.getElementById('emailDetailsBtn');
      const closeInvoiceBtn = document.getElementById('closeInvoiceBtn');
      const createDuplicateShipmentBtn = document.getElementById('createDuplicateShipmentBtn');
      const emailDetailsStatus = document.getElementById('emailDetailsStatus');
      const emailCsrfToken = <?php echo $shipmentEmailCsrf; ?>;
      const senderEmailInput = document.getElementById('senderEmail');
      const senderEmailRequired = document.getElementById('senderEmailRequired');
      const senderEmailHelp = document.getElementById('senderEmailHelp');
      const receiverEmailInput = document.getElementById('receiverEmail');
      const receiverEmailRequired = document.getElementById('receiverEmailRequired');
      const receiverEmailHelp = document.getElementById('receiverEmailHelp');
      const originCountryInput = document.getElementById('originCountry');
      const destinationCountryInput = document.getElementById('destinationCountry');
      const shipments = JSON.parse(localStorage.getItem('eazieShipments') || '{}');
      let currentShipment = null;
      let pendingDuplicateShipment = null;

      function isInternationalDelivery() {
        return originCountryInput.value.trim().toLocaleLowerCase() !==
          destinationCountryInput.value.trim().toLocaleLowerCase();
      }

      function updateSenderEmailRequirement() {
        const required = isInternationalDelivery();
        senderEmailInput.required = required;
        senderEmailRequired.classList.toggle('d-none', !required);
        senderEmailHelp.textContent = required
          ? 'Required for international deliveries.'
          : 'Optional for domestic deliveries.';
        receiverEmailInput.required = required;
        receiverEmailRequired.classList.toggle('d-none', !required);
        receiverEmailHelp.textContent = required
          ? 'Required for international deliveries.'
          : 'Optional for domestic deliveries.';
      }

      originCountryInput.addEventListener('input', updateSenderEmailRequirement);
      destinationCountryInput.addEventListener('input', updateSenderEmailRequirement);
      updateSenderEmailRequirement();

      closeInvoiceBtn.addEventListener('click', function() {
        result.classList.add('d-none');
        shipmentForm.querySelector('button[type="submit"]').focus();
      });

      function generateShipmentId() {
        let id;
        do {
          id = 'EAZ-' + Math.floor(100000 + Math.random() * 900000);
        } while (id === 'EAZ-100001' || shipments[id]);
        return id;
      }

      function normalizeShipmentText(value) {
        return String(value ?? '').trim().replace(/\s+/g, ' ').toLocaleLowerCase();
      }

      function isDuplicateShipment(existing, candidate) {
        if (!existing || !existing.sender || !existing.receiver) return false;

        return normalizeShipmentText(existing.sender.name) === normalizeShipmentText(candidate.sender.name) &&
          normalizeShipmentText(existing.sender.email) === normalizeShipmentText(candidate.sender.email) &&
          normalizeShipmentText(existing.sender.phone) === normalizeShipmentText(candidate.sender.phone) &&
          normalizeShipmentText(existing.receiver.name) === normalizeShipmentText(candidate.receiver.name) &&
          normalizeShipmentText(existing.receiver.email) === normalizeShipmentText(candidate.receiver.email) &&
          normalizeShipmentText(existing.receiver.phone) === normalizeShipmentText(candidate.receiver.phone) &&
          normalizeShipmentText(existing.receiver.address) === normalizeShipmentText(candidate.receiver.address) &&
          normalizeShipmentText(existing.origin) === normalizeShipmentText(candidate.origin) &&
          normalizeShipmentText(existing.originCountry) === normalizeShipmentText(candidate.originCountry) &&
          normalizeShipmentText(existing.destination) === normalizeShipmentText(candidate.destination) &&
          normalizeShipmentText(existing.destinationCountry) === normalizeShipmentText(candidate.destinationCountry) &&
          Number(existing.weight) === Number(candidate.weight) &&
          Number(existing.packageCount) === Number(candidate.packageCount) &&
          normalizeShipmentText(existing.serviceType) === normalizeShipmentText(candidate.serviceType);
      }

      function createShipment(shipmentDetails) {
        const savedShipments = JSON.parse(localStorage.getItem('eazieShipments') || '{}');
        Object.assign(shipments, savedShipments);
        const id = generateShipmentId();
        const time = new Date().toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit' });
        const shipment = {
          ...shipmentDetails,
          id: id,
          currentStep: 0,
          stepTimes: { 0: 'Today, ' + time, 1: 'Pending', 2: 'Pending', 3: 'Pending', 4: 'Pending' },
          stepLocations: { 1: shipmentDetails.origin + ' Hub', 2: shipmentDetails.origin + ' Express' },
          currentLocation: shipmentDetails.origin + ' facility'
        };
        shipments[id] = shipment;
        localStorage.setItem('eazieShipments', JSON.stringify(shipments));
        return shipment;
      }

      function displayShipment(shipment, isDuplicate) {
        currentShipment = shipment;
        const successMessage = document.getElementById('deliverySuccessMessage');
        document.getElementById('deliverySuccessText').textContent = isDuplicate
          ? 'This delivery already exists. No new tracking number was created.'
          : 'Delivery created successfully!';
        successMessage.className = (isDuplicate ? 'text-danger' : 'text-success') + ' fw-bold mb-3';
        successMessage.querySelector('i').className = isDuplicate
          ? 'bi bi-exclamation-circle-fill me-2'
          : 'bi bi-check-circle-fill me-2';
        createDuplicateShipmentBtn.classList.toggle('d-none', !isDuplicate);
        displayShipmentId.textContent = shipment.id;
        document.getElementById('invoicePreparedDate').textContent = new Date().toLocaleDateString(undefined, {
          day: 'numeric',
          month: 'short',
          year: 'numeric'
        });
        document.getElementById('resultSenderName').textContent = shipment.sender.name;
        document.getElementById('resultSenderEmail').textContent = shipment.sender.email;
        document.getElementById('resultSenderPhone').textContent = shipment.sender.phone;
        document.getElementById('resultReceiverName').textContent = shipment.receiver.name;
        document.getElementById('resultReceiverEmail').textContent = shipment.receiver.email || 'Not provided';
        document.getElementById('resultReceiverPhone').textContent = shipment.receiver.phone;
        document.getElementById('resultReceiverAddress').textContent = shipment.receiver.address;
        document.getElementById('resultOrigin').textContent = shipment.origin + ', ' + shipment.originCountry;
        document.getElementById('resultDestination').textContent = shipment.destination + ', ' + shipment.destinationCountry;
        document.getElementById('resultServiceType').textContent = shipment.serviceType;
        document.getElementById('resultWeight').textContent = shipment.weight + ' kg';
        document.getElementById('resultPackageCount').textContent = String(shipment.packageCount);
        emailDetailsBtn.classList.toggle('d-none', !shipment.sender.email);
        emailDetailsStatus.textContent = shipment.sender.email
          ? 'Send a delivery summary to ' + shipment.sender.email + '.'
          : 'Add a sender email address to send the delivery details by email.';
        emailDetailsStatus.className = 'small mt-3 mb-0 ' + (shipment.sender.email ? 'text-secondary' : 'text-warning');
        goTrackBtn.href = 'user_tracker.php?id=' + encodeURIComponent(shipment.id);
        result.classList.remove('d-none');
        trackingNumberDetails.classList.add('d-none');
        result.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        setTimeout(() => {
          trackingNumberDetails.classList.remove('d-none');
        }, 900);
      }

      createDuplicateShipmentBtn.addEventListener('click', function() {
        if (!pendingDuplicateShipment) return;

        const newShipment = createShipment(pendingDuplicateShipment);
        pendingDuplicateShipment = null;
        displayShipment(newShipment, false);
      });

      shipmentForm.addEventListener('submit', function(event) {
        event.preventDefault();

        // Collect all fields
        const senderName   = document.getElementById('senderName').value.trim();
        const senderEmail  = document.getElementById('senderEmail').value.trim();
        const senderPhone  = document.getElementById('senderPhone').value.trim();
        const receiverName = document.getElementById('receiverName').value.trim();
        const receiverEmail = receiverEmailInput.value.trim();
        const receiverPhone= document.getElementById('receiverPhone').value.trim();
        const address      = document.getElementById('deliveryAddress').value.trim();
        const originCity   = document.getElementById('originCity').value.trim();
        const originCountry = originCountryInput.value.trim();
        const destCity     = document.getElementById('destinationCity').value.trim();
        const destinationCountry = destinationCountryInput.value.trim();
        const weight       = document.getElementById('weight').value.trim();
        const packageCountInput = document.getElementById('packageCount');
        const packageCount = Number(packageCountInput.value);
        const serviceType  = document.getElementById('serviceType').value;

        // Validate required fields
        if (!senderName || !senderPhone || !receiverName ||
            !receiverPhone || !address || !originCity || !originCountry ||
            !destCity || !destinationCountry || !weight ||
            !packageCountInput.validity.valid) {
          shipmentForm.reportValidity();
          return;
        }
        if ((senderEmailInput.required && !senderEmail) ||
            (senderEmail && !senderEmailInput.validity.valid)) {
          senderEmailInput.reportValidity();
          return;
        }
        if ((receiverEmailInput.required && !receiverEmail) ||
            (receiverEmail && !receiverEmailInput.validity.valid)) {
          receiverEmailInput.reportValidity();
          return;
        }

        const shipmentDetails = {
          sender: { name: senderName, email: senderEmail, phone: senderPhone },
          receiver: { name: receiverName, email: receiverEmail, phone: receiverPhone, address: address },
          origin: originCity,
          originCountry: originCountry,
          destination: destCity,
          destinationCountry: destinationCountry,
          weight: weight,
          packageCount: packageCount,
          serviceType: serviceType
        };
        const savedShipments = JSON.parse(localStorage.getItem('eazieShipments') || '{}');
        currentShipment = Object.values(savedShipments).find(function(shipment) {
          return isDuplicateShipment(shipment, shipmentDetails);
        });

        const isDuplicate = Boolean(currentShipment);
        if (isDuplicate) {
          pendingDuplicateShipment = shipmentDetails;
        } else {
          currentShipment = createShipment(shipmentDetails);
        }

        displayShipment(currentShipment, isDuplicate);
      });

      async function createInvoicePdf() {
        const pdfLibrary = window.jspdf;
        if (!pdfLibrary || typeof pdfLibrary.jsPDF !== 'function') {
          throw new Error('The PDF tool could not be loaded. Please refresh the page and try again.');
        }
        if (typeof window.html2canvas !== 'function') {
          throw new Error('The invoice image tool could not be loaded. Please refresh the page and try again.');
        }
        if (typeof File !== 'function') {
          throw new Error('This browser does not support invoice downloads.');
        }
        if (!currentShipment) {
          throw new Error('Create a shipment before downloading its invoice.');
        }

        if (document.fonts && document.fonts.ready) {
          await document.fonts.ready;
        }
        const invoiceElement = document.getElementById('invoiceSheet');
        const logo = invoiceElement.querySelector('.invoice-brand-mark');
        if (logo && typeof logo.decode === 'function') {
          await logo.decode();
        }

        const capture = await window.html2canvas(invoiceElement, {
          backgroundColor: '#ffffff',
          scale: 2,
          useCORS: true,
          logging: false
        });
        if (!capture.width || !capture.height) {
          throw new Error('The invoice could not be captured. Please try again.');
        }

        const pdf = new pdfLibrary.jsPDF({ orientation: 'portrait', unit: 'mm', format: 'a4' });
        const pageWidth = pdf.internal.pageSize.getWidth();
        const pageHeight = pdf.internal.pageSize.getHeight();
        const margin = 8;
        const availableWidth = pageWidth - margin * 2;
        const availableHeight = pageHeight - margin * 2;
        const scale = availableWidth / capture.width;
        const pageSliceHeight = Math.floor(availableHeight / scale);
        const imageFormat = 'JPEG';
        let sourceY = 0;

        while (sourceY < capture.height) {
          const sliceHeight = Math.min(pageSliceHeight, capture.height - sourceY);
          const pageCanvas = document.createElement('canvas');
          pageCanvas.width = capture.width;
          pageCanvas.height = sliceHeight;
          const context = pageCanvas.getContext('2d');
          if (!context) {
            throw new Error('The invoice image could not be prepared for download.');
          }
          context.fillStyle = '#ffffff';
          context.fillRect(0, 0, pageCanvas.width, pageCanvas.height);
          context.drawImage(capture, 0, sourceY, capture.width, sliceHeight, 0, 0, capture.width, sliceHeight);

          if (sourceY > 0) {
            pdf.addPage();
          }
          pdf.addImage(
            pageCanvas.toDataURL('image/jpeg', 0.96),
            imageFormat,
            margin,
            margin,
            availableWidth,
            sliceHeight * scale,
            undefined,
            'FAST'
          );
          sourceY += sliceHeight;
        }

        const safeId = String(currentShipment.id).replace(/[^a-z0-9_-]/gi, '-');
        const filename = 'Eazie-Invoice-' + safeId + '.pdf';
        return { file: new File([pdf.output('blob')], filename, { type: 'application/pdf' }), filename: filename };
      }

      function downloadInvoicePdf(invoiceFile) {
        const downloadUrl = URL.createObjectURL(invoiceFile);
        const link = document.createElement('a');
        link.href = downloadUrl;
        link.download = invoiceFile.name;
        document.body.appendChild(link);
        link.click();
        link.remove();
        window.setTimeout(function() { URL.revokeObjectURL(downloadUrl); }, 1000);
      }

      downloadInvoiceBtn.addEventListener('click', function() {
        downloadInvoiceBtn.disabled = true;
        createInvoicePdf().then(function(invoice) {
          downloadInvoicePdf(invoice.file);
          emailDetailsStatus.textContent = 'Invoice PDF downloaded.';
          emailDetailsStatus.className = 'small mt-3 mb-0 text-success';
        }).catch(function(error) {
          emailDetailsStatus.textContent = error.message || 'Invoice PDF could not be created.';
          emailDetailsStatus.className = 'small mt-3 mb-0 text-danger';
        }).finally(function() {
          downloadInvoiceBtn.disabled = false;
        });
      });

      shareInvoiceBtn.addEventListener('click', async function() {
        shareInvoiceBtn.disabled = true;
        try {
          const invoice = await createInvoicePdf();
          let supportsFileShare = false;
          if (typeof navigator.share === 'function' && typeof navigator.canShare === 'function') {
            try {
              supportsFileShare = navigator.canShare({ files: [invoice.file] });
            } catch (error) {
              supportsFileShare = false;
            }
          }
          if (supportsFileShare) {
            await navigator.share({
              files: [invoice.file],
              title: 'Eazie Logistics invoice ' + currentShipment.id,
              text: 'Shipment invoice attached as a PDF.'
            });
            emailDetailsStatus.textContent = 'Invoice PDF shared.';
            emailDetailsStatus.className = 'small mt-3 mb-0 text-success';
          } else {
            downloadInvoicePdf(invoice.file);
            emailDetailsStatus.textContent = 'Invoice PDF downloaded. Attach it in WhatsApp, email, or your preferred social app to share the complete invoice.';
            emailDetailsStatus.className = 'small mt-3 mb-0 text-secondary';
          }
        } catch (error) {
          if (error.name !== 'AbortError') {
            emailDetailsStatus.textContent = error.message || 'Invoice could not be shared.';
            emailDetailsStatus.className = 'small mt-3 mb-0 text-danger';
          }
        } finally {
          shareInvoiceBtn.disabled = false;
        }
      });

      emailDetailsBtn.addEventListener('click', async function() {
        if (!currentShipment || !currentShipment.sender.email) return;

        emailDetailsBtn.disabled = true;
        emailDetailsStatus.textContent = 'Sending delivery details...';
        emailDetailsStatus.className = 'small mt-3 mb-0 text-secondary';

        try {
          const response = await fetch('send-shipment-email.php', {
            method: 'POST',
            headers: {
              'Content-Type': 'application/json',
              'X-CSRF-Token': emailCsrfToken
            },
            body: JSON.stringify({ shipment: currentShipment })
          });
          const responseBody = await response.json();
          if (!response.ok) {
            throw new Error(responseBody.message || 'Unable to send the delivery details.');
          }

          emailDetailsStatus.textContent = responseBody.message;
          emailDetailsStatus.className = 'small mt-3 mb-0 text-success';
        } catch (error) {
          console.error('Unable to email shipment details:', error);
          emailDetailsStatus.textContent = error.message || 'Unable to send the delivery details. Please try again.';
          emailDetailsStatus.className = 'small mt-3 mb-0 text-danger';
        } finally {
          emailDetailsBtn.disabled = false;
        }
      });

      // Copy tracking number
      document.getElementById('copyIdBtn').addEventListener('click', function() {
        navigator.clipboard.writeText(displayShipmentId.textContent).then(() => {
          this.innerHTML = '<i class="bi bi-check2 me-1"></i>Copied!';
          setTimeout(() => { this.innerHTML = '<i class="bi bi-clipboard me-1"></i>Copy ID'; }, 2000);
        }).catch(error => {
          console.error('Unable to copy shipment ID:', error);
          alert('Unable to copy automatically. Please select and copy the shipment ID.');
        });
      });
    })();
  </script>
</body>
</html>