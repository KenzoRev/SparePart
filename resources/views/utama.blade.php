<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>MotoParts | Sparepart Motor Terpercaya</title>
    <meta name="description" content="MotoParts - Sparepart motor original & aftermarket berkualitas, lengkap dan terpercaya untuk semua jenis motor">
    <meta name="keywords" content="sparepart motor, onderdil motor, aksesoris motor, sparepart original, bengkel motor">

    <!-- Favicons -->
    <link href="/assets/img/favicon.png" rel="icon">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Barlow+Condensed:wght@700;800;900&display=swap" rel="stylesheet">

    <!-- Vendor CSS -->
    <link href="/assets/vendor/aos/aos.css" rel="stylesheet">
    <link href="/assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="/assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="/assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
    <link href="/assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

    <style>
        /* ===== RESET & BASE ===== */
        *, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }
        :root {
            --orange: #FF6B00;
            --orange-light: #FF8C35;
            --orange-dark: #CC4800;
            --bg: #0C0C0F;
            --bg2: #111115;
            --bg3: #18181E;
            --bg4: #222228;
            --border: rgba(255,255,255,0.07);
            --border-bright: rgba(255,107,0,0.4);
            --text: #F0F0F5;
            --text-muted: #888895;
            --text-dim: #555560;
            --white: #ffffff;
            --grad-orange: linear-gradient(135deg, #FF6B00 0%, #FF3D00 100%);
            --grad-dark: linear-gradient(180deg, #0C0C0F 0%, #111115 100%);
            --glow-orange: 0 0 40px rgba(255,107,0,0.3);
            --glow-sm: 0 0 20px rgba(255,107,0,0.2);
            --radius: 16px;
            --radius-sm: 10px;
            --radius-lg: 24px;
            --trans: all 0.3s cubic-bezier(0.4,0,0.2,1);
            --trans-bounce: all 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        html { scroll-behavior: smooth; }
        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg);
            color: var(--text);
            overflow-x: hidden;
            line-height: 1.6;
        }
        a { text-decoration: none; color: inherit; transition: var(--trans); }
        img { max-width:100%; display:block; }
        section { position:relative; }

        /* ===== SCROLLBAR ===== */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: var(--bg2); }
        ::-webkit-scrollbar-thumb { background: var(--orange); border-radius: 99px; }

        /* ===== NOISE TEXTURE OVERLAY ===== */
        body::before {
            content: '';
            position: fixed; inset: 0;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)' opacity='0.03'/%3E%3C/svg%3E");
            pointer-events: none;
            z-index: 9999;
            opacity: 0.4;
        }

        /* ===== CURSOR GLOW ===== */
        .cursor-glow {
            position: fixed;
            width: 300px; height: 300px;
            background: radial-gradient(circle, rgba(255,107,0,0.08) 0%, transparent 70%);
            border-radius: 50%;
            pointer-events: none;
            transform: translate(-50%,-50%);
            z-index: 1;
            transition: 0.15s ease;
        }

        /* ===== BUTTONS ===== */
        .btn-orange {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 14px 32px;
            background: var(--grad-orange);
            color: white; font-weight: 700; font-size: 0.95rem;
            border: none; border-radius: var(--radius-sm);
            cursor: pointer; transition: var(--trans-bounce);
            position: relative; overflow: hidden;
            letter-spacing: 0.3px;
            box-shadow: 0 4px 20px rgba(255,107,0,0.35);
        }
        .btn-orange::after {
            content: '';
            position: absolute; inset: 0;
            background: linear-gradient(135deg, rgba(255,255,255,0.15) 0%, transparent 60%);
        }
        .btn-orange:hover {
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 8px 35px rgba(255,107,0,0.5);
            color: white;
        }
        .btn-ghost {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 13px 30px;
            background: transparent;
            color: var(--text); font-weight: 600; font-size: 0.95rem;
            border: 1.5px solid var(--border); border-radius: var(--radius-sm);
            cursor: pointer; transition: var(--trans);
        }
        .btn-ghost:hover {
            border-color: var(--orange);
            color: var(--orange);
            background: rgba(255,107,0,0.06);
            transform: translateY(-2px);
        }
        .btn-sm { padding: 9px 20px; font-size: 0.875rem; border-radius: 8px; }

        /* ===== HEADER / NAV ===== */
        #header {
            position: fixed; top: 0; left: 0; right: 0;
            z-index: 1000;
            padding: 0;
            transition: var(--trans);
        }
        .nav-inner {
            max-width: 1320px; margin: 0 auto;
            padding: 0 2rem;
            height: 72px;
            display: flex; align-items: center; justify-content: space-between;
            background: rgba(12,12,15,0.6);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            border-bottom: 1px solid var(--border);
            transition: var(--trans);
        }
        #header.scrolled .nav-inner {
            background: rgba(12,12,15,0.95);
            box-shadow: 0 4px 40px rgba(0,0,0,0.5);
        }
        .logo-text {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 2rem; font-weight: 900;
            letter-spacing: -0.5px;
            color: var(--white);
        }
        .logo-text span { color: var(--orange); }
        .logo-dot {
            display: inline-block; width: 8px; height: 8px;
            background: var(--orange); border-radius: 50%;
            margin-left: 2px; margin-bottom: 4px;
            animation: pulse-dot 2s ease-in-out infinite;
        }
        @keyframes pulse-dot {
            0%,100% { transform: scale(1); opacity:1; }
            50% { transform: scale(1.5); opacity:0.6; }
        }
        .nav-links { display: flex; align-items: center; gap: 2.5rem; list-style: none; }
        .nav-link {
            font-weight: 500; font-size: 0.9rem;
            color: var(--text-muted);
            position: relative; padding-bottom: 3px;
        }
        .nav-link::after {
            content: '';
            position: absolute; bottom: 0; left: 0;
            width: 0; height: 2px;
            background: var(--orange);
            border-radius: 99px;
            transition: width 0.3s ease;
        }
        .nav-link:hover, .nav-link.active { color: var(--white); }
        .nav-link:hover::after, .nav-link.active::after { width: 100%; }
        .nav-actions { display: flex; align-items: center; gap: 1rem; }

        /* Mobile menu toggle */
        .menu-toggle {
            display: none;
            background: none; border: none;
            color: var(--text); font-size: 1.4rem;
            cursor: pointer;
        }

        /* ===== HERO ===== */
        #hero {
            min-height: 100vh;
            display: flex; align-items: center;
            padding: 120px 0 80px;
            overflow: hidden;
            background: radial-gradient(ellipse 80% 60% at 50% -10%, rgba(255,107,0,0.12) 0%, transparent 70%),
                        var(--bg);
        }
        .hero-container {
            max-width: 1320px; margin: 0 auto;
            padding: 0 2rem;
            display: grid; grid-template-columns: 1fr 1fr;
            gap: 4rem; align-items: center;
        }
        .hero-tag {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 6px 16px;
            background: rgba(255,107,0,0.1);
            border: 1px solid rgba(255,107,0,0.3);
            border-radius: 99px;
            font-size: 0.8rem; font-weight: 600;
            color: var(--orange);
            letter-spacing: 1px; text-transform: uppercase;
            margin-bottom: 1.5rem;
        }
        .hero-tag i { font-size: 0.7rem; }
        .hero-title {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: clamp(3.5rem, 7vw, 6rem);
            font-weight: 900;
            line-height: 0.95;
            letter-spacing: -1px;
            color: var(--white);
            margin-bottom: 1.75rem;
        }
        .hero-title .highlight {
            background: var(--grad-orange);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .hero-title .line2 {
            display: block;
            color: var(--text-muted);
            font-size: 65%;
        }
        .hero-desc {
            font-size: 1.1rem;
            color: var(--text-muted);
            line-height: 1.75;
            margin-bottom: 2.5rem;
            max-width: 480px;
        }
        .hero-cta { display: flex; gap: 1rem; flex-wrap: wrap; margin-bottom: 3.5rem; }
        .hero-stats {
            display: flex; gap: 2.5rem;
            padding-top: 2rem;
            border-top: 1px solid var(--border);
        }
        .stat-num {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 2rem; font-weight: 900;
            color: var(--orange); line-height: 1;
        }
        .stat-lbl {
            font-size: 0.8rem; color: var(--text-dim);
            text-transform: uppercase; letter-spacing: 1px;
            margin-top: 4px;
        }

        /* Hero Visual Side */
        .hero-visual { position: relative; }
        .hero-card-main {
            background: var(--bg3);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            overflow: hidden;
            box-shadow: 0 40px 80px rgba(0,0,0,0.6), var(--glow-orange);
            position: relative;
            aspect-ratio: 4/3;
        }
        .hero-card-main img {
            width: 100%; height: 100%;
            object-fit: cover;
            filter: brightness(0.7) saturate(1.2);
        }
        .hero-card-main::after {
            content: '';
            position: absolute; inset: 0;
            background: linear-gradient(180deg, transparent 40%, rgba(12,12,15,0.9) 100%);
        }
        .hero-badge-float {
            position: absolute; z-index: 2;
            background: rgba(18,18,24,0.85);
            backdrop-filter: blur(16px);
            border: 1px solid var(--border);
            border-radius: var(--radius-sm);
            padding: 12px 18px;
            display: flex; align-items: center; gap: 12px;
            animation: badge-float 6s ease-in-out infinite;
        }
        .badge-top-right { top: 24px; right: 24px; }
        .badge-bottom-left { bottom: 24px; left: 24px; }
        @keyframes badge-float {
            0%,100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
        .badge-icon {
            width: 40px; height: 40px;
            background: var(--grad-orange);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.1rem; color: white;
            flex-shrink: 0;
        }
        .badge-label { font-size: 0.75rem; color: var(--text-muted); }
        .badge-value { font-size: 1rem; font-weight: 700; color: var(--white); }

        /* Orbit rings decoration */
        .orbit-ring {
            position: absolute;
            border-radius: 50%;
            border: 1px solid rgba(255,107,0,0.1);
            animation: orbit-rotate 20s linear infinite;
        }
        .orbit-1 { width: 400px; height: 400px; top: -100px; right: -100px; }
        .orbit-2 { width: 250px; height: 250px; top: -25px; right: -25px; animation-duration: 15s; animation-direction: reverse; }
        @keyframes orbit-rotate { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }

        /* ===== MARQUEE BRAND STRIP ===== */
        .brand-strip {
            padding: 1.5rem 0;
            background: var(--bg2);
            border-top: 1px solid var(--border);
            border-bottom: 1px solid var(--border);
            overflow: hidden;
        }
        .marquee-track {
            display: flex; gap: 3rem;
            animation: marquee 25s linear infinite;
            width: max-content;
        }
        .marquee-item {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 1.1rem; font-weight: 700;
            color: var(--text-dim);
            text-transform: uppercase;
            letter-spacing: 2px;
            white-space: nowrap;
            display: flex; align-items: center; gap: 1rem;
        }
        .marquee-item::before { content: '⬡'; color: var(--orange); font-size: 0.6rem; }
        @keyframes marquee { from { transform: translateX(0); } to { transform: translateX(-50%); } }

        /* ===== SECTION BASE ===== */
        .section-wrap {
            padding: 100px 0;
            max-width: 1320px; margin: 0 auto;
            padding-left: 2rem; padding-right: 2rem;
        }
        .section-label {
            font-size: 0.75rem; font-weight: 700;
            color: var(--orange);
            text-transform: uppercase; letter-spacing: 2px;
            display: flex; align-items: center; gap: 10px;
            margin-bottom: 1rem;
        }
        .section-label::before {
            content: '';
            display: block; width: 32px; height: 2px;
            background: var(--orange); border-radius: 99px;
        }
        .section-title {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: clamp(2.2rem, 4vw, 3.5rem);
            font-weight: 900; line-height: 1;
            letter-spacing: -0.5px;
            color: var(--white);
            margin-bottom: 1rem;
        }
        .section-subtitle {
            font-size: 1rem; color: var(--text-muted);
            max-width: 500px; line-height: 1.7;
        }
        .section-head { margin-bottom: 3.5rem; }

        /* ===== FILTER CHIPS ===== */
        .filter-row {
            display: flex; gap: 0.6rem; flex-wrap: wrap;
            margin-bottom: 2.5rem;
        }
        .chip {
            padding: 8px 20px;
            background: var(--bg3);
            border: 1px solid var(--border);
            border-radius: 99px;
            font-size: 0.85rem; font-weight: 600;
            color: var(--text-muted);
            cursor: pointer; transition: var(--trans);
        }
        .chip:hover { border-color: var(--orange); color: var(--orange); }
        .chip.active {
            background: var(--grad-orange);
            border-color: transparent;
            color: white;
            box-shadow: var(--glow-sm);
        }

        /* ===== PRODUCT CARDS ===== */
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(310px, 1fr));
            gap: 1.5rem;
        }
        .product-card {
            background: var(--bg3);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            overflow: hidden;
            transition: var(--trans-bounce);
            position: relative;
            display: flex; flex-direction: column;
        }
        .product-card:hover {
            border-color: var(--border-bright);
            transform: translateY(-8px);
            box-shadow: 0 24px 48px rgba(0,0,0,0.4), var(--glow-sm);
        }
        .product-card::before {
            content: '';
            position: absolute; top: 0; left: 0; right: 0;
            height: 3px;
            background: var(--grad-orange);
            opacity: 0; transition: opacity 0.3s;
        }
        .product-card:hover::before { opacity: 1; }
        .product-img {
            position: relative;
            height: 220px; overflow: hidden;
            background: var(--bg4);
        }
        .product-img img {
            width: 100%; height: 100%;
            object-fit: cover;
            transition: transform 0.6s cubic-bezier(0.4,0,0.2,1);
        }
        .product-card:hover .product-img img { transform: scale(1.08); }
        .product-img-overlay {
            position: absolute; inset: 0;
            background: linear-gradient(180deg, transparent 40%, rgba(12,12,15,0.8) 100%);
        }
        .product-badge-new {
            position: absolute; top: 14px; right: 14px;
            background: var(--orange);
            color: white; font-size: 0.7rem; font-weight: 800;
            padding: 4px 12px; border-radius: 99px;
            letter-spacing: 1px; text-transform: uppercase;
            box-shadow: var(--glow-sm);
        }
        .product-body {
            padding: 1.25rem 1.5rem 1.5rem;
            flex-grow: 1; display: flex; flex-direction: column;
        }
        .product-cat {
            font-size: 0.72rem; font-weight: 700;
            color: var(--orange); text-transform: uppercase;
            letter-spacing: 1.5px; margin-bottom: 6px;
        }
        .product-name {
            font-size: 1.05rem; font-weight: 700;
            color: var(--white); margin-bottom: 6px;
            line-height: 1.3;
        }
        .product-desc {
            font-size: 0.85rem; color: var(--text-dim);
            margin-bottom: 1rem; flex-grow: 1;
            line-height: 1.5;
        }
        .product-footer {
            display: flex; align-items: center;
            justify-content: space-between;
            padding-top: 1rem;
            border-top: 1px solid var(--border);
        }
        .product-price {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 1.5rem; font-weight: 900;
            color: var(--orange); line-height: 1;
        }
        .product-price small {
            font-family: 'Inter', sans-serif;
            font-size: 0.75rem; font-weight: 400;
            color: var(--text-dim); display: block;
        }

        /* ===== WHY US SECTION ===== */
        #why {
            background: var(--bg2);
            border-top: 1px solid var(--border);
            border-bottom: 1px solid var(--border);
        }
        .why-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 1.5rem;
        }
        .why-card {
            background: var(--bg3);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 2rem;
            transition: var(--trans);
            position: relative; overflow: hidden;
        }
        .why-card::before {
            content: '';
            position: absolute; bottom: 0; left: 0; right: 0;
            height: 2px; background: var(--grad-orange);
            transform: scaleX(0); transition: transform 0.4s ease;
            transform-origin: left;
        }
        .why-card:hover { border-color: var(--border-bright); transform: translateY(-4px); }
        .why-card:hover::before { transform: scaleX(1); }
        .why-icon {
            width: 56px; height: 56px;
            background: rgba(255,107,0,0.1);
            border: 1px solid rgba(255,107,0,0.2);
            border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.4rem; color: var(--orange);
            margin-bottom: 1.25rem;
        }
        .why-title {
            font-size: 1.05rem; font-weight: 700;
            color: var(--white); margin-bottom: 0.6rem;
        }
        .why-desc { font-size: 0.875rem; color: var(--text-muted); line-height: 1.6; }

        /* ===== FOOTER ===== */
        #footer {
            background: var(--bg2);
            border-top: 1px solid var(--border);
            padding: 5rem 0 2rem;
        }
        .footer-inner {
            max-width: 1320px; margin: 0 auto;
            padding: 0 2rem;
        }
        .footer-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 3rem;
            margin-bottom: 4rem;
        }
        .footer-brand-desc {
            font-size: 0.9rem; color: var(--text-muted);
            line-height: 1.7; margin: 1.25rem 0 1.75rem;
        }
        .footer-socials { display: flex; gap: 0.75rem; }
        .social-btn {
            width: 38px; height: 38px;
            background: var(--bg3);
            border: 1px solid var(--border);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            color: var(--text-muted); font-size: 1rem;
            transition: var(--trans);
        }
        .social-btn:hover {
            background: var(--orange);
            border-color: var(--orange);
            color: white; transform: translateY(-3px);
        }
        .footer-heading {
            font-size: 0.8rem; font-weight: 700;
            color: var(--white); text-transform: uppercase;
            letter-spacing: 1.5px; margin-bottom: 1.5rem;
        }
        .footer-links { list-style: none; }
        .footer-links li { margin-bottom: 0.75rem; }
        .footer-links a {
            font-size: 0.875rem; color: var(--text-muted);
            display: flex; align-items: center; gap: 6px;
            transition: var(--trans);
        }
        .footer-links a::before {
            content: '→'; color: var(--orange);
            font-size: 0.75rem; opacity: 0;
            transform: translateX(-8px);
            transition: var(--trans);
        }
        .footer-links a:hover { color: var(--orange); padding-left: 6px; }
        .footer-links a:hover::before { opacity: 1; transform: translateX(0); }
        .footer-bottom {
            padding-top: 2rem;
            border-top: 1px solid var(--border);
            display: flex; justify-content: space-between;
            align-items: center; flex-wrap: wrap; gap: 1rem;
        }
        .footer-copy { font-size: 0.8rem; color: var(--text-dim); }

        /* ===== BACK TO TOP ===== */
        .back-top {
            position: fixed; bottom: 2rem; right: 2rem;
            width: 46px; height: 46px;
            background: var(--grad-orange);
            color: white; border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.1rem;
            opacity: 0; visibility: hidden;
            transform: translateY(16px);
            transition: var(--trans);
            z-index: 999;
            box-shadow: var(--glow-sm);
        }
        .back-top.show { opacity: 1; visibility: visible; transform: translateY(0); }
        .back-top:hover { transform: translateY(-4px); box-shadow: var(--glow-orange); color: white; }

        /* ===== MODAL ===== */
        .modal-content {
            background: var(--bg3);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            overflow: hidden;
            box-shadow: 0 40px 80px rgba(0,0,0,0.8);
        }
        .modal-header {
            background: linear-gradient(135deg, rgba(255,107,0,0.15) 0%, transparent 100%);
            border-bottom: 1px solid var(--border);
            padding: 1.5rem 2rem;
        }
        .modal-title { font-weight: 700; color: var(--white); font-size: 1.15rem; }
        .modal-body { padding: 2rem; background: var(--bg3); color: var(--text); }
        .btn-close { filter: invert(1) brightness(0.6); }
        .modal-body label { color: var(--text-muted); font-size: 0.875rem; font-weight: 600; }
        .modal-body .form-control {
            background: var(--bg4); border: 1px solid var(--border);
            color: var(--white); border-radius: 10px;
        }
        .modal-body .form-control:focus {
            background: var(--bg4); border-color: var(--orange);
            color: var(--white); box-shadow: 0 0 0 3px rgba(255,107,0,0.15);
        }
        .modal-body .btn-outline-secondary {
            background: var(--bg4); border-color: var(--border); color: var(--text);
        }
        .modal-body .form-text { color: var(--text-dim); font-size: 0.8rem; }

        /* ===== ANIMATIONS ===== */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeInRight {
            from { opacity: 0; transform: translateX(-30px); }
            to { opacity: 1; transform: translateX(0); }
        }
        .anim-1 { animation: fadeInUp 0.7s ease forwards; }
        .anim-2 { animation: fadeInUp 0.7s 0.15s ease both; }
        .anim-3 { animation: fadeInUp 0.7s 0.3s ease both; }
        .anim-4 { animation: fadeInUp 0.7s 0.45s ease both; }
        .anim-5 { animation: fadeInUp 0.7s 0.6s ease both; }

        /* ===== GLOW LINE ===== */
        .glow-line {
            display: block; width: 60px; height: 3px;
            background: var(--grad-orange);
            border-radius: 99px;
            margin-bottom: 1rem;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 1024px) {
            .hero-container { grid-template-columns: 1fr; gap: 3rem; }
            .hero-visual { display: none; }
            .footer-grid { grid-template-columns: 1fr 1fr; }
        }
        @media (max-width: 768px) {
            .nav-links, .nav-actions { display: none; }
            .menu-toggle { display: block; }
            .hero-stats { gap: 1.5rem; }
            .footer-grid { grid-template-columns: 1fr; gap: 2rem; }
            .footer-bottom { flex-direction: column; text-align: center; }
        }
    </style>
</head>

<body>
    <!-- Cursor Glow -->
    <div class="cursor-glow" id="cursor-glow"></div>

    <!-- ===== HEADER ===== -->
    <header id="header">
        <div class="nav-inner">
            <a href="/" class="logo-text">Moto<span>Parts</span><span class="logo-dot"></span></a>

            <ul class="nav-links">
                <li><a class="nav-link active" href="#hero">Beranda</a></li>
                <li><a class="nav-link" href="#produk">Produk</a></li>
                <li><a class="nav-link" href="#why">Keunggulan</a></li>
            </ul>

            <div class="nav-actions">
                @if (!Auth::check())
                    <a href="/admin" class="btn-ghost btn-sm">Login</a>
                    <a href="/register" class="btn-orange btn-sm">Daftar</a>
                @else
                    <div class="dropdown">
                        <a class="btn-ghost btn-sm dropdown-toggle d-flex align-items-center gap-2" href="#"
                            role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle"></i>
                            <span>{{ Auth::user()->email }}</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" style="background:var(--bg3);border:1px solid var(--border);border-radius:12px;min-width:220px;">
                            <li class="px-3 py-2">
                                <div style="color:var(--text-muted);font-size:0.8rem;">
                                    <i class="bi bi-star-fill text-warning me-1"></i>Level: {{ Auth::user()->role }}
                                </div>
                            </li>
                            <li><hr class="dropdown-divider" style="border-color:var(--border);"></li>
                            <li><a class="dropdown-item" href="/admin" style="color:var(--text);"><i class="bi bi-speedometer2 me-2" style="color:var(--orange)"></i>Dashboard</a></li>
                            <li><a class="dropdown-item" href="/admin/pembelians" style="color:var(--text);"><i class="bi bi-bag me-2" style="color:var(--orange)"></i>Pesanan Saya</a></li>
                            <li><hr class="dropdown-divider" style="border-color:var(--border);"></li>
                            <li>
                                <form method="post" action="{{ route('logout') }}" class="px-3 py-1">
                                    @csrf
                                    <button class="btn btn-sm w-100" type="submit"
                                        style="background:rgba(255,60,60,0.1);border:1px solid rgba(255,60,60,0.3);color:#ff6b6b;">
                                        <i class="bi bi-box-arrow-right me-2"></i>Keluar
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @endif
            </div>

            <button class="menu-toggle" id="menu-toggle">
                <i class="bi bi-list"></i>
            </button>
        </div>
    </header>

    <!-- ===== HERO ===== -->
    <section id="hero">
        <div class="hero-container">
            <!-- Left -->
            <div>
                <div class="hero-tag anim-1">
                    <i class="bi bi-circle-fill"></i> Toko Sparepart Terpercaya
                </div>
                <h1 class="hero-title anim-2">
                    <span class="highlight">SPARE</span>PART<br>
                    <span class="highlight">MOTOR</span><br>
                    <span class="line2">Lengkap & Bergaransi</span>
                </h1>
                <p class="hero-desc anim-3">
                    Ribuan pilihan sparepart motor original dan aftermarket premium untuk semua merek dan tipe motor. Kualitas terjamin, harga bersaing.
                </p>
                <div class="hero-cta anim-4">
                    <a href="#produk" class="btn-orange">
                        <i class="bi bi-grid-fill"></i> Lihat Katalog
                    </a>
                    <a href="#why" class="btn-ghost">
                        <i class="bi bi-shield-check"></i> Keunggulan Kami
                    </a>
                </div>
                <div class="hero-stats anim-5">
                    <div>
                        <div class="stat-num">5000+</div>
                        <div class="stat-lbl">Jenis Produk</div>
                    </div>
                    <div>
                        <div class="stat-num">1200+</div>
                        <div class="stat-lbl">Pelanggan Puas</div>
                    </div>
                    <div>
                        <div class="stat-num">24/7</div>
                        <div class="stat-lbl">Layanan</div>
                    </div>
                </div>
            </div>

            <!-- Right Visual -->
            <div class="hero-visual" data-aos="fade-left" data-aos-duration="1000">
                <div style="position:relative;">
                    <div class="orbit-ring orbit-1"></div>
                    <div class="orbit-ring orbit-2"></div>
                    <div class="hero-card-main">
                        <img src="https://images.unsplash.com/photo-1558618666-fcd25c85cd64?ixlib=rb-4.0.3&auto=format&fit=crop&w=900&q=80"
                            alt="Sparepart Motor">
                    </div>
                    <!-- Float badges -->
                    <div class="hero-badge-float badge-top-right">
                        <div class="badge-icon"><i class="bi bi-patch-check-fill"></i></div>
                        <div>
                            <div class="badge-label">Status Produk</div>
                            <div class="badge-value">100% Original</div>
                        </div>
                    </div>
                    <div class="hero-badge-float badge-bottom-left" style="animation-delay:-3s;">
                        <div class="badge-icon"><i class="bi bi-truck"></i></div>
                        <div>
                            <div class="badge-label">Pengiriman</div>
                            <div class="badge-value">Same-Day Delivery</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== BRAND STRIP ===== -->
    <div class="brand-strip">
        <div class="marquee-track" id="marquee-track">
            <span class="marquee-item">Honda</span>
            <span class="marquee-item">Yamaha</span>
            <span class="marquee-item">Suzuki</span>
            <span class="marquee-item">Kawasaki</span>
            <span class="marquee-item">TVS</span>
            <span class="marquee-item">Vespa</span>
            <span class="marquee-item">KTM</span>
            <span class="marquee-item">Bajaj</span>
            <span class="marquee-item">Royal Enfield</span>
            <span class="marquee-item">Ducati</span>
            <span class="marquee-item">Honda</span>
            <span class="marquee-item">Yamaha</span>
            <span class="marquee-item">Suzuki</span>
            <span class="marquee-item">Kawasaki</span>
            <span class="marquee-item">TVS</span>
            <span class="marquee-item">Vespa</span>
            <span class="marquee-item">KTM</span>
            <span class="marquee-item">Bajaj</span>
            <span class="marquee-item">Royal Enfield</span>
            <span class="marquee-item">Ducati</span>
        </div>
    </div>

    <!-- ===== PRODUCTS ===== -->
    <section id="produk">
        <div class="section-wrap">
            <div class="section-head" data-aos="fade-up">
                <div class="section-label">Katalog</div>
                <h2 class="section-title">Pilihan Sparepart Motor</h2>
                <p class="section-subtitle">Temukan ribuan pilihan sparepart original & aftermarket untuk semua merek motor favoritmu.</p>
            </div>

            <!-- Filter -->
            <div class="filter-row" data-aos="fade-up" data-aos-delay="100">
                <button class="chip active" data-filter="all">Semua Produk</button>
                @foreach ($produk as $p)
                    <button class="chip" data-filter=".{{ $p->nama }}">{{ $p->nama }}</button>
                @endforeach
                <button class="chip" data-filter=".new">Terbaru</button>
                <button class="chip" data-filter=".bestseller">Terlaris</button>
            </div>

            <!-- Grid -->
            <div class="products-grid">
                @foreach ($produk as $p)
                    <div class="product-card" data-aos="fade-up" data-aos-delay="{{ ($loop->index % 3) * 100 }}" data-category="{{ $p->nama }}">
                        <div class="product-img">
                            <img src="storage/{{ $p->image }}" alt="{{ $p->nama }}" loading="lazy">
                            <div class="product-img-overlay"></div>
                            @if ($loop->iteration <= 3)
                                <div class="product-badge-new">Baru</div>
                            @endif
                        </div>
                        <div class="product-body">
                            <div class="product-cat">{{ $p->jenis }}</div>
                            <div class="product-name">{{ $p->nama }}</div>
                            <div class="product-desc">{{ $p->tipe }}</div>
                            <div class="product-footer">
                                <div>
                                    <div class="product-price">
                                        Rp{{ number_format($p->harga, 0, ',', '.') }}
                                    </div>
                                    <small style="color:var(--text-dim);font-size:0.75rem;">/pcs</small>
                                </div>
                                @if (Auth::check() && Auth::user()->role == 'Guest')
                                    <button type="button" class="btn-orange btn-sm" data-bs-toggle="modal"
                                        data-bs-target="#ModalTambahpembelian{{ $p->kode }}">
                                        <i class="bi bi-cart-plus"></i> Beli
                                    </button>
                                @else
                                    <a href="/admin" class="btn-ghost btn-sm">
                                        <i class="bi bi-lock"></i> Login
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Purchase Modal -->
                    <div class="modal fade" id="ModalTambahpembelian{{ $p->kode }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title"><i class="bi bi-cart3 me-2" style="color:var(--orange)"></i>Beli {{ $p->nama }}</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="row g-3">
                                        <div class="col-md-5">
                                            <img src="storage/{{ $p->image }}" alt="{{ $p->nama }}"
                                                class="img-fluid" style="border-radius:12px;width:100%;height:180px;object-fit:cover;">
                                        </div>
                                        <div class="col-md-7">
                                            <h5 style="color:var(--white);font-weight:700;">{{ $p->nama }}</h5>
                                            <p style="color:var(--text-muted);font-size:0.875rem;">{{ $p->tipe }}</p>
                                            <div style="margin-bottom:1rem;">
                                                <div style="display:flex;align-items:center;gap:8px;margin-bottom:6px;font-size:0.875rem;">
                                                    <i class="bi bi-tag" style="color:var(--orange)"></i>
                                                    <span style="color:var(--text-muted)">Tipe: {{ $p->jenis }}</span>
                                                </div>
                                                <div style="display:flex;align-items:center;gap:8px;margin-bottom:6px;font-size:0.875rem;">
                                                    <i class="bi bi-currency-exchange" style="color:var(--orange)"></i>
                                                    <span style="color:var(--text-muted)">Harga: Rp{{ number_format($p->harga, 0, ',', '.') }}</span>
                                                </div>
                                                <div style="display:flex;align-items:center;gap:8px;font-size:0.875rem;">
                                                    <i class="bi bi-box" style="color:var(--orange)"></i>
                                                    <span style="color:var(--text-muted)">Stok: {{ $p->stok }} pcs</span>
                                                </div>
                                            </div>
                                            <form action="/pembelian/storeinput" method="post">
                                                @csrf
                                                <input type="hidden" name="kodeproduk" value="{{ $p->id }}">
                                                <input type="hidden" name="harga" value="{{ $p->harga }}">
                                                <div class="mb-3">
                                                    <label for="quantity{{ $p->kode }}" class="form-label">Jumlah</label>
                                                    <div class="input-group">
                                                        <button type="button" class="btn btn-sm btn-outline-secondary" onclick="decreaseQuantity('{{ $p->kode }}')">−</button>
                                                        <input type="number" id="quantity{{ $p->kode }}"
                                                            name="banyak" value="1" min="1"
                                                            max="{{ $p->stok }}"
                                                            class="form-control text-center" required>
                                                        <button type="button" class="btn btn-sm btn-outline-secondary" onclick="increaseQuantity('{{ $p->kode }}', {{ $p->stok }})">+</button>
                                                    </div>
                                                    <div class="form-text">Stok tersedia: {{ $p->stok }} pcs</div>
                                                </div>
                                                <div class="d-grid gap-2">
                                                    <button type="submit" class="btn-orange" style="width:100%;justify-content:center;">
                                                        <i class="bi bi-cart-check"></i>
                                                        Tambah ke Keranjang — Rp<span id="totalPrice{{ $p->kode }}">{{ number_format($p->harga, 0, ',', '.') }}</span>
                                                    </button>
                                                    <button type="button" class="btn-ghost" data-bs-dismiss="modal" style="width:100%;justify-content:center;">
                                                        Lanjut Belanja
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- ===== WHY US ===== -->
    <section id="why">
        <div class="section-wrap">
            <div class="section-head" data-aos="fade-up">
                <div class="section-label">Keunggulan</div>
                <h2 class="section-title">Mengapa Pilih MotoParts?</h2>
                <p class="section-subtitle">Kami berkomitmen memberikan pengalaman belanja sparepart motor yang terpercaya dan memuaskan.</p>
            </div>
            <div class="why-grid">
                <div class="why-card" data-aos="fade-up" data-aos-delay="0">
                    <div class="why-icon"><i class="bi bi-patch-check-fill"></i></div>
                    <div class="why-title">Produk Bergaransi</div>
                    <p class="why-desc">Semua produk 100% bergaransi resmi. Sparepart original dan aftermarket dari distributor terpercaya.</p>
                </div>
                <div class="why-card" data-aos="fade-up" data-aos-delay="100">
                    <div class="why-icon"><i class="bi bi-lightning-charge-fill"></i></div>
                    <div class="why-title">Pengiriman Kilat</div>
                    <p class="why-desc">Same-day delivery untuk pembelian sebelum jam 13.00. Dikemas aman, terlacak real-time.</p>
                </div>
                <div class="why-card" data-aos="fade-up" data-aos-delay="200">
                    <div class="why-icon"><i class="bi bi-wrench-adjustable-circle-fill"></i></div>
                    <div class="why-title">Konsultasi Mekanik</div>
                    <p class="why-desc">Tim mekanik berpengalaman siap membantu Anda memilih sparepart yang tepat untuk motor Anda.</p>
                </div>
                <div class="why-card" data-aos="fade-up" data-aos-delay="300">
                    <div class="why-icon"><i class="bi bi-headset"></i></div>
                    <div class="why-title">Layanan 24/7</div>
                    <p class="why-desc">Customer service aktif 24 jam siap menjawab setiap pertanyaan dan memproses pesanan Anda.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== FOOTER ===== -->
    <footer id="footer">
        <div class="footer-inner">
            <div class="footer-grid">
                <div>
                    <a href="/" class="logo-text" style="font-size:1.6rem;">Moto<span>Parts</span><span class="logo-dot"></span></a>
                    <p class="footer-brand-desc">
                        Toko sparepart motor terpercaya. Menyediakan ribuan jenis onderdil original & aftermarket berkualitas untuk semua merek dan tipe motor Indonesia.
                    </p>
                    <div class="footer-socials">
                        <a href="#" class="social-btn"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="social-btn"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="social-btn"><i class="bi bi-whatsapp"></i></a>
                        <a href="#" class="social-btn"><i class="bi bi-tiktok"></i></a>
                    </div>
                </div>
                <div>
                    <div class="footer-heading">Navigasi</div>
                    <ul class="footer-links">
                        <li><a href="#hero">Beranda</a></li>
                        <li><a href="#produk">Produk</a></li>
                        <li><a href="#why">Keunggulan</a></li>
                        <li><a href="#">Tentang Kami</a></li>
                    </ul>
                </div>
                <div>
                    <div class="footer-heading">Bantuan</div>
                    <ul class="footer-links">
                        <li><a href="#">FAQ</a></li>
                        <li><a href="#">Cara Pemesanan</a></li>
                        <li><a href="#">Kebijakan Retur</a></li>
                        <li><a href="#">Kebijakan Privasi</a></li>
                    </ul>
                </div>
                <div>
                    <div class="footer-heading">Kontak</div>
                    <ul class="footer-links">
                        <li><a href="#"><i class="bi bi-geo-alt" style="color:var(--orange)"></i> Jl. Ahmad Yani No.88, Jakarta</a></li>
                        <li><a href="tel:+6281234567890"><i class="bi bi-telephone" style="color:var(--orange)"></i> +62 812-3456-7890</a></li>
                        <li><a href="mailto:info@motoparts.id"><i class="bi bi-envelope" style="color:var(--orange)"></i> info@motoparts.id</a></li>
                        <li><a href="#"><i class="bi bi-clock" style="color:var(--orange)"></i> Sen–Sab: 08.00–21.00 WIB</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <div class="footer-copy">&copy; 2024 MotoParts. Hak Cipta Dilindungi. Dibuat oleh RPL Tamsis 2 Team</div>
                <div style="display:flex;gap:0.5rem;align-items:center;">
                    <img src="https://img.icons8.com/color/48/000000/visa.png" alt="Visa" height="22">
                    <img src="https://img.icons8.com/color/48/000000/mastercard.png" alt="Mastercard" height="22">
                    <img src="https://img.icons8.com/color/48/000000/paypal.png" alt="PayPal" height="22">
                </div>
            </div>
        </div>
    </footer>

    <!-- Back to Top -->
    <a href="#hero" class="back-top" id="backTop"><i class="bi bi-chevron-up"></i></a>

    <!-- Vendor JS -->
    <script src="/assets/vendor/aos/aos.js"></script>
    <script src="/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <script>
        // ===== AOS Init =====
        AOS.init({ duration: 700, once: true, offset: 80, easing: 'ease-out-cubic' });

        // ===== Header Scroll =====
        const header = document.getElementById('header');
        const backTop = document.getElementById('backTop');
        window.addEventListener('scroll', () => {
            header.classList.toggle('scrolled', window.scrollY > 80);
            backTop.classList.toggle('show', window.scrollY > 300);
        });

        // ===== Cursor Glow =====
        const cursorGlow = document.getElementById('cursor-glow');
        document.addEventListener('mousemove', (e) => {
            cursorGlow.style.left = e.clientX + 'px';
            cursorGlow.style.top = e.clientY + 'px';
        });

        // ===== Filter Products =====
        const chips = document.querySelectorAll('.chip');
        const cards = document.querySelectorAll('.product-card');
        chips.forEach(chip => {
            chip.addEventListener('click', function() {
                chips.forEach(c => c.classList.remove('active'));
                this.classList.add('active');
                const f = this.dataset.filter;
                cards.forEach(card => {
                    const show = f === 'all' || card.dataset.category === f.replace('.','');
                    card.style.display = show ? 'flex' : 'none';
                    if (show) card.style.animation = 'fadeInUp 0.4s ease forwards';
                });
            });
        });

        // ===== Quantity Helpers =====
        function increaseQuantity(kode, max) {
            const inp = document.getElementById('quantity' + kode);
            const val = parseInt(inp.value) || 1;
            if (val < max) {
                inp.value = val + 1;
                updatePrice(kode);
            }
        }
        function decreaseQuantity(kode) {
            const inp = document.getElementById('quantity' + kode);
            const val = parseInt(inp.value) || 1;
            if (val > 1) {
                inp.value = val - 1;
                updatePrice(kode);
            }
        }

        // Update total price in modal - set up on quantity change
        document.querySelectorAll('input[name="banyak"]').forEach(inp => {
            inp.addEventListener('input', function() {
                const kode = this.id.replace('quantity', '');
                updatePrice(kode);
            });
        });

        function updatePrice(kode) {
            const inp = document.getElementById('quantity' + kode);
            const totalEl = document.getElementById('totalPrice' + kode);
            if (!inp || !totalEl) return;
            const hidden = inp.closest('form').querySelector('input[name="harga"]');
            if (!hidden) return;
            const harga = parseInt(hidden.value);
            const qty = parseInt(inp.value) || 1;
            totalEl.textContent = new Intl.NumberFormat('id-ID').format(harga * qty);
        }

        // ===== Smooth Nav Links =====
        document.querySelectorAll('a[href^="#"]').forEach(a => {
            a.addEventListener('click', function(e) {
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    e.preventDefault();
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        });

        // ===== Active Nav on scroll =====
        const sections = document.querySelectorAll('section[id]');
        const navLinks = document.querySelectorAll('.nav-link');
        window.addEventListener('scroll', () => {
            let current = '';
            sections.forEach(s => {
                if (window.scrollY >= s.offsetTop - 120) current = s.id;
            });
            navLinks.forEach(link => {
                link.classList.toggle('active', link.getAttribute('href') === '#' + current);
            });
        });
    </script>
</body>
</html>
