<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda | PPA IO-500 EXODUS</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        :root {
            --navy: #0a1628;
            --blue: #1a3a6b;
            --accent: #c9973a;
            --accent-light: #e8b95a;
            --white: #f5f0e8;
            --text-muted: #a0aec0;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background-color: var(--navy);
            color: var(--white);
            font-family: 'DM Sans', sans-serif;
            overflow-x: hidden;
        }

        /* ── NOISE TEXTURE OVERLAY ── */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)' opacity='0.04'/%3E%3C/svg%3E");
            pointer-events: none;
            z-index: 0;
        }

        /* ── HERO ── */
        .hero {
            position: relative;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 60px 20px;
            overflow: hidden;
        }

        /* Decorative circles */
        .hero::before {
            content: '';
            position: absolute;
            width: 700px;
            height: 700px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(26,58,107,0.6) 0%, transparent 70%);
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            z-index: 0;
        }

        .hero::after {
            content: '';
            position: absolute;
            width: 400px;
            height: 400px;
            border-radius: 50%;
            border: 1px solid rgba(201,151,58,0.2);
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            z-index: 0;
            animation: pulse-ring 4s ease-in-out infinite;
        }

        @keyframes pulse-ring {
            0%, 100% { transform: translate(-50%, -50%) scale(1); opacity: 0.4; }
            50% { transform: translate(-50%, -50%) scale(1.08); opacity: 0.8; }
        }

        /* Floating cross icon */
        .hero-icon {
            position: relative;
            z-index: 1;
            width: 80px;
            height: 80px;
            margin-bottom: 28px;
            animation: float 6s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-12px); }
        }

        .hero-icon svg {
            width: 100%;
            height: 100%;
            filter: drop-shadow(0 0 20px rgba(201,151,58,0.5));
        }

        .hero-tag {
            position: relative;
            z-index: 1;
            font-size: 11px;
            font-weight: 500;
            letter-spacing: 4px;
            text-transform: uppercase;
            color: var(--accent);
            margin-bottom: 20px;
            opacity: 0;
            animation: fade-up 0.8s ease 0.2s forwards;
        }

        .hero h1 {
            position: relative;
            z-index: 1;
            font-family: 'Playfair Display', serif;
            font-size: clamp(2.2rem, 6vw, 4.5rem);
            font-weight: 900;
            line-height: 1.1;
            margin-bottom: 12px;
            opacity: 0;
            animation: fade-up 0.8s ease 0.4s forwards;
        }

        .hero h1 span {
            color: var(--accent);
        }

        .hero-sub {
            position: relative;
            z-index: 1;
            font-size: 1rem;
            font-weight: 300;
            color: var(--text-muted);
            margin-bottom: 44px;
            letter-spacing: 1px;
            opacity: 0;
            animation: fade-up 0.8s ease 0.6s forwards;
        }

        .btn-login {
            position: relative;
            z-index: 1;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: linear-gradient(135deg, var(--accent), var(--accent-light));
            color: var(--navy);
            padding: 14px 44px;
            border-radius: 50px;
            font-family: 'DM Sans', sans-serif;
            font-weight: 700;
            font-size: 0.95rem;
            letter-spacing: 0.5px;
            text-decoration: none;
            transition: all 0.3s ease;
            box-shadow: 0 8px 32px rgba(201,151,58,0.35);
            opacity: 0;
            animation: fade-up 0.8s ease 0.8s forwards;
        }

        .btn-login:hover {
            transform: translateY(-3px);
            box-shadow: 0 14px 40px rgba(201,151,58,0.5);
            color: var(--navy);
            text-decoration: none;
        }

        .btn-login svg {
            width: 16px;
            height: 16px;
        }

        /* Scroll indicator */
        .scroll-hint {
            position: absolute;
            bottom: 36px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 6px;
            opacity: 0;
            animation: fade-up 1s ease 1.2s forwards;
        }

        .scroll-hint span {
            font-size: 10px;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: var(--text-muted);
        }

        .scroll-line {
            width: 1px;
            height: 40px;
            background: linear-gradient(to bottom, var(--accent), transparent);
            animation: scroll-down 2s ease-in-out infinite;
        }

        @keyframes scroll-down {
            0% { transform: scaleY(0); transform-origin: top; }
            50% { transform: scaleY(1); transform-origin: top; }
            51% { transform: scaleY(1); transform-origin: bottom; }
            100% { transform: scaleY(0); transform-origin: bottom; }
        }

        @keyframes fade-up {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* ── DIVIDER ── */
        .section-divider {
            display: flex;
            align-items: center;
            gap: 16px;
            margin: 0 auto 48px;
            max-width: 200px;
        }

        .section-divider::before,
        .section-divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: linear-gradient(to right, transparent, var(--accent));
        }

        .section-divider::after {
            background: linear-gradient(to left, transparent, var(--accent));
        }

        .section-divider span {
            color: var(--accent);
            font-size: 18px;
        }

        /* ── VISI MISI SECTION ── */
        .content-section {
            position: relative;
            z-index: 1;
            padding: 80px 20px 100px;
        }

        .section-label {
            text-align: center;
            font-size: 11px;
            letter-spacing: 4px;
            text-transform: uppercase;
            color: var(--accent);
            margin-bottom: 12px;
        }

        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: clamp(1.8rem, 4vw, 3rem);
            font-weight: 700;
            text-align: center;
            margin-bottom: 60px;
        }

        .cards-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 24px;
            max-width: 960px;
            margin: 0 auto;
        }

        @media (max-width: 700px) {
            .cards-grid { grid-template-columns: 1fr; }
        }

        .card-visi {
            background: linear-gradient(135deg, rgba(26,58,107,0.5), rgba(10,22,40,0.8));
            border: 1px solid rgba(201,151,58,0.25);
            border-radius: 16px;
            padding: 40px 36px;
            position: relative;
            overflow: hidden;
            transition: transform 0.3s ease, border-color 0.3s ease;
        }

        .card-visi:hover {
            transform: translateY(-6px);
            border-color: rgba(201,151,58,0.6);
        }

        .card-visi::before {
            content: '';
            position: absolute;
            top: -40px;
            right: -40px;
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(201,151,58,0.12), transparent 70%);
        }

        .card-number {
            font-family: 'Playfair Display', serif;
            font-size: 4rem;
            font-weight: 900;
            color: rgba(201,151,58,0.15);
            line-height: 1;
            margin-bottom: 12px;
        }

        .card-heading {
            font-family: 'Playfair Display', serif;
            font-size: 1.4rem;
            font-weight: 700;
            color: var(--accent-light);
            margin-bottom: 16px;
        }

        .card-visi p {
            font-size: 0.95rem;
            line-height: 1.7;
            color: rgba(245,240,232,0.8);
            font-weight: 300;
        }

        /* Misi card spans full width */
        .card-misi {
            grid-column: 1 / -1;
        }

        .misi-list {
            list-style: none;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            margin-top: 4px;
        }

        @media (max-width: 600px) {
            .misi-list { grid-template-columns: 1fr; }
        }

        .misi-list li {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            font-size: 0.9rem;
            line-height: 1.6;
            color: rgba(245,240,232,0.8);
            font-weight: 300;
        }

        .misi-list li::before {
            content: '✦';
            color: var(--accent);
            font-size: 10px;
            margin-top: 4px;
            flex-shrink: 0;
        }

        /* ── FOOTER ── */
        footer {
            position: relative;
            z-index: 1;
            background: rgba(0,0,0,0.4);
            border-top: 1px solid rgba(201,151,58,0.15);
            padding: 28px 20px;
            text-align: center;
        }

        footer p {
            font-size: 0.85rem;
            color: var(--text-muted);
            font-weight: 300;
        }

        footer a {
            color: var(--accent-light);
            text-decoration: none;
            font-weight: 500;
        }

        footer a:hover {
            color: var(--white);
        }

        footer .year {
            font-size: 0.75rem;
            color: rgba(160,174,192,0.5);
            margin-top: 4px;
            letter-spacing: 2px;
        }
    </style>
</head>

<body>

    <!-- ── HERO ── -->
    <div class="hero">
        <div class="hero-icon">
            <svg viewBox="0 0 80 80" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="40" cy="40" r="38" stroke="#c9973a" stroke-width="1.5" stroke-dasharray="4 3" opacity="0.5"/>
                <circle cx="40" cy="40" r="30" fill="rgba(201,151,58,0.08)" stroke="#c9973a" stroke-width="1"/>
                <!-- Cross -->
                <rect x="36" y="18" width="8" height="44" rx="2" fill="#c9973a"/>
                <rect x="20" y="32" width="40" height="8" rx="2" fill="#c9973a"/>
            </svg>
        </div>
        <div class="hero-tag">Pusat Pengembangan Anak</div>
        <h1>PPA IO-500<br><span>EXODUS</span></h1>
        <p class="hero-sub">Bertumbuh dalam Iman, Kasih, dan Karakter</p>
        <a href="login.php" class="btn-login">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/>
                <polyline points="10 17 15 12 10 7"/>
                <line x1="15" y1="12" x2="3" y2="12"/>
            </svg>
            Masuk
        </a>
        <div class="scroll-hint">
            <span>Scroll</span>
            <div class="scroll-line"></div>
        </div>
    </div>

    <!-- ── VISI MISI ── -->
    <section class="content-section">
        <p class="section-label">Landasan Kami</p>
        <h2 class="section-title">Visi &amp; Misi</h2>

        <div class="section-divider"><span>✦</span></div>

        <div class="cards-grid">
            <!-- Visi -->
            <div class="card-visi">
                <div class="card-number">01</div>
                <div class="card-heading">Visi</div>
                <p>Menjadi serupa dengan Kristus dalam setiap aspek kehidupan, bertumbuh sebagai pribadi yang berkarakter mulia dan penuh kasih.</p>
            </div>

            <!-- Nilai -->
            <div class="card-visi">
                <div class="card-number">02</div>
                <div class="card-heading">Nilai Utama</div>
                <p>Iman yang kokoh, kasih yang tulus, dan karakter yang kuat menjadi fondasi setiap anak dalam perjalanan hidup mereka bersama Tuhan.</p>
            </div>

            <!-- Misi -->
            <div class="card-visi card-misi">
                <div class="card-number">03</div>
                <div class="card-heading">Misi</div>
                <ul class="misi-list">
                    <li>Mengasihi Tuhan dengan beribadah, melayani, dan bersaksi</li>
                    <li>Sehat dan tumbuh secara jasmani dan rohani</li>
                    <li>Cerdas, berkreatif, berinovatif, dan tidak mudah menyerah</li>
                    <li>Mengasihi diri sendiri, sesama, dan lingkungan sekitar</li>
                </ul>
            </div>
        </div>
    </section>

    <!-- ── FOOTER ── -->
    <footer>
        <p>Copyright &copy; <a href="https://www.instagram.com/dhynluin_?igsh=dDBsaGN5YW4wM2s=" target="_blank">Dinda</a> — All rights reserved.</p>
        <p class="year">CREATED 2025</p>
    </footer>

</body>
</html>