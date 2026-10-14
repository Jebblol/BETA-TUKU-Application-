<?php
// app/Views/auth/login.php
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($title ?? 'Masuk — TUKU POS') ?></title>
  <link rel="stylesheet" href="/assets/css/tuku.css">
  <style>
    body {
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      background-color: var(--primary-forest);
      padding: 1rem;
    }
    .login-box {
      width: 100%;
      max-width: 400px;
      background: var(--off-white);
      padding: 2.5rem 2rem;
      border-radius: 4px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.3);
      position: relative;
    }
    .brand-title {
      font-family: Georgia, serif;
      font-style: italic;
      font-size: 2.4rem;
      color: var(--primary-forest);
      text-align: center;
      margin-bottom: 0.25rem;
    }
    .brand-subtitle {
      text-align: center;
      font-size: 0.75rem;
      font-family: monospace;
      color: var(--text-muted);
      letter-spacing: 1px;
      margin-bottom: 2rem;
      text-transform: uppercase;
    }
    .form-group {
      margin-bottom: 1.25rem;
    }
    .form-label {
      display: block;
      font-size: 0.75rem;
      font-weight: 700;
      letter-spacing: 0.5px;
      margin-bottom: 0.4rem;
      text-transform: uppercase;
      color: var(--text-dark);
    }
    .form-control {
      width: 100%;
      padding: 0.65rem 0.8rem;
      border: 1px solid var(--border-subtle);
      border-radius: 2px;
      font-size: 0.9rem;
      background: #fff;
    }
    .form-control:focus {
      outline: none;
      border-color: var(--primary-forest);
    }
    .btn-login {
      width: 100%;
      background: var(--primary-forest);
      color: #fff;
      padding: 0.8rem;
      font-size: 1rem;
      font-family: Georgia, serif;
      font-style: italic;
      border: none;
      border-radius: 2px;
      cursor: pointer;
      margin-top: 1rem;
    }
    .btn-login:hover {
      background: var(--dark-green);
    }
    .alert-error {
      background: #fdf2f2;
      border: 1px solid #f8b4b4;
      color: #9b1c1c;
      padding: 0.6rem 0.8rem;
      font-size: 0.8rem;
      border-radius: 2px;
      margin-bottom: 1.2rem;
    }
    .demo-creds {
      background: var(--warm-cream);
      border: 1px dashed #c4b9aa;
      padding: 0.8rem;
      margin-top: 1.5rem;
      font-size: 0.75rem;
      font-family: monospace;
      color: #444;
    }
  </style>
</head>
<body>

  <div class="login-box">
    <div style="text-align: center; margin-bottom: 0.5rem;">
      <img src="/assets/images/tuku-logo-transparent.png" alt="TUKU Logo" style="width: 120px; height: auto;">
    </div>
    <div class="brand-subtitle">Point of Sale &bull; Coffee Shop Management System</div>

    <?php if (!empty($error)): ?>
      <div class="alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form action="/login" method="POST">
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">

      <div class="form-group">
        <label class="form-label" for="username">Username Staf</label>
        <input type="text" id="username" name="username" class="form-control" placeholder="admin atau kasir" required autofocus>
      </div>

      <div class="form-group">
        <label class="form-label" for="password">Kata Sandi</label>
        <input type="password" id="password" name="password" class="form-control" placeholder="Masukkan password" required>
      </div>

      <button type="submit" class="btn-login">Masuk ke Sistem &rarr;</button>
    </form>

    <div class="demo-creds">
      <strong>Akun Demo (Siap Pakai):</strong><br>
      &bull; <strong>Admin:</strong> <code>admin</code> | sandi: <code>admin123</code><br>
      &bull; <strong>Kasir:</strong> <code>kasir</code> | sandi: <code>kasir123</code>
    </div>
  </div>

</body>
</html>

