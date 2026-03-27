<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>./Khii — Premium</title>
<link href="https://fonts.googleapis.com/css2?family=Space+Mono:wght@400;700&family=Rajdhani:wght@300;400;500;600;700&family=Orbitron:wght@400;700;900&display=swap" rel="stylesheet">
<style>
  :root {
    --primary: #0a1628;
    --secondary: #0d2144;
    --accent: #1e6fff;
    --accent2: #00c6ff;
    --accent3: #4fc3f7;
    --gold: #e0c97f;
    --white: #ffffff;
    --text-muted: #8ab0d8;
    --glass: rgba(14, 40, 80, 0.55);
    --glass-border: rgba(30, 111, 255, 0.18);
    --card-bg: rgba(10, 22, 50, 0.82);
    --glow: 0 0 32px rgba(30,111,255,0.22), 0 2px 8px rgba(0,198,255,0.10);
    --glow-strong: 0 0 60px rgba(30,111,255,0.35), 0 0 20px rgba(0,198,255,0.18);
  }
  * { margin: 0; padding: 0; box-sizing: border-box; }

  body {
    background: var(--primary);
    color: var(--white);
    font-family: 'Rajdhani', sans-serif;
    min-height: 100vh;
    overflow-x: hidden;
    position: relative;
  }

  /* ── ANIMATED BACKGROUND ── */
  #bg-canvas {
    position: fixed;
    inset: 0;
    z-index: 0;
    pointer-events: none;
  }
  .bg-gradient {
    position: fixed;
    inset: 0;
    z-index: 0;
    background:
      radial-gradient(ellipse 80% 60% at 20% 10%, rgba(30,111,255,0.13) 0%, transparent 60%),
      radial-gradient(ellipse 60% 50% at 80% 80%, rgba(0,198,255,0.09) 0%, transparent 60%),
      linear-gradient(160deg, #060e1e 0%, #0a1628 50%, #061226 100%);
    pointer-events: none;
  }

  /* ── NAVBAR ── */
  nav {
    position: fixed;
    top: 0; left: 0; right: 0;
    z-index: 1000;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 24px;
    height: 64px;
    background: rgba(6,14,30,0.82);
    backdrop-filter: blur(18px);
    border-bottom: 1px solid rgba(30,111,255,0.13);
    box-shadow: 0 2px 32px rgba(0,0,0,0.35);
  }
  .nav-logo {
    font-family: 'Orbitron', monospace;
    font-size: 15px;
    font-weight: 700;
    color: var(--accent2);
    letter-spacing: 2px;
    text-shadow: 0 0 18px rgba(0,198,255,0.5);
    cursor: pointer;
    user-select: none;
  }
  .nav-logo span { color: var(--white); opacity: 0.5; font-weight: 400; }
  .hamburger {
    width: 40px; height: 40px;
    background: rgba(30,111,255,0.08);
    border: 1px solid rgba(30,111,255,0.22);
    border-radius: 10px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 5px;
    cursor: pointer;
    transition: all 0.2s;
  }
  .hamburger:hover { background: rgba(30,111,255,0.18); border-color: var(--accent); box-shadow: var(--glow); }
  .hamburger span {
    display: block; width: 20px; height: 2px;
    background: var(--accent2);
    border-radius: 2px;
    transition: all 0.3s;
  }
  .hamburger.open span:nth-child(1) { transform: translateY(7px) rotate(45deg); }
  .hamburger.open span:nth-child(2) { opacity: 0; }
  .hamburger.open span:nth-child(3) { transform: translateY(-7px) rotate(-45deg); }

  .nav-menu {
    position: absolute;
    top: 64px; right: 16px;
    background: rgba(8,18,40,0.97);
    border: 1px solid rgba(30,111,255,0.22);
    border-radius: 14px;
    overflow: hidden;
    min-width: 190px;
    box-shadow: 0 8px 48px rgba(0,0,0,0.5), var(--glow);
    transform: scale(0.92) translateY(-8px);
    transform-origin: top right;
    opacity: 0;
    pointer-events: none;
    transition: all 0.22s cubic-bezier(.4,0,.2,1);
    backdrop-filter: blur(20px);
  }
  .nav-menu.open { transform: scale(1) translateY(0); opacity: 1; pointer-events: all; }
  .nav-menu a {
    display: block;
    padding: 14px 22px;
    font-family: 'Rajdhani', sans-serif;
    font-size: 15px;
    font-weight: 600;
    letter-spacing: 1.5px;
    color: var(--text-muted);
    text-decoration: none;
    border-bottom: 1px solid rgba(30,111,255,0.08);
    transition: all 0.18s;
  }
  .nav-menu a:last-child { border-bottom: none; }
  .nav-menu a:hover { color: var(--accent2); background: rgba(30,111,255,0.08); padding-left: 28px; }

  /* ── PAGES ── */
  .page { display: none; position: relative; z-index: 1; }
  .page.active { display: block; }

  /* ── HOME PAGE ── */
  #home {
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 100px 20px 60px;
    text-align: center;
  }
  .home-badge {
    display: inline-block;
    font-family: 'Space Mono', monospace;
    font-size: 11px;
    color: var(--accent2);
    background: rgba(0,198,255,0.08);
    border: 1px solid rgba(0,198,255,0.22);
    border-radius: 50px;
    padding: 6px 18px;
    letter-spacing: 2px;
    margin-bottom: 28px;
    animation: fadeInDown 0.7s both;
  }
  .home-badge::before { content: '$ '; color: var(--gold); }
  .home-title {
    font-family: 'Orbitron', monospace;
    font-size: clamp(26px, 7vw, 52px);
    font-weight: 900;
    line-height: 1.1;
    margin-bottom: 12px;
    animation: fadeInUp 0.7s 0.1s both;
  }
  .home-title .brand {
    background: linear-gradient(120deg, var(--accent) 0%, var(--accent2) 50%, var(--accent3) 100%);
    -webkit-background-clip: text; -webkit-text-fill-color: transparent;
    background-clip: text;
    text-shadow: none;
    filter: drop-shadow(0 0 24px rgba(0,198,255,0.35));
  }
  .home-title .list-word { color: var(--white); }
  .home-sub {
    font-size: 15px;
    color: var(--text-muted);
    letter-spacing: 1px;
    margin-bottom: 56px;
    font-family: 'Space Mono', monospace;
    animation: fadeInUp 0.7s 0.2s both;
  }
  .home-sub .cursor {
    display: inline-block;
    width: 8px; height: 15px;
    background: var(--accent2);
    vertical-align: middle;
    margin-left: 4px;
    animation: blink 1s step-end infinite;
  }

  .product-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 16px;
    width: 100%;
    max-width: 420px;
    animation: fadeInUp 0.7s 0.3s both;
  }
  .product-card {
    position: relative;
    background: var(--glass);
    border: 1px solid var(--glass-border);
    border-radius: 18px;
    padding: 26px 28px;
    cursor: pointer;
    overflow: hidden;
    transition: all 0.3s cubic-bezier(.4,0,.2,1);
    text-align: left;
    display: flex;
    align-items: center;
    justify-content: space-between;
    backdrop-filter: blur(12px);
  }
  .product-card::before {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(135deg, rgba(30,111,255,0.06) 0%, transparent 60%);
    opacity: 0;
    transition: opacity 0.3s;
    border-radius: 18px;
  }
  .product-card:hover {
    border-color: rgba(30,111,255,0.5);
    transform: translateY(-3px) scale(1.01);
    box-shadow: var(--glow-strong);
  }
  .product-card:hover::before { opacity: 1; }
  .product-card-left {}
  .product-tag {
    font-family: 'Space Mono', monospace;
    font-size: 10px;
    color: var(--gold);
    letter-spacing: 2px;
    margin-bottom: 6px;
    opacity: 0.8;
  }
  .product-name {
    font-family: 'Orbitron', monospace;
    font-size: 18px;
    font-weight: 700;
    color: var(--white);
    letter-spacing: 1px;
  }
  .product-desc {
    font-size: 12px;
    color: var(--text-muted);
    margin-top: 4px;
    letter-spacing: 0.5px;
  }
  .product-arrow {
    width: 38px; height: 38px;
    border: 1px solid rgba(30,111,255,0.3);
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    color: var(--accent2);
    font-size: 18px;
    transition: all 0.3s;
    flex-shrink: 0;
  }
  .product-card:hover .product-arrow {
    background: rgba(30,111,255,0.15);
    border-color: var(--accent);
    transform: translateX(4px);
    box-shadow: 0 0 16px rgba(30,111,255,0.3);
  }
  .product-accent-line {
    position: absolute;
    bottom: 0; left: 0; right: 0;
    height: 2px;
    background: linear-gradient(90deg, transparent, var(--accent), var(--accent2), transparent);
    opacity: 0;
    transition: opacity 0.3s;
  }
  .product-card:hover .product-accent-line { opacity: 1; }

  .home-footer {
    margin-top: 56px;
    font-family: 'Space Mono', monospace;
    font-size: 11px;
    color: rgba(138,176,216,0.4);
    letter-spacing: 1.5px;
    animation: fadeInUp 0.7s 0.4s both;
  }

  /* ── PRODUCT PAGE ── */
  #product-page {
    min-height: 100vh;
    padding: 90px 20px 60px;
    display: flex;
    flex-direction: column;
    align-items: center;
  }
  .back-btn {
    align-self: flex-start;
    display: flex; align-items: center; gap: 8px;
    font-family: 'Space Mono', monospace;
    font-size: 11px;
    color: var(--text-muted);
    cursor: pointer;
    padding: 8px 0;
    margin-bottom: 24px;
    letter-spacing: 1px;
    transition: color 0.2s;
  }
  .back-btn:hover { color: var(--accent2); }
  .back-btn::before { content: '←'; font-size: 16px; }

  .product-hero {
    text-align: center;
    margin-bottom: 40px;
    width: 100%;
  }
  .product-hero-tag {
    font-family: 'Space Mono', monospace;
    font-size: 10px;
    color: var(--gold);
    letter-spacing: 3px;
    margin-bottom: 12px;
    display: block;
  }
  .product-hero-title {
    font-family: 'Orbitron', monospace;
    font-size: clamp(24px, 6vw, 40px);
    font-weight: 900;
    background: linear-gradient(120deg, var(--accent) 0%, var(--accent2) 60%);
    -webkit-background-clip: text; -webkit-text-fill-color: transparent;
    background-clip: text;
    filter: drop-shadow(0 0 20px rgba(0,198,255,0.3));
    margin-bottom: 10px;
  }
  .product-hero-title .prefix {
    font-size: 0.7em;
    opacity: 0.6;
    -webkit-text-fill-color: var(--accent);
  }
  .product-features {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    justify-content: center;
    margin-top: 12px;
  }
  .feature-pill {
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 1px;
    padding: 4px 14px;
    background: rgba(30,111,255,0.08);
    border: 1px solid rgba(30,111,255,0.18);
    border-radius: 50px;
    color: var(--text-muted);
  }
  .feature-pill .icon { margin-right: 4px; }

  .order-card {
    width: 100%;
    max-width: 420px;
    background: rgba(8,18,45,0.75);
    border: 1px solid rgba(30,111,255,0.18);
    border-radius: 22px;
    padding: 28px 22px 24px;
    backdrop-filter: blur(16px);
    box-shadow: 0 8px 48px rgba(0,0,0,0.35), var(--glow);
    position: relative;
    overflow: hidden;
  }
  .order-card::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 2px;
    background: linear-gradient(90deg, transparent 0%, var(--accent) 30%, var(--accent2) 70%, transparent 100%);
  }
  .order-card-header {
    font-family: 'Space Mono', monospace;
    font-size: 13px;
    color: var(--accent2);
    margin-bottom: 22px;
    letter-spacing: 1px;
  }
  .order-card-header span { color: var(--gold); }

  .field-group { margin-bottom: 20px; }
  .field-label {
    font-family: 'Space Mono', monospace;
    font-size: 10px;
    color: var(--text-muted);
    letter-spacing: 2px;
    margin-bottom: 8px;
    display: block;
  }
  .field-label::before { content: '_'; color: var(--accent2); }

  .custom-select-wrapper { position: relative; }
  .custom-select {
    width: 100%;
    background: rgba(10,22,50,0.9);
    border: 1px solid rgba(30,111,255,0.22);
    border-radius: 12px;
    padding: 13px 42px 13px 16px;
    color: var(--white);
    font-family: 'Rajdhani', sans-serif;
    font-size: 15px;
    font-weight: 600;
    letter-spacing: 0.5px;
    appearance: none;
    -webkit-appearance: none;
    cursor: pointer;
    transition: all 0.2s;
    outline: none;
  }
  .custom-select:focus {
    border-color: var(--accent);
    box-shadow: 0 0 0 3px rgba(30,111,255,0.12), var(--glow);
  }
  .custom-select option { background: #0d1e40; color: var(--white); }
  .select-arrow {
    position: absolute;
    right: 14px; top: 50%;
    transform: translateY(-50%);
    color: var(--accent2);
    font-size: 14px;
    pointer-events: none;
  }

  .text-input {
    width: 100%;
    background: rgba(10,22,50,0.9);
    border: 1px solid rgba(30,111,255,0.22);
    border-radius: 12px;
    padding: 13px 16px;
    color: var(--white);
    font-family: 'Orbitron', monospace;
    font-size: 18px;
    font-weight: 700;
    letter-spacing: 1px;
    outline: none;
    pointer-events: none;
    transition: all 0.3s;
  }
  .text-input.highlight {
    border-color: var(--accent2);
    box-shadow: 0 0 0 3px rgba(0,198,255,0.10);
    color: var(--accent2);
    text-shadow: 0 0 12px rgba(0,198,255,0.3);
  }

  .price-display {
    font-family: 'Orbitron', monospace;
    font-size: 22px;
    font-weight: 700;
    color: var(--accent2);
    text-shadow: 0 0 16px rgba(0,198,255,0.35);
    padding: 14px 16px;
    background: rgba(0,198,255,0.05);
    border: 1px solid rgba(0,198,255,0.15);
    border-radius: 12px;
    letter-spacing: 1px;
  }

  .btn-order {
    width: 100%;
    padding: 15px 22px;
    border: none;
    border-radius: 14px;
    font-family: 'Rajdhani', sans-serif;
    font-size: 15px;
    font-weight: 700;
    letter-spacing: 2px;
    cursor: pointer;
    transition: all 0.25s;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    position: relative;
    overflow: hidden;
    margin-bottom: 12px;
  }
  .btn-order:last-child { margin-bottom: 0; }
  .btn-order::after {
    content: '';
    position: absolute;
    inset: 0;
    background: rgba(255,255,255,0);
    transition: background 0.2s;
  }
  .btn-order:hover::after { background: rgba(255,255,255,0.06); }
  .btn-order:active { transform: scale(0.98); }

  .btn-wa {
    background: linear-gradient(135deg, #128c7e 0%, #25d366 100%);
    color: #fff;
    box-shadow: 0 4px 24px rgba(37,211,102,0.25);
  }
  .btn-wa:hover { box-shadow: 0 4px 36px rgba(37,211,102,0.4); transform: translateY(-2px); }

  .btn-tele {
    background: linear-gradient(135deg, #0077b5 0%, #29a8eb 100%);
    color: #fff;
    box-shadow: 0 4px 24px rgba(41,168,235,0.25);
  }
  .btn-tele:hover { box-shadow: 0 4px 36px rgba(41,168,235,0.4); transform: translateY(-2px); }

  .btn-icon { font-size: 18px; }

  /* keuntungan link */
  .benefit-link {
    display: block;
    text-align: center;
    margin-top: 18px;
    font-family: 'Space Mono', monospace;
    font-size: 11px;
    color: var(--gold);
    text-decoration: none;
    letter-spacing: 1px;
    opacity: 0.8;
    transition: opacity 0.2s;
  }
  .benefit-link:hover { opacity: 1; text-shadow: 0 0 10px rgba(224,201,127,0.5); }

  /* ── DIVIDER ── */
  .section-divider {
    width: 100%;
    height: 1px;
    background: linear-gradient(90deg, transparent, rgba(30,111,255,0.2), transparent);
    margin: 20px 0;
  }

  /* ── FOOTER ── */
  footer {
    text-align: center;
    padding: 28px 20px;
    font-family: 'Space Mono', monospace;
    font-size: 10px;
    color: rgba(138,176,216,0.3);
    letter-spacing: 2px;
    position: relative; z-index: 1;
  }
  footer .brand-name { color: rgba(0,198,255,0.4); }

  /* ── ANIMATIONS ── */
  @keyframes fadeInDown {
    from { opacity: 0; transform: translateY(-16px); }
    to   { opacity: 1; transform: translateY(0); }
  }
  @keyframes fadeInUp {
    from { opacity: 0; transform: translateY(20px); }
    to   { opacity: 1; transform: translateY(0); }
  }
  @keyframes blink {
    0%, 100% { opacity: 1; }
    50% { opacity: 0; }
  }
  @keyframes scanline {
    0% { transform: translateY(-100%); }
    100% { transform: translateY(100vh); }
  }
  .scanline {
    position: fixed;
    top: 0; left: 0; right: 0;
    height: 2px;
    background: linear-gradient(transparent, rgba(0,198,255,0.08), transparent);
    pointer-events: none;
    z-index: 0;
    animation: scanline 6s linear infinite;
  }

  /* ── GLOW ORBS ── */
  .orb {
    position: fixed;
    border-radius: 50%;
    filter: blur(80px);
    pointer-events: none;
    z-index: 0;
  }
  .orb-1 {
    width: 300px; height: 300px;
    top: -80px; right: -80px;
    background: radial-gradient(circle, rgba(30,111,255,0.12) 0%, transparent 70%);
  }
  .orb-2 {
    width: 250px; height: 250px;
    bottom: 10%; left: -80px;
    background: radial-gradient(circle, rgba(0,198,255,0.08) 0%, transparent 70%);
  }

  /* page fade */
  .page.active {
    animation: fadeInUp 0.4s both;
  }
</style>
</head>
<body>

<canvas id="bg-canvas"></canvas>
<div class="bg-gradient"></div>
<div class="scanline"></div>
<div class="orb orb-1"></div>
<div class="orb orb-2"></div>

<!-- NAVBAR -->
<nav>
  <div class="nav-logo" onclick="showHome()"><span>./</span>Khii</div>
  <div class="hamburger" id="hamburger" onclick="toggleMenu()">
    <span></span><span></span><span></span>
  </div>
  <div class="nav-menu" id="navMenu">
    <a href="#" onclick="showHome(); closeMenu()">Home</a>
    <a href="https://whatsapp.com/channel/0029VbC8cp5ISTkI90aXov3n" target="_blank" onclick="closeMenu()">Saluran WA</a>
    <a href="" target="_blank" onclick="closeMenu()">Saluran Tele</a>
  </div>
</nav>

<!-- HOME PAGE -->
<div class="page active" id="home">
  <div class="home-badge">"Welcome Everyone"</div>
  <h1 class="home-title">
    the <span class="brand">./Khii</span><br>
    <span class="list-word">List</span>
  </h1>
  <p class="home-sub">Result masa kini<span class="cursor"></span></p>

  <div class="product-grid">
    <div class="product-card" onclick="showProduct('jasteb')">
      <div class="product-card-left">
        <div class="product-tag">$ ./product_01</div>
        <div class="product-name">Jasteb</div>
        <div class="product-desc">Ress murni — berisi — ber ip — trusted</div>
      </div>
      <div class="product-arrow">›</div>
      <div class="product-accent-line"></div>
    </div>

    <div class="product-card" onclick="showProduct('reseller')">
      <div class="product-card-left">
        <div class="product-tag">$ ./product_02</div>
        <div class="product-name">Reseller Jasteb</div>
        <div class="product-desc">Panel pribadi — marga — partner</div>
      </div>
      <div class="product-arrow">›</div>
      <div class="product-accent-line"></div>
    </div>
  </div>

  <div class="home-footer">© 2026 KhiiGanteng — All rights reserved</div>
</div>

<!-- PRODUCT PAGE -->
<div class="page" id="product-page">
  <div class="back-btn" onclick="showHome()"> &nbsp;Kembali ke Home</div>

  <!-- JASTEB -->
  <div id="prod-jasteb" style="display:none; width:100%; flex-direction:column; align-items:center;">
    <div class="product-hero">
      <span class="product-hero-tag">$ ./Jasteb — Pricelist</span>
      <div class="product-hero-title"><span class="prefix">&gt;_&nbsp;</span>Jasteb-Vip</div>
      <div class="product-features">
        <span class="feature-pill"><span class="icon">✅</span> Ress murni</span>
        <span class="feature-pill"><span class="icon">✅</span> Berisi</span>
        <span class="feature-pill"><span class="icon">✅</span> Ber IP</span>
        <span class="feature-pill"><span class="icon">✅</span> City</span>
        <span class="feature-pill"><span class="icon">✅</span> Trusted</span>
      </div>
    </div>
    <div class="order-card">
      <div class="order-card-header"><span>$ </span>./Jasteb</div>
      <div class="field-group">
        <span class="field-label">produk</span>
        <div class="text-input">jasteb</div>
      </div>
      <div class="field-group">
        <span class="field-label">jumlah.produk</span>
        <div class="custom-select-wrapper">
          <select class="custom-select" id="jasteb-qty" onchange="updateJastebPrice()">
            <option value="5000">50+ Result</option>
            <option value="10000">100+ Result</option>
            <option value="15000">150+ Result</option>
            <option value="20000">200+ Result</option>
            <option value="25000">250+ Result</option>
            <option value="50000">500+ Result</option>
          </select>
          <span class="select-arrow">▾</span>
        </div>
      </div>
      <div class="field-group">
        <span class="field-label">harga</span>
        <div class="price-display" id="jasteb-price">Rp 5.000</div>
      </div>
      <div class="section-divider"></div>
      <button class="btn-order btn-wa" onclick="orderWA('jasteb')">
        <span class="btn-icon">📱</span> Order via WhatsApp
      </button>
      <button class="btn-order btn-tele" onclick="orderTele('jasteb')">
        <span class="btn-icon">✈️</span> Order via Telegram
      </button>
    </div>
  </div>

  <!-- RESELLER -->
  <div id="prod-reseller" style="display:none; width:100%; flex-direction:column; align-items:center;">
    <div class="product-hero">
      <span class="product-hero-tag">$ ./Reseller — Pricelist</span>
      <div class="product-hero-title"><span class="prefix">&gt;&nbsp;</span>Reseller-Jasteb</div>
      <div class="product-features">
        <span class="feature-pill"><span class="icon">✅</span> Panel Pribadi</span>
        <span class="feature-pill"><span class="icon">✅</span> Stok Aman</span>
        <span class="feature-pill"><span class="icon">✅</span> Support</span>
      </div>
    </div>
    <div class="order-card">
      <div class="order-card-header"><span>$ </span>./Reseller</div>
      <div class="field-group">
        <span class="field-label">tipe.reseller</span>
        <div class="custom-select-wrapper">
          <select class="custom-select" id="reseller-type" onchange="updateResellerPrice()">
            <option value="20000">Pt-Jasteb</option>
            <option value="20000">Team-Jasteb</option>
            <option value="25000">Panel-Prib</option>
            <option value="50000">Reseller-Panel</option>
            <option value="70000">Marga-Jasteb</option>
          </select>
          <span class="select-arrow">▾</span>
        </div>
      </div>
      <div class="field-group">
        <span class="field-label">harga</span>
        <div class="price-display" id="reseller-price">Rp 20.000</div>
      </div>
      <a href="#" class="benefit-link">👉 Keuntunganya? click 👈</a>
      <div class="section-divider"></div>
      <button class="btn-order btn-wa" onclick="orderWA('reseller')">
        <span class="btn-icon">📱</span> Order via WhatsApp
      </button>
      <button class="btn-order btn-tele" onclick="orderTele('reseller')">
        <span class="btn-icon">✈️</span> Order via Telegram
      </button>
    </div>
  </div>

  <footer>© 2026 <span class="brand-name">KhiiGanteng</span> — All rights reserved<br><span style="opacity:0.5; font-size:11px; letter-spacing:1.5px;">©GanKunZ &nbsp;|&nbsp; jasa pembuatan website</span></footer>
</div>

<!-- PARTICLE CANVAS SCRIPT -->
<script>
// ── Config ──
const WA_NUMBER = '6285199795916';
const TELE_USERNAME = '';

// ── Particles ──
const canvas = document.getElementById('bg-canvas');
const ctx = canvas.getContext('2d');
let particles = [];
function resizeCanvas() {
  canvas.width = window.innerWidth;
  canvas.height = window.innerHeight;
}
resizeCanvas();
window.addEventListener('resize', resizeCanvas);

class Particle {
  constructor() { this.reset(); }
  reset() {
    this.x = Math.random() * canvas.width;
    this.y = Math.random() * canvas.height;
    this.size = Math.random() * 1.5 + 0.3;
    this.speedX = (Math.random() - 0.5) * 0.18;
    this.speedY = (Math.random() - 0.5) * 0.18;
    this.opacity = Math.random() * 0.45 + 0.08;
    this.hue = Math.random() > 0.7 ? 200 : 210;
  }
  update() {
    this.x += this.speedX;
    this.y += this.speedY;
    if (this.x < 0 || this.x > canvas.width || this.y < 0 || this.y > canvas.height) this.reset();
  }
  draw() {
    ctx.beginPath();
    ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
    ctx.fillStyle = `hsla(${this.hue}, 90%, 70%, ${this.opacity})`;
    ctx.fill();
  }
}

for (let i = 0; i < 80; i++) particles.push(new Particle());

function animateParticles() {
  ctx.clearRect(0, 0, canvas.width, canvas.height);
  particles.forEach(p => { p.update(); p.draw(); });
  // draw faint connection lines
  particles.forEach((p, i) => {
    for (let j = i + 1; j < particles.length; j++) {
      const q = particles[j];
      const dist = Math.hypot(p.x - q.x, p.y - q.y);
      if (dist < 90) {
        ctx.beginPath();
        ctx.moveTo(p.x, p.y);
        ctx.lineTo(q.x, q.y);
        ctx.strokeStyle = `rgba(30,111,255,${0.06 * (1 - dist / 90)})`;
        ctx.lineWidth = 0.5;
        ctx.stroke();
      }
    }
  });
  requestAnimationFrame(animateParticles);
}
animateParticles();

// ── NAV ──
function toggleMenu() {
  document.getElementById('hamburger').classList.toggle('open');
  document.getElementById('navMenu').classList.toggle('open');
}
function closeMenu() {
  document.getElementById('hamburger').classList.remove('open');
  document.getElementById('navMenu').classList.remove('open');
}
document.addEventListener('click', e => {
  if (!e.target.closest('nav')) closeMenu();
});

// ── PAGE ROUTING ──
let currentProduct = null;

function showHome() {
  document.getElementById('home').classList.add('active');
  document.getElementById('home').style.display = '';
  document.getElementById('product-page').classList.remove('active');
  document.getElementById('product-page').style.display = 'none';
  currentProduct = null;
}

function showProduct(type) {
  currentProduct = type;
  document.getElementById('home').classList.remove('active');
  document.getElementById('home').style.display = 'none';
  const pp = document.getElementById('product-page');
  pp.style.display = 'flex';
  pp.style.flexDirection = 'column';
  pp.style.alignItems = 'center';
  pp.classList.add('active');

  ['jasteb','reseller'].forEach(t => {
    const el = document.getElementById('prod-' + t);
    el.style.display = 'none';
  });
  const target = document.getElementById('prod-' + type);
  target.style.display = 'flex';
  target.style.flexDirection = 'column';
  target.style.alignItems = 'center';
  window.scrollTo({top:0, behavior:'smooth'});
}

// ── PRICE UPDATERS ──
function formatRp(n) {
  return 'Rp ' + n.toLocaleString('id-ID');
}

function updateJastebPrice() {
  const v = parseInt(document.getElementById('jasteb-qty').value);
  const el = document.getElementById('jasteb-price');
  el.textContent = formatRp(v);
  el.classList.add('highlight');
  setTimeout(() => el.classList.remove('highlight'), 600);
}

function updateResellerPrice() {
  const v = parseInt(document.getElementById('reseller-type').value);
  const el = document.getElementById('reseller-price');
  el.textContent = formatRp(v);
  el.classList.add('highlight');
  setTimeout(() => el.classList.remove('highlight'), 600);
}

// ── ORDER BUILDERS ──
function getOrderText(type) {
  if (type === 'jasteb') {
    const qty = document.getElementById('jasteb-qty').options[document.getElementById('jasteb-qty').selectedIndex].text;
    const price = document.getElementById('jasteb-price').textContent;
    return `Halo kak, mau order Jasteb-Vip\nJumlah: ${qty}\nHarga: ${price}`;
  } else {
    const t = document.getElementById('reseller-type').options[document.getElementById('reseller-type').selectedIndex].text;
    const price = document.getElementById('reseller-price').textContent;
    return `Halo kak, mau order Reseller Jasteb\nTipe: ${t}\nHarga: ${price}`;
  }
}

function orderWA(type) {
  const text = encodeURIComponent(getOrderText(type));
  window.open(`https://wa.me/${6285199795916}?text=${text}`, '_blank');
}

function orderTele(type) {
  const text = encodeURIComponent(getOrderText(type));
  window.open(`https://t.me/${TELE_USERNAME}?text=${text}`, '_blank');
}

// init home
showHome();
</script>
</body>
</html>
