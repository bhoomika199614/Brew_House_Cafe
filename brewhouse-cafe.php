<?php
session_start();

if(!isset($_SESSION['user'])){
    header("Location: nlogin.html");
    exit();
}
?>
  

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Brew House Café</title>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
  <style>
    :root {
      --espresso: #1a0e0a;
      --roast: #3b1f14;
      --caramel: #c8893a;
      --cream: #f5ede3;
      --latte: #e8d5bf;
      --white: #fdfaf7;
      --text: #2c1a12;
      --muted: #7a5c4a;
    }

    *, *::before, *::after {
      margin: 0; padding: 0; box-sizing: border-box;
    }

    html { scroll-behavior: smooth; }

    body {
      font-family: 'DM Sans', sans-serif;
      background: var(--white);
      color: var(--text);
      overflow-x: hidden;
    }

    /* ── NAVBAR ── */
    .navbar {
      position: fixed; top: 0; width: 100%; z-index: 1000;
      display: flex; justify-content: space-between; align-items: center;
      padding: 1.2rem 4rem;
      background: transparent;
      transition: background 0.4s ease, box-shadow 0.4s ease;
    }
    .navbar.scrolled {
      background: rgba(26,14,10,0.96);
      backdrop-filter: blur(12px);
      box-shadow: 0 2px 30px rgba(0,0,0,0.3);
    }
    .logo {
      font-family: 'Cormorant Garamond', serif;
      font-size: 1.6rem;
      font-weight: 600;
      color: #fff;
      letter-spacing: 0.04em;
    }
    .logo span { color: var(--caramel); }
    nav ul {
      list-style: none;
      display: flex; gap: 2.2rem; align-items: center;
    }
    nav a {
      color: rgba(255,255,255,0.85);
      text-decoration: none;
      font-size: 0.85rem;
      font-weight: 400;
      letter-spacing: 0.1em;
      text-transform: uppercase;
      transition: color 0.3s;
      position: relative;
    }
    nav a::after {
      content: ''; position: absolute; bottom: -4px; left: 0;
      width: 0; height: 1px; background: var(--caramel);
      transition: width 0.3s ease;
    }
    nav a:hover { color: #fff; }
    nav a:hover::after { width: 100%; }
    .nav-cta {
      background: var(--caramel);
      color: #fff !important;
      padding: 0.55rem 1.3rem;
      border-radius: 2px;
      font-weight: 500 !important;
    }
    .nav-cta:hover { background: #d4983f; }
    .nav-cta::after { display: none !important; }
    #welcomeUser{
    color:#c8893a;
    font-weight:600;
    padding:10px 15px;
    border:1px solid #c8893a;
    border-radius:30px;
}

    /* ── HERO ── */
    .hero {
      height: 100vh;
      background: linear-gradient(160deg, rgba(26,14,10,0.75) 0%, rgba(59,31,20,0.5) 60%, rgba(0,0,0,0.3) 100%),
                  url('https://images.unsplash.com/photo-1501339847302-ac426a4a7cbb?w=1600&q=80') center/cover no-repeat;
      display: flex; align-items: center;
      padding: 0 4rem;
      position: relative;
      overflow: hidden;
    }
    .hero::after {
      content: '';
      position: absolute; bottom: 0; left: 0; right: 0;
      height: 120px;
      background: linear-gradient(to top, var(--white), transparent);
    }
    .hero-content {
      max-width: 620px;
      animation: fadeUp 1s ease both;
    }
    .hero-tag {
      display: inline-block;
      font-size: 0.75rem;
      letter-spacing: 0.25em;
      text-transform: uppercase;
      color: var(--caramel);
      margin-bottom: 1.2rem;
      font-weight: 500;
    }
    .hero h1 {
      font-family: 'Cormorant Garamond', serif;
      font-size: clamp(3.2rem, 6vw, 5.5rem);
      font-weight: 300;
      line-height: 1.05;
      color: #fff;
      margin-bottom: 1.4rem;
    }
    .hero h1 em {
      font-style: italic;
      color: var(--latte);
    }
    .hero p {
      color: rgba(255,255,255,0.8);
      font-size: 1.05rem;
      font-weight: 300;
      margin-bottom: 2.2rem;
      line-height: 1.7;
      max-width: 460px;
    }
    .hero-btns { display: flex; gap: 1rem; flex-wrap: wrap; }
    .btn-primary {
      background: var(--caramel);
      color: #fff;
      padding: 0.85rem 2rem;
      text-decoration: none;
      font-size: 0.85rem;
      letter-spacing: 0.1em;
      text-transform: uppercase;
      font-weight: 500;
      border-radius: 2px;
      transition: background 0.3s, transform 0.2s;
    }
    .btn-primary:hover { background: #d4983f; transform: translateY(-2px); }
    .btn-outline {
      border: 1px solid rgba(255,255,255,0.5);
      color: #fff;
      padding: 0.85rem 2rem;
      text-decoration: none;
      font-size: 0.85rem;
      letter-spacing: 0.1em;
      text-transform: uppercase;
      font-weight: 400;
      border-radius: 2px;
      transition: border-color 0.3s, background 0.3s;
    }
    .btn-outline:hover { border-color: #fff; background: rgba(255,255,255,0.08); }

    /* ── STATS STRIP ── */
    .stats-strip {
      background: var(--espresso);
      display: flex; justify-content: center;
      gap: 0;
    }
    .stat {
      flex: 1; max-width: 220px;
      padding: 2.2rem 1.5rem;
      text-align: center;
      border-right: 1px solid rgba(255,255,255,0.08);
    }
    .stat:last-child { border-right: none; }
    .stat-num {
      font-family: 'Cormorant Garamond', serif;
      font-size: 2.4rem;
      font-weight: 600;
      color: var(--caramel);
    }
    .stat-label {
      font-size: 0.72rem;
      letter-spacing: 0.15em;
      text-transform: uppercase;
      color: rgba(255,255,255,0.5);
      margin-top: 0.3rem;
    }

    /* ── SECTION BASE ── */
    section { padding: 6rem 4rem; }
    .section-label {
      font-size: 0.72rem;
      letter-spacing: 0.25em;
      text-transform: uppercase;
      color: var(--caramel);
      font-weight: 500;
      margin-bottom: 0.8rem;
    }
    .section-title {
      font-family: 'Cormorant Garamond', serif;
      font-size: clamp(2.2rem, 4vw, 3.2rem);
      font-weight: 300;
      line-height: 1.15;
      color: var(--text);
      margin-bottom: 1.2rem;
    }
    .section-title em { font-style: italic; color: var(--muted); }

    /* ── ABOUT ── */
    .about {
      background: var(--white);
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 5rem;
      align-items: center;
      max-width: 1200px;
      margin: 0 auto;
    }
    .about-img-wrap {
      position: relative;
    }
    .about-img-wrap img {
      width: 100%; height: 520px;
      object-fit: cover;
      border-radius: 4px;
      display: block;
    }
    .about-img-wrap::before {
      content: '';
      position: absolute; top: -20px; left: -20px;
      width: 60%; height: 60%;
      border: 2px solid var(--caramel);
      border-radius: 4px;
      z-index: -1;
    }
    .about-text p {
      color: var(--muted);
      font-weight: 300;
      line-height: 1.85;
      margin-bottom: 1.4rem;
      font-size: 1rem;
    }
    .about-text .quote {
      font-family: 'Cormorant Garamond', serif;
      font-size: 1.5rem;
      font-style: italic;
      color: var(--text);
      border-left: 3px solid var(--caramel);
      padding-left: 1.2rem;
      margin: 2rem 0;
      line-height: 1.4;
    }

    /
    /* ── BIRTHDAY HALL ── */
    .hall-section { background: var(--white); }
    .hall-inner {
      max-width: 1200px;
      margin: 0 auto;
    }
    .hall-header {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 4rem;
      align-items: center;
      margin-bottom: 3.5rem;
    }
    .hall-text p {
      color: var(--muted);
      line-height: 1.85;
      font-weight: 300;
      margin-bottom: 1.2rem;
    }
    .hall-gallery {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 1rem;
    }
    .hall-gallery img {
      width: 100%; height: 220px;
      object-fit: cover;
      border-radius: 4px;
      transition: transform 0.4s, filter 0.4s;
      filter: brightness(0.95);
    }
    .hall-gallery img:first-child {
      grid-column: span 2;
      height: 300px;
    }
    .hall-gallery img:hover {
      transform: scale(1.02);
      filter: brightness(1.05);
    }
    .hall-features {
      display: flex; gap: 2rem; margin-top: 1.8rem; flex-wrap: wrap;
    }
    .hall-feat {
      display: flex; align-items: center; gap: 0.6rem;
      font-size: 0.85rem;
      color: var(--text);
    }
    .hall-feat-icon {
      width: 34px; height: 34px;
      background: var(--cream);
      border-radius: 50%;
      display: flex; align-items: center; justify-content: center;
      font-size: 1rem;
    }

    /* ── TESTIMONIALS ── */
    .testimonials { background: var(--espresso); }
    .test-inner {
      max-width: 1100px;
      margin: 0 auto;
      text-align: center;
    }
    .test-inner .section-title { color: #fff; }
    .test-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 1.8rem;
      margin-top: 3rem;
    }
    .test-card {
      background: rgba(255,255,255,0.05);
      border: 1px solid rgba(255,255,255,0.08);
      border-radius: 4px;
      padding: 2rem;
      text-align: left;
    }
    .stars { color: var(--caramel); font-size: 0.85rem; margin-bottom: 1rem; }
    .test-card p {
      font-family: 'Cormorant Garamond', serif;
      font-size: 1.1rem;
      font-style: italic;
      color: rgba(255,255,255,0.8);
      line-height: 1.7;
      margin-bottom: 1.2rem;
    }
    .test-author { font-size: 0.78rem; letter-spacing: 0.1em; text-transform: uppercase; color: rgba(255,255,255,0.4); }

    /* ── CONTACT ── */
    .contact-section { background: var(--cream); }
    .contact-inner {
      max-width: 1100px;
      margin: 0 auto;
      display: grid;
      grid-template-columns: 1fr 1.4fr;
      gap: 5rem;
      align-items: start;
    }
    .contact-info h2 { margin-bottom: 1.4rem; }
    .contact-info p {
      color: var(--muted);
      font-weight: 300;
      line-height: 1.8;
      margin-bottom: 2rem;
    }
    .info-block { margin-bottom: 1.2rem; }
    .info-block strong {
      display: block;
      font-size: 0.72rem;
      letter-spacing: 0.2em;
      text-transform: uppercase;
      color: var(--caramel);
      margin-bottom: 0.3rem;
    }
    .info-block span { color: var(--muted); font-size: 0.95rem; }
    .contact-form { display: flex; flex-direction: column; gap: 1rem; }
    .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
    .contact-form input,
    .contact-form textarea,
    .contact-form select {
      width: 100%;
      padding: 0.9rem 1.1rem;
      background: #fff;
      border: 1px solid var(--latte);
      border-radius: 2px;
      font-family: 'DM Sans', sans-serif;
      font-size: 0.9rem;
      color: var(--text);
      outline: none;
      transition: border-color 0.3s;
    }
    .contact-form input:focus,
    .contact-form textarea:focus,
    .contact-form select:focus { border-color: var(--caramel); }
    .contact-form textarea { resize: vertical; min-height: 130px; }
    .contact-form button {
      background: var(--espresso);
      color: #fff;
      border: none;
      padding: 1rem;
      font-family: 'DM Sans', sans-serif;
      font-size: 0.82rem;
      letter-spacing: 0.15em;
      text-transform: uppercase;
      cursor: pointer;
      border-radius: 2px;
      transition: background 0.3s;
    }
    .contact-form button:hover { background: var(--caramel); }

    /* ── FOOTER ── */
    footer {
      background: var(--espresso);
      padding: 3rem 4rem 1.5rem;
    }
    .footer-top {
      display: grid;
      grid-template-columns: 1.5fr 1fr 1fr 1fr;
      gap: 3rem;
      padding-bottom: 2.5rem;
      border-bottom: 1px solid rgba(255,255,255,0.08);
      margin-bottom: 1.8rem;
    }
    .footer-brand .logo { font-size: 1.4rem; display: block; margin-bottom: 0.9rem; }
    .footer-brand p { color: rgba(255,255,255,0.45); font-size: 0.85rem; line-height: 1.7; }
    .footer-col h4 {
      font-size: 0.68rem;
      letter-spacing: 0.2em;
      text-transform: uppercase;
      color: rgba(255,255,255,0.4);
      margin-bottom: 1.1rem;
    }
    .footer-col ul { list-style: none; }
    .footer-col li { margin-bottom: 0.6rem; }
    .footer-col a {
      color: rgba(255,255,255,0.6);
      text-decoration: none;
      font-size: 0.88rem;
      transition: color 0.3s;
    }
    .footer-col a:hover { color: var(--caramel); }
    .footer-bottom {
      display: flex; justify-content: space-between; align-items: center;
      flex-wrap: wrap; gap: 0.8rem;
    }
    .footer-bottom p { color: rgba(255,255,255,0.3); font-size: 0.78rem; }
    .social-links { display: flex; gap: 1rem; }
    .social-links a {
      width: 36px; height: 36px;
      border: 1px solid rgba(255,255,255,0.15);
      border-radius: 50%;
      display: flex; align-items: center; justify-content: center;
      color: rgba(255,255,255,0.5);
      text-decoration: none;
      font-size: 0.85rem;
      transition: all 0.3s;
    }
    .social-links a:hover {
      border-color: var(--caramel);
      color: var(--caramel);
    }

    /* ── ANIMATION ── */
    @keyframes fadeUp {
      from { opacity: 0; transform: translateY(30px); }
      to { opacity: 1; transform: translateY(0); }
    }
    .reveal {
      opacity: 0;
      transform: translateY(30px);
      transition: opacity 0.7s ease, transform 0.7s ease;
    }
    .reveal.visible {
      opacity: 1;
      transform: translateY(0);
    }

    


       
}
    /* ── RESPONSIVE ── */
    @media (max-width: 900px) {
      .navbar { padding: 1rem 1.5rem; }
      nav ul { gap: 1.2rem; }
      section { padding: 4rem 1.5rem; }
      .about { grid-template-columns: 1fr; gap: 2.5rem; }
      .about-img-wrap img { height: 320px; }
      .hall-header { grid-template-columns: 1fr; gap: 2rem; }
      .hall-gallery { grid-template-columns: 1fr 1fr; }
      .hall-gallery img:first-child { grid-column: span 2; }
      .test-grid { grid-template-columns: 1fr; }
      .contact-inner { grid-template-columns: 1fr; gap: 2.5rem; }
      .footer-top { grid-template-columns: 1fr 1fr; gap: 2rem; }
      .stats-strip { flex-wrap: wrap; }
      .stat { min-width: 50%; }
    }
    @media (max-width: 600px) {
      .hero { padding: 0 1.5rem; }
      .hero h1 { font-size: 2.4rem; }
      nav ul { display: none; }
      .form-row { grid-template-columns: 1fr; }
      .footer-top { grid-template-columns: 1fr; }
      .hall-gallery { grid-template-columns: 1fr; }
      .hall-gallery img:first-child { grid-column: span 1; }
    }


    .faq-section{
    padding:100px 8%;
    background:#f9f5f0;
}

.faq-container{
    max-width:700px;
    margin:auto;
}

.faq-subtitle{
    text-align:center;
    letter-spacing:3px;
    text-transform:uppercase;
    color:#b8860b;
    font-weight:600;
}

.faq-title{
    text-align:center;
    font-size:3rem;
    margin-bottom:50px;
    color:#2d1f17;
}

.faq-item{
    background:#fff;
    margin-bottom:15px;
    border-radius:15px;
    overflow:hidden;
    box-shadow:0 10px 25px rgba(0,0,0,.08);
}

.faq-question{
    width:100%;
    border:none;
    background:white;
    padding:22px 25px;
    text-align:left;
    font-size:18px;
    font-weight:600;
    cursor:pointer;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.faq-question span{
    font-size:24px;
}

.faq-answer{
    max-height:0;
    overflow:hidden;
    transition:.4s;
    padding:0 25px;
    color:#666;
    line-height:1.8;
}

.faq-item.active .faq-answer{
    max-height:150px;
    padding:0 25px 20px;
}
.map-title{
    text-align:center;
    font-size:42px;
    margin-bottom:25px;
    color:#d4af37;
    text-shadow:
        0 0 10px rgba(255,215,0,.8),
        0 0 20px rgba(255,215,0,.5);
}


.map-box{
    width:250%;
    height:400px;
    margin:50px auto;
    padding:5px;
    border-radius:25px;

    background: linear-gradient(
        45deg,
        #d4af37,
        #fff5cc,
        #d4af37,
        #ffd700
    );

    background-size:300% 300%;

    animation:borderGlow 5s ease infinite;

    box-shadow:
        0 0 20px rgba(255,215,0,.7),
        0 0 40px rgba(255,215,0,.5),
        0 0 60px rgba(255,215,0,.3);
}

.map-box iframe{
    width:100%;
    height:100%;
    border:none;
    border-radius:20px;
}

@keyframes borderGlow{
    0%{
        background-position:0% 50%;
    }
    50%{
        background-position:100% 50%;
    }
    100%{
        background-position:0% 50%;
    }
}



  </style>
</head>
<body>

  

  <!-- NAVBAR -->
  <header class="navbar" id="navbar">
    <div class="logo">Brew  House <span>Café</span></div>
    <nav>
      <ul>
   
        <li><a href="#home">Home</a></li>
        <li><a href="#about">About</a></li>
        <li><a href="#menu">Menu</a></li>
        <li><a href="#birthday">Events</a></li>
        <li><a href="#contact">Contact</a></li>
        <li><a href="#contact">📍Map</a></li>
        <li>
    <span id="welcomeUser"></span>
</li>
        <li><a href="reservatio.html" class="nav-cta">Reserve a Table</a></li>
        <li>
   <a href="nlogin.html" onclick="logout()">
      Logout
   </a>
</li>
      </ul>
    </nav>
  </header>

  <!-- HERO -->
  <section class="hero" id="home">
    <div class="hero-content">
      <span class="hero-tag">Est. 2018 · Pune, India</span>
      <h1>Where Every Sip<br>Tells a <em>Story</em></h1>
      <p>Artisan coffee, warm ambiance, and food made with intention. A place to slow down, savour, and connect.</p>
      <div class="hero-btns">
        <a href="#menu" class="btn-primary">Explore Menu</a>
        <a href="#birthday" class="btn-outline">Book an Event</a>
      </div>
    </div>
  </section>

  <!-- STATS -->
  <div class="stats-strip">
    <div class="stat"><div class="stat-num">12+</div><div class="stat-label">Specialty Coffees</div></div>
    <div class="stat"><div class="stat-num">50+</div><div class="stat-label">Menu Items</div></div>
    <div class="stat"><div class="stat-num">200</div><div class="stat-label">Seats</div></div>
    <div class="stat"><div class="stat-num">4.8★</div><div class="stat-label">Avg. Rating</div></div>
  </div>

  <!-- ABOUT -->
  <section id="about" style="padding: 6rem 4rem;">
    <div class="about reveal">
      <div class="about-img-wrap">
        <img src="https://images.unsplash.com/photo-1445116572660-236099ec97a0?w=800&q=80" alt="Inside Brew House Café">
      </div>
      <div class="about-text">
        <p class="section-label">Our Story</p>
        <h2 class="section-title">Crafted with care,<br>served with <em>soul</em></h2>
        <div class="quote">"Great coffee doesn't happen by accident — it's a ritual, a craft, a conversation."</div>
        <p>Brew House Café was born from a simple belief: that a great cup of coffee and a warm space can change the mood of an entire day. We source our beans from single-origin farms across India, Ethiopia, and Colombia.</p>
        <p>Every item on our menu — from our signature cold brews to our house-baked pastries — is made with the same obsessive attention to detail. Come as a stranger, leave as a regular.</p>
        <a href="menu.html" class="btn-primary" style="display:inline-block; margin-top: 0.5rem;">View Full Menu</a>
      </div>
    </div>
  </section>
<!--------- all over there --------!>

  <!-- BIRTHDAY HALL -->
  <section class="hall-section" id="birthday">
    <div class="hall-inner reveal">
      <div class="hall-header">
        <div class="hall-text">
          <p class="section-label">Private Events</p>
          <h2 class="section-title">Celebrate Life's<br><em>Special Moments</em></h2>
          <p>Our elegantly decorated birthday hall is available for private bookings — birthdays, anniversaries, baby showers, and corporate gatherings. Capacity up to 80 guests with customisable décor, dedicated catering staff, and curated menus.</p>
          <p>We handle every detail so you can be fully present for what matters most.</p>
          <div class="hall-features">
            <div class="hall-feat"><div class="hall-feat-icon">🎂</div> Custom Cakes</div>
            <div class="hall-feat"><div class="hall-feat-icon">🌸</div> Floral Décor</div>
            <div class="hall-feat"><div class="hall-feat-icon">🎵</div> Sound System</div>
            <div class="hall-feat"><div class="hall-feat-icon">📸</div> Photo Corner</div>
            <div class="hall-feat"><div class="hall-feat-icon">🍽️</div> Full Catering</div>
          </div>
          <a href="hll.html" class="btn-primary" style="display:inline-block; margin-top: 1.8rem;">Book the Hall</a>
        </div>
        <div>
          <div class="hall-gallery">
            <img src="https://images.unsplash.com/photo-1530103862676-de8c9debad1d?w=800&q=80" alt="Birthday Hall">
            <img src="https://images.unsplash.com/photo-1464349095431-e9a21285b5f3?w=400&q=80" alt="Decoration">
            <img src="https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400&q=80" alt="Party Setup">
          </div>
        </div>
      </div>
    </div>
  </section>





<!-- frequently ask que -->
  <section class="faq-section">
    <div class="faq-container">
        <p class="faq-subtitle">Questions & Answers</p>
        <h2 class="faq-title">Frequently Asked Questions</h2>

        <div class="faq-item">
            <button class="faq-question">
                Do I need a reservation before visiting?
                <span>+</span>
            </button>
            <div class="faq-answer">
                Reservations are recommended during weekends, but walk-in guests are always welcome.
            </div>
        </div>

        <div class="faq-item">
            <button class="faq-question">
                Can I book a table online?
                <span>+</span>
            </button>
            <div class="faq-answer">
                Yes, you can reserve your table online and receive instant confirmation.
            </div>
        </div>

        <div class="faq-item">
            <button class="faq-question">
                Is there an advance booking fee?
                <span>+</span>
            </button>
            <div class="faq-answer">
                Yes, an advance fee of ₹100–₹200 may be required for special reservations.
            </div>
        </div>

        <div class="faq-item">
            <button class="faq-question">
                Do you offer free Wi-Fi?
                <span>+</span>
            </button>
            <div class="faq-answer">
                Yes, complimentary high-speed Wi-Fi is available for all guests.
            </div>
        </div>

        <div class="faq-item">
            <button class="faq-question">
                What payment methods do you accept?
                <span>+</span>
            </button>
            <div class="faq-answer">
                We accept Cash, UPI, Credit Cards, Debit Cards and Online Payments.
            </div>
        </div>

        <div class="faq-item">
            <button class="faq-question">
                Can I host birthday parties or events?
                <span>+</span>
            </button>
            <div class="faq-answer">
                Absolutely! We provide special arrangements for birthdays, anniversaries and private events.
            </div>
        </div>

    </div>
</section>

  <!-- CONTACT -->
  <section class="contact-section" id="contact">
    <div class="contact-inner reveal">
      <div class="contact-info">
        <p class="section-label">Get in Touch</p>
        <h2 class="section-title">Visit Brew House Cafe<br></h2>
        <p>Whether you'd like to reserve a table, book the birthday hall, or simply say hello — we'd love to hear from you.</p>
        <div class="info-block">
          <strong>Address</strong>
      <!--------   <h2 class="map-title">📍 Find Brew House Café</h2>      ---------->
        </div>
        <div class="map-box">

    <iframe
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3784.6339659063383!2d73.85141697497394!3d18.454921282625897!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bc2eac6040cb269%3A0xac653591baaaa13e!2sSarhad%20College%20of%20Arts%2CCommerce%20and%20Science!5e0!3m2!1sen!2sin!4v1780940055324!5m2!1sen!2sin"
        allowfullscreen=""
        loading="lazy"
        referrerpolicy="no-referrer-when-downgrade">
    </iframe>

</div>
        <div class="info-block">
          <strong>Hours</strong>
          <span>Mon – Fri: 8 AM – 10 PM &nbsp;|&nbsp; Sat – Sun: 8 AM – 11 PM</span>
        </div>
        <div class="info-block">
          <strong>Phone</strong>
          <span>+91 98765 43210</span>
        </div>
        <div class="info-block">
          <strong>Email</strong>
          <span>hello@brewhousecafe.in</span>
        </div>
      </div>

      
    </div>
  </section>


   <!-- TESTIMONIALS -->
  <section class="testimonials">
    <div class="test-inner reveal">
      <p class="section-label" style="color: var(--caramel);">What Guests Say</p>
      <h2 class="section-title" style="color:#fff;">Loved by the <em style="color:var(--latte)">Community</em></h2>
      <div class="test-grid">
        <div class="test-card">
          <div class="stars">★★★★★</div>
          <p>"The cold brew here is unlike anything I've had in Pune. Smooth, rich, and they remember your order by your third visit."</p>
          <div class="test-author">— Priya M., Regular Since 2021</div>
        </div>
        <div class="test-card">
          <div class="stars">★★★★★</div>
          <p>"We hosted my daughter's birthday here and the team went absolutely above and beyond. Every little detail was perfect."</p>
          <div class="test-author">— Rahul S., Event Guest</div>
        </div>
        <div class="test-card">
          <div class="stars">★★★★★</div>
          <p>"My favourite spot to work remotely. Fast Wi-Fi, great ambience, and the avocado toast is criminally underrated."</p>
          <div class="test-author">— Anjali K., Freelancer</div>
        </div>
      </div>
    </div>
  </section>

  <!-- FOOTER -->
  <footer>
    <div class="footer-top">
      <div class="footer-brand">
        <span class="logo">Brew House <span>Café</span></span>
        <p>A neighbourhood café built on the belief that every cup of coffee deserves to be extraordinary.</p>
      </div>
      <div class="footer-col">
        <h4>Navigate</h4>
        <ul>
          <li><a href="#home">Home</a></li>
          <li><a href="#about">About</a></li>
          <li><a href="#menu">Menu</a></li>
          <li><a href="#birthday">Events</a></li>
          <li><a href="#contact">Contact</a></li>
        </ul>
      </div>
      <div class="footer-col">
        <h4>Offerings</h4>
        <ul>
          <li><a href="#">Specialty Coffee</a></li>
          <li><a href="#">All-Day Breakfast</a></li>
          <li><a href="#">Artisan Desserts</a></li>
          <li><a href="#">Birthday Hall</a></li>
          <li><a href="#">Corporate Catering</a></li>
        </ul>
      </div>
      <div class="footer-col">
        <h4>Legal</h4>
        <ul>
          <li><a href="#">Privacy Policy</a></li>
          <li><a href="#">Terms of Service</a></li>
          <li><a href="#">Cookie Policy</a></li>
        </ul>
      </div>
    </div>
    <div class="footer-bottom">
      <p>&copy; 2025 Brew House Café. All rights reserved.</p>
      <div class="social-links">
        <a href="#" title="Instagram">IG</a>
        <a href="#" title="Facebook">FB</a>
        <a href="#" title="Twitter">TW</a>
      </div>
    </div>
  </footer>

  <script>
    // Navbar scroll
    const navbar = document.getElementById('navbar');
    window.addEventListener('scroll', () => {
      navbar.classList.toggle('scrolled', window.scrollY > 60);
    });

    // Reveal on scroll
    const revealEls = document.querySelectorAll('.reveal');
    const observer = new IntersectionObserver((entries) => {
      entries.forEach(e => { if (e.isIntersecting) e.target.classList.add('visible'); });
    }, { threshold: 0.12 });
    revealEls.forEach(el => observer.observe(el));
    const user = JSON.parse(localStorage.getItem("user"));

if(user){
    document.getElementById("welcomeUser").innerHTML =
    "☕ Welcome, " + user.name;
}

    // Menu data
    const menuItems = [
      { name: 'Signature Cold Brew', desc: 'Single-origin Ethiopian, 18-hr steeped, served over ice', price: '₹280', category: 'cold', badge: 'Best Seller', img: 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?w=400&q=80' },
      { name: 'Flat White', desc: 'Double ristretto, micro-foamed whole milk, velvety finish', price: '₹220', category: 'coffee', img: 'https://images.unsplash.com/photo-1577968897966-3d4325b36b61?w=400&q=80' },
      { name: 'Truffle Mushroom Toast', desc: 'Sourdough, whipped ricotta, truffle oil, micro greens', price: '₹320', category: 'food', badge: 'Chef\'s Pick', img: 'https://images.unsplash.com/photo-1484723091739-30990843dd74?w=400&q=80' },
      { name: 'Tiramisu', desc: 'House-made, Savoiardi biscuits, mascarpone, espresso soak', price: '₹260', category: 'dessert', img: 'https://images.unsplash.com/photo-1571877227200-a0d98ea607e9?w=400&q=80' },
      { name: 'Rose Latte', desc: 'Espresso, steamed oat milk, house rose syrup, dried petals', price: '₹240', category: 'coffee', badge: 'New', img: 'https://images.unsplash.com/photo-1504630083234-14187a9df0f5?w=400&q=80' },
      { name: 'Avocado Toast', desc: 'Multi-grain, smashed avo, poached egg, chilli flakes', price: '₹295', category: 'food', img: 'https://images.unsplash.com/photo-1603046891744-1f040cec4b8d?w=400&q=80' },
      { name: 'Mango Cooler', desc: 'Fresh Alphonso mango, mint, sparkling water, sea salt rim', price: '₹195', category: 'cold', img: 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=400&q=80' },
      { name: 'Belgian Waffle', desc: 'Golden waffles, mixed berry compote, cream, maple drizzle', price: '₹310', category: 'dessert', badge: 'Popular', img: 'https://images.unsplash.com/photo-1562376552-0d160a2f238d?w=400&q=80' },
    ];

    function renderMenu(items) {
      const grid = document.getElementById('menuGrid');
      grid.innerHTML = items.map(item => `
        <div class="menu-card">
          <div class="menu-card-img" style="background-image:url('${item.img}')">
            ${item.badge ? `<span class="menu-card-badge">${item.badge}</span>` : ''}
          </div>
          <div class="menu-card-body">
            <h3>${item.name}</h3>
            <p>${item.desc}</p>
            <div class="menu-card-footer">
              <span class="price">${item.price}</span>
              <button class="add-btn" title="Add to order">+</button>
            </div>
          </div>
        </div>
      `).join('');
    }

    function filterMenu(cat, btn) {
      document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      const filtered = cat === 'all' ? menuItems : menuItems.filter(i => i.category === cat);
      renderMenu(filtered);
    }

    renderMenu(menuItems);

    // Form submit
    function handleSubmit(e) {
      e.preventDefault();
      const btn = e.target.querySelector('button');
      btn.textContent = 'Message Sent ✓';
      btn.style.background = '#2d7a4a';
      setTimeout(() => { btn.textContent = 'Send Message'; btn.style.background = ''; }, 3000);
    }
    function logout(){

    localStorage.removeItem("loggedIn");

    window.location.href="nlogin.html";

}


const faqItems = document.querySelectorAll('.faq-item');

faqItems.forEach(item => {
    const question = item.querySelector('.faq-question');

    question.addEventListener('click', () => {
        item.classList.toggle('active');
    });
});

  </script>
  <div class="cart-icon" onclick="toggleCart()">
🛒 <span id="cartCount">0</span>
</div>

<div class="cart-panel" id="cartPanel">
    <h2>Your Cart</h2>

    <div id="cartItems"></div>

    <h3>Total: ₹<span id="cartTotal">0</span></h3>

    <button class="checkout-btn">
        Checkout
    </button>
</div>
<!-- all your HTML -->


</body>
</html>

