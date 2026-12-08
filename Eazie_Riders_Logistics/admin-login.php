<?php
require_once __DIR__ . '/admin-auth.php';

admin_auth_start_session();
if (admin_is_authenticated()) {
    header('Location: admin-dashboard.php');
    exit;
}

$config = admin_auth_config();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!admin_csrf_is_valid($_POST['csrf_token'] ?? null)) {
        $error = 'Your login form expired. Refresh the page and try again.';
    } elseif ($config === null) {
        $error = 'Admin login is not configured. Ask the site administrator to install the private admin config file.';
    } else {
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';
        if (
            is_string($username)
            && is_string($password)
            && hash_equals($config['username'], $username)
            && password_verify($password, $config['password_hash'])
        ) {
            session_regenerate_id(true);
            $_SESSION['admin_authenticated'] = true;
            $_SESSION['admin_last_activity'] = time();
            unset($_SESSION['admin_csrf_token']);
            header('Location: admin-dashboard.php');
            exit;
        }

        $error = 'The username or password is incorrect.';
    }
}

$csrfToken = admin_csrf_token();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#06252d">
  <title>Admin Login — Eazie Logistics</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/site-reveal.css">
  <style>
    :root {
      color-scheme: dark;
      --ink: #edf5f7;
      --muted: #9bb0b9;
      --teal: #72d0d5;
      --line: #29444f;
    }
    * { box-sizing: border-box; }
    body {
      display: grid;
      min-height: 100vh;
      margin: 0;
      padding: clamp(18px, 4vw, 36px);
      place-items: center;
      background:
        radial-gradient(ellipse at 12% 12%, rgba(18, 132, 145, .2), transparent 34%),
        radial-gradient(ellipse at 88% 90%, rgba(212, 165, 82, .08), transparent 30%),
        #071b24;
      color: var(--ink);
      font-family: Inter, -apple-system, sans-serif;
      -webkit-font-smoothing: antialiased;
    }
    .login-card {
      position: relative;
      width: min(100%, 440px);
      min-height: min(700px, calc(100svh - 48px));
      display: grid;
      grid-template-rows: auto 1fr auto;
      overflow: hidden;
      padding: 20px clamp(30px, 6vw, 46px) clamp(30px, 6vw, 46px);
      border: 1px solid rgba(166, 207, 216, .12);
      border-radius: 20px;
      background: linear-gradient(155deg, #102d38, #0c222c 72%);
      box-shadow: 0 30px 90px rgba(0, 0, 0, .38), 0 3px 14px rgba(0, 0, 0, .2);
    }
    .login-card::before {
      position: absolute;
      top: 0;
      right: 0;
      left: 0;
      height: 4px;
      background: linear-gradient(90deg, #d4a552 0 18%, #0a7e8c 18% 72%, #4a72b8 72%);
      content: '';
    }
    .brand {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 8px;
      margin: 0;
      color: var(--ink);
      font-size: 15px;
      font-weight: 800;
      letter-spacing: -.02em;
      text-decoration: none;
      text-align: center;
    }
    .brand img {
      display: block;
      width: 76px;
      height: 58px;
      object-fit: contain;
    }
    .brand-copy { display: flex; flex-direction: column; align-items: center; gap: 5px; }
    .brand-name { color: #f3f8f9; font-size: 16px; font-weight: 800; letter-spacing: -.025em; }
    .brand-name span { color: #d4a552; }
    .brand small {
      display: block;
      color: var(--muted);
      font-size: 9px;
      font-weight: 500;
      letter-spacing: .02em;
    }
    .form-kicker {
      margin: 0 0 9px;
      color: var(--teal);
      font-size: 10px;
      font-weight: 800;
      letter-spacing: .15em;
      text-transform: uppercase;
    }
    .login-content { align-self: center; padding: 26px 0; }
    .login-heading { margin-bottom: 27px; text-align: center; }
    .login-heading .form-kicker { margin-bottom: 12px; }
    h1 { margin: 0 0 10px; font-size: clamp(26px, 7vw, 32px); font-weight: 800; letter-spacing: -.045em; }
    .intro { max-width: 330px; margin: 0 auto; color: var(--muted); font-size: 13px; line-height: 1.7; }
    label { display: block; margin: 19px 0 8px;     color: #d1e0e4; font-size: 12px; font-weight: 700; }
    input {
      width: 100%;
      min-height: 49px;
      padding: 12px 14px;
      border: 1px solid var(--line);
      border-radius: 10px;
      background: rgba(3, 18, 25, .48);
      color: var(--ink);
      font: inherit;
      font-size: 13px;
      color-scheme: dark;
      transition: border-color .18s, box-shadow .18s, background .18s;
    }
    input::placeholder { color: #718992; }
    input:focus { border-color: var(--teal); outline: none; background: rgba(3, 18, 25, .72); box-shadow: 0 0 0 4px rgba(114,208,213,.12); }
    button {
      width: 100%;
      min-height: 49px;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 9px;
      margin-top: 27px;
      border: 0;
      border-radius: 10px;
      background: linear-gradient(135deg, #0b7884, #0b5969);
      color: #fff;
      cursor: pointer;
      font: inherit;
      font-size: 13px;
      font-weight: 700;
      box-shadow: 0 8px 20px rgba(3, 10, 15, .28);
      transition: transform .18s, box-shadow .18s, filter .18s;
    }
    button:hover { filter: brightness(1.1); transform: translateY(-1px); box-shadow: 0 12px 24px rgba(0, 0, 0, .32); }
    button:focus-visible { outline: 3px solid rgba(10,126,140,.28); outline-offset: 3px; }
    button svg { width: 16px; height: 16px; }
    .secure-note { display: flex; align-items: center; justify-content: center; gap: 7px; margin: 18px 0 0; color: var(--muted); font-size: 10px; font-weight: 600; }
    .secure-note svg { width: 13px; height: 13px; color: var(--teal); }
    .message { margin: 16px 0 0; padding: 11px 12px; border: 1px solid rgba(226, 114, 105, .28); border-radius: 9px; background: rgba(125, 45, 48, .2); color: #ffaaa2; font-size: 12px; line-height: 1.55; }
    .login-footer { margin-top: 0; padding-top: 17px; border-top: 1px solid rgba(166, 207, 216, .12); text-align: center; }
    .login-footer a { color: #a9c0c8; font-size: 11px; font-weight: 700; text-decoration: none; }
    .login-footer a:hover { color: var(--teal); }
    @media (max-width: 480px) { .login-card { min-height: min(700px, calc(100svh - 24px)); padding: 18px 24px 30px; } .brand img { width: 70px; height: 54px; } }
    @media (prefers-reduced-motion: reduce) { *, *::before, *::after { scroll-behavior: auto !important; transition-duration: .01ms !important; } }
  </style>
</head>
<body>
  <main class="login-card">
    <a class="brand" href="index.php">
      <img src="assets/uchelogo-high-contrast.png" alt="Eazie Logistics logo">
      <span class="brand-copy">
        <span class="brand-name">Eazie<span> Logistics</span></span>
        <small>Every mile, delivered with care.</small>
      </span>
    </a>
    <div class="login-content">
      <div class="login-heading">
        <p class="form-kicker">Secure admin access</p>
      </div>
      <form method="post" action="admin-login.php">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
        <label for="username">Username</label>
        <input id="username" name="username" type="text" autocomplete="username" required autofocus placeholder="Enter your username">
        <label for="password">Password</label>
        <input id="password" name="password" type="password" autocomplete="current-password" required placeholder="Enter your password">
        <button type="submit">
          Sign in
          <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 10h11m-4-4 4 4-4 4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </button>
      </form>
      <?php if ($error !== ''): ?>
        <p class="message" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
      <?php endif; ?>
      <p class="secure-note">
        <svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M4.5 7V5a3.5 3.5 0 0 1 7 0v2m-8 0h9v7h-9V7Z" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
        Your admin session is protected
      </p>
    </div>
    <div class="login-footer"><a href="index.php">Back to Eazie Logistics</a></div>
  </main>
  <script src="assets/site-reveal.js"></script>
</body>
</html>
