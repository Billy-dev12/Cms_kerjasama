@extends('layouts.app')

@section('title', $post->title . ' - LPK Cahaya Tanu Sudrajat')

@section('content')
    <style>

                /* --- RESET & GLOBAL --- */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body { font-family: 'Inter', sans-serif; background: white; color: #3c3c3c; overflow-x: hidden; }
        :root { --primary-red: #ee2312; --hover-red: #ca1d28; --light-gray: #f6f6f6; --text-gray: #767676; --footer-dark: #1E1E1E; --footer-darker: #111111; }
        .container { max-width: 1440px; margin: 0 auto; background: white; position: relative; }

        /* --- COMPONENTS --- */
        .btn-primary { background: var(--primary-red); color: white; font-weight: 600; font-size: 14px; border: none; border-radius: 7px; cursor: pointer; padding: 12px 24px; transition: all 0.3s ease; display: inline-block; text-align: center; }
        .btn-primary:hover { background: var(--hover-red); transform: translateY(-2px); box-shadow: 0 4px 8px rgba(238, 35, 18, 0.3); }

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
        .top-bar { background: var(--light-gray); padding: 10px 64px; display: flex; justify-content: space-between; align-items: center; font-size: 13px; border-bottom: none; }
        .top-info { display: flex; gap: 20px; align-items: center; }
        .top-info span { position: relative; padding-right: 20px; }
        .top-info span:not(:last-child)::after { content: ""; position: absolute; right: 0; top: -2px; height: 20px; width: 1px; background: #ccc; }
        .top-social { display: flex; align-items: center; gap: 15px; }
        .social-circles { display: flex; gap: 12px; }
        .social-circle { width: 32px; height: 32px; background: var(--primary-red); border-radius: 50%; cursor: pointer; transition: transform 0.3s; display: flex; align-items: center; justify-content: center; color: white; font-size: 16px; }
        .social-circle:hover { transform: scale(1.15); background: var(--hover-red); }

        /* --- NAVBAR --- */
        .navbar { padding: 20px 64px; display: flex; justify-content: space-between; align-items: center; position: relative; background: white; transition: all 0.3s ease; }
        .logo img { height: 50px; width: auto; }
        .nav-links { display: flex; gap: 40px; }
        .nav-item { font-size: 17px; font-weight: 600; color: black; text-decoration: none; transition: color 0.3s; position: relative; }
        .nav-item:hover { color: var(--primary-red); }
        
        /* --- DROPDOWN MENU --- */
        .dropdown { position: relative; }
        .dropdown-menu { display: none; position: absolute; top: 100%; left: 0; background: white; border-radius: 18px; box-shadow: 0 8px 24px rgba(0,0,0,0.12); min-width: 220px; z-index: 1000; padding: 8px; }
        .dropdown:hover .dropdown-menu { display: flex; flex-direction: column; }
        .dropdown-item { padding: 12px 16px; border-radius: 12px; color: #3c3c3c; text-decoration: none; font-size: 14px; font-weight: 500; transition: all 0.3s; display: flex; align-items: center; gap: 10px; }
        .dropdown-item:hover { background: var(--light-gray); color: var(--primary-red); }
        .dropdown-icon { color: var(--primary-red); font-size: 14px; }
        
        .nav-line { height: 5px; background: linear-gradient(to right, #ee2312, #ff6b6b); width: 100%; }

        /* --- HERO SECTION --- */
        .hero-wrapper { position: relative; }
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

        /* --- BLOG SECTION --- */
        .blog-section {
            padding: 0 64px 60px;
        }
        
        .section-header {
            text-align: center;
            margin-bottom: 50px;
        }
        
        .section-header h2 {
            font-size: 40px;
            margin-bottom: 10px;
        }
        
        .section-header p {
            color: #767676;
            font-weight: 600;
        }
        
        .blog-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
        }
        
        .blog-post {
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            display: flex;
            flex-direction: column;
        }
        
        .blog-post:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
        }
        
        .post-image {
            height: 200px;
            overflow: hidden;
        }
        
        .post-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        
        .blog-post:hover .post-image img {
            transform: scale(1.05);
        }
        
        .post-content {
            padding: 24px;
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }
        
        .post-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 12px;
            color: #999;
            margin-bottom: 15px;
        }
        
        .post-meta span {
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .post-title {
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 10px;
            line-height: 1.4;
        }
        
        .post-excerpt {
            color: #666;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 20px;
            flex-grow: 1;
        }
        
        .read-more {
            color: var(--primary-red);
            font-weight: 600;
            text-decoration: none;
            align-self: flex-start;
            transition: color 0.3s;
        }
        
        .read-more:hover {
            color: var(--hover-red);
            text-decoration: underline;
        }

        /* --- FOOTER --- */
        .footer { background-color: var(--footer-dark); color: white; padding: 60px 0 20px; }
        .footer-content { display: grid; grid-template-columns: repeat(4, 1fr); gap: 40px; margin-bottom: 40px; }
        .footer-logo { display: flex; align-items: center; gap: 8px; font-size: 20px; font-weight: 700; color: white; margin-bottom: 20px; }
        .footer-logo img { height: 40px; }
        .footer-social { display: flex; gap: 15px; margin-top: 20px; }
        .footer-social a { color: white; font-size: 20px; transition: color 0.3s; }
        .footer-social a:hover { color: var(--primary-red); }
        .footer-title { font-size: 18px; font-weight: 600; margin-bottom: 20px; color: white; }
        .footer-list { list-style: none; }
        .footer-list li { margin-bottom: 12px; display: flex; align-items: center; gap: 10px; }
        .footer-list i { color: var(--primary-red); width: 20px; }
        .footer-list a { color: #ccc; text-decoration: none; transition: color 0.3s; }
        .footer-list a:hover { color: var(--primary-red); }
        .footer-bottom { border-top: 1px solid #333; padding-top: 20px; text-align: center; font-size: 12px; color: #999; }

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
        @media (max-width: 1200px) { .container { max-width: 100%; } }
        @media (max-width: 900px) {
          .top-bar, .navbar { padding: 15px 20px; flex-direction: column; gap: 15px; }
          .nav-links { display: none; }
          .blog-section { padding: 0 20px 40px; }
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
          .blog-grid { grid-template-columns: repeat(2, 1fr); }
          .footer-content { grid-template-columns: repeat(2, 1fr); }
          .footer { padding: 40px 0; }
        }
        @media (max-width: 600px) { 
          .hero-bg { height: 200px; }
          .blog-grid { grid-template-columns: 1fr; }
          .footer-content { grid-template-columns: 1fr; }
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

        /* Mobile Blog Section */
        .mobile-blog-section {
            display: none;
            padding: 0 20px 40px;
        }
        
        .mobile-section-header {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .mobile-section-header h2 {
            font-size: 22px;
            margin-bottom: 10px;
        }
        
        .mobile-section-header p {
            color: #767676;
            font-weight: 600;
            font-size: 15px;
        }

        .mobile-red-line {
            height: 3px;
            width: 50px;
            background: var(--primary-red);
            margin: 15px auto;
        }

        .mobile-contact-info {
            text-align: center;
            margin-bottom: 30px;
            font-size: 15px;
        }
        
        .mobile-blog-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }
        
        .mobile-blog-post {
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            display: flex;
            flex-direction: column;
        }
        
        .mobile-blog-post:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
        }
        
        .mobile-post-image {
            height: 150px;
            overflow: hidden;
        }
        
        .mobile-post-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        
        .mobile-blog-post:hover .mobile-post-image img {
            transform: scale(1.05);
        }
        
        .mobile-post-content {
            padding: 15px;
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }
        
        .mobile-post-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 10px;
            color: #999;
            margin-bottom: 10px;
        }
        
        .mobile-post-meta span {
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .mobile-post-title {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 8px;
            line-height: 1.4;
        }
        
        .mobile-post-excerpt {
            color: #666;
            font-size: 13px;
            line-height: 1.5;
            margin-bottom: 15px;
            flex-grow: 1;
        }
        
        .mobile-read-more {
            color: var(--primary-red);
            font-weight: 600;
            text-decoration: none;
            align-self: flex-start;
            transition: color 0.3s;
            font-size: 13px;
        }
        
        .mobile-read-more:hover {
            color: var(--hover-red);
            text-decoration: underline;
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
            .blog-section,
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

            .mobile-blog-section {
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
        /* --- RESET & GLOBAL --- */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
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
        }

        .container {
            max-width: 1440px;
            margin: 0 auto;
            position: relative;
        }

        /* --- HERO SECTION --- */
        .hero-wrapper {
            position: relative;
        }

        .hero-bg {
            background: url('{{ asset("assets/image/12.jpg") }}') no-repeat center center;
            background-size: cover;
            height: 300px;
            width: 100%;
        }

        .mobile-hero {
            display: none;
            height: 200px;
            width: 100%;
            overflow: hidden;
        }

        .mobile-hero img {
            width: 100%;
            height: 100%;
            object-fit: cover;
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
            text-decoration: none;
        }

        .breadcrumb-btn:hover {
            background: var(--hover-red);
        }

        /* --- MAIN CONTENT --- */
        .main-content {
            display: flex;
            flex-wrap: wrap;
            padding: 0 64px 60px;
            gap: 32px;
            max-width: 1300px;
            margin: 0 auto;
            width: 100%;
        }

        .content-section {
            flex: 1 1 60%;
            min-width: 300px;
        }

        .blog-header {
            margin-bottom: 24px;
        }

        .blog-title {
            font-weight: 700;
            font-size: 32px;
            color: #000000;
            margin-bottom: 12px;
            line-height: 1.3;
        }

        .blog-meta {
            display: flex;
            gap: 20px;
            font-size: 14px;
            color: var(--text-gray);
            margin-bottom: 24px;
            align-items: center;
        }

        .blog-meta span {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .blog-meta i {
            color: var(--primary-red);
        }

        .blog-image {
            width: 100%;
            height: 400px;
            border-radius: 20px;
            overflow: hidden;
            margin-bottom: 32px;
            background: #f0f0f0;
        }

        .blog-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .blog-body {
            font-size: 16px;
            color: #3C3C43;
            line-height: 1.8;
            text-align: justify;
        }

        .blog-body p {
            margin-bottom: 20px;
        }

        /* --- SIDEBAR --- */
        .sidebar {
            flex: 1 1 30%;
            min-width: 300px;
            background: white;
            border-radius: 20px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.12);
            padding: 32px;
            height: fit-content;
        }

        .sidebar-title {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 20px;
            padding-bottom: 12px;
            border-bottom: 2px solid #eee;
            color: #000;
        }

        .related-post-item {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
            text-decoration: none;
            color: inherit;
            transition: transform 0.2s;
        }

        .related-post-item:hover {
            transform: translateX(5px);
        }

        .related-post-image {
            width: 80px;
            height: 80px;
            border-radius: 10px;
            overflow: hidden;
            flex-shrink: 0;
            background: #eee;
        }

        .related-post-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .related-post-info {
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .related-post-date {
            font-size: 12px;
            color: var(--text-gray);
            margin-bottom: 4px;
        }

        .related-post-title {
            font-size: 14px;
            font-weight: 600;
            line-height: 1.4;
            color: #333;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .related-post-item:hover .related-post-title {
            color: var(--primary-red);
        }

        /* --- MOBILE BREADCRUMB --- */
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
            gap: 8px;
        }

        /* --- RESPONSIVE --- */
        @media (max-width: 900px) {
            .main-content {
                padding: 0 20px 40px;
                flex-direction: column;
            }

            .breadcrumb {
                display: none; /* Hide Desktop Breadcrumb */
            }

            .mobile-breadcrumb {
                display: block;
            }

            .hero-bg {
                display: none;
            }

            .mobile-hero {
                display: block;
            }
            
            .blog-image {
                height: 250px;
            }
            
            .blog-title {
                font-size: 24px;
            }
        }
    </style>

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
            <span>Home / Blog / Detail</span>
        </div>
        <div class="breadcrumb-title">
            <span class="highlight">{{ Str::limit($post->title, 50) }}</span>
        </div>
        <button class="breadcrumb-btn" onclick="window.location.href='{{ route('contact.show') }}'">
            <i class="fas fa-phone"></i> Kontak Kami
        </button>
    </div>

    <!-- Mobile Breadcrumb -->
    <div class="mobile-breadcrumb fade-in">
        <div class="mobile-breadcrumb-item">
            <div class="mobile-breadcrumb-dot"></div>
            <span>Home / Blog / Detail</span>
        </div>
        <div class="mobile-breadcrumb-title">
            <span class="highlight">{{ Str::limit($post->title, 50) }}</span>
        </div>
        <button class="mobile-breadcrumb-btn" onclick="window.location.href='{{ route('contact.show') }}'">
            <i class="fas fa-phone"></i> Kontak Kami
        </button>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Article Section -->
        <div class="content-section">
            <div class="blog-header fade-in">
                <h1 class="blog-title">{{ $post->title }}</h1>
                <div class="blog-meta">
                    <span><i class="far fa-user"></i> {{ $post->author->name ?? 'Admin' }}</span>
                    <span><i class="far fa-calendar"></i> {{ $post->published_at ? $post->published_at->format('d M Y') : 'Just now' }}</span>
                    @if($post->category)
                        <span><i class="far fa-folder"></i> {{ $post->category->name }}</span>
                    @endif
                </div>
            </div>

            @if($post->featured_image)
            <div class="blog-image fade-in fade-in-delay-1">
                <img src="{{ asset($post->featured_image) }}" alt="{{ $post->title }}">
            </div>
            @endif

            <div class="blog-body fade-in fade-in-delay-2">
                {!! $post->content !!}
            </div>
        </div>

        <!-- Sidebar -->
        <aside class="sidebar fade-in fade-in-delay-3">
            <h3 class="sidebar-title">Artikel Terkait</h3>
            
            <div class="related-posts">
                @forelse($relatedPosts as $related)
                <a href="{{ route('blog.show', $related->slug) }}" class="related-post-item">
                    <div class="related-post-image">
                        @if($related->featured_image)
                            <img src="{{ asset($related->featured_image) }}" alt="{{ $related->title }}">
                        @else
                            <img src="{{ asset('assets/image/12.jpg') }}" alt="Placeholder" style="background: #ddd;">
                        @endif
                    </div>
                    <div class="related-post-info">
                        <span class="related-post-date">{{ $related->published_at ? $related->published_at->format('d M Y') : '' }}</span>
                        <h4 class="related-post-title">{{ $related->title }}</h4>
                    </div>
                </a>
                @empty
                <p class="text-muted">Belum ada artikel terkait.</p>
                @endforelse
            </div>
        </aside>
    </div>
@endsection
