<?php
include "inc/koneksi.php";
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Login | PPA IO-500 EXODUS</title>
  <link rel="icon" href="dist/img/PPA.PNG">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">

  <style>
    :root {
      --navy:         #0a1628;
      --blue:         #1a3a6b;
      --accent:       #c9973a;
      --accent-light: #e8b95a;
      --white:        #f5f0e8;
      --text-muted:   #a0aec0;
    }

    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    body {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      background-color: var(--navy);
      font-family: 'DM Sans', sans-serif;
      color: var(--white);
      overflow: hidden;
    }

    /* noise texture */
    body::before {
      content: '';
      position: fixed;
      inset: 0;
      background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)' opacity='0.04'/%3E%3C/svg%3E");
      pointer-events: none;
      z-index: 0;
    }

    /* radial glow */
    body::after {
      content: '';
      position: fixed;
      inset: 0;
      background: radial-gradient(ellipse 70% 60% at 50% 50%, rgba(26,58,107,0.55) 0%, transparent 70%);
      pointer-events: none;
      z-index: 0;
    }

    /* decorative rings */
    .ring {
      position: fixed;
      width: 500px;
      height: 500px;
      border-radius: 50%;
      border: 1px solid rgba(201,151,58,0.15);
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      z-index: 0;
      animation: pulse-ring 5s ease-in-out infinite;
    }
    .ring-2 {
      width: 700px;
      height: 700px;
      border-color: rgba(201,151,58,0.07);
      animation-delay: 1.5s;
    }

    @keyframes pulse-ring {
      0%, 100% { transform: translate(-50%, -50%) scale(1);    opacity: 0.5; }
      50%       { transform: translate(-50%, -50%) scale(1.04); opacity: 1;   }
    }

    /* wrapper */
    .login-wrapper {
      position: relative;
      z-index: 1;
      width: 100%;
      max-width: 440px;
      padding: 20px;
      opacity: 0;
      animation: fade-up 0.9s ease 0.15s forwards;
    }

    @keyframes fade-up {
      from { opacity: 0; transform: translateY(24px); }
      to   { opacity: 1; transform: translateY(0);    }
    }

    /* card */
    .login-card {
      background: linear-gradient(145deg, rgba(26,58,107,0.45), rgba(10,22,40,0.88));
      border: 1px solid rgba(201,151,58,0.28);
      border-radius: 20px;
      padding: 48px 40px 44px;
      backdrop-filter: blur(16px);
      -webkit-backdrop-filter: blur(16px);
      box-shadow:
        0 0 0 1px rgba(201,151,58,0.07) inset,
        0 32px 80px rgba(0,0,0,0.6);
    }

    /* header */
    .login-header {
      text-align: center;
      margin-bottom: 36px;
    }

    .login-icon {
      width: 68px;
      height: 68px;
      margin: 0 auto 18px;
      animation: float 6s ease-in-out infinite;
    }

    @keyframes float {
      0%, 100% { transform: translateY(0); }
      50%       { transform: translateY(-10px); }
    }

    .login-icon svg {
      width: 100%;
      height: 100%;
      filter: drop-shadow(0 0 18px rgba(201,151,58,0.45));
    }

    .login-tag {
      font-size: 10px;
      letter-spacing: 4px;
      text-transform: uppercase;
      color: var(--accent);
      margin-bottom: 8px;
      font-weight: 500;
    }

    .login-title {
      font-family: 'Playfair Display', serif;
      font-size: 1.85rem;
      font-weight: 900;
      line-height: 1.15;
      color: var(--white);
    }
    .login-title span { color: var(--accent); }

    .login-sub {
      font-size: 0.82rem;
      color: var(--text-muted);
      font-weight: 300;
      margin-top: 6px;
      letter-spacing: 0.5px;
    }

    /* divider */
    .divider {
      display: flex;
      align-items: center;
      gap: 12px;
      margin: 0 0 28px;
    }
    .divider::before, .divider::after {
      content: '';
      flex: 1;
      height: 1px;
    }
    .divider::before { background: linear-gradient(to right, transparent, rgba(201,151,58,0.4)); }
    .divider::after  { background: linear-gradient(to left,  transparent, rgba(201,151,58,0.4)); }
    .divider span { color: var(--accent); font-size: 13px; }

    /* form */
    .form-group { margin-bottom: 18px; }

    .form-label {
      display: block;
      font-size: 10.5px;
      font-weight: 500;
      letter-spacing: 2px;
      text-transform: uppercase;
      color: var(--accent-light);
      margin-bottom: 8px;
    }

    .input-wrap { position: relative; }

    .input-wrap input {
      width: 100%;
      background: rgba(10, 22, 40, 0.65);
      border: 1px solid rgba(201,151,58,0.28);
      border-radius: 10px;
      padding: 13px 46px 13px 16px;
      font-family: 'DM Sans', sans-serif;
      font-size: 0.95rem;
      font-weight: 400;
      color: var(--white);
      outline: none;
      transition: border-color 0.3s, box-shadow 0.3s;
    }

    .input-wrap input::placeholder { color: rgba(160,174,192,0.45); }

    .input-wrap input:focus {
      border-color: var(--accent);
      box-shadow: 0 0 0 3px rgba(201,151,58,0.15);
    }

    .input-icon {
      position: absolute;
      right: 15px;
      top: 50%;
      transform: translateY(-50%);
      color: rgba(201,151,58,0.45);
      font-size: 13px;
      pointer-events: none;
      transition: color 0.3s;
    }

    .input-wrap input:focus ~ .input-icon { color: var(--accent); }

    /* button */
    .btn-login {
      width: 100%;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      background: linear-gradient(135deg, var(--accent), var(--accent-light));
      color: var(--navy);
      border: none;
      border-radius: 50px;
      padding: 14px;
      font-family: 'DM Sans', sans-serif;
      font-size: 0.95rem;
      font-weight: 700;
      letter-spacing: 0.5px;
      cursor: pointer;
      transition: all 0.3s ease;
      box-shadow: 0 8px 28px rgba(201,151,58,0.3);
      margin-top: 10px;
    }

    .btn-login:hover {
      transform: translateY(-3px);
      box-shadow: 0 14px 40px rgba(201,151,58,0.5);
      filter: brightness(1.06);
    }

    .btn-login:active { transform: translateY(0); }

    /* footer note */
    .login-footer {
      text-align: center;
      margin-top: 28px;
      font-size: 0.78rem;
      color: rgba(160,174,192,0.45);
      letter-spacing: 1px;
    }
    .login-footer a {
      color: var(--accent-light);
      text-decoration: none;
      font-weight: 500;
    }
    .login-footer a:hover { color: var(--white); }

    /* back to home */
    .back-home {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 6px;
      margin-top: 20px;
      font-size: 0.82rem;
      color: var(--text-muted);
      text-decoration: none;
      font-weight: 400;
      transition: color 0.3s;
    }
    .back-home:hover { color: var(--accent-light); }
    .back-home svg { width: 13px; height: 13px; }

    /* responsive */
    @media (max-width: 480px) {
      .login-card { padding: 36px 24px 32px; }
      .login-title { font-size: 1.55rem; }
    }
  </style>
</head>

<body>

  <div class="ring"></div>
  <div class="ring ring-2"></div>

  <div class="login-wrapper">
    <div class="login-card">

      <!-- Header -->
      <div class="login-header">
        <div class="login-icon">
          <svg viewBox="0 0 80 80" fill="none" xmlns="http://www.w3.org/2000/svg">
            <circle cx="40" cy="40" r="38" stroke="#c9973a" stroke-width="1.5" stroke-dasharray="4 3" opacity="0.5"/>
            <circle cx="40" cy="40" r="30" fill="rgba(201,151,58,0.08)" stroke="#c9973a" stroke-width="1"/>
            <rect x="36" y="18" width="8" height="44" rx="2" fill="#c9973a"/>
            <rect x="20" y="32" width="40" height="8" rx="2" fill="#c9973a"/>
          </svg>
        </div>
        <div class="login-tag">Pusat Pengembangan Anak</div>
        <h1 class="login-title">PPA IO-500<br><span>EXODUS</span></h1>
        <p class="login-sub">Bertumbuh dalam Iman, Kasih, dan Karakter</p>
      </div>

      <div class="divider"><span>✦</span></div>

      <!-- Form -->
      <form action="" method="post">

        <div class="form-group">
          <label class="form-label" for="username">Username</label>
          <div class="input-wrap">
            <input type="text" id="username" name="username" placeholder="Masukkan username" required autocomplete="username">
            <span class="input-icon"><i class="fas fa-user"></i></span>
          </div>
        </div>

        <div class="form-group">
          <label class="form-label" for="sandi">Sandi</label>
          <div class="input-wrap">
            <input type="password" id="sandi" name="sandi" placeholder="Masukkan sandi" required autocomplete="current-password">
            <span class="input-icon"><i class="fas fa-lock"></i></span>
          </div>
        </div>

        <button type="submit" class="btn-login" name="btnLogin">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="width:16px;height:16px;">
            <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/>
            <polyline points="10 17 15 12 10 7"/>
            <line x1="15" y1="12" x2="3" y2="12"/>
          </svg>
          Masuk
        </button>

      </form>

      <div class="login-footer">
        <p>Copyright &copy; <a href="https://www.instagram.com/dhynluin_?igsh=dDBsaGN5YW4wM2s=" target="_blank">Dinda</a> — All rights reserved.</p>
      </div>

    </div>

    <a href="index.php" class="back-home">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <polyline points="15 18 9 12 15 6"/>
      </svg>
      Kembali ke Beranda
    </a>
  </div>

  <script src="plugins/jquery/jquery.min.js"></script>
  <script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="plugins/alert.js"></script>

</body>
</html>

<?php
if (isset($_POST['btnLogin'])) {
  $username = trim($_POST['username']);
  $sandi    = trim($_POST['sandi']);

  $stmt = $koneksi->prepare("SELECT * FROM pengguna WHERE BINARY username = ?");
  $stmt->bind_param("s", $username);
  $stmt->execute();
  $result     = $stmt->get_result();
  $data_login = $result->fetch_assoc();
  $stmt->close();

  $login_valid = $data_login && ($data_login['sandi'] === $sandi);

  if ($login_valid) {
    session_start();
    $_SESSION["ses_id"]       = $data_login["id_pengguna"];
    $_SESSION["ses_nama"]     = $data_login["nama"];
    $_SESSION["ses_username"] = $data_login["username"];
    $_SESSION["ses_password"] = $data_login["sandi"];
    $_SESSION["ses_level"]    = $data_login["level"];

    echo "<script>
      Swal.fire({
        title: 'Login Berhasil',
        icon: 'success',
        timer: 1000,
        timerProgressBar: true,
        showConfirmButton: false
      }).then(() => {
        window.location = 'index.php';
      });
    </script>";
  } else {
    echo "<script>
      Swal.fire({
        title: 'Login Gagal',
        text: 'Username atau sandi salah.',
        icon: 'error',
        timer: 1500,
        timerProgressBar: true,
        showConfirmButton: false
      }).then(() => {
        window.location = 'login.php';
      });
    </script>";
  }
}
?>