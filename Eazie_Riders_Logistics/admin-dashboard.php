<?php
require_once __DIR__ . '/admin-auth.php';
require_admin_auth();
$shipmentApiCsrf = json_encode(admin_csrf_token(), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#0a1f2e">
  <title>Shipment Operations — Eazie Logistics</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/site-reveal.css">
  <style>
    :root {
      color-scheme: light;
      --ink: #1a2e3b;
      --muted: #647b8a;
      --line: #dce5ec;
      --paper: #f2f6fa;
      --white: #ffffff;
      --forest: #0c3346;
      --teal: #0a7e8c;
      --teal-light: #6dc8d2;
      --teal-soft: #e0f2f5;
      --amber: #b97717;
      --amber-soft: #fdf2e2;
      --blue: #4a72b8;
      --blue-soft: #e9f0fc;
      --green: #2d8a5e;
      --green-soft: #e4f5ec;
      --red: #c2544a;
      --red-soft: #fcebe9;
      --shadow-sm: 0 2px 8px rgba(12, 45, 60, .04);
      --shadow-md: 0 8px 28px rgba(12, 45, 60, .07);
      --shadow-lg: 0 20px 60px rgba(12, 45, 60, .12);
      --radius: 12px;
      --radius-sm: 8px;
    }
    * { box-sizing: border-box; }
    body {
      margin: 0;
      background:
        radial-gradient(circle at top left, rgba(84, 152, 176, 0.12), transparent 24%),
        linear-gradient(180deg, #f3f7f9 0%, #edf3f6 100%);
      color: var(--ink);
      font-family: Inter, -apple-system, sans-serif;
      font-size: 14px;
      -webkit-font-smoothing: antialiased;
    }
    button, input, select { font: inherit; }
    button, a { -webkit-tap-highlight-color: transparent; }
    a { color: inherit; text-decoration: none; }

    /* ── Topbar ── */
    .topbar {
      position: sticky;
      top: 0;
      z-index: 40;
      height: 68px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0 30px;
      background: linear-gradient(135deg, #0b2d3d 0%, #0c3d4d 50%, #0a2a33 100%);
      color: var(--white);
      box-shadow: 0 4px 24px rgba(8, 38, 48, .25);
    }
    .topbar::after {
      position: absolute;
      right: 0; bottom: 0; left: 0;
      height: 3px;
      background: linear-gradient(90deg, #d4a552 0 14%, #0a7e8c 14% 70%, #4a72b8 70% 100%);
      content: '';
    }
    .brand {
      display: flex;
      align-items: center;
      gap: 13px;
      font-size: 15px;
      font-weight: 800;
      letter-spacing: -.01em;
    }
    .brand-mark {
      width: 48px;
      height: 48px;
      flex: 0 0 48px;
      object-fit: contain;
    }
    .brand-copy {
      display: grid;
      line-height: 1.15;
    }
    .brand small {
      display: block;
      margin-top: 2px;
      color: #8fb0be;
      font-size: 9.5px;
      font-weight: 600;
      letter-spacing: .1em;
      text-transform: uppercase;
    }
    .topbar-right {
      display: flex;
      align-items: center;
      gap: 18px;
      color: #b4cdd8;
      font-size: 12px;
    }
    .online-dot {
      width: 8px; height: 8px;
      display: inline-block;
      margin-right: 7px;
      border-radius: 50%;
      background: #6ee7a8;
      box-shadow: 0 0 0 3px rgba(110, 231, 168, .2);
    }
    .topbar-link {
      padding: 9px 14px;
      border: 1px solid rgba(255,255,255,.18);
      border-radius: var(--radius-sm);
      transition: background .2s, border-color .2s;
    }
    .topbar-link:hover { background: rgba(255,255,255,.1); border-color: rgba(255,255,255,.35); }

    /* ── Layout ── */
    .layout {
      min-height: calc(100vh - 68px);
      display: grid;
      grid-template-columns: 240px minmax(0, 1fr);
    }
    .sidebar {
      position: sticky;
      top: 68px;
      align-self: start;
      min-height: calc(100vh - 68px);
      padding: 26px 14px;
      background: linear-gradient(180deg, #0e3a49 0%, #0b2d3d 100%);
      border-right: 1px solid rgba(255,255,255,.08);
      box-shadow: inset -1px 0 0 rgba(255,255,255,.05);
    }
    .nav-label {
      padding: 0 12px;
      margin: 8px 0 12px;
      color: rgba(201, 223, 230, 0.72);
      font-size: 10px;
      font-weight: 800;
      letter-spacing: .14em;
      text-transform: uppercase;
    }
    .side-link {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 12px 14px;
      margin: 3px 0;
      border-radius: var(--radius-sm);
      color: rgba(255,255,255,.82);
      font-size: 12.5px;
      font-weight: 600;
      transition: background .18s, color .18s, box-shadow .18s, transform .18s;
    }
    .side-link i { font-size: 17px; }
    .side-link:hover {
      background: rgba(255,255,255,.08);
      color: var(--white);
      transform: translateX(2px);
    }
    .side-link.active {
      background: rgba(109, 200, 210, 0.18);
      color: #ebfdff;
      box-shadow: inset 3px 0 #8ae5ee;
    }
    main {
      min-width: 0;
      max-width: 1680px;
      width: 100%;
      padding: 36px clamp(20px, 3.4vw, 52px) 60px;
    }

    /* ── Page heading ── */
    .page-heading {
      display: flex;
      align-items: flex-end;
      justify-content: space-between;
      gap: 18px;
      margin-bottom: 22px;
    }
    .eyebrow {
      margin-bottom: 8px;
      color: var(--teal);
      font-size: 10px;
      font-weight: 800;
      letter-spacing: .14em;
      text-transform: uppercase;
    }
    h1 {
      margin: 0;
      color: var(--ink);
      font-size: clamp(26px, 2.7vw, 34px);
      font-weight: 800;
      letter-spacing: -.045em;
    }
    .page-subtitle {
      margin: 9px 0 0;
      color: var(--muted);
      font-size: 13px;
      font-weight: 500;
    }
    .overview-shell {
      display: grid;
      grid-template-columns: minmax(0, 1fr);
      gap: 16px;
      margin-bottom: 24px;
    }
    .panel.pricing-settings {
      margin-bottom: 24px;
      border-color: #9eacb3;
      background: linear-gradient(145deg, #c1cbd0 0%, #d2dadd 62%, #bdc8ce 100%);
    }
    .panel.collapse-panel {
      border-color: #9eacb3;
      background: linear-gradient(145deg, #c1cbd0 0%, #d2dadd 62%, #bdc8ce 100%);
    }
    .pricing-settings > summary {
      list-style: none;
      cursor: pointer;
      user-select: none;
    }
    .pricing-settings > summary::-webkit-details-marker { display: none; }
    .pricing-settings > summary::marker { content: ''; }
    .pricing-settings .panel-head {
      width: 100%;
      align-items: center;
      flex-direction: row;
    }
    .pricing-settings .panel-head::after {
      margin-left: auto;
      color: var(--teal);
      font-family: "bootstrap-icons";
      content: "\f282";
      font-size: 16px;
      transition: transform 180ms ease;
    }
    .pricing-settings[open] .panel-head::after {
      content: "\f286";
    }
    .delivery-options-settings {
      margin-bottom: 24px;
    }
    .delivery-options-settings > summary {
      list-style: none;
      cursor: pointer;
      user-select: none;
    }
    .delivery-options-settings > summary::-webkit-details-marker { display: none; }
    .delivery-options-settings > summary::marker { content: ''; }
    .delivery-options-settings .panel-head .panel-title { margin: 0; }
    .delivery-options-settings .panel-head {
      width: 100%;
      align-items: center;
      flex-direction: row;
      border-bottom-color: rgba(255,255,255,.16);
      background: var(--forest);
    }
    .delivery-options-settings .panel-head .panel-title {
      color: #fff;
    }
    .delivery-options-settings .panel-head::after {
      margin-left: auto;
      color: rgba(255,255,255,.9);
      font-family: "bootstrap-icons";
      content: "\f282";
      font-size: 16px;
      transition: transform 180ms ease;
    }
    .delivery-options-settings[open] .panel-head::after {
      content: "\f286";
    }
    .collapse-panel { margin-bottom: 24px; }
    .collapse-panel > summary {
      list-style: none;
      cursor: pointer;
      user-select: none;
    }
    .collapse-panel > summary::-webkit-details-marker { display: none; }
    .collapse-panel > summary::marker { content: ''; }
    .collapse-panel .panel-head {
      width: 100%;
      align-items: center;
      flex-direction: row;
    }
    .collapse-panel .panel-head::after {
      margin-left: auto;
      color: var(--teal);
      font-family: "bootstrap-icons";
      content: "\f282";
      font-size: 16px;
    }
    .collapse-panel[open] .panel-head::after { content: "\f286"; }
    .collapse-panel .panel-head .panel-title { margin: 0; }
    .pricing-cards {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 16px;
      padding: 18px 20px 20px;
    }
    .pricing-card {
      --pricing-accent: #0a7c8c;
      display: grid;
      gap: 14px;
      padding: 18px;
      border: 1px solid color-mix(in srgb, var(--pricing-accent) 30%, #c3cfd4);
      border-top: 4px solid var(--pricing-accent);
      border-radius: 12px;
      background: linear-gradient(150deg, #d2dde2, color-mix(in srgb, var(--pricing-accent) 14%, #cad6dc));
      box-shadow: 0 5px 16px rgba(20, 45, 60, .06);
    }
    .pricing-card-express { --pricing-accent: #7553c7; }
    .pricing-card-freight { --pricing-accent: #bf6d35; }
    .pricing-card-heading {
      display: flex;
      align-items: center;
      gap: 10px;
      margin: 0;
      color: var(--ink);
      font-size: 14px;
      font-weight: 800;
    }
    .pricing-card-icon {
      display: grid;
      width: 34px;
      height: 34px;
      place-items: center;
      border-radius: 10px;
      background: color-mix(in srgb, var(--pricing-accent) 14%, white);
      color: var(--pricing-accent);
    }
    .pricing-field label {
      display: block;
      margin-bottom: 8px;
      color: var(--ink);
      font-size: 12px;
      font-weight: 700;
    }
    .currency-control { position: relative; }
    .currency-control span {
      position: absolute;
      left: 12px;
      top: 50%;
      transform: translateY(-50%);
      color: var(--muted);
      font-weight: 700;
    }
    .currency-control .control { width: 100%; padding-left: 42px; }
    .pricing-textarea { height: auto; min-height: 72px; padding: 10px 12px; line-height: 1.45; resize: vertical; }
    .pricing-actions {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
      padding: 0 20px 20px;
    }
    .pricing-actions small { color: var(--muted); }
    .hero-panel {
      position: relative;
      overflow: hidden;
      min-height: 210px;
      display: flex;
      flex-direction: column;
      justify-content: center;
      padding: 27px 32px;
      border: 1px solid rgba(11, 53, 68, 0.08);
      border-radius: 20px;
      background: linear-gradient(120deg, #082a38 0%, #0c3d4d 62%, #0b3542 100%);
      box-shadow: 0 16px 34px rgba(8, 38, 48, 0.18);
    }
    .hero-panel::before {
      position: absolute;
      inset: 0;
      background:
        radial-gradient(circle at 14% 12%, rgba(109, 200, 210, .16), transparent 28%),
        linear-gradient(135deg, transparent 55%, rgba(255, 255, 255, .04));
      pointer-events: none;
      content: '';
    }
    .hero-panel::after {
      position: absolute;
      left: 32px;
      top: 20px;
      width: 46px;
      height: 3px;
      border-radius: 99px;
      background: #d4a552;
      content: '';
    }
    .hero-copy {
      position: relative;
      z-index: 1;
    }
    .hero-panel .eyebrow,
    .hero-panel .page-subtitle,
    .hero-panel h1 {
      position: relative;
      z-index: 1;
    }
    .hero-panel .eyebrow {
      color: #8ae5ee;
      margin-bottom: 7px;
    }
    .hero-panel h1 {
      color: #d4a552;
      margin-bottom: 7px;
      max-width: 520px;
      font-size: clamp(27px, 2.8vw, 38px);
      line-height: 1.04;
    }
    .hero-panel .page-subtitle {
      color: rgba(235, 247, 249, 0.82);
      max-width: 560px;
      margin-bottom: 0;
      font-size: 14px;
    }
    .hero-footer {
      position: relative;
      z-index: 1;
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
      margin-top: 12px;
    }
    .stat-chip {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 6px 10px;
      border-radius: 999px;
      background: rgba(255,255,255,0.1);
      border: 1px solid rgba(255,255,255,0.2);
      color: rgba(245, 252, 253, 0.94);
      font-size: 11px;
      font-weight: 600;
    }
    .stat-chip strong {
      color: #ffffff;
      font-size: 14px;
      font-weight: 800;
    }
    .quick-panel {
      display: grid;
      gap: 12px;
    }
    .mini-card {
      padding: 16px 18px;
      border: 1px solid rgba(17, 70, 86, 0.08);
      border-left: 4px solid #8bb7c4;
      border-radius: 18px;
      background: linear-gradient(180deg, rgba(255,255,255,0.98), rgba(246,250,251,0.98));
      box-shadow: 0 10px 24px rgba(10, 41, 54, 0.05);
    }
    .mini-card .mini-label {
      display: block;
      margin-bottom: 10px;
      color: #7c909c;
      font-size: 10px;
      font-weight: 800;
      letter-spacing: .12em;
      text-transform: uppercase;
    }
    .mini-card .mini-value {
      display: block;
      color: var(--ink);
      font-size: 26px;
      font-weight: 800;
      letter-spacing: -.04em;
    }
    .mini-card .mini-detail {
      display: block;
      margin-top: 6px;
      color: var(--muted);
      font-size: 11px;
      font-weight: 600;
    }
    .mini-card.highlight {
      background: linear-gradient(135deg, rgba(12, 120, 136, 0.08), rgba(203, 230, 235, 0.22));
      border-color: rgba(10, 126, 140, 0.18);
      border-left-color: #0a7e8c;
    }
    .mini-card.alert-card {
      border-left-color: #d49a18;
      background: linear-gradient(135deg, rgba(230, 176, 58, 0.08), rgba(255, 245, 220, 0.9));
      border-color: rgba(196, 133, 29, 0.18);
    }

    /* ── Buttons ── */
    .button {
      min-height: 40px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      padding: 0 16px;
      border: 1px solid var(--line);
      border-radius: var(--radius-sm);
      background: var(--white);
      color: var(--ink);
      font-size: 12px;
      font-weight: 700;
      cursor: pointer;
      transition: border-color .18s, background .18s, transform .12s, box-shadow .18s;
      box-shadow: var(--shadow-sm);
    }
    .button i {
      transition: transform .25s ease;
    }
    .button.is-refreshing {
      background: linear-gradient(135deg, rgba(10, 126, 140, 0.1), rgba(10, 126, 140, 0.04));
      border-color: rgba(10, 126, 140, 0.25);
      box-shadow: 0 0 0 4px rgba(10, 126, 140, 0.08);
    }
    .button.is-refreshing i {
      animation: spin-refresh .7s linear infinite;
    }
    @keyframes spin-refresh {
      from { transform: rotate(0deg); }
      to { transform: rotate(360deg); }
    }
    .button:hover {
      border-color: #b0c8d4;
      background: #f7fbfd;
      box-shadow: 0 4px 12px rgba(12, 45, 60, .08);
    }
    .button:active { transform: translateY(1px); }
    .button-primary {
      border-color: var(--teal);
      background: var(--teal);
      color: #fff;
      box-shadow: 0 2px 8px rgba(10, 126, 140, .25);
    }
    .button-primary:hover {
      border-color: #086c78;
      background: #086c78;
      color: #fff;
      box-shadow: 0 4px 14px rgba(10, 126, 140, .35);
    }
    .button:disabled { opacity: .45; cursor: not-allowed; }

    /* ── Metrics ── */
    .metrics {
      display: grid;
      grid-template-columns: repeat(5, minmax(0, 1fr));
      gap: 14px;
      margin-bottom: 22px;
    }
    .metric {
      position: relative;
      min-height: 124px;
      overflow: hidden;
      padding: 18px 18px 15px;
      border: 1px solid rgba(15, 62, 79, 0.08);
      border-radius: 16px;
      background: linear-gradient(180deg, rgba(255,255,255,0.96), rgba(249,252,253,0.96));
      box-shadow: 0 10px 26px rgba(10, 41, 54, 0.06);
      transition: transform .2s, box-shadow .2s;
    }
    .metric:hover { transform: translateY(-3px); box-shadow: 0 14px 28px rgba(10, 41, 54, 0.09); }
    .metric::before {
      position: absolute;
      top: 0; right: 0; left: 0;
      height: 4px;
      background: var(--metric-accent, #879a9b);
      content: '';
    }
    .metric-top {
      display: flex;
      align-items: center;
      justify-content: space-between;
      color: var(--muted);
      font-size: 11px;
      font-weight: 600;
    }
    .metric-icon {
      width: 34px; height: 34px;
      display: grid;
      place-items: center;
      border-radius: 9px;
      font-size: 15px;
    }
    .metric-value {
      margin-top: 10px;
      font-size: 30px;
      font-weight: 800;
      line-height: 1;
      letter-spacing: -.05em;
    }
    .metric-note { margin-top: 9px; color: #91a2ad; font-size: 10px; font-weight: 500; }
    .metric-total { --metric-accent: #5f7b88; }
    .metric-processing { --metric-accent: #d4952e; }
    .metric-picked-up { --metric-accent: #7d6647; }
    .metric-transit { --metric-accent: #4a72b8; }
    .metric-delivered { --metric-accent: #2d8a5e; }
    .metric-total .metric-icon { background: #edf2f5; color: #526c78; }
    .metric-processing .metric-icon { background: var(--amber-soft); color: var(--amber); }
    .metric-picked-up .metric-icon { background: #f0ede6; color: #7d6647; }
    .metric-transit .metric-icon { background: var(--blue-soft); color: var(--blue); }
    .metric-delivered .metric-icon { background: var(--green-soft); color: var(--green); }

    /* ── Panel ── */
    .panel {
      overflow: hidden;
      border: 1px solid rgba(15, 62, 79, 0.08);
      border-radius: 16px;
      background: linear-gradient(180deg, rgba(255,255,255,0.98), rgba(249,252,253,0.98));
      box-shadow: 0 12px 30px rgba(10, 41, 54, 0.06);
    }
    .panel-head {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 18px;
      padding: 18px 20px;
      border-bottom: 1px solid rgba(15, 62, 79, 0.08);
      background: linear-gradient(180deg, rgba(247,250,251,0.98), rgba(255,255,255,0.96));
    }
    .panel-title {
      margin: 0;
      font-size: 15px;
      font-weight: 800;
      letter-spacing: -.02em;
    }
    .panel-count {
      margin-left: 8px;
      color: var(--muted);
      font-size: 11px;
      font-weight: 600;
    }
    .panel-tools { display: flex; align-items: center; gap: 9px; }
    .search-wrap { position: relative; }
    .search-wrap i {
      position: absolute;
      top: 50%; left: 13px;
      color: #8ea2ae;
      transform: translateY(-50%);
      font-size: 13px;
    }
    .control {
      height: 40px;
      min-width: 148px;
      padding: 0 12px;
      border: 1px solid var(--line);
      border-radius: var(--radius-sm);
      background: var(--white);
      color: var(--ink);
      font-size: 12px;
      font-weight: 500;
      transition: border-color .18s, box-shadow .18s;
    }
    .search-input { width: clamp(180px, 23vw, 280px); padding-left: 36px; }
    .control:focus, .button:focus-visible {
      outline: none;
      border-color: var(--teal);
      box-shadow: 0 0 0 3px rgba(10, 126, 140, .14);
    }

    /* ── Table ── */
    .table-wrap { overflow-x: auto; }
    table { width: 100%; border-collapse: collapse; text-align: left; white-space: nowrap; }
    th {
      padding: 12px 18px;
      background: #f5f9fb;
      color: #758b98;
      font-size: 9.5px;
      font-weight: 800;
      letter-spacing: .1em;
      text-transform: uppercase;
    }
    td {
      padding: 16px 18px;
      border-top: 1px solid #eef3f6;
      color: #344c5a;
      font-size: 12.5px;
      vertical-align: middle;
    }
    tbody tr { transition: background .15s; }
    tbody tr:hover { background: #f8fcfd; }
    .tracking-code {
      display: inline-flex;
      max-width: 190px;
      align-items: center;
      min-height: 30px;
      padding: 0 10px;
      overflow-wrap: anywhere;
      border: 1px solid #d5e9ec;
      border-radius: 8px;
      background: #f0f8f9;
      color: #076e78;
      font-size: 11.5px;
      font-weight: 800;
      letter-spacing: .025em;
    }
    .tracking-cell-content { display: inline-flex; align-items: center; gap: 7px; }
    .tracking-copy-button {
      display: inline-flex;
      min-height: 30px;
      align-items: center;
      justify-content: center;
      gap: 5px;
      padding: 0 9px;
      border: 1px solid #d4e4e8;
      border-radius: 8px;
      background: var(--white);
      color: #476571;
      font-size: 10px;
      font-weight: 700;
      cursor: pointer;
      transition: background .18s, color .18s, border-color .18s, transform .18s;
    }
    .tracking-copy-button:hover,
    .tracking-copy-button:focus-visible {
      border-color: var(--teal);
      background: #f3fafb;
      color: var(--teal);
    }
    .tracking-copy-button:active { transform: scale(.96); }
    .tracking-copy-button.is-copied {
      border-color: #b8dfc9;
      background: #eef8f1;
      color: #25784f;
    }
    .recipient { color: var(--ink); font-weight: 700; }
    .secondary { display: block; margin-top: 4px; color: #8da1ad; font-size: 10.5px; font-weight: 500; }
    .route { display: flex; align-items: center; gap: 8px; color: #506977; font-weight: 500; }
    .route i { color: #a0b5c0; font-size: 11px; }
    .price-enquiries-table { min-width: 900px; table-layout: fixed; white-space: normal; }
    .price-enquiries-table th,
    .price-enquiries-table td { white-space: normal; vertical-align: top; }
    .price-enquiry-contact-cell { min-width: 175px; overflow-wrap: anywhere; }
    .price-enquiry-route-cell { min-width: 150px; overflow-wrap: anywhere; }
    .price-enquiry-details-cell { min-width: 260px; overflow-wrap: anywhere; }
    .price-enquiry-refresh { margin-left: auto; }
    .price-enquiries-panel { margin-top: 24px; }
    .price-enquiries-panel > summary.panel-head {
      border-bottom-color: rgba(255,255,255,.16);
      background: var(--ink);
    }
    .price-enquiries-panel > summary .panel-title { color: #fff; }
    .price-enquiries-panel > summary .panel-count { color: rgba(255,255,255,.78); }
    .price-enquiries-panel > summary.panel-head::after { color: rgba(255,255,255,.9); }
    .price-enquiry-expanded-row > td { padding: 0 18px 16px; background: #f6f9fa; }
    .price-enquiry-expanded-card { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 12px; padding: 16px; border: 1px solid var(--line); border-radius: 10px; background: var(--white); white-space: normal; }
    .price-enquiry-expanded-field { min-width: 0; }
    .price-enquiry-expanded-field--wide { grid-column: 1 / -1; }
    .price-enquiry-expanded-label { display: block; margin-bottom: 5px; color: var(--muted); font-size: 10px; font-weight: 800; letter-spacing: .08em; text-transform: uppercase; }
    .price-enquiry-expanded-value { display: block; color: var(--ink); font-size: 12.5px; line-height: 1.55; overflow-wrap: anywhere; white-space: pre-wrap; }
    .price-enquiry-toggle { display: inline-flex; align-items: center; gap: 7px; white-space: nowrap; }
    @media (max-width: 767px) {
      .price-enquiry-expanded-card { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 480px) {
      .price-enquiry-expanded-card { grid-template-columns: minmax(0, 1fr); }
      .price-enquiry-expanded-field--wide { grid-column: auto; }
    }

    /* ── Status badges ── */
    .status {
      display: inline-flex;
      align-items: center;
      gap: 7px;
      padding: 5px 10px;
      border-radius: 99px;
      font-size: 10.5px;
      font-weight: 700;
    }
    .status::before {
      width: 6px; height: 6px;
      border-radius: 50%;
      background: currentColor;
      content: '';
    }
    .status-processing { background: var(--amber-soft); color: #a56711; }
    .status-picked-up { background: #f0ede6; color: #7d6647; }
    .status-in-transit { background: var(--blue-soft); color: #3e66a8; }
    .status-in-air { background: #e9f5ff; color: #1d5ea8; }
    .status-in-ship { background: #eef6ef; color: #2d785c; }
    .status-out-for-delivery { background: #e4effa; color: #22698f; }
    .status-delivered { background: var(--green-soft); color: #25784f; }

    /* ── Row action ── */
    .row-action {
      width: 34px; height: 34px;
      display: grid;
      place-items: center;
      border: 1px solid transparent;
      border-radius: var(--radius-sm);
      background: transparent;
      color: #6b828f;
      cursor: pointer;
      transition: background .18s, color .18s, border-color .18s;
    }
    .row-action-track {
      width: auto;
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 0 10px;
      border-color: rgba(10, 126, 140, .18);
      background: #f3fafb;
      color: var(--teal);
      font-size: 11px;
      font-weight: 700;
    }
    .row-action:hover {
      border-color: var(--line);
      background: var(--white);
      color: var(--teal);
      box-shadow: var(--shadow-sm);
    }
    .row-actions { display: flex; align-items: center; gap: 4px; }
    .row-action-delete:hover { border-color: #efcfcb; background: var(--red-soft); color: var(--red); }

    /* ── Empty state ── */
    .empty-state {
      padding: 56px 20px;
      text-align: center;
      color: var(--muted);
    }
    .empty-state i { display: block; margin-bottom: 12px; color: #a3b8c2; font-size: 30px; }
    .empty-state strong { display: block; margin-bottom: 6px; color: var(--ink); font-size: 14px; }
    .empty-state span { font-size: 12.5px; }

    /* ── Footer ── */
    .table-footer {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
      padding: 14px 20px;
      border-top: 1px solid var(--line);
      background: #fcfdfe;
      color: var(--muted);
      font-size: 11px;
      font-weight: 500;
    }
    .live-message {
      min-height: 20px;
      margin: 0 0 14px;
      color: var(--green);
      font-size: 12px;
      font-weight: 600;
    }

    /* ── Dialog ── */
    dialog {
      width: min(700px, calc(100vw - 28px));
      max-height: min(90vh, 720px);
      padding: 0;
      border: 0;
      border-radius: 14px;
      color: var(--ink);
      box-shadow: var(--shadow-lg);
    }
    dialog::backdrop {
      background: rgba(10, 30, 40, .55);
      backdrop-filter: blur(3px);
    }
    .dialog-head {
      display: flex;
      align-items: flex-start;
      justify-content: space-between;
      gap: 14px;
      padding: 22px 24px;
      border-bottom: 1px solid var(--line);
    }
    .dialog-head h2 { margin: 0; font-size: 19px; letter-spacing: -.03em; }
    .dialog-head p { margin: 6px 0 0; color: var(--muted); font-size: 12px; }
    .dialog-close {
      width: 34px; height: 34px;
      display: grid;
      place-items: center;
      border: 1px solid var(--line);
      border-radius: var(--radius-sm);
      background: var(--white);
      color: var(--muted);
      cursor: pointer;
      transition: background .18s, color .18s;
    }
    .dialog-close:hover { background: #f3f8fa; color: var(--ink); }
    .dialog-body { max-height: calc(90vh - 142px); overflow-y: auto; padding: 22px 24px; }
    .edit-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 0 14px; }
    .edit-section-title { grid-column: 1 / -1; margin: 3px 0 12px; padding-bottom: 8px; border-bottom: 1px solid var(--line); color: #355565; font-size: 11px; font-weight: 800; }
    .package-info-panel { grid-column: 1 / -1; display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 0 14px; margin: 4px 0 18px; padding: 16px; border: 1px solid #cbdde2; border-radius: 8px; background: #eef6f8; }
    .package-info-panel .edit-section-title { color: #1b5a69; border-bottom-color: #cadde3; }
    .tracking-update-panel { grid-column: 1 / -1; display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 0 14px; margin: 4px 0 18px; padding: 16px; border: 1px solid #b8c8bc; border-radius: 8px; background: #dde8df; }
    .tracking-update-panel .edit-section-title { margin: 0 0 14px; border-bottom-color: #b8cbbd; color: #315947; }
    .field { margin-bottom: 18px; }
    .field label {
      display: block;
      margin-bottom: 7px;
      color: #506977;
      font-size: 11px;
      font-weight: 700;
    }
    .field input, .field select, .field textarea {
      width: 100%;
      min-height: 44px;
      padding: 0 13px;
      border: 1px solid var(--line);
      border-radius: var(--radius-sm);
      background: var(--white);
      color: var(--ink);
      font-size: 13px;
      transition: border-color .18s, box-shadow .18s;
    }
    .field textarea { min-height: 150px; padding-top: 11px; resize: vertical; }
    .field input:focus, .field select:focus, .field textarea:focus {
      outline: none;
      border-color: var(--teal);
      box-shadow: 0 0 0 3px rgba(10, 126, 140, .13);
    }
    .shipment-summary {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 14px;
      margin-bottom: 22px;
      padding: 16px;
      border-radius: var(--radius-sm);
      background: #f4f9fb;
    }
    .summary-label {
      margin-bottom: 4px;
      color: #8199a6;
      font-size: 9px;
      font-weight: 800;
      letter-spacing: .1em;
      text-transform: uppercase;
    }
    .summary-value {
      color: #38525e;
      font-size: 11.5px;
      font-weight: 600;
      overflow-wrap: anywhere;
    }
    .dialog-actions {
      display: flex;
      justify-content: flex-end;
      gap: 9px;
      padding: 16px 24px;
      border-top: 1px solid var(--line);
      background: #fafcfd;
    }
    .footnote {
      margin: 16px 0 0;
      color: #8199a6;
      font-size: 10.5px;
      line-height: 1.55;
    }
    .location-message {
      min-height: 18px;
      margin: 12px 0 0;
      color: var(--teal);
      font-size: 11px;
      font-weight: 600;
      line-height: 1.5;
    }
    .location-message.is-error { color: var(--red); }
    .tracking-dialog { width: min(660px, calc(100vw - 28px)); }
    .tracking-dialog .dialog-head {
      align-items: center;
      padding: 20px 24px;
      border-bottom: 0;
      background: linear-gradient(135deg, #0e3a49 0%, #0b2d3d 100%);
      color: #fff;
    }
    .tracking-dialog .dialog-head h2 { color: #fff; font-size: 18px; }
    .tracking-dialog .dialog-head p { margin-top: 5px; color: #b7d0d9; font-size: 11px; font-weight: 600; letter-spacing: .04em; }
    .tracking-dialog .dialog-close { border-color: rgba(255,255,255,.2); background: rgba(255,255,255,.08); color: #fff; }
    .tracking-dialog .dialog-close:hover { background: rgba(255,255,255,.16); color: #fff; }
    .tracking-dialog .dialog-body { padding: 20px 24px; }
    .tracking-dialog .dialog-actions { padding: 13px 24px; }
    .tracking-current-status { margin-bottom: 16px; }
    .tracking-route {
      display: grid;
      grid-template-columns: minmax(0, 1fr) 34px minmax(0, 1fr);
      align-items: center;
      gap: 12px;
      margin-bottom: 14px;
      padding: 16px;
      border: 1px solid #e3ebef;
      border-radius: 12px;
      background: #f7fafb;
    }
    .tracking-route-point { min-width: 0; }
    .tracking-route-label, .tracking-fact-label { display: block; margin-bottom: 5px; color: #8199a6; font-size: 9px; font-weight: 800; letter-spacing: .1em; text-transform: uppercase; }
    .tracking-route-value { display: block; color: var(--ink); font-size: 13px; font-weight: 700; line-height: 1.45; overflow-wrap: anywhere; }
    .tracking-route-arrow { display: grid; width: 32px; height: 32px; place-items: center; border: 1px solid #dce8ed; border-radius: 50%; background: #fff; color: var(--teal); }
    .tracking-overview { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; margin-bottom: 16px; }
    .tracking-fact { display: flex; min-width: 0; align-items: flex-start; gap: 10px; padding: 12px; border: 1px solid var(--line); border-radius: 10px; background: #fff; }
    .tracking-fact-icon { display: grid; width: 32px; height: 32px; flex: 0 0 32px; place-items: center; border-radius: 9px; background: var(--teal-soft); color: var(--teal); font-size: 14px; }
    .tracking-fact-label { margin-bottom: 3px; }
    .tracking-fact strong { display: block; color: var(--ink); font-size: 12px; line-height: 1.45; overflow-wrap: anywhere; }
    .tracking-progress-panel { padding: 16px; border: 1px solid var(--line); border-radius: 12px; background: #fafcfd; }
    .tracking-progress-title { margin: 0 0 14px; color: #355565; font-size: 12px; font-weight: 800; }
    .tracking-progress { display: grid; gap: 0; margin: 0; padding: 0; list-style: none; }
    .tracking-step { position: relative; display: grid; grid-template-columns: 22px minmax(0, 1fr); gap: 10px; min-height: 38px; }
    .tracking-step:not(:last-child)::after { position: absolute; top: 20px; bottom: 0; left: 9px; width: 2px; background: #e2e9ed; content: ''; }
    .tracking-step-marker { z-index: 1; width: 20px; height: 20px; display: grid; place-items: center; border: 2px solid #cbd7dd; border-radius: 50%; background: #fff; color: #8199a6; font-size: 9px; font-weight: 800; }
    .tracking-step.is-complete .tracking-step-marker { border-color: var(--green); background: var(--green); color: #fff; }
    .tracking-step.is-current .tracking-step-marker { border-color: var(--teal); box-shadow: 0 0 0 3px rgba(10, 126, 140, .12); color: var(--teal); }
    .tracking-step-copy { padding: 1px 0 11px; }
    .tracking-step-label { display: block; color: #78909c; font-size: 11px; font-weight: 600; }
    .tracking-step.is-current .tracking-step-label { color: var(--ink); font-weight: 800; }
    .tracking-step-time { display: block; margin-top: 3px; color: #91a2ad; font-size: 10px; }

    /* ── Responsive ── */
    @media (max-width: 960px) {
      .layout { grid-template-columns: 72px minmax(0, 1fr); }
      .sidebar { padding-right: 10px; padding-left: 10px; }
      .side-link { justify-content: center; padding: 13px 6px; font-size: 0; }
      .side-link i { font-size: 19px; }
      .nav-label { display: none; }
    }
    @media (max-width: 700px) {
      .topbar { height: 60px; padding: 0 16px; }
      .brand { gap: 9px; font-size: 13px; }
      .topbar-right { gap: 8px; }
      .topbar-right .online-label { display: none; }
      .layout { min-height: calc(100vh - 60px); grid-template-columns: 1fr; }
      .sidebar {
        position: static;
        min-height: 0;
        display: flex;
        overflow-x: auto;
        gap: 6px;
        padding: 9px 12px;
        border-right: 0;
        border-bottom: 1px solid var(--line);
      }
      .side-link { width: auto; height: 40px; flex: 0 0 auto; margin: 0; padding: 0 12px; font-size: 11px; }
      .side-link i { font-size: 15px; }
      main { padding: 26px 14px 40px; }
      .page-heading { align-items: flex-start; flex-direction: column; }
      .page-heading > .button { align-self: flex-start; }
      .overview-shell { grid-template-columns: minmax(0, 1fr); }
      .quick-panel { grid-template-columns: repeat(2, minmax(0, 1fr)); }
      .hero-panel { min-height: 195px; padding: 25px 22px 20px; }
      .hero-panel::after { left: 22px; top: 17px; }
      .metrics { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; }
      .metric { min-height: 112px; padding: 14px; }
      .metric-value { font-size: 26px; }
      .metric-note { font-size: 9px; }
      .pricing-cards { grid-template-columns: 1fr; padding: 16px; }
      .pricing-actions { align-items: flex-start; flex-direction: column; padding: 0 16px 16px; }
      .pricing-actions .button { width: 100%; }
      .panel-head { align-items: flex-start; flex-direction: column; padding: 16px; }
      .panel-tools { width: 100%; flex-wrap: wrap; }
      .search-wrap { flex: 1 1 100%; }
      .search-input { width: 100%; }
      .control { min-width: 0; flex: 1 1 120px; }
      .panel-tools .button { flex: 1; }
      .table-footer { align-items: flex-start; flex-direction: column; }
      .edit-grid { grid-template-columns: 1fr; }
      .edit-section-title { grid-column: 1; }
      .package-info-panel,
      .tracking-update-panel { grid-template-columns: 1fr; }
      .dialog-body { max-height: calc(90vh - 132px); padding: 16px; }
      .tracking-dialog .dialog-head { padding: 16px; }
      .tracking-dialog .dialog-body { padding: 16px; }
      .tracking-dialog .dialog-actions { padding: 12px 16px; }
      .tracking-route { gap: 7px; padding: 12px; }
      .tracking-overview { gap: 8px; }
      .tracking-fact { gap: 7px; padding: 10px; }
      .tracking-fact-icon { width: 28px; height: 28px; flex-basis: 28px; }
      .tracking-progress-panel { padding: 13px; }
    }
    @media (max-width: 420px) {
      .topbar { padding-right: 12px; padding-left: 12px; }
      .brand { font-size: 12px; }
      .topbar-link { padding: 8px 10px; font-size: 11px; }
      main { padding-right: 12px; padding-left: 12px; }
      .quick-panel { grid-template-columns: 1fr; }
      .hero-panel { min-height: 185px; padding: 23px 16px 16px; }
      .hero-panel::after { left: 16px; top: 15px; }
      .stat-chip { gap: 6px; padding: 7px 9px; font-size: 10px; }
      .panel-head { padding: 14px 12px; }
      .panel-tools { gap: 7px; }
      .table-footer { padding: 12px; overflow-wrap: anywhere; }
      .dialog-actions { padding: 12px 16px; }
    }
    @media (prefers-reduced-motion: reduce) {
      *, *::before, *::after {
        scroll-behavior: auto !important;
        transition-duration: .01ms !important;
      }
    }
  </style>
</head>
<body>
  <header class="topbar">
    <a class="brand" href="index.php">
      <img class="brand-mark" src="assets/uchelogo-high-contrast.png" alt="Eazie Logistics">
      <span class="brand-copy"><span>Eazie Logistics</span><small>Operations portal</small></span>
    </a>
    <div class="topbar-right">
      <a class="topbar-link" href="index.php"><i class="bi bi-box-arrow-up-right" aria-hidden="true"></i> View site</a>
      <form method="post" action="admin-logout.php" style="margin:0;">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(admin_csrf_token(), ENT_QUOTES, 'UTF-8') ?>">
        <button class="topbar-link" type="submit" style="background:transparent;color:inherit;font:inherit;cursor:pointer;">Sign out</button>
      </form>
    </div>
  </header>
  <div class="layout">
    <aside class="sidebar" aria-label="Admin navigation">
      <div class="nav-label">Workspace</div>
      <a class="side-link active" href="#overview" aria-label="Overview" title="Overview"><i class="bi bi-grid-1x2" aria-hidden="true"></i>Overview</a>
      <a class="side-link" href="#shipments" aria-label="Shipments" title="Shipments"><i class="bi bi-box-seam" aria-hidden="true"></i>Shipments</a>
      <a class="side-link" href="#shipments" aria-label="Track shipments" title="Track shipments"><i class="bi bi-geo-alt" aria-hidden="true"></i>Track shipments</a>
      <a class="side-link" href="#delivery-options-settings" aria-label="Delivery options" title="Delivery options"><i class="bi bi-boxes" aria-hidden="true"></i>Delivery options</a>
      <a class="side-link" href="#price-enquiries" aria-label="Price enquiries" title="Price enquiries"><i class="bi bi-chat-left-text" aria-hidden="true"></i>Price enquiries</a>
      <a class="side-link" href="create-shipment.php" aria-label="Create shipment" title="Create shipment"><i class="bi bi-plus-square" aria-hidden="true"></i>Create shipment</a>
    </aside>
    <main id="overview">
      <section class="page-heading" aria-labelledby="pageTitle">
        <div>
          <div class="eyebrow">Operations / Shipments</div>
          <h1 id="pageTitle">Shipment overview</h1>
          <p class="page-subtitle">Track active deliveries and keep shipment status current.</p>
        </div>
        <button class="button" id="refreshButton" type="button" onclick="if (window.refreshDashboard) { window.refreshDashboard(); } return false;"><i class="bi bi-arrow-clockwise" aria-hidden="true"></i>Refresh</button>
      </section>

      <section class="overview-shell" aria-label="Operations summary">
        <div class="hero-panel">
          <div class="hero-copy">
            <div class="eyebrow">Live operations</div>
            <h1>All deliveries, one clear view.</h1>
            <p class="page-subtitle">Review shipment routes, current locations, and status updates in the list below.</p>
            <div class="hero-footer" aria-label="Operations shortcuts">
              <a class="stat-chip" href="#shipments"><i class="bi bi-box-seam" aria-hidden="true"></i><strong id="heroShipmentCount">0</strong> shipments</a>
              <a class="stat-chip" href="create-shipment.php"><i class="bi bi-plus-circle" aria-hidden="true"></i>Create shipment</a>
            </div>
          </div>
        </div>
      </section>

      <section class="metrics" aria-label="Shipment summary">
        <article class="metric metric-total"><div class="metric-top"><span>All shipments</span><span class="metric-icon"><i class="bi bi-boxes" aria-hidden="true"></i></span></div><div class="metric-value" id="totalCount">0</div><div class="metric-note">All saved shipments</div></article>
        <article class="metric metric-processing"><div class="metric-top"><span>Processing</span><span class="metric-icon"><i class="bi bi-hourglass-split" aria-hidden="true"></i></span></div><div class="metric-value" id="processingCount">0</div><div class="metric-note">Booking stage</div></article>
        <article class="metric metric-picked-up"><div class="metric-top"><span>Picked up</span><span class="metric-icon"><i class="bi bi-hand-index-thumb" aria-hidden="true"></i></span></div><div class="metric-value" id="pickedUpCount">0</div><div class="metric-note">Client package collected</div></article>
        <article class="metric metric-transit"><div class="metric-top"><span>In transit</span><span class="metric-icon"><i class="bi bi-truck" aria-hidden="true"></i></span></div><div class="metric-value" id="transitCount">0</div><div class="metric-note">Transit and final mile</div></article>
        <article class="metric metric-delivered"><div class="metric-top"><span>Delivered</span><span class="metric-icon"><i class="bi bi-check2-circle" aria-hidden="true"></i></span></div><div class="metric-value" id="deliveredCount">0</div><div class="metric-note">Completed shipments</div></article>
      </section>

      <details class="panel delivery-options-settings" id="delivery-options-settings">
        <summary class="panel-head" aria-label="Collapse or expand delivery options">
          <h2 class="panel-title" id="deliveryOptionsTitle">Homepage delivery options</h2>
        </summary>
        <form id="deliveryOptionsForm">
          <div class="pricing-cards">
            <section class="pricing-card pricing-card-standard" aria-labelledby="standardOptionTitle">
              <h3 class="pricing-card-heading" id="standardOptionTitle"><span class="pricing-card-icon"><i class="bi bi-box-seam" aria-hidden="true"></i></span>Standard Delivery</h3>
              <div class="pricing-field">
                <label for="standardBadge">Badge</label>
                <input class="control" id="standardBadge" maxlength="40" required>
              </div>
              <div class="pricing-field">
                <label for="standardTitle">Card title</label>
                <input class="control" id="standardTitle" maxlength="80" required>
              </div>
              <div class="pricing-field">
                <label for="standardDescription">Description</label>
                <textarea class="control pricing-textarea" id="standardDescription" maxlength="240" required></textarea>
              </div>
              <div class="pricing-field">
                <label for="standardHighlight">Highlight</label>
                <input class="control" id="standardHighlight" maxlength="80" required>
              </div>
              <div class="pricing-field">
                <label for="standardFeature1">Feature 1</label>
                <input class="control" id="standardFeature1" maxlength="120" required>
              </div>
              <div class="pricing-field">
                <label for="standardFeature2">Feature 2</label>
                <input class="control" id="standardFeature2" maxlength="120" required>
              </div>
              <div class="pricing-field">
                <label for="standardFeature3">Feature 3</label>
                <input class="control" id="standardFeature3" maxlength="120" required>
              </div>
            </section>
            <section class="pricing-card pricing-card-express" aria-labelledby="expressOptionTitle">
              <h3 class="pricing-card-heading" id="expressOptionTitle"><span class="pricing-card-icon"><i class="bi bi-lightning-charge" aria-hidden="true"></i></span>Express Delivery</h3>
              <div class="pricing-field">
                <label for="expressBadge">Badge</label>
                <input class="control" id="expressBadge" maxlength="40" required>
              </div>
              <div class="pricing-field">
                <label for="expressTitle">Card title</label>
                <input class="control" id="expressTitle" maxlength="80" required>
              </div>
              <div class="pricing-field">
                <label for="expressDescription">Description</label>
                <textarea class="control pricing-textarea" id="expressDescription" maxlength="240" required></textarea>
              </div>
              <div class="pricing-field">
                <label for="expressHighlight">Highlight</label>
                <input class="control" id="expressHighlight" maxlength="80" required>
              </div>
              <div class="pricing-field">
                <label for="expressFeature1">Feature 1</label>
                <input class="control" id="expressFeature1" maxlength="120" required>
              </div>
              <div class="pricing-field">
                <label for="expressFeature2">Feature 2</label>
                <input class="control" id="expressFeature2" maxlength="120" required>
              </div>
              <div class="pricing-field">
                <label for="expressFeature3">Feature 3</label>
                <input class="control" id="expressFeature3" maxlength="120" required>
              </div>
            </section>
            <section class="pricing-card pricing-card-freight" aria-labelledby="freightOptionTitle">
              <h3 class="pricing-card-heading" id="freightOptionTitle"><span class="pricing-card-icon"><i class="bi bi-airplane" aria-hidden="true"></i></span>Freight &amp; Cargo</h3>
              <div class="pricing-field">
                <label for="freightBadge">Badge</label>
                <input class="control" id="freightBadge" maxlength="40" required>
              </div>
              <div class="pricing-field">
                <label for="freightTitle">Card title</label>
                <input class="control" id="freightTitle" maxlength="80" required>
              </div>
              <div class="pricing-field">
                <label for="freightDescription">Description</label>
                <textarea class="control pricing-textarea" id="freightDescription" maxlength="240" required></textarea>
              </div>
              <div class="pricing-field">
                <label for="freightHighlight">Highlight</label>
                <input class="control" id="freightHighlight" maxlength="80" required>
              </div>
              <div class="pricing-field">
                <label for="freightFeature1">Feature 1</label>
                <input class="control" id="freightFeature1" maxlength="120" required>
              </div>
              <div class="pricing-field">
                <label for="freightFeature2">Feature 2</label>
                <input class="control" id="freightFeature2" maxlength="120" required>
              </div>
              <div class="pricing-field">
                <label for="freightFeature3">Feature 3</label>
                <input class="control" id="freightFeature3" maxlength="120" required>
              </div>
            </section>
          </div>
          <div class="pricing-actions">
            <small>Saved text appears on the homepage delivery cards.</small>
            <button class="button button-primary" id="saveDeliveryOptionsButton" type="submit"><i class="bi bi-check2" aria-hidden="true"></i>Save delivery cards</button>
          </div>
        </form>
      </details>

      <details class="panel collapse-panel price-enquiries-panel" id="price-enquiries" open>
        <summary class="panel-head" aria-label="Collapse or expand price enquiries">
          <h2 class="panel-title" id="priceEnquiriesTitle">Price enquiries <span class="panel-count" id="priceEnquiryCount">0 requests</span></h2>
        </summary>
        <div class="panel-head">
          <span class="page-subtitle">Requests submitted through the homepage price enquiry form.</span>
          <button class="button price-enquiry-refresh" id="refreshPriceEnquiriesButton" type="button"><i class="bi bi-arrow-clockwise" aria-hidden="true"></i>Refresh enquiries</button>
        </div>
        <div class="table-wrap" id="priceEnquiryTableWrap">
          <table class="price-enquiries-table">
            <thead><tr><th scope="col">Received</th><th scope="col">Customer</th><th scope="col">Service</th><th scope="col">Route</th><th scope="col"><span class="visually-hidden">Enquiry details</span></th></tr></thead>
            <tbody id="priceEnquiryRows"></tbody>
          </table>
        </div>
        <div class="empty-state" id="priceEnquiryEmpty" hidden><i class="bi bi-inbox" aria-hidden="true"></i><strong>No price enquiries yet</strong><span>Requests submitted from the homepage will appear here.</span></div>
        <div class="table-footer"><span id="priceEnquirySummary">Loading price enquiries...</span><span>Saved in private server storage.</span></div>
      </details>

      <p class="live-message" id="liveMessage" role="status" aria-live="polite"></p>
      <details class="panel collapse-panel" id="shipments" open>
        <summary class="panel-head" aria-label="Collapse or expand shipments">
          <h2 class="panel-title" id="shipmentsTitle">Shipments <span class="panel-count" id="resultCount">0 records</span></h2>
        </summary>
        <div class="panel-head">
          <div class="panel-tools" style="width:100%; justify-content:flex-end;">
            <label class="search-wrap">
              <i class="bi bi-search" aria-hidden="true"></i>
              <input class="control search-input" id="searchInput" type="search" placeholder="Search ID, recipient, route..." aria-label="Search shipments">
            </label>
            <select class="control" id="statusFilter" aria-label="Filter by shipment status">
              <option value="all">All statuses</option>
              <option value="0">Processing</option>
              <option value="1">Picked up</option>
              <option value="2">In transit</option>
              <option value="3">In air</option>
              <option value="4">In ship</option>
              <option value="5">Out for delivery</option>
              <option value="6">Delivered</option>
            </select>
            <button class="button" id="exportButton" type="button"><i class="bi bi-download" aria-hidden="true"></i>Export CSV</button>
          </div>
        </div>
        <div class="table-wrap">
          <table>
            <thead><tr><th scope="col">Tracking ID</th><th scope="col">Recipient</th><th scope="col">Route</th><th scope="col">Current location</th><th scope="col">Status</th><th scope="col"><span class="visually-hidden">Actions</span></th></tr></thead>
            <tbody id="shipmentRows"></tbody>
          </table>
        </div>
        <div class="empty-state" id="emptyState" hidden><i class="bi bi-inbox" aria-hidden="true"></i><strong>No shipments found</strong><span id="emptyDescription">Create a shipment to see it listed here.</span></div>
        <div class="table-footer"><span id="storageSummary">No saved shipments.</span><span>Changes are saved to private server storage.</span></div>
      </details>
    </main>
  </div>

  <dialog id="shipmentDialog" aria-labelledby="dialogTitle">
    <form id="shipmentForm">
      <div class="dialog-head">
        <div><h2 id="dialogTitle">Update shipment</h2><p id="dialogTrackingId"></p></div>
        <button class="dialog-close" id="closeDialog" type="button" aria-label="Close update dialog"><i class="bi bi-x-lg" aria-hidden="true"></i></button>
      </div>
      <div class="dialog-body">
        <div class="edit-grid">
          <div class="package-info-panel">
          <div class="edit-section-title">Sender Information</div>
          <div class="field"><label for="editSenderName">Full Name</label><input id="editSenderName" type="text" maxlength="120"></div>
          <div class="field"><label for="editSenderEmail">Email</label><input id="editSenderEmail" type="email" maxlength="160"></div>
          <div class="field"><label for="editSenderPhone">Phone Number</label><input id="editSenderPhone" type="tel" maxlength="60"></div>

          <div class="edit-section-title">Receiver Information</div>
          <div class="field"><label for="editReceiverName">Receiver Name</label><input id="editReceiverName" type="text" maxlength="120"></div>
          <div class="field"><label for="editReceiverEmail">Receiver Email</label><input id="editReceiverEmail" type="email" maxlength="160"></div>
          <div class="field"><label for="editReceiverPhone">Receiver Phone</label><input id="editReceiverPhone" type="tel" maxlength="60"></div>
          <div class="field"><label for="editDeliveryAddress">Delivery Address</label><input id="editDeliveryAddress" type="text" maxlength="240"></div>

          <div class="edit-section-title">Delivery Details</div>
          <div class="field"><label for="editOrigin">Origin City</label><input id="editOrigin" type="text" maxlength="120"></div>
          <div class="field"><label for="editOriginCountry">Origin Country</label><input id="editOriginCountry" type="text" maxlength="120"></div>
          <div class="field"><label for="editDestination">Destination City</label><input id="editDestination" type="text" maxlength="120"></div>
          <div class="field"><label for="editDestinationCountry">Destination Country</label><input id="editDestinationCountry" type="text" maxlength="120"></div>
          <div class="field"><label for="editWeight">Weight (kg)</label><input id="editWeight" type="number" min="0.1" step="0.1"></div>
          <div class="field"><label for="editPackageCount">Number of Packages</label><input id="editPackageCount" type="number" min="1" step="1"></div>
          <div class="field"><label for="editServiceType">Service Type</label><input id="editServiceType" type="text" maxlength="80"></div>
          </div>

          <div class="tracking-update-panel">
            <div class="edit-section-title">Tracking Update</div>
            <div class="field"><label for="editStatus">Shipment status</label><select id="editStatus" required><option value="0">Processing</option><option value="1">Picked up</option><option value="2">In transit</option><option value="3">In air</option><option value="4">In ship</option><option value="5">Out for delivery</option><option value="6">Delivered</option></select></div>
            <div class="field"><label for="editLocation">Current location</label><input id="editLocation" type="text" maxlength="120" required placeholder="e.g. 25 Allen Avenue, Ikeja, Lagos, Nigeria"></div>
            <div class="field"><label for="editLatitude">Current latitude</label><input id="editLatitude" type="number" min="-90" max="90" step="any" inputmode="decimal" placeholder="e.g. 6.5244"></div>
            <div class="field"><label for="editLongitude">Current longitude</label><input id="editLongitude" type="number" min="-180" max="180" step="any" inputmode="decimal" placeholder="e.g. 3.3792"></div>
          </div>
        </div>
        <p id="editLocationMessage" class="location-message" role="status" aria-live="polite"></p>
        <p class="footnote">Changing the current location clears its old coordinates and looks up the new place when you save. For the best match, enter a street or place name, city, and country. You can also enter GPS coordinates manually. Address lookups use OpenStreetMap Nominatim.</p>
      </div>
      <div class="dialog-actions">
        <button class="button" id="cancelDialog" type="button">Cancel</button>
        <button class="button button-primary" type="submit"><i class="bi bi-check2" aria-hidden="true"></i>Save changes</button>
      </div>
    </form>
  </dialog>

  <dialog id="trackingDialog" class="tracking-dialog" aria-labelledby="trackingDialogTitle">
    <div class="dialog-head">
      <div><h2 id="trackingDialogTitle">Shipment tracking</h2><p id="trackingDialogId"></p></div>
      <button class="dialog-close" id="closeTrackingDialog" type="button" aria-label="Close tracking details"><i class="bi bi-x-lg" aria-hidden="true"></i></button>
    </div>
    <div class="dialog-body">
      <span class="status tracking-current-status" id="trackingCurrentStatus"></span>
      <div class="tracking-route" aria-label="Shipment route">
        <div class="tracking-route-point"><span class="tracking-route-label">Origin</span><strong class="tracking-route-value" id="trackingOrigin"></strong></div>
        <span class="tracking-route-arrow" aria-hidden="true"><i class="bi bi-arrow-right"></i></span>
        <div class="tracking-route-point"><span class="tracking-route-label">Destination</span><strong class="tracking-route-value" id="trackingDestination"></strong></div>
      </div>
      <div class="tracking-overview">
        <div class="tracking-fact"><span class="tracking-fact-icon" aria-hidden="true"><i class="bi bi-geo-alt"></i></span><div><span class="tracking-fact-label">Current location</span><strong id="trackingLocation"></strong></div></div>
        <div class="tracking-fact"><span class="tracking-fact-icon" aria-hidden="true"><i class="bi bi-send"></i></span><div><span class="tracking-fact-label">Service</span><strong id="trackingService"></strong></div></div>
      </div>
      <div class="tracking-progress-panel">
        <h3 class="tracking-progress-title">Shipment progress</h3>
        <ol class="tracking-progress" id="trackingProgress"></ol>
      </div>
    </div>
    <div class="dialog-actions">
      <button class="button" id="dismissTrackingDialog" type="button">Close</button>
    </div>
  </dialog>

  <dialog id="clientEmailDialog" aria-labelledby="clientEmailTitle">
    <form id="clientEmailForm">
      <div class="dialog-head">
        <div><h2 id="clientEmailTitle">Email client</h2><p id="clientEmailDescription">Compose an email to your client.</p></div>
        <button class="dialog-close" id="closeClientEmailDialog" type="button" aria-label="Close email dialog"><i class="bi bi-x-lg" aria-hidden="true"></i></button>
      </div>
      <div class="dialog-body">
        <div class="field"><label for="clientEmailRecipient">To</label><input id="clientEmailRecipient" type="email" maxlength="320" required></div>
        <div class="field"><label for="clientEmailSubject">Subject</label><input id="clientEmailSubject" type="text" maxlength="180" required></div>
        <div class="field"><label for="clientEmailBody">Message</label><textarea id="clientEmailBody" maxlength="10000" required></textarea></div>
        <p id="clientEmailMessage" class="location-message" role="status" aria-live="polite"></p>
      </div>
      <div class="dialog-actions">
        <button class="button" id="cancelClientEmail" type="button">Cancel</button>
        <button class="button button-primary" id="sendClientEmailButton" type="submit"><i class="bi bi-send" aria-hidden="true"></i>Send email</button>
      </div>
    </form>
  </dialog>

  <script>
    (function() {
      'use strict';

      const statusNames = ['Processing', 'Picked up', 'In transit', 'In air', 'In ship', 'Out for delivery', 'Delivered'];
      const shipmentApiCsrf = <?= $shipmentApiCsrf ?>;
      const rows = document.getElementById('shipmentRows');
      const searchInput = document.getElementById('searchInput');
      const statusFilter = document.getElementById('statusFilter');
      const emptyState = document.getElementById('emptyState');
      const emptyDescription = document.getElementById('emptyDescription');
      const liveMessage = document.getElementById('liveMessage');
      const priceEnquiryRows = document.getElementById('priceEnquiryRows');
      const priceEnquiryCount = document.getElementById('priceEnquiryCount');
      const priceEnquirySummary = document.getElementById('priceEnquirySummary');
      const priceEnquiryTableWrap = document.getElementById('priceEnquiryTableWrap');
      const priceEnquiryEmpty = document.getElementById('priceEnquiryEmpty');
      const refreshPriceEnquiriesButton = document.getElementById('refreshPriceEnquiriesButton');
      const dialog = document.getElementById('shipmentDialog');
      const trackingDialog = document.getElementById('trackingDialog');
      const clientEmailDialog = document.getElementById('clientEmailDialog');
      const clientEmailForm = document.getElementById('clientEmailForm');
      const clientEmailMessage = document.getElementById('clientEmailMessage');
      const form = document.getElementById('shipmentForm');
      let shipments = {};
      let activeShipmentId = null;
      let storageError = false;
      let lastGeocodeRequestAt = 0;

      function openClientEmail(recipient, name, subject) {
        document.getElementById('clientEmailRecipient').value = recipient;
        document.getElementById('clientEmailSubject').value = subject;
        document.getElementById('clientEmailBody').value = 'Hello' + (name ? ' ' + name : '') + ',\n\n';
        document.getElementById('clientEmailDescription').textContent = 'Compose an email to ' + (name || recipient) + '.';
        clientEmailMessage.textContent = '';
        clientEmailMessage.classList.remove('is-error');
        clientEmailDialog.showModal();
      }

      clientEmailForm.addEventListener('submit', async function(event) {
        event.preventDefault();
        const sendButton = document.getElementById('sendClientEmailButton');
        const recipient = document.getElementById('clientEmailRecipient').value.trim();
        const subject = document.getElementById('clientEmailSubject').value.trim();
        const body = document.getElementById('clientEmailBody').value.trim();
        sendButton.disabled = true;
        clientEmailMessage.textContent = 'Sending email…';
        clientEmailMessage.classList.remove('is-error');
        try {
          const response = await fetch('send-client-email.php', {
            method: 'POST',
            headers: {
              'Content-Type': 'application/json',
              'X-CSRF-Token': shipmentApiCsrf
            },
            body: JSON.stringify({ recipient: recipient, subject: subject, body: body })
          });
          const responseBody = await response.json();
          if (!response.ok) {
            throw new Error(responseBody.message || 'The email could not be sent.');
          }
          clientEmailDialog.close();
          liveMessage.textContent = responseBody.message || 'Email sent successfully.';
          liveMessage.style.color = 'var(--green)';
        } catch (error) {
          clientEmailMessage.textContent = error.message || 'The email could not be sent.';
          clientEmailMessage.classList.add('is-error');
        } finally {
          sendButton.disabled = false;
        }
      });

      function closeClientEmailDialog() {
        if (clientEmailDialog.open) clientEmailDialog.close();
      }
      document.getElementById('closeClientEmailDialog').addEventListener('click', closeClientEmailDialog);
      document.getElementById('cancelClientEmail').addEventListener('click', closeClientEmailDialog);

      const deliveryOptionsForm = document.getElementById('deliveryOptionsForm');
      const saveDeliveryOptionsButton = document.getElementById('saveDeliveryOptionsButton');
      const deliveryOptionServices = ['standard', 'express', 'freight'];
      const deliveryOptionFields = ['badge', 'title', 'description', 'highlight'];

      function populateDeliveryOptions(options) {
        deliveryOptionServices.forEach(function(service) {
          const option = options[service] || {};
          deliveryOptionFields.forEach(function(field) {
            document.getElementById(service + field.charAt(0).toUpperCase() + field.slice(1)).value = String(option[field] || '');
          });
          [1, 2, 3].forEach(function(featureIndex) {
            document.getElementById(service + 'Feature' + featureIndex).value = String((option.features || [])[featureIndex - 1] || '');
          });
        });
      }

      function collectDeliveryOptions() {
        const options = {};
        deliveryOptionServices.forEach(function(service) {
          const option = {};
          deliveryOptionFields.forEach(function(field) {
            option[field] = document.getElementById(service + field.charAt(0).toUpperCase() + field.slice(1)).value.trim();
          });
          option.features = [1, 2, 3].map(function(featureIndex) {
            return document.getElementById(service + 'Feature' + featureIndex).value.trim();
          });
          options[service] = option;
        });
        return options;
      }

      async function readDeliveryOptions() {
        try {
          const response = await fetch('delivery-options-api.php', { cache: 'no-store' });
          const responseBody = await response.json();
          if (!response.ok) {
            throw new Error(responseBody.message || 'Unable to load delivery options.');
          }
          populateDeliveryOptions(responseBody.options || {});
        } catch (error) {
          liveMessage.textContent = error.message || 'Delivery options could not be loaded.';
          liveMessage.style.color = 'var(--red)';
        }
      }

      deliveryOptionsForm.addEventListener('submit', async function(event) {
        event.preventDefault();
        saveDeliveryOptionsButton.disabled = true;
        try {
          const response = await fetch('delivery-options-api.php', {
            method: 'PUT',
            headers: {
              'Content-Type': 'application/json',
              'X-CSRF-Token': shipmentApiCsrf
            },
            body: JSON.stringify({ options: collectDeliveryOptions() })
          });
          const responseBody = await response.json();
          if (!response.ok) {
            throw new Error(responseBody.message || 'Delivery options could not be saved.');
          }
          populateDeliveryOptions(responseBody.options || {});
          liveMessage.textContent = responseBody.message || 'Delivery options updated successfully.';
          liveMessage.style.color = 'var(--green)';
        } catch (error) {
          liveMessage.textContent = error.message || 'Delivery options could not be saved.';
          liveMessage.style.color = 'var(--red)';
        } finally {
          saveDeliveryOptionsButton.disabled = false;
        }
      });

      function renderPriceEnquiries(enquiries) {
        priceEnquiryRows.replaceChildren();
        priceEnquiryCount.textContent = enquiries.length + (enquiries.length === 1 ? ' request' : ' requests');
        priceEnquirySummary.textContent = enquiries.length === 0
          ? 'No price enquiries.'
          : enquiries.length + ' price ' + (enquiries.length === 1 ? 'enquiry' : 'enquiries');
        priceEnquiryTableWrap.hidden = enquiries.length === 0;
        priceEnquiryEmpty.hidden = enquiries.length !== 0;

        enquiries.forEach(function(enquiry, enquiryIndex) {
          const row = document.createElement('tr');
          const received = document.createElement('td');
          const receivedDate = new Date(enquiry.createdAt);
          received.textContent = Number.isNaN(receivedDate.getTime()) ? String(enquiry.createdAt || '') : receivedDate.toLocaleString();

          const customer = document.createElement('td');
          customer.className = 'price-enquiry-contact-cell';
          const customerName = document.createElement('strong');
          customerName.className = 'recipient';
          customerName.textContent = String(enquiry.name || '');
          customer.appendChild(customerName);

          const service = document.createElement('td');
          service.textContent = String(enquiry.service || '');

          const route = document.createElement('td');
          route.className = 'price-enquiry-route-cell';
          route.textContent = String(enquiry.origin || 'Not provided') + ' to ' + String(enquiry.destination || 'Not provided');

          const detailsCell = document.createElement('td');
          const detailsActions = document.createElement('div');
          detailsActions.className = 'row-actions';
          const detailsId = 'priceEnquiryDetails-' + enquiryIndex;
          const toggleButton = document.createElement('button');
          toggleButton.className = 'button price-enquiry-toggle';
          toggleButton.type = 'button';
          toggleButton.setAttribute('aria-expanded', 'false');
          toggleButton.setAttribute('aria-controls', detailsId);
          const toggleIcon = document.createElement('i');
          toggleIcon.className = 'bi bi-chevron-down';
          toggleIcon.setAttribute('aria-hidden', 'true');
          const toggleLabel = document.createElement('span');
          toggleLabel.textContent = 'View details';
          toggleButton.append(toggleIcon, toggleLabel);
          detailsActions.appendChild(toggleButton);
          const enquiryEmail = String(enquiry.email || '').trim();
          if (enquiryEmail) {
            const emailButton = document.createElement('button');
            emailButton.className = 'button';
            emailButton.type = 'button';
            emailButton.innerHTML = '<i class="bi bi-envelope" aria-hidden="true"></i>Email client';
            emailButton.addEventListener('click', function() {
              openClientEmail(enquiryEmail, String(enquiry.name || ''), 'Regarding your price enquiry');
            });
            detailsActions.appendChild(emailButton);
          }
          detailsCell.appendChild(detailsActions);

          const detailRow = document.createElement('tr');
          detailRow.className = 'price-enquiry-expanded-row';
          detailRow.id = detailsId;
          detailRow.hidden = true;
          const detailCell = document.createElement('td');
          detailCell.colSpan = 5;
          const detailCard = document.createElement('div');
          detailCard.className = 'price-enquiry-expanded-card';

          [
            ['Name', enquiry.name, false],
            ['Email', enquiry.email, false],
            ['Phone', enquiry.phone, false],
            ['Service', enquiry.service, false],
            ['Pickup location', enquiry.origin, false],
            ['Delivery location', enquiry.destination, false],
            ['Package details', enquiry.details, true]
          ].forEach(function(detail) {
            const field = document.createElement('div');
            field.className = 'price-enquiry-expanded-field' + (detail[2] ? ' price-enquiry-expanded-field--wide' : '');
            const label = document.createElement('span');
            label.className = 'price-enquiry-expanded-label';
            label.textContent = detail[0];
            const value = document.createElement('span');
            value.className = 'price-enquiry-expanded-value';
            value.textContent = String(detail[1] || 'Not provided');
            field.append(label, value);
            detailCard.appendChild(field);
          });
          detailCell.appendChild(detailCard);
          if (enquiryEmail) {
            const emailNote = document.createElement('span');
            emailNote.className = 'price-enquiry-expanded-value price-enquiry-expanded-field--wide';
            emailNote.textContent = 'Use the Email client button above to reply to this enquiry.';
            detailCard.appendChild(emailNote);
          }
          detailRow.appendChild(detailCell);

          toggleButton.addEventListener('click', function() {
            const expanded = toggleButton.getAttribute('aria-expanded') === 'true';
            toggleButton.setAttribute('aria-expanded', String(!expanded));
            detailRow.hidden = expanded;
            toggleIcon.className = expanded ? 'bi bi-chevron-down' : 'bi bi-chevron-up';
            toggleLabel.textContent = expanded ? 'View details' : 'Hide details';
          });

          row.append(received, customer, service, route, detailsCell);
          priceEnquiryRows.appendChild(row);
          priceEnquiryRows.appendChild(detailRow);
        });
      }

      async function readPriceEnquiries() {
        try {
          const response = await fetch('price-enquiries-api.php', { cache: 'no-store' });
          const responseBody = await response.json();
          if (!response.ok || !Array.isArray(responseBody.enquiries)) {
            throw new Error(responseBody.message || 'Price enquiries could not be loaded.');
          }
          renderPriceEnquiries(responseBody.enquiries);
          return true;
        } catch (error) {
          priceEnquirySummary.textContent = 'Price enquiries could not be loaded.';
          liveMessage.textContent = error.message || 'Price enquiries could not be loaded.';
          liveMessage.style.color = 'var(--red)';
          return false;
        }
      }

      refreshPriceEnquiriesButton.addEventListener('click', async function() {
        refreshPriceEnquiriesButton.disabled = true;
        await readPriceEnquiries();
        refreshPriceEnquiriesButton.disabled = false;
      });

      function safeObject(value) {
        return value && typeof value === 'object' && !Array.isArray(value) ? value : {};
      }

      async function readShipments() {
        try {
          const response = await fetch('shipment-api.php', { cache: 'no-store' });
          const responseBody = await response.json();
          if (!response.ok) {
            throw new Error(responseBody.message || 'Unable to load saved shipments.');
          }
          if (!responseBody.shipments || typeof responseBody.shipments !== 'object' || Array.isArray(responseBody.shipments)) {
            throw new Error('Shipment storage returned an invalid shipment list.');
          }
          shipments = responseBody.shipments;
          storageError = false;
          liveMessage.style.color = 'var(--green)';
          return true;
        } catch (error) {
          storageError = true;
          shipments = {};
          liveMessage.textContent = error.message || 'Saved shipments could not be loaded.';
          liveMessage.style.color = 'var(--red)';
          return false;
        }
      }

      function getStep(shipment) {
        const step = Number(shipment && shipment.currentStep);
        return Number.isInteger(step) && step >= 0 && step <= 6 ? step : 0;
      }

      function statusClass(step) {
        return 'status-' + statusNames[step].toLowerCase().replaceAll(' ', '-');
      }

      function makeCell(primary, secondary, primaryClass) {
        const cell = document.createElement('td');
        const mainText = document.createElement('span');
        mainText.className = primaryClass || '';
        mainText.textContent = primary || 'Not available';
        cell.appendChild(mainText);
        if (secondary) {
          const subText = document.createElement('span');
          subText.className = 'secondary';
          subText.textContent = secondary;
          cell.appendChild(subText);
        }
        return cell;
      }

      async function copyTrackingNumber(trackingNumber) {
        if (navigator.clipboard && typeof navigator.clipboard.writeText === 'function') {
          try {
            await navigator.clipboard.writeText(trackingNumber);
            return;
          } catch (error) {
            // Fall back when clipboard access is blocked by browser permissions or context.
          }
        }

        const temporaryInput = document.createElement('textarea');
        temporaryInput.value = trackingNumber;
        temporaryInput.setAttribute('readonly', '');
        temporaryInput.style.position = 'fixed';
        temporaryInput.style.left = '-9999px';
        temporaryInput.style.opacity = '0';
        document.body.appendChild(temporaryInput);
        temporaryInput.focus();
        temporaryInput.select();
        temporaryInput.setSelectionRange(0, trackingNumber.length);
        let copied = false;
        try {
          copied = document.execCommand('copy');
        } finally {
          temporaryInput.remove();
        }
        if (!copied) {
          throw new Error('Your browser could not copy the tracking number.');
        }
      }

      function updateMetrics() {
        const values = Object.entries(shipments).filter(function(entry) {
          return entry[1] && typeof entry[1] === 'object' && !Array.isArray(entry[1]);
        });
        const counts = Array(statusNames.length).fill(0);
        values.forEach(function(entry) { counts[getStep(entry[1])] += 1; });
        document.getElementById('totalCount').textContent = String(values.length);
        document.getElementById('heroShipmentCount').textContent = String(values.length);
        document.getElementById('processingCount').textContent = String(counts[0]);
        document.getElementById('pickedUpCount').textContent = String(counts[1]);
        document.getElementById('transitCount').textContent = String(counts[2] + counts[3] + counts[4] + counts[5]);
        document.getElementById('deliveredCount').textContent = String(counts[6]);
      }

      function render() {
        if (!storageError) liveMessage.textContent = '';
        updateMetrics();
        rows.replaceChildren();
        const query = searchInput.value.trim().toLocaleLowerCase();
        const selectedStatus = statusFilter.value;
        const allRecords = Object.entries(shipments).filter(function(entry) {
          return entry[1] && typeof entry[1] === 'object' && !Array.isArray(entry[1]);
        });
        const visibleRecords = allRecords.filter(function(entry) {
          const id = entry[0];
          const shipment = entry[1];
          const sender = safeObject(shipment.sender);
          const receiver = safeObject(shipment.receiver);
          const searchable = [id, shipment.id, sender.name, receiver.name, shipment.origin, shipment.destination, shipment.currentLocation]
            .join(' ').toLocaleLowerCase();
          return (!query || searchable.includes(query)) && (selectedStatus === 'all' || getStep(shipment) === Number(selectedStatus));
        }).sort(function(first, second) {
          const a = safeObject(first[1].stepTimes)['0'] || '';
          const b = safeObject(second[1].stepTimes)['0'] || '';
          return String(b).localeCompare(String(a));
        });

        document.getElementById('resultCount').textContent = visibleRecords.length + (visibleRecords.length === 1 ? ' record' : ' records');
        document.getElementById('storageSummary').textContent = allRecords.length
          ? allRecords.length + (allRecords.length === 1 ? ' shipment stored' : ' shipments stored') + ' on this server.'
          : 'No saved shipments.';
        emptyState.hidden = visibleRecords.length !== 0;
        if (!allRecords.length) {
          emptyDescription.textContent = 'Create a shipment to see it here.';
        } else {
          emptyDescription.textContent = 'Try another search or status filter.';
        }

        visibleRecords.forEach(function(entry) {
          const id = entry[0];
          const shipment = entry[1];
          const sender = safeObject(shipment.sender);
          const receiver = safeObject(shipment.receiver);
          const step = getStep(shipment);
          const row = document.createElement('tr');
          const trackingNumber = String(shipment.id || id);
          const trackingCell = document.createElement('td');
          const trackingContent = document.createElement('span');
          trackingContent.className = 'tracking-cell-content';
          const trackingText = document.createElement('span');
          trackingText.className = 'tracking-code';
          trackingText.textContent = trackingNumber || 'Not available';
          const copyButton = document.createElement('button');
          copyButton.className = 'tracking-copy-button';
          copyButton.type = 'button';
          copyButton.setAttribute('aria-label', 'Copy tracking number ' + trackingNumber);
          copyButton.title = 'Copy tracking number';
          const copyIcon = document.createElement('i');
          copyIcon.className = 'bi bi-copy';
          copyIcon.setAttribute('aria-hidden', 'true');
          const copyLabel = document.createElement('span');
          copyLabel.textContent = 'Copy';
          copyButton.append(copyIcon, copyLabel);
          copyButton.addEventListener('click', async function() {
            try {
              await copyTrackingNumber(trackingNumber);
              copyButton.classList.add('is-copied');
              copyButton.setAttribute('aria-label', 'Tracking number copied');
              copyButton.title = 'Copied';
              copyIcon.className = 'bi bi-check2';
              copyLabel.textContent = 'Copied';
              liveMessage.textContent = 'Tracking number ' + trackingNumber + ' copied.';
              liveMessage.style.color = 'var(--green)';
              window.setTimeout(function() {
                copyButton.classList.remove('is-copied');
                copyButton.setAttribute('aria-label', 'Copy tracking number ' + trackingNumber);
                copyButton.title = 'Copy tracking number';
                copyIcon.className = 'bi bi-copy';
                copyLabel.textContent = 'Copy';
              }, 1800);
            } catch (error) {
              liveMessage.textContent = error.message || 'Tracking number could not be copied.';
              liveMessage.style.color = 'var(--red)';
            }
          });
          trackingContent.append(trackingText, copyButton);
          trackingCell.appendChild(trackingContent);
          const trackingService = document.createElement('span');
          trackingService.className = 'secondary';
          trackingService.textContent = shipment.serviceType || 'Standard delivery';
          trackingCell.appendChild(trackingService);
          row.appendChild(trackingCell);
          row.appendChild(makeCell(receiver.name || 'Recipient unavailable', sender.name ? 'From ' + sender.name : '', 'recipient'));

          const route = document.createElement('td');
          const routeText = document.createElement('span');
          routeText.className = 'route';
          routeText.textContent = (shipment.origin || 'Unknown') + '  ';
          const routeIcon = document.createElement('i');
          routeIcon.className = 'bi bi-arrow-right';
          routeIcon.setAttribute('aria-hidden', 'true');
          routeText.appendChild(routeIcon);
          routeText.appendChild(document.createTextNode('  ' + (shipment.destination || 'Unknown')));
          route.appendChild(routeText);
          row.appendChild(route);
          row.appendChild(makeCell(shipment.currentLocation || shipment.origin || 'Processing'));

          const statusCell = document.createElement('td');
          const badge = document.createElement('span');
          badge.className = 'status ' + statusClass(step);
          badge.textContent = statusNames[step];
          statusCell.appendChild(badge);
          row.appendChild(statusCell);

          const actionCell = document.createElement('td');
          const actionGroup = document.createElement('div');
          actionGroup.className = 'row-actions';
          if (String(sender.email || '').trim()) {
            const emailAction = document.createElement('button');
            emailAction.type = 'button';
            emailAction.className = 'row-action';
            emailAction.setAttribute('aria-label', 'Email shipment client');
            emailAction.title = 'Email shipment client';
            emailAction.innerHTML = '<i class="bi bi-envelope" aria-hidden="true"></i>';
            emailAction.addEventListener('click', function() {
              openClientEmail(
                String(sender.email).trim(),
                String(sender.name || ''),
                'Shipment update: ' + trackingNumber
              );
            });
            actionGroup.appendChild(emailAction);
          }
          const action = document.createElement('button');
          action.type = 'button';
          action.className = 'row-action';
          action.setAttribute('aria-label', 'Update shipment');
          action.title = 'Update shipment';
          action.innerHTML = '<i class="bi bi-pencil-square" aria-hidden="true"></i>';
          action.addEventListener('click', function() { openEditor(id); });
          const trackAction = document.createElement('button');
          trackAction.type = 'button';
          trackAction.className = 'row-action row-action-track';
          trackAction.setAttribute('aria-label', 'View tracking for shipment ' + (shipment.id || id));
          trackAction.title = 'View tracking';
          trackAction.innerHTML = '<i class="bi bi-geo-alt" aria-hidden="true"></i><span>Track</span>';
          trackAction.addEventListener('click', function() { openTracking(id); });
          const deleteAction = document.createElement('button');
          deleteAction.type = 'button';
          deleteAction.className = 'row-action row-action-delete';
          deleteAction.setAttribute('aria-label', 'Delete shipment');
          deleteAction.title = 'Delete shipment';
          deleteAction.innerHTML = '<i class="bi bi-trash3" aria-hidden="true"></i>';
          deleteAction.addEventListener('click', function() { deleteShipment(id); });
          actionGroup.append(action, trackAction, deleteAction);
          actionCell.appendChild(actionGroup);
          row.appendChild(actionCell);
          rows.appendChild(row);
        });
      }

      function openTracking(id) {
        const shipment = shipments[id];
        if (!shipment || typeof shipment !== 'object') {
          render();
          liveMessage.textContent = 'That shipment is no longer available. The list has been refreshed.';
          return;
        }

        const step = getStep(shipment);
        const stepTimes = safeObject(shipment.stepTimes);
        document.getElementById('trackingDialogId').textContent = shipment.id || id;
        const currentStatus = document.getElementById('trackingCurrentStatus');
        currentStatus.className = 'status tracking-current-status ' + statusClass(step);
        currentStatus.textContent = statusNames[step];
        document.getElementById('trackingOrigin').textContent = shipment.origin || 'Not available';
        document.getElementById('trackingDestination').textContent = shipment.destination || 'Not available';
        document.getElementById('trackingLocation').textContent = shipment.currentLocation || shipment.origin || 'Not available';
        document.getElementById('trackingService').textContent = shipment.serviceType || 'Standard delivery';

        const progress = document.getElementById('trackingProgress');
        progress.replaceChildren();
        statusNames.forEach(function(name, index) {
          const item = document.createElement('li');
          item.className = 'tracking-step' + (index < step ? ' is-complete' : '') + (index === step ? ' is-current' : '');
          const marker = document.createElement('span');
          marker.className = 'tracking-step-marker';
          marker.textContent = index < step ? '\u2713' : String(index + 1);
          const copy = document.createElement('div');
          copy.className = 'tracking-step-copy';
          const label = document.createElement('span');
          label.className = 'tracking-step-label';
          label.textContent = name;
          copy.appendChild(label);
          const time = stepTimes[String(index)];
          if (time && time !== 'Pending') {
            const timestamp = document.createElement('span');
            timestamp.className = 'tracking-step-time';
            timestamp.textContent = String(time);
            copy.appendChild(timestamp);
          }
          item.append(marker, copy);
          progress.appendChild(item);
        });
        trackingDialog.showModal();
      }

      function openEditor(id) {
        const shipment = shipments[id];
        if (!shipment || typeof shipment !== 'object') return;
        const sender = safeObject(shipment.sender);
        const receiver = safeObject(shipment.receiver);
        activeShipmentId = id;
        document.getElementById('dialogTrackingId').textContent = shipment.id || id;
        document.getElementById('editSenderName').value = sender.name || '';
        document.getElementById('editSenderEmail').value = sender.email || '';
        document.getElementById('editSenderPhone').value = sender.phone || '';
        document.getElementById('editReceiverName').value = receiver.name || '';
        document.getElementById('editReceiverEmail').value = receiver.email || '';
        document.getElementById('editReceiverPhone').value = receiver.phone || '';
        document.getElementById('editDeliveryAddress').value = receiver.address || '';
        document.getElementById('editOrigin').value = shipment.origin || '';
        document.getElementById('editOriginCountry').value = shipment.originCountry || '';
        document.getElementById('editDestination').value = shipment.destination || '';
        document.getElementById('editDestinationCountry').value = shipment.destinationCountry || '';
        document.getElementById('editWeight').value = shipment.weight || '';
        document.getElementById('editPackageCount').value = shipment.packageCount || '';
        document.getElementById('editServiceType').value = shipment.serviceType || '';
        document.getElementById('editStatus').value = String(getStep(shipment));
        document.getElementById('editLocation').value = shipment.currentLocation || shipment.origin || '';
        document.getElementById('editLatitude').value = shipment.currentLatitude ?? '';
        document.getElementById('editLongitude').value = shipment.currentLongitude ?? '';
        setEditLocationMessage('', false);
        dialog.showModal();
      }

      async function deleteShipment(id) {
        const shipment = shipments[id];
        if (!shipment || typeof shipment !== 'object') {
          render();
          liveMessage.textContent = 'That shipment is no longer available. The list has been refreshed.';
          return;
        }
        const translate = window.eazieTranslate || function(text) { return text; };
        if (!window.confirm(translate('Are you sure you want to delete this shipment? This action cannot be undone.'))) return;
        try {
          const response = await fetch('shipment-api.php?id=' + encodeURIComponent(id), {
            method: 'DELETE',
            headers: { 'X-CSRF-Token': shipmentApiCsrf }
          });
          const responseBody = await response.json();
          if (!response.ok) {
            throw new Error(responseBody.message || 'Unable to delete shipment.');
          }
          delete shipments[id];
          storageError = false;
          render();
          liveMessage.textContent = responseBody.message || translate('Shipment deleted.');
        } catch (error) {
          liveMessage.textContent = error.message || 'The shipment could not be deleted.';
          liveMessage.style.color = 'var(--red)';
        }
      }

      function closeDialog() {
        if (dialog.open) dialog.close();
      }

      function setEditLocationMessage(text, isError) {
        const message = document.getElementById('editLocationMessage');
        message.textContent = text;
        message.classList.toggle('is-error', Boolean(isError));
      }

      async function geocodeCurrentLocation(location) {
        const queries = [location];

        for (let index = 0; index < queries.length; index += 1) {
          const delay = Math.max(0, 1000 - (Date.now() - lastGeocodeRequestAt));
          if (delay) {
            await new Promise(function(resolve) { window.setTimeout(resolve, delay); });
          }
          lastGeocodeRequestAt = Date.now();
          const url = 'https://nominatim.openstreetmap.org/search?format=jsonv2&limit=1&q=' + encodeURIComponent(queries[index]);
          const controller = new AbortController();
          const timeout = window.setTimeout(function() { controller.abort(); }, 10000);
          let response;
          try {
            response = await fetch(url, {
              headers: { 'Accept': 'application/json' },
              signal: controller.signal
            });
          } catch (error) {
            if (error.name === 'AbortError') {
              throw new Error('The location lookup timed out. Try again or enter the coordinates manually.');
            }
            throw new Error('The location lookup is unavailable. Check your internet connection or enter the coordinates manually.');
          } finally {
            window.clearTimeout(timeout);
          }
          if (!response.ok) {
            throw new Error('The location lookup is unavailable right now. Try again or enter the coordinates manually.');
          }
          let matches;
          try {
            matches = await response.json();
          } catch (error) {
            throw new Error('The location lookup returned an invalid response. Try again or enter the coordinates manually.');
          }
          if (!Array.isArray(matches) || !matches.length || !matches[0] || typeof matches[0] !== 'object') {
            continue;
          }
          const latitude = Number(matches[0].lat);
          const longitude = Number(matches[0].lon);
          if (
            !Number.isFinite(latitude) || latitude < -90 || latitude > 90 ||
            !Number.isFinite(longitude) || longitude < -180 || longitude > 180
          ) {
            throw new Error('The location lookup returned invalid coordinates. Enter the coordinates manually.');
          }
          return { latitude: latitude, longitude: longitude };
        }
        throw new Error('OpenStreetMap could not find this location. Include a street or place name, city, and country, or enter both GPS coordinates manually.');
      }
 
      const editLocationInput = document.getElementById('editLocation');
      const editLatitudeInput = document.getElementById('editLatitude');
      const editLongitudeInput = document.getElementById('editLongitude');
      editLocationInput.addEventListener('input', function() {
        if (editLocationInput.value.trim() !== String(safeObject(shipments[activeShipmentId]).currentLocation || '')) {
          editLatitudeInput.value = '';
          editLongitudeInput.value = '';
        }
      });

      form.addEventListener('submit', async function(event) {
        event.preventDefault();
        if (!activeShipmentId) return;
        const existingShipment = shipments[activeShipmentId];
        if (!existingShipment || typeof existingShipment !== 'object') {
          closeDialog();
          liveMessage.textContent = 'That shipment is no longer available. The list has been refreshed.';
          await readShipments();
          render();
          return;
        }
        const shipment = JSON.parse(JSON.stringify(existingShipment));
        const nextStep = Number(document.getElementById('editStatus').value);
        const nextLocation = document.getElementById('editLocation').value.trim();
        const latitudeInput = document.getElementById('editLatitude').value.trim();
        const longitudeInput = document.getElementById('editLongitude').value.trim();
        if (
          !Number.isInteger(nextStep) || nextStep < 0 || nextStep > 6 || !nextLocation
        ) return;
        if (Boolean(latitudeInput) !== Boolean(longitudeInput)) {
          setEditLocationMessage('Enter both latitude and longitude to show the shipment on the map.', true);
          return;
        }
        let latitude = latitudeInput === '' ? null : Number(latitudeInput);
        let longitude = longitudeInput === '' ? null : Number(longitudeInput);
        if (
          (latitude !== null && (!Number.isFinite(latitude) || latitude < -90 || latitude > 90)) ||
          (longitude !== null && (!Number.isFinite(longitude) || longitude < -180 || longitude > 180))
        ) {
          setEditLocationMessage('Enter a latitude from -90 to 90 and a longitude from -180 to 180.', true);
          return;
        }
        const sender = safeObject(shipment.sender);
        const receiver = safeObject(shipment.receiver);
        sender.name = document.getElementById('editSenderName').value.trim();
        sender.email = document.getElementById('editSenderEmail').value.trim();
        sender.phone = document.getElementById('editSenderPhone').value.trim();
        receiver.name = document.getElementById('editReceiverName').value.trim();
        receiver.email = document.getElementById('editReceiverEmail').value.trim();
        receiver.phone = document.getElementById('editReceiverPhone').value.trim();
        receiver.address = document.getElementById('editDeliveryAddress').value.trim();
        shipment.sender = sender;
        shipment.receiver = receiver;
        shipment.origin = document.getElementById('editOrigin').value.trim();
        shipment.originCountry = document.getElementById('editOriginCountry').value.trim();
        shipment.destination = document.getElementById('editDestination').value.trim();
        shipment.destinationCountry = document.getElementById('editDestinationCountry').value.trim();
        shipment.weight = document.getElementById('editWeight').value.trim();
        const packageCount = document.getElementById('editPackageCount').value.trim();
        shipment.packageCount = packageCount ? Number(packageCount) : '';
        shipment.serviceType = document.getElementById('editServiceType').value.trim();
        shipment.currentStep = nextStep;
        shipment.currentLocation = nextLocation;
        shipment.stepTimes = safeObject(shipment.stepTimes);
        shipment.stepTimes[String(nextStep)] = new Date().toLocaleString();
        const saveButton = form.querySelector('button[type="submit"]');
        saveButton.disabled = true;
        try {
          const locationChanged = nextLocation !== String(existingShipment.currentLocation || '');
          const coordinatesMatchSavedPosition =
            latitude !== null &&
            longitude !== null &&
            Number(existingShipment.currentLatitude) === latitude &&
            Number(existingShipment.currentLongitude) === longitude;
          if (locationChanged && (latitude === null || longitude === null || coordinatesMatchSavedPosition)) {
            setEditLocationMessage('Finding the current location on the map…', false);
            const geocoded = await geocodeCurrentLocation(nextLocation);
            latitude = geocoded.latitude;
            longitude = geocoded.longitude;
          }
          shipment.currentLatitude = latitude;
          shipment.currentLongitude = longitude;
          const response = await fetch('shipment-api.php', {
            method: 'PUT',
            headers: {
              'Content-Type': 'application/json',
              'X-CSRF-Token': shipmentApiCsrf
            },
            body: JSON.stringify({ id: activeShipmentId, shipment: shipment })
          });
          const responseBody = await response.json();
          if (!response.ok) {
            throw new Error(responseBody.message || 'Unable to save shipment changes.');
          }
          shipments[activeShipmentId] = responseBody.shipment;
          storageError = false;
          closeDialog();
          render();
          liveMessage.textContent = 'Shipment ' + (shipment.id || activeShipmentId) + ' updated. The map pin uses the saved current location.';
          liveMessage.style.color = 'var(--green)';
        } catch (error) {
          const errorMessage = error.message || 'The shipment changes could not be saved.';
          setEditLocationMessage(errorMessage, true);
          liveMessage.textContent = errorMessage;
          liveMessage.style.color = 'var(--red)';
        } finally {
          saveButton.disabled = false;
        }
      });

      document.getElementById('closeDialog').addEventListener('click', closeDialog);
      document.getElementById('cancelDialog').addEventListener('click', closeDialog);
      function closeTrackingDialog() {
        if (trackingDialog.open) trackingDialog.close();
      }
      document.getElementById('closeTrackingDialog').addEventListener('click', closeTrackingDialog);
      document.getElementById('dismissTrackingDialog').addEventListener('click', closeTrackingDialog);
      trackingDialog.addEventListener('click', function(event) {
        if (event.target === trackingDialog) closeTrackingDialog();
      });
      dialog.addEventListener('click', function(event) {
        if (event.target === dialog) closeDialog();
      });
      searchInput.addEventListener('input', render);
      statusFilter.addEventListener('change', render);
      async function refreshDashboard() {
        const refreshButton = document.getElementById('refreshButton');
        if (!refreshButton) return;

        refreshButton.classList.add('is-refreshing');
        refreshButton.disabled = true;

        const refreshed = await readShipments();
        const enquiriesRefreshed = await readPriceEnquiries();
        render();
        if (refreshed || enquiriesRefreshed) {
          liveMessage.textContent = 'Dashboard data refreshed.';
          liveMessage.style.color = 'var(--green)';
        }
        refreshButton.classList.remove('is-refreshing');
        refreshButton.disabled = false;
      }

      window.refreshDashboard = refreshDashboard;
      const refreshButton = document.getElementById('refreshButton');
      if (refreshButton) {
        refreshButton.addEventListener('click', refreshDashboard);
      }
      document.getElementById('exportButton').addEventListener('click', function() {
        const records = Object.entries(shipments).filter(function(entry) {
          return entry[1] && typeof entry[1] === 'object' && !Array.isArray(entry[1]);
        });
        const fields = ['Tracking ID', 'Sender', 'Sender email', 'Sender phone', 'Recipient', 'Recipient email', 'Recipient phone', 'Delivery address', 'Origin', 'Origin country', 'Destination', 'Destination country', 'Weight', 'Packages', 'Service', 'Status', 'Current location'];
        function escapeCsv(value) { return '"' + String(value == null ? '' : value).replaceAll('"', '""') + '"'; }
        const lines = [fields.map(escapeCsv).join(',')];
        records.forEach(function(entry) {
          const id = entry[0];
          const shipment = entry[1];
          const sender = safeObject(shipment.sender);
          const receiver = safeObject(shipment.receiver);
          const values = [shipment.id || id, sender.name, sender.email, sender.phone, receiver.name, receiver.email, receiver.phone, receiver.address, shipment.origin, shipment.originCountry, shipment.destination, shipment.destinationCountry, shipment.weight, shipment.packageCount, shipment.serviceType, statusNames[getStep(shipment)], shipment.currentLocation];
          lines.push(values.map(escapeCsv).join(','));
        });
        const blob = new Blob(['\ufeff' + lines.join('\r\n')], { type: 'text/csv;charset=utf-8' });
        const url = URL.createObjectURL(blob);
        const link = document.createElement('a');
        link.href = url;
        link.download = 'eazie-shipments.csv';
        document.body.appendChild(link);
        link.click();
        link.remove();
        URL.revokeObjectURL(url);
      });
      readDeliveryOptions();
      readPriceEnquiries();
      readShipments().then(render);
    })();
  </script>
  <script src="assets/site-reveal.js"></script>
  <script src="assets/language-selector.js"></script>
</body>
</html>