@extends('layouts.app')

@section('title', 'Tentang Kami - LPK Cahaya Tanu Sudrajat')

@section('content')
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

    /* --- PROFILE SECTION --- */
    .section-content {
      padding: 60px 64px;
    }

    .profile-layout {
      display: flex;
      gap: 50px;
      align-items: center;
      margin-bottom: 80px;
    }

    .profile-image-placeholder {
      width: 400px;
      height: 350px;
      border-radius: 44px;
      flex-shrink: 0;
    }

    .profile-info {
      flex: 1;
    }

    .section-title {
      font-size: 32px;
      font-weight: 600;
      margin-bottom: 20px;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .divider-v {
      width: 3px;
      height: 34px;
      background: var(--primary-red);
    }

    .text-red {
      color: var(--primary-red);
    }

    .profile-desc {
      font-size: 18px;
      line-height: 1.6;
      color: #7b7b7b;
      margin-bottom: 30px;
    }

    .stats-row {
      display: flex;
      align-items: center;
      gap: 20px;
    }

    .big-number {
      font-size: 80px;
      font-weight: 400;
      color: #3c3c3c;
      line-height: 1;
    }

    .stats-text div:first-child {
      font-size: 18px;
      font-weight: 600;
      color: #3c3c3c;
    }

    .stats-text div:last-child {
      font-size: 14px;
      font-weight: 600;
      color: #919191;
    }

    /* --- BENEFITS PILL --- */
    .benefits-pill {
      background: var(--light-gray);
      border-radius: 42px;
      padding: 40px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 20px;
      margin-bottom: 80px;
    }

    .benefit-list {
      display: flex;
      flex-direction: column;
      gap: 15px;
    }

    .b-item {
      display: flex;
      align-items: center;
      gap: 15px;
      font-weight: 600;
      color: #6a6a6a;
      font-size: 18px;
    }

    .b-dot {
      width: 18px;
      height: 18px;
      background: var(--primary-red);
      border-radius: 4px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-size: 12px;
      font-weight: 700;
    }

    .contact-info-box h3 {
      font-size: 22px;
      color: #6d4b54;
      margin-bottom: 5px;
    }

    .contact-info-box p {
      font-size: 20px;
      color: #919191;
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

      .section-content {
        padding: 20px;
      }

      .profile-layout {
        flex-direction: column;
        text-align: center;
      }

      .profile-image-placeholder {
        width: 100%;
      }

      .section-title {
        justify-content: center;
      }

      .stats-row {
        justify-content: center;
        flex-direction: column;
      }

      .benefits-pill {
        flex-direction: column;
        text-align: center;
        border-radius: 20px;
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
      font-size: 16px;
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

    /* Mobile Profile Section */
    .mobile-profile {
      display: none;
      padding: 20px;
    }

    .mobile-profile-title {
      font-size: 24px;
      font-weight: 600;
      margin-bottom: 20px;
      text-align: center;
    }

    .mobile-profile-desc {
      font-size: 16px;
      line-height: 1.6;
      color: #7b7b7b;
      margin-bottom: 20px;
    }

    .mobile-stats {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 15px;
      margin-bottom: 20px;
    }

    .mobile-big-number {
      font-size: 60px;
      font-weight: 400;
      color: #3c3c3c;
      line-height: 1;
    }

    .mobile-stats-text {
      display: flex;
      flex-direction: column;
    }

    .mobile-stats-text div:first-child {
      font-size: 16px;
      font-weight: 600;
      color: #3c3c3c;
    }

    .mobile-stats-text div:last-child {
      font-size: 14px;
      font-weight: 600;
      color: #919191;
    }

    .mobile-exp-badge {
      background: white;
      padding: 5px 15px;
      border-radius: 9px;
      box-shadow: 0 4px 4px rgba(0, 0, 0, 0.1);
      font-size: 10px;
      color: #919191;
      font-weight: 600;
    }

    .mobile-profile-image {
      margin-top: 20px;
      width: 100%;
      border-radius: 14px;
      overflow: hidden;
    }

    .mobile-profile-image img {
      width: 100%;
      height: auto;
      display: block;
    }

    /* Mobile Benefits Pill */
    .mobile-benefits {
      display: none;
      background: var(--light-gray);
      border-radius: 20px;
      padding: 20px;
      margin-bottom: 30px;
    }

    .mobile-benefits-title {
      font-size: 18px;
      font-weight: 600;
      margin-bottom: 15px;
      text-align: center;
    }

    .mobile-benefit-list {
      display: flex;
      flex-direction: column;
      gap: 15px;
      margin-bottom: 20px;
    }

    .mobile-benefit-item {
      display: flex;
      align-items: center;
      gap: 15px;
      font-weight: 600;
      color: #6a6a6a;
      font-size: 16px;
    }

    .mobile-benefit-dot {
      width: 18px;
      height: 18px;
      background: var(--primary-red);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-size: 12px;
      font-weight: 700;
    }

    .mobile-contact-info {
      text-align: center;
    }

    .mobile-contact-info h3 {
      font-size: 18px;
      color: #6d4b54;
      margin-bottom: 5px;
    }

    .mobile-contact-info p {
      font-size: 16px;
      color: #919191;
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

      /* Sembunyikan Elemen Desktop */
      .top-bar,
      /* .navbar yang lama kita override di bawah */
      .hero-bg,
      .breadcrumb,
      .section-content,
      .footer,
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

      .mobile-hero {
        display: block;
      }

      .mobile-breadcrumb {
        display: block;
      }

      .mobile-profile {
        display: block;
      }

      .mobile-benefits {
        display: block;
      }

      .mobile-footer {
        display: block;
      }

      .mobile-whatsapp {
        display: block;
      }

      /* Adjustments for Mobile Navbar (Sticky) */
      .container {
        max-width: 100%;
        padding: 0;
      }

      .navbar {
        padding: 15px 20px;
        display: flex;
        flex-direction: row;
        justify-content: center;
        align-items: center;
        height: 80px;
        position: sticky; /* Make it sticky */
        top: 0;           /* Stick to top */
        z-index: 990;      /* Below overlay */
        background: white;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
      }

      .logo img {
        height: 40px;
      }

      .nav-line {
        height: 3px;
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
        <span>Home / Tentang Kami</span>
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
        <span>Home / Tentang Kami</span>
    </div>
    <div class="mobile-breadcrumb-title">
        <span class="highlight">LPK Cahaya Tanu Sudrajat</span> Trusted Partner For Study & Career In Japan
    </div>
    <button class="mobile-breadcrumb-btn" onclick="window.location.href='{{ route('contact.show') }}'">
        <i class="fas fa-phone"></i> Kontak Kami
    </button>
</div>

<!-- Desktop Profile Section -->
<div class="section-content">
    <div class="profile-layout">
        <img src="{{ asset('assets/image/6.png') }}" class="fade-in" style="object-fit: cover; display: block;" alt="Profil LPK">
        <div class="profile-info">
            <h2 class="section-title fade-in">
                <span class="text-red">Profil LPK</span>
                <span class="divider-v"></span>
                <span>Cahaya Tanu Sudrajat</span>
            </h2>
            <p class="profile-desc fade-in fade-in-delay-1">
                LPK Cahaya Tanu Sudrajat merupakan lembaga pelatihan kerja yang berkomitmen mencetak sumber daya manusia unggul dan siap bersaing, baik di dalam maupun luar negeri. Dengan tenaga pengajar berpengalaman dan kurikulum yang terstruktur, kami membantu peserta didik mencapai impian karier melalui pembelajaran yang aplikatif.
            </p>

            <div class="stats-row fade-in fade-in-delay-2">
                <div class="big-number">10+</div>
                <div class="stats-text">
                    <div>LPK Cahaya Tanu Sudrajat</div>
                    <div>Membangun Generasi Siap Kerja</div>
                </div>
                <div style="background:white; padding:5px 15px; border-radius:9px; box-shadow:0 4px 4px rgba(0,0,0,0.1); font-size:10px; color:#919191; font-weight:600;">
                    Tahun Pengalaman
                </div>
            </div>
        </div>
    </div>

    <div class="benefits-pill fade-in fade-in-delay-3">
        <button class="btn-primary">{{ __('KONSULTASI') }}</button>

        <div class="benefit-list">
            <div class="b-item">
                <div class="b-dot">✓</div>{{ __('Lembaga Resmi') }}
            </div>
            <div class="b-item">
                <div class="b-dot">✓</div>{{ __('Jaminan Garansi') }}
            </div>
            <div class="b-item">
                <div class="b-dot">✓</div>{{ __('Trainer Profesional') }}
            </div>
        </div>

        <div class="contact-info-box">
            <h3>Lembaga pelatihan bahasa jepang</h3>
            <p>Whatsapp/Telp: 0813-2116-1615</p>
        </div>
    </div>
</div>

<!-- Mobile Profile Section -->
<div class="mobile-profile fade-in">
    <h2 class="mobile-profile-title">Profil LPK Cahaya Tanu Sudrajat</h2>
    <p class="mobile-profile-desc">
        LPK Cahaya Tanu Sudrajat merupakan lembaga pelatihan kerja yang berkomitmen mencetak sumber daya manusia unggul dan siap bersaing, baik di dalam maupun luar negeri. Dengan tenaga pengajar berpengalaman dan kurikulum yang terstruktur, kami membantu peserta didik mencapai impian karier melalui pembelajaran yang aplikatif.
    </p>

    <div class="mobile-stats">
        <div class="mobile-big-number">10+</div>
        <div class="mobile-stats-text">
            <div>LPK Cahaya Tanu Sudrajat</div>
            <div>Membangun Generasi Siap Kerja</div>
        </div>
        <div class="mobile-exp-badge">Tahun Pengalaman</div>
    </div>

    <div class="mobile-profile-image">
        <img src="{{ asset('assets/image/6.png') }}" alt="Profil LPK">
    </div>
</div>

<!-- Mobile Benefits Section -->
<div class="mobile-benefits fade-in">
    <h3 class="mobile-benefits-title">KONSULTASI</h3>
    <div class="mobile-benefit-list">
        <div class="mobile-benefit-item">
            <div class="mobile-benefit-dot">✓</div>
            <div>Lembaga Resmi</div>
        </div>
        <div class="mobile-benefit-item">
            <div class="mobile-benefit-dot">✓</div>
            <div>Jaminan Garansi</div>
        </div>
        <div class="mobile-benefit-item">
            <div class="mobile-benefit-dot">✓</div>
            <div>Trainer Profesional</div>
        </div>
    </div>
    <div class="mobile-contact-info">
        <h3>Lembaga pelatihan bahasa jepang</h3>
        <p>Whatsapp/Telp: 0813-2116-1615</p>
    </div>
</div>
@endsection