<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VSMS – Vehicle Service Management</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:ital,wght@0,300;0,400;0,500;1,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        *, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }

        :root {
            --rust:    #C0441F;
            --amber:   #E8843A;
            --cream:   #F5EFE6;
            --sand:    #E8D9C4;
            --charcoal:#1C1C1E;
            --iron:    #3A3A3C;
            --smoke:   #8A8A8E;
            --white:   #FAFAF8;
        }

        html { scroll-behavior: smooth; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--white);
            color: var(--charcoal);
            overflow-x: hidden;
        }

        /* ══ NAVBAR ══════════════════════════════════════ */
        nav {
            position: fixed; top: 0; left: 0; right: 0; z-index: 100;
            display: flex; align-items: center; justify-content: space-between;
            padding: 0 64px;
            height: 72px;
            background: rgba(28,28,30,0.92);
            backdrop-filter: blur(16px);
            border-bottom: 1px solid rgba(255,255,255,.07);
            transition: all .3s;
        }
        nav.scrolled { background: rgba(28,28,30,.98); box-shadow: 0 4px 30px rgba(0,0,0,.3); }

        .nav-logo { display:flex; align-items:center; gap:10px; text-decoration:none; }
        .nav-logo-icon {
            width:38px; height:38px; background:var(--rust); border-radius:9px;
            display:flex; align-items:center; justify-content:center;
        }
        .nav-logo-icon i { color:#fff; font-size:16px; }
        .nav-logo-name {
            font-family:'Syne',sans-serif; font-weight:700;
            font-size:18px; color:var(--white); letter-spacing:.5px;
        }
        .nav-logo-name span { color:var(--amber); }

        .nav-links { display:flex; align-items:center; gap:36px; }
        .nav-links a {
            font-size:14px; font-weight:500; color:rgba(255,255,255,.65);
            text-decoration:none; transition:color .2s;
        }
        .nav-links a:hover { color:var(--white); }

        .nav-cta { display:flex; align-items:center; gap:12px; }
        .btn-ghost {
            padding:9px 20px; border-radius:8px;
            border:1.5px solid rgba(255,255,255,.2);
            color:rgba(255,255,255,.85); font-size:14px; font-weight:500;
            text-decoration:none; transition:all .25s; font-family:'DM Sans',sans-serif;
        }
        .btn-ghost:hover { border-color:var(--amber); color:var(--amber); }
        .btn-nav-primary {
            padding:9px 22px; border-radius:8px;
            background:var(--rust); color:#fff;
            font-size:14px; font-weight:600;
            text-decoration:none; transition:all .25s;
            font-family:'DM Sans',sans-serif;
        }
        .btn-nav-primary:hover { background:var(--amber); transform:translateY(-1px); }

        .hamburger { display:none; flex-direction:column; gap:5px; cursor:pointer; }
        .hamburger span { width:24px; height:2px; background:var(--white); border-radius:2px; transition:all .3s; }

        /* ══ HERO ════════════════════════════════════════ */
        .hero {
            min-height: 100vh;
            background: var(--charcoal);
            display: flex; align-items: center;
            position: relative; overflow: hidden;
            padding: 100px 64px 80px;
        }

        /* bg texture */
        .hero::before {
            content:'';
            position:absolute; inset:0;
            background:
                radial-gradient(ellipse 800px 600px at 80% 50%, rgba(192,68,31,.12) 0%, transparent 70%),
                radial-gradient(ellipse 500px 400px at 10% 80%, rgba(232,132,58,.07) 0%, transparent 70%);
        }

        /* grid lines */
        .hero-grid {
            position:absolute; inset:0; pointer-events:none;
            background-image:
                linear-gradient(rgba(255,255,255,.025) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,.025) 1px, transparent 1px);
            background-size: 60px 60px;
        }

        /* floating deco circles */
        .hero-dc {
            position:absolute; border-radius:50%; pointer-events:none;
        }
        .hdc1 { width:500px; height:500px; top:-120px; right:-100px;
                background:radial-gradient(circle, rgba(192,68,31,.15) 0%, transparent 65%); }
        .hdc2 { width:300px; height:300px; bottom:-60px; left:30%;
                background:radial-gradient(circle, rgba(232,132,58,.1) 0%, transparent 65%); }
        .hdc3 { width:80px; height:80px; top:120px; right:320px;
                background:var(--rust); opacity:.55; animation:float 5s ease-in-out infinite; }
        .hdc4 { width:20px; height:20px; top:220px; right:500px;
                background:var(--amber); opacity:.9; animation:float 3.5s ease-in-out infinite reverse; }
        .hdc5 { width:14px; height:14px; bottom:200px; left:520px;
                background:var(--rust); opacity:.6; animation:float 4s ease-in-out infinite 1s; }
        @keyframes float { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-18px)} }

        /* gear decos */
        .hero-gear {
            position:absolute; color:rgba(192,68,31,.2); pointer-events:none;
        }
        .hg1 { font-size:180px; top:-30px; right:80px; animation:spin-slow 30s linear infinite; }
        .hg2 { font-size:80px;  top:120px; right:220px; animation:spin-slow 20s linear infinite reverse; color:rgba(232,132,58,.15); }
        .hg3 { font-size:60px;  bottom:100px; left:80px; animation:spin-slow 25s linear infinite; }
        @keyframes spin-slow { to { transform:rotate(360deg); } }

        .hero-content {
            position:relative; z-index:2;
            max-width: 640px;
        }

        .hero-badge {
            display:inline-flex; align-items:center; gap:8px;
            background:rgba(192,68,31,.15); border:1px solid rgba(192,68,31,.3);
            border-radius:30px; padding:7px 16px; margin-bottom:28px;
            font-size:12.5px; color:var(--amber); font-weight:600; letter-spacing:.5px;
            text-transform:uppercase; animation:fadeUp .6s ease both;
        }
        .hero-badge i { font-size:11px; }

        .hero h1 {
            font-family:'Syne',sans-serif; font-weight:800;
            font-size: clamp(40px, 5.5vw, 72px);
            color: var(--white); line-height: 1.08;
            letter-spacing: -1.5px; margin-bottom:24px;
            animation: fadeUp .7s ease .1s both;
        }
        .hero h1 .accent { color: var(--amber); }
        .hero h1 .accent-rust { color: var(--rust); }

        .hero p {
            font-size:17px; color:rgba(255,255,255,.58);
            line-height:1.75; max-width:500px; margin-bottom:40px;
            animation: fadeUp .7s ease .2s both;
        }

        .hero-cta {
            display:flex; align-items:center; gap:14px; flex-wrap:wrap;
            animation: fadeUp .7s ease .3s both;
        }
        .btn-primary {
            display:inline-flex; align-items:center; gap:10px;
            padding:15px 32px; border-radius:10px;
            background:var(--rust); color:#fff;
            font-family:'Syne',sans-serif; font-weight:700;
            font-size:15px; text-decoration:none; letter-spacing:.3px;
            transition:all .25s; position:relative; overflow:hidden;
        }
        .btn-primary::before {
            content:''; position:absolute; inset:0;
            background:linear-gradient(135deg, var(--rust), var(--amber));
            opacity:0; transition:opacity .3s;
        }
        .btn-primary:hover::before { opacity:1; }
        .btn-primary:hover { transform:translateY(-2px); box-shadow:0 10px 28px rgba(192,68,31,.4); }
        .btn-primary span, .btn-primary i { position:relative; z-index:1; }

        .btn-outline {
            display:inline-flex; align-items:center; gap:10px;
            padding:15px 28px; border-radius:10px;
            border:2px solid rgba(255,255,255,.18); color:rgba(255,255,255,.8);
            font-size:14px; font-weight:500; text-decoration:none;
            transition:all .25s;
        }
        .btn-outline:hover { border-color:var(--amber); color:var(--amber); transform:translateY(-2px); }

        .hero-stats {
            display:flex; gap:40px; margin-top:60px;
            padding-top:40px;
            border-top:1px solid rgba(255,255,255,.08);
            animation: fadeUp .7s ease .4s both;
        }
        .stat-item { }
        .stat-num {
            font-family:'Syne',sans-serif; font-weight:800;
            font-size:32px; color:var(--white); line-height:1;
        }
        .stat-num span { color:var(--amber); }
        .stat-label { font-size:13px; color:rgba(255,255,255,.45); margin-top:4px; }

        /* hero illustration (right side) */
        .hero-visual {
            position:absolute; right:64px; top:50%;
            transform:translateY(-50%);
            z-index:2;
            animation: fadeUp .8s ease .2s both;
        }

        .car-scene {
            position:relative; width:480px; height:320px;
        }

        .scene-card {
            position:absolute;
            background:rgba(255,255,255,.05);
            border:1px solid rgba(255,255,255,.1);
            border-radius:16px;
            backdrop-filter:blur(10px);
            padding:14px 18px;
            display:flex; align-items:center; gap:12px;
            font-size:13px;
        }
        .scene-card i { width:36px; height:36px; border-radius:8px;
            display:flex; align-items:center; justify-content:center;
            font-size:16px; flex-shrink:0; }
        .sc-green i { background:rgba(39,174,96,.2); color:#27ae60; }
        .sc-amber i { background:rgba(232,132,58,.2); color:var(--amber); }
        .sc-rust  i { background:rgba(192,68,31,.2);  color:var(--rust); }
        .scene-card .sc-title { font-weight:600; color:var(--white); font-size:13px; }
        .scene-card .sc-sub   { font-size:11.5px; color:rgba(255,255,255,.45); }

        .sc1 { top:20px; left:10px; min-width:200px; animation:float 4s ease-in-out infinite; }
        .sc2 { bottom:40px; right:20px; min-width:210px; animation:float 5s ease-in-out 1s infinite; }
        .sc3 { top:50%; left:50%; transform:translate(-50%,-50%); min-width:190px; animation:float 4.5s ease-in-out .5s infinite; }

        @keyframes fadeUp {
            from { opacity:0; transform:translateY(24px); }
            to   { opacity:1; transform:translateY(0); }
        }

        /* ══ HOW IT WORKS ════════════════════════════════ */
        .section {
            padding: 100px 64px;
        }
        .section-alt { background: var(--cream); }
        .section-dark { background: var(--charcoal); }

        .section-label {
            display:inline-flex; align-items:center; gap:8px;
            font-size:12px; font-weight:700; letter-spacing:1.5px;
            text-transform:uppercase; color:var(--rust);
            margin-bottom:14px;
        }
        .section-label::before {
            content:''; width:24px; height:2px; background:var(--rust);
        }

        .section-title {
            font-family:'Syne',sans-serif; font-weight:800;
            font-size: clamp(28px, 3.5vw, 44px);
            color:var(--charcoal); line-height:1.15;
            letter-spacing:-.5px; margin-bottom:16px;
        }
        .section-dark .section-title { color:var(--white); }
        .section-sub {
            font-size:16px; color:var(--smoke); max-width:520px; line-height:1.7;
        }
        .section-dark .section-sub { color:rgba(255,255,255,.5); }

        /* steps */
        .steps-grid {
            display:grid; grid-template-columns:repeat(3,1fr);
            gap:32px; margin-top:60px;
        }
        .step-card {
            background:var(--white); border-radius:18px;
            padding:36px 30px;
            border:1.5px solid var(--sand);
            position:relative; overflow:hidden;
            transition:all .3s;
        }
        .step-card::before {
            content:''; position:absolute; top:0; left:0; right:0; height:3px;
            background:linear-gradient(90deg, var(--rust), var(--amber));
            transform:scaleX(0); transform-origin:left;
            transition:transform .4s ease;
        }
        .step-card:hover { transform:translateY(-6px); box-shadow:0 16px 40px rgba(0,0,0,.1); border-color:var(--sand); }
        .step-card:hover::before { transform:scaleX(1); }

        .step-num {
            font-family:'Syne',sans-serif; font-weight:800;
            font-size:48px; color:var(--sand);
            line-height:1; margin-bottom:20px;
            transition:color .3s;
        }
        .step-card:hover .step-num { color:var(--rust); opacity:.3; }

        .step-icon {
            width:52px; height:52px; border-radius:12px;
            background:var(--cream); display:flex; align-items:center;
            justify-content:center; margin-bottom:20px;
            font-size:22px; color:var(--rust);
            transition:all .3s;
        }
        .step-card:hover .step-icon { background:var(--rust); color:#fff; }

        .step-card h3 {
            font-family:'Syne',sans-serif; font-weight:700;
            font-size:18px; color:var(--charcoal); margin-bottom:10px;
        }
        .step-card p { font-size:14px; color:var(--smoke); line-height:1.7; }

        /* ══ SERVICES ════════════════════════════════════ */
        .services-grid {
            display:grid; grid-template-columns:repeat(4,1fr);
            gap:20px; margin-top:60px;
        }
        .service-card {
            background:rgba(255,255,255,.04);
            border:1px solid rgba(255,255,255,.09);
            border-radius:16px; padding:28px 24px;
            transition:all .3s; cursor:default;
        }
        .service-card:hover {
            background:rgba(192,68,31,.12);
            border-color:rgba(192,68,31,.3);
            transform:translateY(-4px);
        }
        .service-icon {
            width:48px; height:48px; border-radius:10px;
            background:rgba(192,68,31,.15);
            display:flex; align-items:center; justify-content:center;
            font-size:20px; color:var(--amber); margin-bottom:18px;
            transition:all .3s;
        }
        .service-card:hover .service-icon { background:var(--rust); color:#fff; }
        .service-card h3 {
            font-family:'Syne',sans-serif; font-weight:700;
            font-size:15px; color:var(--white); margin-bottom:8px;
        }
        .service-card p { font-size:13px; color:rgba(255,255,255,.4); line-height:1.65; }

        /* ══ WHY CHOOSE US ═══════════════════════════════ */
        .why-wrap {
            display:grid; grid-template-columns:1fr 1fr;
            gap:80px; align-items:center;
        }
        .why-visual {
            position:relative; height:460px;
        }
        .why-card-big {
            position:absolute;
            background:var(--charcoal); border-radius:20px;
            padding:28px; color:var(--white);
            box-shadow:0 20px 50px rgba(0,0,0,.18);
        }
        .wc1 { top:0; left:0; right:60px; }
        .wc2 { bottom:0; left:60px; right:0; background:var(--rust); }

        .why-card-big .wc-label {
            font-size:12px; font-weight:600; text-transform:uppercase;
            letter-spacing:1px; opacity:.6; margin-bottom:12px;
        }
        .why-card-big .wc-val {
            font-family:'Syne',sans-serif; font-weight:800;
            font-size:40px; margin-bottom:8px;
        }
        .why-card-big .wc-val span { font-size:18px; font-weight:400; opacity:.7; margin-left:4px; }
        .why-card-big .wc-desc { font-size:13.5px; opacity:.7; line-height:1.6; }

        .floating-badge-why {
            position:absolute; background:var(--white);
            border-radius:12px; padding:14px 18px;
            box-shadow:0 10px 30px rgba(0,0,0,.12);
            display:flex; align-items:center; gap:12px;
            font-size:13px; font-weight:600; color:var(--charcoal);
            z-index:3;
        }
        .fb1 { top:40%; right:-20px; }
        .fb2 { top:30px; right:40px; background:var(--amber); color:#fff; }
        .floating-badge-why i { font-size:18px; }
        .fb1 i { color:var(--rust); }
        .fb2 i { color:#fff; }

        .why-points { display:flex; flex-direction:column; gap:28px; margin-top:40px; }
        .why-point { display:flex; gap:18px; align-items:flex-start; }
        .wp-icon {
            width:46px; height:46px; border-radius:10px;
            background:var(--cream); display:flex; align-items:center;
            justify-content:center; font-size:18px; color:var(--rust);
            flex-shrink:0; transition:all .3s;
        }
        .why-point:hover .wp-icon { background:var(--rust); color:#fff; }
        .wp-text h4 {
            font-family:'Syne',sans-serif; font-weight:700;
            font-size:15px; color:var(--charcoal); margin-bottom:5px;
        }
        .wp-text p { font-size:13.5px; color:var(--smoke); line-height:1.65; }

        /* ══ TESTIMONIALS ════════════════════════════════ */
        .testi-grid {
            display:grid; grid-template-columns:repeat(3,1fr);
            gap:24px; margin-top:60px;
        }
        .testi-card {
            background:var(--white);
            border:1.5px solid var(--sand);
            border-radius:18px; padding:30px 26px;
            transition:all .3s;
        }
        .testi-card:hover { transform:translateY(-4px); box-shadow:0 14px 36px rgba(0,0,0,.08); }
        .testi-stars { color:var(--amber); font-size:13px; letter-spacing:2px; margin-bottom:16px; }
        .testi-text { font-size:14.5px; color:var(--iron); line-height:1.75; margin-bottom:24px; font-style:italic; }
        .testi-author { display:flex; align-items:center; gap:12px; }
        .testi-avatar {
            width:42px; height:42px; border-radius:50%;
            display:flex; align-items:center; justify-content:center;
            font-family:'Syne',sans-serif; font-weight:700;
            font-size:15px; color:#fff; flex-shrink:0;
        }
        .av1 { background:var(--rust); }
        .av2 { background:var(--amber); }
        .av3 { background:var(--iron); }
        .av4 { background:#2a5298; }
        .av5 { background:#27ae60; }
        .av6 { background:#8e44ad; }
        .testi-name { font-weight:600; font-size:14px; color:var(--charcoal); }
        .testi-role { font-size:12px; color:var(--smoke); }

        /* ══ CTA BANNER ══════════════════════════════════ */
        .cta-banner {
            background: var(--charcoal);
            position:relative; overflow:hidden;
            padding:90px 64px;
            text-align:center;
        }
        .cta-banner::before {
            content:''; position:absolute; inset:0;
            background:radial-gradient(ellipse 900px 500px at 50% 50%, rgba(192,68,31,.18) 0%, transparent 70%);
        }
        .cta-banner .hero-grid { opacity:.5; }
        .cta-gear1 { position:absolute; font-size:220px; color:rgba(255,255,255,.02); top:-60px; left:-60px; animation:spin-slow 40s linear infinite; }
        .cta-gear2 { position:absolute; font-size:160px; color:rgba(255,255,255,.02); bottom:-40px; right:-40px; animation:spin-slow 30s linear infinite reverse; }

        .cta-content { position:relative; z-index:2; }
        .cta-banner h2 {
            font-family:'Syne',sans-serif; font-weight:800;
            font-size:clamp(28px,4vw,52px); color:var(--white);
            letter-spacing:-.5px; margin-bottom:16px; line-height:1.12;
        }
        .cta-banner h2 span { color:var(--amber); }
        .cta-banner p { font-size:16px; color:rgba(255,255,255,.5); margin-bottom:40px; }
        .cta-btns { display:flex; gap:14px; justify-content:center; flex-wrap:wrap; }

        /* ══ FOOTER ══════════════════════════════════════ */
        footer {
            background: #111113;
            padding:64px 64px 36px;
        }
        .footer-top {
            display:grid; grid-template-columns:2fr 1fr 1fr 1fr;
            gap:48px; margin-bottom:56px;
        }
        .footer-brand .nav-logo { margin-bottom:16px; }
        .footer-brand p { font-size:13.5px; color:rgba(255,255,255,.4); line-height:1.75; max-width:280px; }
        .footer-socials { display:flex; gap:10px; margin-top:24px; }
        .social-btn {
            width:36px; height:36px; border-radius:8px;
            background:rgba(255,255,255,.07); border:1px solid rgba(255,255,255,.1);
            display:flex; align-items:center; justify-content:center;
            color:rgba(255,255,255,.5); font-size:14px; text-decoration:none;
            transition:all .25s;
        }
        .social-btn:hover { background:var(--rust); border-color:var(--rust); color:#fff; }

        .footer-col h4 {
            font-family:'Syne',sans-serif; font-weight:700;
            font-size:13px; text-transform:uppercase; letter-spacing:1px;
            color:rgba(255,255,255,.9); margin-bottom:20px;
        }
        .footer-col ul { list-style:none; display:flex; flex-direction:column; gap:10px; }
        .footer-col ul li a {
            font-size:13.5px; color:rgba(255,255,255,.4);
            text-decoration:none; transition:color .2s;
        }
        .footer-col ul li a:hover { color:var(--amber); }

        .footer-bottom {
            display:flex; align-items:center; justify-content:space-between;
            padding-top:28px; border-top:1px solid rgba(255,255,255,.07);
            font-size:13px; color:rgba(255,255,255,.3);
        }
        .footer-bottom span { color:var(--rust); }

        /* ══ SCROLL REVEAL ═══════════════════════════════ */
        .reveal {
            opacity:0; transform:translateY(30px);
            transition: opacity .65s ease, transform .65s ease;
        }
        .reveal.visible { opacity:1; transform:translateY(0); }
        .reveal-delay-1 { transition-delay:.1s; }
        .reveal-delay-2 { transition-delay:.2s; }
        .reveal-delay-3 { transition-delay:.3s; }
        .reveal-delay-4 { transition-delay:.4s; }

        /* ══ MOBILE NAV ══════════════════════════════════ */
        .mobile-menu {
            display:none; position:fixed; inset:0; z-index:99;
            background:rgba(28,28,30,.97); flex-direction:column;
            align-items:center; justify-content:center; gap:32px;
        }
        .mobile-menu.open { display:flex; }
        .mobile-menu a {
            font-family:'Syne',sans-serif; font-weight:700;
            font-size:24px; color:var(--white); text-decoration:none;
            transition:color .2s;
        }
        .mobile-menu a:hover { color:var(--amber); }
        .mobile-close {
            position:absolute; top:24px; right:24px;
            background:none; border:none; color:var(--white);
            font-size:24px; cursor:pointer;
        }

        /* ══ RESPONSIVE ══════════════════════════════════ */
        @media (max-width:1200px) {
            .hero-visual { display:none; }
            .services-grid { grid-template-columns:repeat(2,1fr); }
        }
        @media (max-width:960px) {
            nav { padding:0 32px; }
            .nav-links { display:none; }
            .nav-cta   { display:none; }
            .hamburger { display:flex; }
            .hero { padding:100px 32px 80px; }
            .section { padding:72px 32px; }
            .steps-grid { grid-template-columns:1fr; }
            .why-wrap { grid-template-columns:1fr; }
            .why-visual { display:none; }
            .testi-grid { grid-template-columns:1fr; }
            .footer-top { grid-template-columns:1fr 1fr; }
            .cta-banner { padding:72px 32px; }
            footer { padding:56px 32px 28px; }
        }
        @media (max-width:600px) {
            .hero h1 { font-size:36px; }
            .hero-stats { gap:24px; flex-wrap:wrap; }
            .services-grid { grid-template-columns:1fr; }
            .footer-top { grid-template-columns:1fr; }
            .footer-bottom { flex-direction:column; gap:8px; text-align:center; }
        }
    </style>
</head>
<body>

<!-- ══ MOBILE MENU ══════════════════════════════════════ -->
<div class="mobile-menu" id="mobileMenu">
    <button class="mobile-close" id="mobileClose"><i class="fas fa-times"></i></button>
    <a href="#how">How It Works</a>
    <a href="#services">Services</a>
    <a href="#why">Why Us</a>
    <a href="#reviews">Reviews</a>
    <a href="auth/login.php">Sign In</a>
    <a href="auth/register.php" style="color:var(--amber)">Get Started</a>
</div>

<!-- ══ NAVBAR ═══════════════════════════════════════════ -->
<nav id="navbar">
    <a href="index.php" class="nav-logo">
        <div class="nav-logo-icon"><i class="fas fa-wrench"></i></div>
        <div class="nav-logo-name">Auto<span>Serve</span></div>
    </a>
    <div class="nav-links">
        <a href="#how">How It Works</a>
        <a href="#services">Services</a>
        <a href="#why">Why Us</a>
        <a href="#reviews">Reviews</a>
    </div>
    <div class="nav-cta">
        <a href="login.php" class="btn-ghost">Sign In</a>
        <a href="register.php" class="btn-nav-primary">Get Started</a>
    </div>
    <div class="hamburger" id="hamburger">
        <span></span><span></span><span></span>
    </div>
</nav>

<!-- ══ HERO ══════════════════════════════════════════════ -->
<section class="hero">
    <div class="hero-grid"></div>
    <div class="hero-dc hdc1"></div>
    <div class="hero-dc hdc2"></div>
    <div class="hero-dc hdc3"></div>
    <div class="hero-dc hdc4"></div>
    <div class="hero-dc hdc5"></div>
    <i class="fas fa-cog hero-gear hg1"></i>
    <i class="fas fa-cog hero-gear hg2"></i>
    <i class="fas fa-cog hero-gear hg3"></i>

    <div class="hero-content">
        <div class="hero-badge"><i class="fas fa-bolt"></i> #1 Vehicle Service Platform</div>
        <h1>Your Car Deserves<br>the <span class="accent">Best</span><br><span class="accent-rust">Mechanics.</span></h1>
        <p>Book certified mechanics, track your repairs, and keep your vehicle running at its best — all from one simple platform.</p>
        <div class="hero-cta">
            <a href="auth/register.php" class="btn-primary">
                <i class="fas fa-arrow-right"></i>
                <span>Get Started Free</span>
            </a>
            <a href="#how" class="btn-outline">
                <i class="fas fa-play-circle"></i>
                <span>See How It Works</span>
            </a>
        </div>
        <div class="hero-stats">
            <div class="stat-item">
                <div class="stat-num">2.4<span>k+</span></div>
                <div class="stat-label">Verified Mechanics</div>
            </div>
            <div class="stat-item">
                <div class="stat-num">18<span>k+</span></div>
                <div class="stat-label">Jobs Completed</div>
            </div>
            <div class="stat-item">
                <div class="stat-num">4.9<span>★</span></div>
                <div class="stat-label">Average Rating</div>
            </div>
        </div>
    </div>

    <!-- floating visual cards -->
    <div class="hero-visual">
        <div class="car-scene">
            <div class="scene-card sc1 sc-green">
                <div class="sc-icon-wrap" style="width:36px;height:36px;background:rgba(39,174,96,.2);border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <i class="fas fa-check-circle" style="color:#27ae60;font-size:17px;"></i>
                </div>
                <div>
                    <div class="sc-title">Service Completed</div>
                    <div class="sc-sub">Oil change · Just now</div>
                </div>
            </div>

            <!-- big car SVG -->
            <svg width="440" height="230" viewBox="0 0 440 230" fill="none" xmlns="http://www.w3.org/2000/svg" style="position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);z-index:1;">
                <g style="animation:float 4s ease-in-out infinite;">
                    <ellipse cx="210" cy="218" rx="170" ry="10" fill="rgba(0,0,0,.3)"/>
                    <!-- body -->
                    <rect x="30" y="118" width="310" height="76" rx="16" fill="#2A2A2C"/>
                    <!-- cabin -->
                    <path d="M85 118 C96 74 162 56 228 56 C275 56 308 74 325 118Z" fill="#333335"/>
                    <!-- windows -->
                    <path d="M108 115 C116 86 150 70 184 68 L184 115Z" fill="#4a90d9" opacity=".65"/>
                    <path d="M190 115 L190 66 C218 66 258 80 282 115Z" fill="#4a90d9" opacity=".65"/>
                    <rect x="185" y="66" width="5" height="51" rx="2.5" fill="#1C1C1E"/>
                    <!-- stripe -->
                    <rect x="30" y="150" width="310" height="5" rx="2.5" fill="#C0441F" opacity=".55"/>
                    <!-- hood accent -->
                    <rect x="306" y="116" width="32" height="6" rx="3" fill="#C0441F"/>
                    <!-- headlight -->
                    <ellipse cx="336" cy="158" rx="13" ry="8" fill="#F5EFE6" opacity=".9"/>
                    <ellipse cx="336" cy="158" rx="7" ry="4.5" fill="#fff" opacity=".8"/>
                    <!-- tail light -->
                    <ellipse cx="48" cy="158" rx="11" ry="8" fill="#C0441F" opacity=".85"/>
                    <!-- bumpers -->
                    <rect x="328" y="174" width="18" height="10" rx="4" fill="#555"/>
                    <rect x="34" y="174" width="18" height="10" rx="4" fill="#555"/>
                    <!-- door handle -->
                    <rect x="182" y="152" width="24" height="5" rx="2.5" fill="#555"/>
                    <!-- wheel left -->
                    <g style="animation:spin-slow 3s linear infinite;transform-box:fill-box;transform-origin:center;">
                        <circle cx="112" cy="198" r="30" fill="#111"/>
                        <circle cx="112" cy="198" r="20" fill="#2A2A2C"/>
                        <circle cx="112" cy="198" r="9" fill="#E8D9C4"/>
                        <line x1="112" y1="178" x2="112" y2="218" stroke="#111" stroke-width="3.5"/>
                        <line x1="92" y1="198" x2="132" y2="198" stroke="#111" stroke-width="3.5"/>
                    </g>
                    <!-- wheel right -->
                    <g style="animation:spin-slow 3s linear infinite;transform-box:fill-box;transform-origin:center;">
                        <circle cx="298" cy="198" r="30" fill="#111"/>
                        <circle cx="298" cy="198" r="20" fill="#2A2A2C"/>
                        <circle cx="298" cy="198" r="9" fill="#E8D9C4"/>
                        <line x1="298" y1="178" x2="298" y2="218" stroke="#111" stroke-width="3.5"/>
                        <line x1="278" y1="198" x2="318" y2="198" stroke="#111" stroke-width="3.5"/>
                    </g>
                </g>
            </svg>

            <div class="scene-card sc2 sc-amber">
                <div style="width:36px;height:36px;background:rgba(232,132,58,.2);border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <i class="fas fa-user-check" style="color:var(--amber);font-size:16px;"></i>
                </div>
                <div>
                    <div class="sc-title">Mechanic Assigned</div>
                    <div class="sc-sub">Juan Santos · ★ 4.9</div>
                </div>
            </div>

            <div class="scene-card sc3 sc-rust" style="top:18px;right:0px;left:auto;transform:none;">
                <div style="width:36px;height:36px;background:rgba(192,68,31,.2);border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <i class="fas fa-calendar-check" style="color:var(--rust);font-size:16px;"></i>
                </div>
                <div>
                    <div class="sc-title">Booking Confirmed</div>
                    <div class="sc-sub">Today · 2:00 PM</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ══ HOW IT WORKS ══════════════════════════════════════ -->
<section class="section" id="how">
    <div class="reveal"><div class="section-label">Simple Process</div></div>
    <div class="reveal reveal-delay-1">
        <div class="section-title">How VSMS Works</div>
        <p class="section-sub">From booking to completion in three straightforward steps — no hassle, no guesswork.</p>
    </div>

    <div class="steps-grid">
        <div class="step-card reveal reveal-delay-1">
            <div class="step-num">01</div>
            <div class="step-icon"><i class="fas fa-user-plus"></i></div>
            <h3>Create Your Account</h3>
            <p>Sign up as a customer or a certified mechanic. Fill in your details, select your role, and you're ready in under two minutes.</p>
        </div>
        <div class="step-card reveal reveal-delay-2">
            <div class="step-num">02</div>
            <div class="step-icon"><i class="fas fa-calendar-plus"></i></div>
            <h3>Book a Service</h3>
            <p>Browse available mechanics in your area, check their specialties and ratings, and book a service that fits your schedule.</p>
        </div>
        <div class="step-card reveal reveal-delay-3">
            <div class="step-num">03</div>
            <div class="step-icon"><i class="fas fa-check-double"></i></div>
            <h3>Get It Done</h3>
            <p>Your assigned mechanic arrives, completes the job, and you confirm — all tracked transparently through your dashboard.</p>
        </div>
    </div>
</section>

<!-- ══ SERVICES ══════════════════════════════════════════ -->
<section class="section section-dark" id="services">
    <div class="reveal"><div class="section-label" style="color:var(--amber);">What We Cover</div></div>
    <div class="reveal reveal-delay-1">
        <div class="section-title">All the Services You Need</div>
        <p class="section-sub">Our verified mechanics cover everything from quick fixes to full overhauls.</p>
    </div>

    <div class="services-grid">
        <?php
        $services = [
            ['fas fa-cogs',          'Engine Repair',       'Full diagnostics and engine work by certified specialists.'],
            ['fas fa-bolt',          'Electrical Systems',  'Wiring, batteries, alternators and full electrical diagnostics.'],
            ['fas fa-wind',          'Air Conditioning',    'AC recharge, compressor repair and cabin comfort restoration.'],
            ['fas fa-car-crash',     'Brake System',        'Pad replacements, rotor resurfacing and brake fluid flushes.'],
            ['fas fa-oil-can',       'Oil & Fluids',        'Oil changes, coolant flush and all fluid top-ups.'],
            ['fas fa-tire',          'Tires & Wheels',      'Rotation, balancing, alignment and flat tire repair.'],
            ['fas fa-thermometer-half','Cooling System',    'Radiator, water pump, thermostat and hose inspection.'],
            ['fas fa-tools',         'General Maintenance', 'Scheduled servicing, inspections and tune-ups.'],
        ];
        foreach ($services as $i => $s): $d = $i < 4 ? 'reveal-delay-' . ($i+1) : ''; ?>
        <div class="service-card reveal <?= $d ?>">
            <div class="service-icon"><i class="<?= $s[0] ?>"></i></div>
            <h3><?= $s[1] ?></h3>
            <p><?= $s[2] ?></p>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- ══ WHY US ════════════════════════════════════════════ -->
<section class="section section-alt" id="why">
    <div class="why-wrap">
        <div class="why-visual reveal">
            <div class="why-card-big wc1">
                <div class="wc-label">Mechanics on Platform</div>
                <div class="wc-val">2,400<span>+</span></div>
                <div class="wc-desc">All verified with background checks, certifications and live ratings.</div>
            </div>
            <div class="why-card-big wc2">
                <div class="wc-label">Satisfaction Rate</div>
                <div class="wc-val">98<span>%</span></div>
                <div class="wc-desc">Our customers consistently rate their experience as excellent or outstanding.</div>
            </div>
            <div class="floating-badge-why fb1">
                <i class="fas fa-shield-halved"></i>
                <div>
                    <div style="font-size:13px;font-weight:700;">Fully Insured</div>
                    <div style="font-size:11px;color:var(--smoke);">Every job is protected</div>
                </div>
            </div>
            <div class="floating-badge-why fb2">
                <i class="fas fa-star"></i>
                <div>
                    <div style="font-size:13px;font-weight:700;">Top Rated</div>
                    <div style="font-size:11px;opacity:.8;">4.9 / 5.0 stars</div>
                </div>
            </div>
        </div>

        <div>
            <div class="reveal"><div class="section-label">Why Choose Us</div></div>
            <div class="reveal reveal-delay-1">
                <div class="section-title">Built for Drivers<br>and Mechanics.</div>
                <p class="section-sub">VSMS was designed to make vehicle service transparent, affordable, and stress-free for everyone.</p>
            </div>
            <div class="why-points">
                <div class="why-point reveal reveal-delay-1">
                    <div class="wp-icon"><i class="fas fa-shield-check"></i></div>
                    <div class="wp-text">
                        <h4>Verified Professionals Only</h4>
                        <p>Every mechanic is background-checked and certified before joining our platform.</p>
                    </div>
                </div>
                <div class="why-point reveal reveal-delay-2">
                    <div class="wp-icon"><i class="fas fa-clock"></i></div>
                    <div class="wp-text">
                        <h4>Real-Time Job Tracking</h4>
                        <p>Monitor your service progress from booking to completion through your dashboard.</p>
                    </div>
                </div>
                <div class="why-point reveal reveal-delay-3">
                    <div class="wp-icon"><i class="fas fa-tags"></i></div>
                    <div class="wp-text">
                        <h4>Transparent Pricing</h4>
                        <p>No hidden fees. See quoted prices upfront and pay only when you're satisfied.</p>
                    </div>
                </div>
                <div class="why-point reveal reveal-delay-4">
                    <div class="wp-icon"><i class="fas fa-headset"></i></div>
                    <div class="wp-text">
                        <h4>Dedicated Support</h4>
                        <p>Our support team is available to help with any issue before, during, or after service.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ══ TESTIMONIALS ══════════════════════════════════════ -->
<section class="section" id="reviews">
    <div class="reveal"><div class="section-label">Testimonials</div></div>
    <div class="reveal reveal-delay-1">
        <div class="section-title">What Our Users Say</div>
        <p class="section-sub">Real stories from customers and mechanics using VSMS every day.</p>
    </div>

    <div class="testi-grid">
        <?php
        $testimonials = [
            ['MR','Marco R.','Customer','av1','★★★★★',
             '"Booked a brake job on a Saturday morning and the mechanic was there by noon. Transparent pricing, clean work. Will use again."'],
            ['SL','Sofia L.','Customer','av2','★★★★★',
             '"I was nervous finding a mechanic for my first car. VSMS made it so easy — I could see ratings and specialties before booking."'],
            ['JD','Jose D.','Mechanic','av3','★★★★★',
             '"As a mechanic, VSMS doubled my client base in the first month. The platform is clean and payouts are always on time."'],
            ['AC','Ana C.','Customer','av4','★★★★☆',
             '"Fast, professional, and affordable. Got my aircon fixed same day. The booking system is super intuitive."'],
            ['RP','Renz P.','Mechanic','av5','★★★★★',
             '"Love that I can showcase my specialties. Customers come in already knowing what I do, which means less back-and-forth."'],
            ['KM','Kristine M.','Customer','av6','★★★★★',
             '"The job tracker is my favorite feature. I knew exactly what was being done to my car at every step. Total peace of mind."'],
        ];
        foreach ($testimonials as $i => $t):
            $d = $i < 3 ? 'reveal-delay-' . ($i+1) : ''; ?>
        <div class="testi-card reveal <?= $d ?>">
            <div class="testi-stars"><?= $t[4] ?></div>
            <div class="testi-text"><?= $t[5] ?></div>
            <div class="testi-author">
                <div class="testi-avatar <?= $t[3] ?>"><?= $t[0] ?></div>
                <div>
                    <div class="testi-name"><?= $t[1] ?></div>
                    <div class="testi-role"><?= $t[2] ?></div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- ══ CTA BANNER ════════════════════════════════════════ -->
<section class="cta-banner">
    <div class="hero-grid"></div>
    <i class="fas fa-cog cta-gear1"></i>
    <i class="fas fa-cog cta-gear2"></i>
    <div class="cta-content reveal">
        <h2>Ready to get your<br>vehicle <span>serviced right?</span></h2>
        <p>Join thousands of drivers and mechanics already using VSMS.</p>
        <div class="cta-btns">
            <a href="auth/register.php" class="btn-primary">
                <i class="fas fa-user-plus"></i>
                <span>Create Free Account</span>
            </a>
            <a href="auth/login.php" class="btn-outline">
                <i class="fas fa-sign-in-alt"></i>
                <span>Sign In</span>
            </a>
        </div>
    </div>
</section>

<!-- ══ FOOTER ════════════════════════════════════════════ -->
<footer>
    <div class="footer-top">
        <div class="footer-brand">
            <a href="index.php" class="nav-logo">
                <div class="nav-logo-icon"><i class="fas fa-wrench"></i></div>
                <div class="nav-logo-name">Auto<span>Serve</span></div>
            </a>
            <p>Connecting drivers with certified mechanics for reliable, transparent, and affordable vehicle service.</p>
            <div class="footer-socials">
                <a href="#" class="social-btn"><i class="fab fa-facebook-f"></i></a>
                <a href="#" class="social-btn"><i class="fab fa-instagram"></i></a>
                <a href="#" class="social-btn"><i class="fab fa-twitter"></i></a>
                <a href="#" class="social-btn"><i class="fab fa-tiktok"></i></a>
            </div>
        </div>
        <div class="footer-col">
            <h4>Platform</h4>
            <ul>
                <li><a href="#how">How It Works</a></li>
                <li><a href="#services">Services</a></li>
                <li><a href="#why">Why VSMS</a></li>
                <li><a href="#reviews">Reviews</a></li>
            </ul>
        </div>
        <div class="footer-col">
            <h4>Account</h4>
            <ul>
                <li><a href="auth/register.php">Sign Up</a></li>
                <li><a href="auth/login.php">Sign In</a></li>
                <li><a href="auth/register.php?role=mechanic">Join as Mechanic</a></li>
                <li><a href="auth/forgot_password.php">Forgot Password</a></li>
            </ul>
        </div>
        <div class="footer-col">
            <h4>Support</h4>
            <ul>
                <li><a href="#">Help Center</a></li>
                <li><a href="#">Contact Us</a></li>
                <li><a href="#">Privacy Policy</a></li>
                <li><a href="#">Terms of Service</a></li>
            </ul>
        </div>
    </div>
    <div class="footer-bottom">
        <div>© 2025 <span>VSMS</span>. All rights reserved.</div>
        <div>Built with <span>♥</span> for drivers &amp; mechanics.</div>
    </div>
</footer>

<script>
    // ── Navbar scroll ──────────────────────────────────
    window.addEventListener('scroll', () => {
        document.getElementById('navbar').classList.toggle('scrolled', window.scrollY > 40);
    });

    // ── Hamburger ──────────────────────────────────────
    document.getElementById('hamburger').addEventListener('click', () => {
        document.getElementById('mobileMenu').classList.add('open');
    });
    document.getElementById('mobileClose').addEventListener('click', () => {
        document.getElementById('mobileMenu').classList.remove('open');
    });
    document.querySelectorAll('.mobile-menu a').forEach(a => {
        a.addEventListener('click', () => document.getElementById('mobileMenu').classList.remove('open'));
    });

    // ── Scroll reveal ──────────────────────────────────
    const revealEls = document.querySelectorAll('.reveal');
    const observer  = new IntersectionObserver((entries) => {
        entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('visible'); } });
    }, { threshold: 0.12 });
    revealEls.forEach(el => observer.observe(el));
</script>
</body>
</html>