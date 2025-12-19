@extends('layouts.app')

@section('title', __('Tim Kami') . ' - LPK Cahaya Tanu Sudrajat')

@section('content')
<div class="team-page">
<!-- Desktop Hero -->
<div class="hero-wrapper">
    <div class="hero-bg"></div>
</div>

<!-- Mobile Hero -->
<div class="mobile-hero">
    <img src="{{ asset('assets/image/12.jpg') }}" alt="Hero Image">
</div>

<!-- Desktop Breadcrumb -->
<div class="breadcrumb fade-in">
    <div class="breadcrumb-item">
        <div class="breadcrumb-dot"></div>
        <span>Home / Tim Kami</span>
    </div>
    <div class="breadcrumb-title">
        <span class="highlight">LPK Cahaya Tanu Sudrajat</span> Trusted Partner For Study & Career In Japan
    </div>
    <button class="breadcrumb-btn" onclick="window.location.href='{{ route('contact.show') }}'">
        <i class="fas fa-phone"></i> Kontak Kami
    </button>
</div>

<!-- Mobile Breadcrumb -->
<div class="mobile-breadcrumb fade-in">
    <div class="mobile-breadcrumb-item">
        <div class="mobile-breadcrumb-dot"></div>
        <span>Home / Tim Kami</span>
    </div>
    <div class="mobile-breadcrumb-title">
        <span class="highlight">LPK Cahaya Tanu Sudrajat</span> Trusted Partner For Study & Career In Japan
    </div>
    <button class="mobile-breadcrumb-btn" onclick="window.location.href='{{ route('contact.show') }}'">
        <i class="fas fa-phone"></i> Kontak Kami
    </button>
</div>

    <!-- Content Section -->
    <section class="team-content" style="padding: 80px 0;">
        <div class="container">
            <div class="team-wrapper" style="display: flex; gap: 50px; align-items: flex-start; flex-wrap: wrap;">
                
                <!-- Left Column: Image -->
                <div class="team-image-col fade-in" style="flex: 1; min-width: 300px; text-align: center;">
                    <div class="image-frame" style="position: relative; display: inline-block; padding: 15px; border: 2px solid #ee2312; border-radius: 20px;">
                        <img src="{{ asset('assets/image/13.png') }}" alt="{{ __('Tim Kami') }}" style="width: 100%; max-width: 400px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.15);">
                    </div>
                    <div style="margin-top: 20px;">
                        <h3 style="font-size: 24px; font-weight: 700; color: #333;">Nama Pimpinan</h3>
                        <p style="color: #666; font-weight: 500;">Directur Utama</p>
                    </div>
                </div>

                <!-- Right Column: Description -->
                <div class="team-desc-col fade-in fade-in-delay-1" style="flex: 1.5; min-width: 300px;">
                    <h2 style="font-size: 2rem; color: #ee2312; margin-bottom: 30px; position: relative; padding-bottom: 15px;">
                        {{ __('Visi & Misi') }}
                        <span style="position: absolute; bottom: 0; left: 0; width: 60px; height: 3px; background: #ee2312;"></span>
                    </h2>

                    <div class="content-text" style="color: #555; line-height: 1.8; font-size: 16px;">
                        <p style="margin-bottom: 20px;">
                            {{ __('Kami berdedikasi untuk memberikan pelatihan terbaik bagi putra-putri bangsa yang ingin berkarir di Jepang.') }}
                        </p>

                        <h4 style="font-weight: 700; color: #333; margin-bottom: 15px;">{{ __('Visi') }}</h4>
                        <p style="margin-bottom: 25px; padding-left: 20px; border-left: 3px solid #ee2312;">
                            {{ __('Menjadi lembaga pelatihan kerja terdepan yang menghasilkan tenaga kerja profesional, berintegritas, dan mampu bersaing di tingkat global, khususnya di Jepang.') }}
                        </p>

                        <h4 style="font-weight: 700; color: #333; margin-bottom: 15px;">{{ __('Misi') }}</h4>
                        <ul style="list-style: none; padding: 0;">
                            <li style="margin-bottom: 15px; display: flex; gap: 10px;">
                                <i class="fas fa-check-circle" style="color: #ee2312; margin-top: 5px;"></i>
                                <span>{{ __('Memberikan pelatihan bahasa dan budaya Jepang secara intensif dan berkualitas.') }}</span>
                            </li>
                            <li style="margin-bottom: 15px; display: flex; gap: 10px;">
                                <i class="fas fa-check-circle" style="color: #ee2312; margin-top: 5px;"></i>
                                <span>{{ __('Membangun karakter disiplin, jujur, dan bertanggung jawab.') }}</span>
                            </li>
                            <li style="margin-bottom: 15px; display: flex; gap: 10px;">
                                <i class="fas fa-check-circle" style="color: #ee2312; margin-top: 5px;"></i>
                                <span>{{ __('Menjalin kerjasama yang kuat dengan perusahaan penerima di Jepang.') }}</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<style>

            /* --- RESET & GLOBAL --- */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: white;
            color: #3c3c3c;
            overflow-x: hidden;
        }

        :root {
            --primary-red: #ee2312;
            --hover-red: #ca1d28;
            --light-gray: #f6f6f6;
            --text-gray: #767676;
            --footer-dark: #1E1E1E;
            --footer-darker: #111111;
        }

        .container {
            max-width: 1440px;
            margin: 0 auto;
            background: white;
            position: relative;
        }

        /* --- COMPONENTS --- */
        .btn-primary {
            background: var(--primary-red);
            color: white;
            font-weight: 600;
            font-size: 14px;
            border: none;
            border-radius: 7px;
            cursor: pointer;
            padding: 12px 24px;
            transition: all 0.3s ease;
            display: inline-block;
            text-align: center;
        }

        .btn-primary:hover {
            background: var(--hover-red);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(238, 35, 18, 0.3);
        }

        /* Back To Top Button */
        .back-to-top {
            position: fixed;
            bottom: 110px; /* Di atas tombol WA */
            right: 40px;
            width: 45px;
            height: 45px;
            background: #333;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
            z-index: 999;
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
        }

        .back-to-top.show {
            opacity: 1;
            visibility: visible;
        }

        .back-to-top:hover {
            background: var(--primary-red);
            transform: translateY(-3px);
        }

        /* --- TOP BAR --- */
        .top-bar {
            background: var(--light-gray);
            padding: 10px 64px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 13px;
            border-bottom: none;
        }

        .top-info {
            display: flex;
            gap: 20px;
            align-items: center;
        }

        .top-info span {
            position: relative;
            padding-right: 20px;
        }

        .top-info span:not(:last-child)::after {
            content: "";
            position: absolute;
            right: 0;
            top: -2px;
            height: 20px;
            width: 1px;
            background: #ccc;
        }

        .top-social {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .social-circles {
            display: flex;
            gap: 12px;
        }

        .social-circle {
            width: 32px;
            height: 32px;
            background: var(--primary-red);
            border-radius: 50%;
            cursor: pointer;
            transition: transform 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 16px;
        }

        .social-circle:hover {
            transform: scale(1.15);
            background: var(--hover-red);
        }

        /* --- NAVBAR --- */
        .navbar {
            padding: 20px 64px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: relative;
            background: white; /* Penting untuk sticky */
            transition: all 0.3s ease;
        }

        .logo img {
            height: 50px;
            width: auto;
        }

        .nav-links {
            display: flex;
            gap: 40px;
        }

        .nav-item {
            font-size: 17px;
            font-weight: 600;
            color: black;
            text-decoration: none;
            transition: color 0.3s;
            position: relative;
        }

        .nav-item:hover {
            color: var(--primary-red);
        }

        /* --- DROPDOWN MENU --- */
        .dropdown {
            position: relative;
        }

        .dropdown-menu {
            display: none;
            position: absolute;
            top: 100%;
            left: 0;
            background: white;
            border-radius: 18px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
            min-width: 220px;
            z-index: 1000;
            padding: 8px;
        }

        .dropdown:hover .dropdown-menu {
            display: flex;
            flex-direction: column;
        }

        .dropdown-item {
            padding: 12px 16px;
            border-radius: 12px;
            color: #3c3c3c;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .dropdown-item:hover {
            background: var(--light-gray);
            color: var(--primary-red);
        }

        .dropdown-icon {
            color: var(--primary-red);
            font-size: 14px;
        }

        .nav-line {
            height: 5px;
            background: linear-gradient(to right, #ee2312, #ff6b6b);
            width: 100%;
        }

        /* --- HERO SECTION --- */
        .hero-wrapper {
            position: relative;
        }

        .hero-bg {
            background: url('assets/image/12.jpg') no-repeat center center;
            background-size: cover;
            height: 300px;
            width: 100%;
        }

        /* --- BREADCRUMB --- */
        .breadcrumb {
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            padding: 24px 32px;
            margin: -40px auto 40px;
            width: 90%;
            max-width: 1200px;
            display: flex;
            align-items: center;
            position: relative;
            z-index: 10;
            gap: 20px;
        }

        .breadcrumb-item {
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 500;
            color: #3c3c3c;
            font-size: 14px;
        }

        .breadcrumb-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: var(--primary-red);
            flex-shrink: 0;
        }

        .breadcrumb-title {
            font-size: 16px;
            font-weight: 600;
            color: var(--text-primary);
            flex: 1;
        }

        .breadcrumb-title .highlight {
            color: var(--primary-red);
            font-weight: 700;
        }

        .breadcrumb-btn {
            background: var(--primary-red);
            color: white;
            border: none;
            border-radius: 8px;
            padding: 10px 20px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
            font-size: 14px;
            white-space: nowrap;
            flex-shrink: 0;
        }

        .breadcrumb-btn:hover {
            background: var(--hover-red);
        }

        /* --- GALLERY SECTION (UPDATED) --- */
        .gallery-section {
            padding: 0 64px 80px;
        }

        .gallery-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .gallery-header h2 {
            font-size: 40px;
            margin-bottom: 10px;
        }

        .gallery-header p {
            color: #767676;
            font-weight: 600;
        }

        .gallery-subheader {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 25px;
            color: var(--primary-red);
            position: relative;
            display: inline-block;
        }

        /* Base Grid Style */
        .gallery-grid {
            display: grid;
            gap: 25px;
            margin-bottom: 60px;
            /* Jarak antar section grid */
        }

        /* Item Style Base */
        .gallery-item {
            /* Tinggi dihapus, diganti aspect-ratio di bawah */
            background: #d9d9d9;
            border-radius: 14px;
            transition: transform 0.3s, box-shadow 0.3s;
            overflow: hidden;
            position: relative;
        }

        .gallery-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
            display: block;
        }

        .gallery-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
            z-index: 2;
        }

        .gallery-item:hover img {
            transform: scale(1.1);
        }

        /* --- GRID KHUSUS (NEW) --- */

        /* Grid Atas: 5 Kolom, Rasio Potret (300x425) */
        .gallery-grid.top-grid {
            grid-template-columns: repeat(5, 1fr);
        }

        .gallery-grid.top-grid .gallery-item {
            /* Menggunakan aspect-ratio agar responsif, bukan fixed height */
            aspect-ratio: 300 / 425;
        }

        /* Grid Bawah: 3 Kolom, Rasio Lanskap (600x400) */
        .gallery-grid.bottom-grid {
            grid-template-columns: repeat(3, 1fr);
        }

        .gallery-grid.bottom-grid .gallery-item {
            /* Menggunakan aspect-ratio agar responsif */
            aspect-ratio: 600 / 400;
        }

        /* --- FOOTER --- */
        .footer {
            background-color: var(--footer-dark);
            color: white;
            padding: 60px 0 20px;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 40px;
            margin-bottom: 40px;
        }

        .footer-logo {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 20px;
            font-weight: 700;
            color: white;
            margin-bottom: 20px;
        }

        .footer-logo img {
            height: 40px;
        }

        .footer-social {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }

        .footer-social a {
            color: white;
            font-size: 20px;
            transition: color 0.3s;
        }

        .footer-social a:hover {
            color: var(--primary-red);
        }

        .footer-title {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 20px;
            color: white;
        }

        .footer-list {
            list-style: none;
        }

        .footer-list li {
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .footer-list i {
            color: var(--primary-red);
            width: 20px;
        }

        .footer-list a {
            color: #ccc;
            text-decoration: none;
            transition: color 0.3s;
        }

        .footer-list a:hover {
            color: var(--primary-red);
        }

        .footer-bottom {
            border-top: 1px solid #333;
            padding-top: 20px;
            text-align: center;
            font-size: 12px;
            color: #999;
        }

        /* --- WHATSAPP FLOATING BUTTON --- */
        .whatsapp-float {
            position: fixed;
            width: 60px;
            height: 60px;
            bottom: 40px;
            right: 40px;
            background-color: #25d366;
            color: #FFF;
            border-radius: 50px;
            text-align: center;
            font-size: 30px;
            box-shadow: 2px 2px 6px rgba(0, 0, 0, 0.4);
            z-index: 1000;
            transition: all 0.3s ease;
        }

        .whatsapp-float:hover {
            transform: scale(1.1);
            background-color: #128C7E;
        }

        .my-whatsapp-float {
            margin-top: 16px;
        }

        /* --- SCROLL ANIMATIONS --- */
        .fade-in {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.8s ease, transform 0.8s ease;
        }

        .fade-in.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .fade-in-delay-1 {
            transition-delay: 0.2s;
        }

        .fade-in-delay-2 {
            transition-delay: 0.4s;
        }

        .fade-in-delay-3 {
            transition-delay: 0.6s;
        }

        .fade-in-delay-4 {
            transition-delay: 0.8s;
        }

        /* --- RESPONSIVE MEDIA QUERIES --- */
        @media (max-width: 1200px) {
            .container {
                max-width: 100%;
            }
        }

        @media (max-width: 992px) {

            /* Tablet Landscape - Ubah grid menjadi 3 dan 2 kolom */
            .gallery-grid.top-grid {
                grid-template-columns: repeat(3, 1fr);
            }

            .gallery-grid.bottom-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 900px) {

            .top-bar,
            .navbar {
                padding: 15px 20px;
                flex-direction: column;
                gap: 15px;
            }

            .nav-links {
                display: none;
            }

            .gallery-section {
                padding: 0 20px 40px;
            }

            .breadcrumb {
                width: 100%;
                padding: 16px 20px;
                flex-wrap: wrap;
                gap: 12px;
            }

            .breadcrumb-title {
                order: 3;
                width: 100%;
                font-size: 14px;
            }

            .breadcrumb-btn {
                width: 100%;
                order: 4;
                margin: 0;
            }

            /* Tablet Portrait - Ubah grid menjadi 2 kolom untuk keduanya */
            .gallery-grid.top-grid,
            .gallery-grid.bottom-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 15px;
            }

            .footer-content {
                grid-template-columns: repeat(2, 1fr);
            }

            .footer {
                padding: 40px 0;
            }
        }

        @media (max-width: 600px) {
            .hero-bg {
                height: 200px;
            }

            /* Mobile - 1 kolom */
            .gallery-grid.top-grid,
            .gallery-grid.bottom-grid {
                grid-template-columns: 1fr;
            }

            .footer-content {
                grid-template-columns: 1fr;
            }
        }

        /* --- MOBILE STYLES --- */
        /* Mobile Menu */
        .mobile-menu-toggle {
            display: none;
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 24px;
            color: var(--primary-red);
            cursor: pointer;
            z-index: 1001;
        }

        .mobile-menu-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1000;
        }

        .mobile-menu {
            display: none;
            position: fixed;
            top: 0;
            right: -300px;
            width: 280px;
            height: 100%;
            background: white;
            border-radius: 20px 0 0 20px;
            box-shadow: -5px 0 15px rgba(0, 0, 0, 0.1);
            z-index: 1001;
            padding: 80px 20px 20px;
            overflow-y: auto;
            transition: right 0.3s ease;
        }

        .mobile-menu.active {
            right: 0;
        }

        .mobile-menu-overlay.active {
            display: block;
        }

        .mobile-menu-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
        }

        .mobile-menu-title {
            font-size: 20px;
            font-weight: 600;
            color: var(--primary-red);
        }

        .mobile-menu-close {
            font-size: 24px;
            color: #333;
            cursor: pointer;
        }

        .mobile-nav-links {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .mobile-nav-item {
            padding: 12px 15px;
            font-size: 16px;
            font-weight: 500;
            color: #333;
            text-decoration: none;
            border-radius: 10px;
            transition: background 0.2s;
        }

        .mobile-nav-item:hover {
            background: var(--light-gray);
            color: var(--primary-red);
        }

        .mobile-dropdown {
            position: relative;
        }

        .mobile-dropdown-toggle {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .mobile-dropdown-toggle i {
            transition: transform 0.3s;
        }

        .mobile-dropdown.active .mobile-dropdown-toggle i {
            transform: rotate(180deg);
        }

        .mobile-dropdown-menu {
            display: none;
            flex-direction: column;
            gap: 5px;
            padding-left: 15px;
            margin-top: 5px;
        }

        .mobile-dropdown.active .mobile-dropdown-menu {
            display: flex;
        }

        .mobile-dropdown-item {
            padding: 10px 15px;
            font-size: 14px;
            color: #555;
            text-decoration: none;
            border-radius: 8px;
            transition: background 0.2s;
        }

        .mobile-dropdown-item:hover {
            background: var(--light-gray);
            color: var(--primary-red);
        }

        /* Mobile Top Bar */
        .mobile-top-bar {
            display: none;
            justify-content: space-between;
            align-items: center;
            padding: 10px 20px;
            background: var(--light-gray);
            font-size: 14px;
        }

        .mobile-help {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #333;
        }

        .mobile-help i {
            color: var(--primary-red);
        }

        .mobile-contact {
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--primary-red);
            font-weight: 600;
        }

        /* Mobile Hero */
        .mobile-hero {
            display: none;
            height: 141px;
            width: 100%;
            overflow: hidden;
        }

        .mobile-hero img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* Mobile Breadcrumb */
        .mobile-breadcrumb {
            display: none;
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            padding: 15px;
            margin: -20px 20px 20px;
            position: relative;
            z-index: 10;
        }

        .mobile-breadcrumb-item {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 500;
            color: #3c3c3c;
            font-size: 14px;
            margin-bottom: 10px;
        }

        .mobile-breadcrumb-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--primary-red);
            flex-shrink: 0;
        }

        .mobile-breadcrumb-title {
            font-size: 14px;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 15px;
        }

        .mobile-breadcrumb-title .highlight {
            color: var(--primary-red);
            font-weight: 700;
        }

        .mobile-breadcrumb-btn {
            background: var(--primary-red);
            color: white;
            border: none;
            border-radius: 8px;
            padding: 10px 20px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
            font-size: 14px;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .mobile-breadcrumb-btn:hover {
            background: var(--hover-red);
        }

        /* Mobile Gallery Section */
        .mobile-gallery-section {
            display: none;
            padding: 0 20px 40px;
        }

        .mobile-gallery-header {
            text-align: center;
            margin-bottom: 20px;
        }

        .mobile-gallery-header h2 {
            font-size: 24px;
            margin-bottom: 10px;
        }

        .mobile-gallery-header p {
            color: #767676;
            font-weight: 600;
            font-size: 14px;
        }

        .mobile-gallery-grid {
            display: grid;
            gap: 15px;
            margin-bottom: 30px;
        }

        .mobile-gallery-item {
            background: #d9d9d9;
            border-radius: 14px;
            overflow: hidden;
            position: relative;
        }

        .mobile-gallery-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        /* Mobile Top Grid: 3 Kolom, 5 Baris */
        .mobile-gallery-grid.top-grid {
            grid-template-columns: repeat(3, 1fr);
        }

        .mobile-gallery-grid.top-grid .mobile-gallery-item {
            aspect-ratio: 1 / 1.4; /* Menjaga proporsi gambar potret */
        }

        /* Mobile Bottom Grid: 2 Kolom, 7 Baris */
        .mobile-gallery-grid.bottom-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .mobile-gallery-grid.bottom-grid .mobile-gallery-item {
            aspect-ratio: 1.5 / 1; /* Menjaga proporsi gambar lanskap */
        }

        /* Mobile Footer */
        .mobile-footer {
            display: none;
            background-color: var(--footer-dark);
            color: white;
            padding: 30px 20px;
        }

        .mobile-footer-logo {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            font-size: 18px;
            font-weight: 700;
            color: white;
            margin-bottom: 15px;
        }

        .mobile-footer-logo img {
            height: 30px;
        }
        
        .mobile-footer-logo span {
            display: none; /* Hide text as requested */
        }

        .mobile-footer-desc {
            text-align: center;
            color: #ccc;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .mobile-footer-social {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-bottom: 30px;
        }

        .mobile-footer-social a {
            color: white;
            font-size: 20px;
        }

        .mobile-footer-links {
            display: flex;
            justify-content: space-around;
            margin-bottom: 30px;
        }

        .mobile-footer-column h3 {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 15px;
            color: white;
        }

        .mobile-footer-list {
            list-style: none;
        }

        .mobile-footer-list li {
            margin-bottom: 10px;
        }

        .mobile-footer-list a {
            color: #ccc;
            text-decoration: none;
            font-size: 14px;
        }

        .mobile-footer-bottom {
            border-top: 1px solid #333;
            padding-top: 15px;
            text-align: center;
            font-size: 12px;
            color: #999;
        }

        /* Mobile WhatsApp Button */
        .mobile-whatsapp {
            display: none;
            position: fixed;
            width: 50px;
            height: 50px;
            bottom: 20px;
            left: 20px;
            background-color: #25d366;
            color: #FFF;
            border-radius: 50px;
            text-align: center;
            font-size: 24px;
            box-shadow: 2px 2px 6px rgba(0, 0, 0, 0.4);
            z-index: 1000;
        }

        .mobile-whatsapp i {
            margin-top: 13px;
        }

        /* Media Queries for Mobile */
        @media (max-width: 768px) {
            /* Hide Desktop Elements */
            .top-bar,
            .navbar,
            .hero-bg,
            .breadcrumb,
            .gallery-section,
            .footer,
            .whatsapp-float {
                display: none;
            }

            /* Show Mobile Elements */
            .mobile-menu-toggle {
                display: block;
            }

            .mobile-top-bar {
                display: flex;
            }

            .mobile-hero {
                display: block;
            }

            .mobile-breadcrumb {
                display: block;
            }

            .mobile-gallery-section {
                display: block;
            }

            .mobile-footer {
                display: block;
            }

            .mobile-whatsapp {
                display: block;
            }

            /* Adjustments for Mobile */
            .container {
                max-width: 100%;
                padding: 0;
            }

            /* --- TEAM PAGE MOBILE SPECIFIC --- */
            .team-content {
                padding: 40px 0 !important;
            }

            .team-content .container {
                padding: 0 24px !important; /* Modern spacing (Brainly style) */
            }

            .team-image-col .image-frame {
                max-width: 240px !important; /* Smaller image */
                margin: 0 auto;
                padding: 10px !important;
                border-radius: 15px;
            }

            .team-wrapper {
                gap: 32px !important;
            }

            .content-text {
                padding: 0 4px; /* Slight inner breathing room */
            }

            .navbar {
                padding: 15px 20px;
                display: flex;
                justify-content: center;
                align-items: center;
                height: 80px;
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                z-index: 990;
                background: white;
                box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            }

            body {
                padding-top: 80px;
            }

            .logo img {
                height: 40px;
            }

            .nav-line {
                height: 3px;
            }

            .back-to-top {
                bottom: 90px;
                right: 20px;
                width: 40px;
                height: 40px;
                font-size: 16px;
            }
        }
    /* Responsive Adjustments */
    @media (max-width: 900px) {
        .team-wrapper {
            flex-direction: column;
            gap: 40px;
        }
        
        .team-image-col {
            width: 100%;
            text-align: center;
        }

        .team-desc-col {
            width: 100%;
        }

        .image-frame img {
            max-width: 100%; /* Full width on mobile if needed, or keep restricted */
        }
    }
</style>
@endsection
