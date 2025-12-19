<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'LPK Cahaya Tanu Sudrajat')</title>
    <link rel="icon" href="{{ asset('assets/image/favicon.png') }}?v=2" type="image/png">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
            z-index: 100;
        }

        /* 添加滚动时的样式 */
        .navbar.scrolled {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            width: 100%;
            max-width: 100%;
            background-color: rgba(255, 255, 255, 0.9); /* 半透明背景 */
            backdrop-filter: blur(5px); /* 添加模糊效果 */
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 15px 64px;
        }

        /* 当导航栏固定时，添加一个占位符，防止内容跳转 */
        .navbar-placeholder {
            display: none;
            height: 90px; /* 与导航栏高度相同 */
        }

        .navbar.scrolled + .navbar-placeholder {
            display: block;
        }

        .logo img {
            height: 50px;
            width: auto;
            transition: height 0.3s ease;
        }

        .navbar.scrolled .logo img {
            height: 40px; /* 滚动时稍微缩小logo */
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

        /* Right-aligned dropdown for Language Switcher to prevent overflow */
        .dropdown-menu-end {
            left: auto !important;
            right: 0 !important;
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

            .navbar.scrolled {
                padding: 15px 20px;
            }
        }

        @media (max-width: 600px) {
            .back-to-top {
                bottom: 90px;
                right: 20px;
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

            /* Sembunyikan Elemen Desktop */
            .top-bar,
            .navbar .nav-links,
            .whatsapp-float {
                display: none;
            }

            /* Tampilkan Elemen Mobile */
            .mobile-menu-toggle {
                display: flex;
                align-items: center;
                justify-content: center;
                width: 44px;
                height: 44px;
                z-index: 1002;
            }

            .mobile-top-bar {
                display: flex;
            }

            .mobile-whatsapp {
                display: block;
            }

            /* Adjustments for Mobile Navbar (Sticky) */
            .navbar {
                padding: 15px 20px;
                display: flex;
                flex-direction: row;
                justify-content: center;
                align-items: center;
                height: 80px;
                position: sticky;
                top: 0;
                left: 0;
                width: 100%;
                z-index: 990;
                background: white;
                box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
            }

            .navbar.scrolled {
                background-color: rgba(255, 255, 255, 0.95);
                padding: 10px 20px;
                height: 70px;
            }

            body {
                padding-top: 0;
            }

            .logo img {
                height: 40px;
            }

            .navbar.scrolled .logo img {
                height: 35px;
            }

            .nav-line {
                height: 3px;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <!-- Back to Top Button -->
        <div id="backToTop" class="back-to-top">
            <i class="fas fa-arrow-up"></i>
        </div>

        @include('partials.topbar')
        @include('partials.navbar')

        <!-- 导航栏占位符，用于防止内容跳转 -->
        <div class="navbar-placeholder"></div>

        <!-- Mobile Menu Overlay -->
        <div class="mobile-menu-overlay"></div>

        <!-- Mobile Menu -->
        <div class="mobile-menu">
            <div class="mobile-menu-header">
                <div class="mobile-menu-title">{{ __('Menu') }}</div>
                <div class="mobile-menu-close">&times;</div>
            </div>
            <div class="mobile-nav-links">
                <a href="{{ route('home') }}" class="mobile-nav-item">{{ __('Home') }}</a>
                <a href="{{ route('about') }}" class="mobile-nav-item">{{ __('Tentang Kami') }}</a>
                <a href="{{ route('program.index') }}" class="mobile-nav-item">{{ __('Program') }}</a>
                <a href="{{ route('gallery.index') }}" class="mobile-nav-item">{{ __('Galeri') }}</a>
                <a href="{{ route('blog.index') }}" class="mobile-nav-item">{{ __('Blog') }}</a>
                <a href="{{ route('contact.show') }}" class="mobile-nav-item">{{ __('Hubungi Kami') }}</a>
                
                <hr style="margin: 15px 0; border: 0; border-top: 1px solid #eee;">
                
                <!-- Mobile Language Dropdown -->
                <div class="mobile-dropdown">
                    <a href="#" class="mobile-nav-item mobile-dropdown-toggle">
                        <span><i class="fas fa-globe" style="margin-right: 8px;"></i> {{ __('Language') }} ({{ strtoupper(app()->getLocale()) }})</span>
                        <i class="fas fa-chevron-down"></i>
                    </a>
                    <div class="mobile-dropdown-menu">
                        <a href="{{ route('lang.switch', 'id') }}" class="mobile-dropdown-item {{ app()->getLocale() == 'id' ? 'active' : '' }}">
                            <img src="https://flagcdn.com/w20/id.png" alt="ID" style="width: 20px; margin-right: 5px;"> Indonesia
                        </a>
                        <a href="{{ route('lang.switch', 'en') }}" class="mobile-dropdown-item {{ app()->getLocale() == 'en' ? 'active' : '' }}">
                            <img src="https://flagcdn.com/w20/us.png" alt="EN" style="width: 20px; margin-right: 5px;"> English
                        </a>
                        <a href="{{ route('lang.switch', 'ja') }}" class="mobile-dropdown-item {{ app()->getLocale() == 'ja' ? 'active' : '' }}">
                            <img src="https://flagcdn.com/w20/jp.png" alt="JA" style="width: 20px; margin-right: 5px;"> 日本語
                        </a>
                    </div>
                </div>

            </div>
        </div>

        @yield('content')

        @include('partials.footer')
        @include('partials.google_translate_script')

        <!-- Desktop WhatsApp Button -->
        <a href="https://wa.me/6281321161615" class="whatsapp-float" target="_blank">
            <i class="fab fa-whatsapp my-whatsapp-float"></i>
        </a>

        <!-- Mobile WhatsApp Button -->
        <a href="https://wa.me/6281321161615" class="mobile-whatsapp" target="_blank">
            <i class="fab fa-whatsapp"></i>
        </a>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            // --- 1. CSS INJECT (Force visibility fixes) ---
            const styleFix = document.createElement('style');
            styleFix.innerHTML = `
                @media (max-width: 900px) {
                    /* Fix menu visibility */
                    .mobile-menu-toggle {
                        display: flex !important;
                        align-items: center;
                        justify-content: center;
                        width: 50px;
                        height: 50px;
                        cursor: pointer;
                        z-index: 1002 !important;
                        color: var(--primary-red);
                        background: rgba(255, 255, 255, 0.8);
                        border-radius: 50%;
                        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
                    }
                    .mobile-menu-overlay { display: none !important; }
                    .mobile-menu { display: none !important; }
                    .mobile-menu-overlay.active { display: block !important; }
                    .mobile-menu.active { display: block !important; right: 0 !important; }
                }
            `;
            document.head.appendChild(styleFix);

            // --- 2. BACK TO TOP LOGIC ---
            const backToTopBtn = document.getElementById('backToTop');

            if (backToTopBtn) {
                window.addEventListener('scroll', () => {
                    if (window.scrollY > 300) {
                        backToTopBtn.classList.add('show');
                    } else {
                        backToTopBtn.classList.remove('show');
                    }
                });

                backToTopBtn.addEventListener('click', () => {
                    window.scrollTo({
                        top: 0,
                        behavior: 'smooth'
                    });
                });
            }

            // --- 3. STICKY NAVBAR WITH TRANSPARENCY ---
            const navbar = document.querySelector('.navbar');
            const navbarPlaceholder = document.querySelector('.navbar-placeholder');
            
            if (navbar) {
                // 初始检查滚动位置
                checkScrollPosition();
                
                // 监听滚动事件
                window.addEventListener('scroll', checkScrollPosition);
                
                function checkScrollPosition() {
                    // 当滚动超过top-bar的高度时，添加scrolled类
                    if (window.scrollY > 50) {
                        navbar.classList.add('scrolled');
                    } else {
                        navbar.classList.remove('scrolled');
                    }
                }
            }

            // --- 4. MOBILE MENU LOGIC ---
            const menuToggle = document.querySelector('.mobile-menu-toggle');
            const mobileMenu = document.querySelector('.mobile-menu');
            const mobileMenuOverlay = document.querySelector('.mobile-menu-overlay');
            const mobileMenuClose = document.querySelector('.mobile-menu-close');

            if (menuToggle && mobileMenu) {
                menuToggle.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    mobileMenu.classList.add('active');
                    if(mobileMenuOverlay) mobileMenuOverlay.classList.add('active');
                    document.body.style.overflow = 'hidden';
                });

                function closeMobileMenu() {
                    mobileMenu.classList.remove('active');
                    if(mobileMenuOverlay) mobileMenuOverlay.classList.remove('active');
                    document.body.style.overflow = '';
                }

                if (mobileMenuClose) mobileMenuClose.addEventListener('click', closeMobileMenu);
                if (mobileMenuOverlay) mobileMenuOverlay.addEventListener('click', closeMobileMenu);
            }

            // --- 5. DROPDOWN MENU MOBILE ---
            const dropdownToggles = document.querySelectorAll('.mobile-dropdown-toggle');
            dropdownToggles.forEach(toggle => {
                toggle.addEventListener('click', function (e) {
                    e.preventDefault();
                    const dropdown = this.closest('.mobile-dropdown');
                    const icon = this.querySelector('.fa-chevron-down');

                    dropdown.classList.toggle('active');

                    if(icon) {
                        if (dropdown.classList.contains('active')) {
                            icon.style.transform = 'rotate(180deg)';
                        } else {
                            icon.style.transform = 'rotate(0deg)';
                        }
                    }
                });
            });

            // --- 6. ANIMASI FADE-IN SAAT SCROLL ---
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('visible');
                    }
                });
            }, { threshold: 0.1 });

            document.querySelectorAll('.fade-in').forEach(el => observer.observe(el));

            // --- 7. SMOOTH SCROLL ---
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target) {
                        e.preventDefault();
                        target.scrollIntoView({ behavior: 'smooth' });
                    }
                });
            });

        });
    </script>
</body>

</html>