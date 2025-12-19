@extends('layouts.app')

@section('title', 'Beranda - LPK Cahaya Tanu Sudrajat')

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
      background: #dd1718;
      height: 600px;
      width: 100%;
    }

    /* --- HERO SLIDER --- */
    .hero-slider {
      position: relative;
      height: 600px;
      overflow: hidden;
    }

    .slider-container {
      display: flex;
      height: 100%;
      position: relative;
    }

    .slide {
      width: 100%;
      height: 100%;
      flex-shrink: 0;
      position: absolute;
      top: 0;
      left: 0;
      opacity: 0;
      transition: opacity 0.5s ease-in-out;
    }

    .slide.active {
      opacity: 1;
    }

    /* --- ANIMASI SOBEK --- */
    .slide::before {
      content: "";
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: linear-gradient(to right, transparent 0%, transparent 49.5%, white 49.5%, white 50.5%, transparent 50.5%, transparent 100%);
      background-size: 200% 100%;
      background-position: 100% 0;
      z-index: 1;
      transition: background-position 1.5s ease-in-out;
      opacity: 0;
    }

    .slide.active::before {
      opacity: 1;
      background-position: 0 0;
    }

    .slide::after {
      content: "";
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: linear-gradient(to right, transparent 0%, transparent 49.5%, white 49.5%, white 50.5%, transparent 50.5%, transparent 100%);
      background-size: 200% 100%;
      background-position: -100% 0;
      z-index: 2;
      transition: background-position 1.5s ease-in-out;
      opacity: 0;
    }

    .slide.active::after {
      opacity: 1;
      background-position: 0 0;
    }

    /* --- SLIDER NAVIGATION --- */
    .slider-nav {
      position: absolute;
      bottom: 20px;
      left: 50%;
      transform: translateX(-50%);
      display: flex;
      gap: 10px;
      z-index: 10;
    }

    .slider-dot {
      width: 12px;
      height: 12px;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.5);
      cursor: pointer;
      transition: all 0.3s;
    }

    .slider-dot.active {
      background: white;
      transform: scale(1.2);
    }

    /* --- WELCOME CONTAINER --- */
    .welcome-container {
      margin-top: 0;
      padding: 40px 64px;
      position: relative;
      z-index: 10;
      background: white;
    }

    .hero-stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 50px;
      margin-top: 20px;
    }

    .program-list {
      display: flex;
      flex-direction: column;
      gap: 15px;
    }

    .program-item-row {
      display: flex;
      align-items: center;
      background: #efefef;
      padding: 15px;
      border-radius: 8px;
      gap: 15px;
    }

    .p-dot {
      width: 18px;
      height: 18px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      background: var(--primary-red);
      border-radius: 50%;
      font-size: 12px;
      font-weight: 700;
    }

    .p-text {
      font-size: 14px;
      font-weight: 600;
      color: #919191;
    }

    .hero-cards-row {
      display: flex;
      gap: 20px;
      justify-content: flex-start;
    }

    .red-card-placeholder {
      background: var(--primary-red);
      border-radius: 14px;
      height: 190px;
      width: 100%;
      min-width: 150px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      text-align: center;
      font-weight: 600;
      padding: 10px;
      transition: transform 0.3s;
    }

    .red-card-placeholder:hover {
      transform: scale(1.05);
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
      border-radius: 50%;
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

    /* --- PROGRAMS GRID --- */
    .programs-header {
      text-align: center;
      margin-bottom: 50px;
    }

    .programs-header h2 {
      font-size: 40px;
      margin-bottom: 20px;
    }

    .programs-header p {
      max-width: 600px;
      margin: 0 auto;
      color: var(--text-gray);
    }

    .program-grid {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 40px;
      margin-bottom: 100px;
    }

    .program-card {
      background: white;
      border-radius: 44px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
      padding: 10px;
      position: relative;
      transition: transform 0.3s;
      overflow: hidden;
      min-height: 290px;
    }

    .program-card:hover {
      transform: scale(1.03);
    }

    .card-content {
      padding: 20px 20px 20px 250px;
      position: relative;
      min-height: 250px;
    }

    .pc-image {
      position: absolute;
      left: 0;
      top: 0;
      width: 234px;
      height: 100%;
      background: #cf2525;
      border-radius: 30px;
    }

    .pc-title {
      font-size: 24px;
      font-weight: 600;
      margin-bottom: 20px;
      padding-top: 20px;
    }

    .pc-desc {
      font-size: 16px;
      color: var(--text-gray);
    }

    .pc-arrow {
      position: absolute;
      bottom: 20px;
      right: 20px;
      width: 50px;
      height: 50px;
      background: var(--primary-red);
      border-radius: 50%;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      transition: background 0.3s;
    }

    .pc-arrow:hover {
      background: var(--hover-red);
    }

    /* --- DREAM SECTION --- */
    .dream-layout {
      display: flex;
      gap: 50px;
      align-items: flex-start;
      margin-bottom: 100px;
    }

    .dream-content {
      flex: 1;
    }

    .dream-subtitle {
      font-size: 20px;
      color: var(--text-gray);
      font-weight: 500;
    }

    .dream-title {
      font-size: 40px;
      margin: 20px 0;
      line-height: 1.2;
    }

    .dream-tagline {
      font-size: 28px;
      color: var(--text-gray);
      margin-bottom: 40px;
    }

    .dream-buttons {
      display: flex;
      flex-direction: column;
      gap: 15px;
    }

    .db-row {
      display: flex;
      gap: 15px;
    }

    .db-item {
      padding: 10px 16px;
      border-radius: 6px;
      color: white;
      display: flex;
      align-items: center;
      font-size: 12px;
      min-width: 200px;
    }

    .db-dot {
      width: 16px;
      height: 16px;
      background: white;
      border-radius: 50%;
      margin-right: 10px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 11px;
      font-weight: 700;
      color: var(--primary-red);
    }

    .bg-pink {
      background: #ff8173;
    }

    .bg-red {
      background: var(--primary-red);
    }

    .dream-image-placeholder {
      flex: 1;
      height: 350px;
      width: 85%;
      border-radius: 14px;
      position: relative;
      overflow: visible;
    }

    /* --- DREAM LEFT CONTENT (ROTASI 90°) - UPDATED --- */
    .dream-left-box {
      position: absolute;
      top: 50%;
      left: 30px;

      width: 500px;
      height: auto;

      transform: translate(-50%, -50%) rotate(-90deg) translateY(-60px);

      z-index: 10;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      gap: 5px;
      text-align: center;
      pointer-events: none;
    }

    .dream-box-title {
      font-size: 14px;
      font-weight: 700;
      color: #3c3c3c;
      white-space: normal;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      font-style: italic;
      line-height: 1.3;
    }

    .dream-box-desc {
      font-size: 9px;
      color: #767676;
      font-weight: 500;
      max-width: 400px;
      line-height: 1.4;
      font-style: italic;
    }

    /* --- GALLERY (FIXED) --- */
    .gallery-section {
      text-align: center;
      padding-bottom: 100px;
    }

    .gallery-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 30px;
      margin-top: 50px;
    }

    .gallery-item {
      height: 208px;
      background: #d9d9d9;
      border-radius: 14px;
      transition: transform 0.3s;
      overflow: hidden;
      position: relative;
    }

    .gallery-item img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
    }

    .gallery-item:hover {
      transform: scale(1.05);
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

      .program-grid {
        grid-template-columns: 1fr;
      }

      .gallery-grid {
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

      .welcome-container {
        padding: 20px;
      }

      .hero-cards-row {
        flex-wrap: wrap;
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

      .program-card {
        display: flex;
        flex-direction: column;
      }

      .card-content {
        padding: 20px;
        min-height: auto;
      }

      .pc-image {
        position: relative;
        width: 100%;
        height: 200px;
        margin-bottom: 20px;
      }

      .pc-arrow {
        position: relative;
        bottom: 0;
        right: 0;
        float: right;
      }

      .dream-layout {
        flex-direction: column-reverse;
      }

      .dream-image-placeholder {
        width: 100%;
        position: relative;
      }

      /* Reset Rotation on Mobile */
      .dream-left-box {
        position: relative;
        left: 0;
        top: 0;
        width: 100%;
        transform: none;
        margin: 20px 0;
        flex-direction: column;
        gap: 10px;
        pointer-events: auto;
      }

      .dream-box-title {
        font-size: 18px;
        white-space: normal;
      }

      .dream-box-desc {
        font-size: 14px;
        max-width: 100%;
        text-align: center;
      }

      .db-row {
        flex-direction: column;
      }

      .footer-content {
        grid-template-columns: repeat(2, 1fr);
      }

      .footer {
        padding: 40px 0;
      }
    }

    @media (max-width: 600px) {
      .gallery-grid {
        grid-template-columns: 1fr;
      }

      .hero-bg {
        height: 300px;
      }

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

    /* Mobile Hero Slider */
    .mobile-hero-slider {
      display: none;
      height: 194px;
      width: 100%;
      position: relative;
      overflow: hidden;
    }

    .mobile-hero-wrapper {
      display: flex;
      height: 100%;
      transition: transform 0.3s ease-out;
    }

    .mobile-hero-slide {
      width: 100%;
      height: 100%;
      flex-shrink: 0;
    }

    .mobile-hero-slide img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }
    
    .mobile-slider-dots {
        position: absolute;
        bottom: 10px;
        left: 50%;
        transform: translateX(-50%);
        display: flex;
        gap: 8px;
        z-index: 10;
    }
    
    .mobile-slider-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: rgba(255,255,255,0.5);
        cursor: pointer;
    }
    
    .mobile-slider-dot.active {
        background: white;
    }


    /* Mobile Welcome Section */
    .mobile-welcome {
      display: none;
      text-align: center;
      padding: 20px;
    }

    .mobile-welcome h1 {
      font-size: 24px;
      margin-bottom: 10px;
    }

    .mobile-welcome p {
      color: #919191;
      margin-bottom: 20px;
    }

    .mobile-program-btn {
      background: var(--primary-red);
      color: white;
      font-weight: 600;
      border: none;
      border-radius: 7px;
      padding: 12px 24px;
      margin-bottom: 20px;
      cursor: pointer;
      width: 100%;
      text-align: center;
    }

    .mobile-program-list {
      display: flex;
      flex-direction: column;
      gap: 15px;
      margin-bottom: 30px;
    }

    .mobile-program-item {
      display: flex;
      align-items: center;
      background: #efefef;
      padding: 15px;
      border-radius: 8px;
      gap: 15px;
    }

    .mobile-program-dot {
      width: 18px;
      height: 18px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      background: var(--primary-red);
      border-radius: 50%;
      font-size: 12px;
      font-weight: 700;
    }

    .mobile-program-text {
      font-size: 14px;
      font-weight: 600;
      color: #919191;
    }

    /* Mobile Image Gallery */
    .mobile-image-gallery {
      display: none;
      margin-bottom: 30px;
      grid-template-columns: repeat(3, 1fr);
      gap: 10px;
      padding: 0 20px;
    }

    .mobile-image-gallery img {
      width: 100%;
      height: 100px;
      /* Fixed height for consistency */
      object-fit: cover;
      border-radius: 14px;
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

    /* Mobile Programs Section */
    .mobile-programs {
      display: none;
      padding: 20px;
    }

    .mobile-programs-header {
      text-align: center;
      margin-bottom: 20px;
    }

    .mobile-programs-header h2 {
      font-size: 24px;
      margin-bottom: 10px;
    }

    .mobile-programs-header p {
      color: var(--text-gray);
      font-size: 14px;
    }

    .mobile-program-grid {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 15px;
    }

    .mobile-program-card {
      background: white;
      border-radius: 14px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
      overflow: hidden;
      position: relative;
    }

    .mobile-program-card img {
      width: 100%;
      height: 120px;
      object-fit: cover;
    }

    .mobile-program-card-content {
      padding: 15px;
    }

    .mobile-program-card-title {
      font-size: 16px;
      font-weight: 600;
      margin-bottom: 10px;
    }

    .mobile-program-card-desc {
      font-size: 12px;
      color: var(--text-gray);
      margin-bottom: 10px;
    }

    .mobile-program-card-arrow {
      position: absolute;
      bottom: 10px;
      right: 10px;
      width: 30px;
      height: 30px;
      background: var(--primary-red);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
    }

    /* Mobile Dream Section */
    .mobile-dream {
      display: none;
      padding: 20px;
    }

    .mobile-dream-content {
      text-align: center;
      margin-bottom: 20px;
    }

    .mobile-dream-subtitle {
      font-size: 18px;
      color: var(--text-gray);
      font-weight: 500;
    }

    .mobile-dream-title {
      font-size: 24px;
      margin: 10px 0;
      line-height: 1.2;
    }

    .mobile-dream-tagline {
      font-size: 18px;
      color: var(--text-gray);
      margin-bottom: 20px;
    }

    .mobile-dream-buttons {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 10px;
      margin-bottom: 20px;
    }

    .mobile-db-item {
      padding: 10px;
      border-radius: 6px;
      color: white;
      display: flex;
      align-items: center;
      font-size: 12px;
    }

    .mobile-db-dot {
      width: 16px;
      height: 16px;
      background: white;
      border-radius: 50%;
      margin-right: 10px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 11px;
      font-weight: 700;
      color: var(--primary-red);
    }

    .mobile-dream-image {
      position: relative;
      margin-bottom: 20px;
    }

    .mobile-dream-image img {
      width: 100%;
      height: auto;
      border-radius: 14px;
    }

    .mobile-dream-box {
      background: var(--primary-red);
      color: white;
      padding: 15px;
      border-radius: 14px;
      text-align: center;
      margin-top: -30px;
      position: relative;
      z-index: 1;
    }

    .mobile-dream-box-title {
      font-size: 18px;
      font-weight: 700;
      margin-bottom: 5px;
    }

    .mobile-dream-box-desc {
      font-size: 14px;
    }

    /* Mobile Gallery Section */
    .mobile-gallery {
      display: none;
      padding: 20px;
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
      grid-template-columns: repeat(2, 1fr);
      gap: 10px;
    }

    .mobile-gallery-item {
      height: 150px;
      border-radius: 10px;
      overflow: hidden;
    }

    .mobile-gallery-item img {
      width: 100%;
      height: 100%;
      object-fit: cover;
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
      justify-content: center; /* Center the logo */
      gap: 8px;
      font-size: 18px;
      font-weight: 700;
      color: white;
      margin-bottom: 15px;
    }

    .mobile-footer-logo span {
      display: none; /* Hide text as requested */
    }

    .mobile-footer-logo img {
      height: 40px; /* Slightly larger for emphasis since text is gone */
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
      .hero-slider,
      .welcome-container,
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

      .mobile-hero-slider {
        display: block;
      }

      .mobile-welcome {
        display: block;
      }

      .mobile-image-gallery {
        display: grid;
      }

      .mobile-profile {
        display: block;
      }

      .mobile-benefits {
        display: block;
      }

      .mobile-programs {
        display: block;
      }

      .mobile-dream {
        display: block;
      }

      .mobile-gallery {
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
        z-index: 1000;
        background: white;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
      }

      .logo img {
        height: 40px;
      }

      .nav-links {
        display: none;
      }

      .nav-line {
        height: 3px;
      }
    }
</style>

<!-- Desktop Hero Slider -->
<div class="hero-wrapper">
    <div class="hero-slider" id="heroSlider">
        <div class="slider-container" id="sliderContainer">
            <div class="slide active">
                <img src="{{ asset('assets/image/1.png') }}" style="width: 100%; height: 100%; object-fit: cover;" alt="Slide 1">
            </div>
            <div class="slide">
                <img src="{{ asset('assets/image/2.png') }}" style="width: 100%; height: 100%; object-fit: cover;" alt="Slide 2">
            </div>
        </div>
        <div class="slider-nav">
            <div class="slider-dot active" data-slide="0"></div>
            <div class="slider-dot" data-slide="1"></div>
        </div>
    </div>
</div>

<!-- Mobile Hero Slider (Swipable & Auto) -->
<div class="mobile-hero-slider" id="mobileHeroSlider">
    <div class="mobile-hero-wrapper" id="mobileHeroWrapper">
        <div class="mobile-hero-slide">
            <img src="{{ asset('assets/image/1.png') }}" alt="Mobile Slide 1">
        </div>
        <div class="mobile-hero-slide">
            <img src="{{ asset('assets/image/2.png') }}" alt="Mobile Slide 2">
        </div>
    </div>
    <div class="mobile-slider-dots">
        <div class="mobile-slider-dot active" data-index="0"></div>
        <div class="mobile-slider-dot" data-index="1"></div>
    </div>
</div>

<!-- Desktop Welcome Section -->
<div class="welcome-container">
    <div style="margin-bottom: 20px;" class="fade-in">
        <h1 style="font-size: 24px; font-weight: 600; color: #3c3c3c;">Selamat Datang di</h1>
        <p style="font-weight: 600; color: #919191;">www.lpkcahayatanusudrajat.com</p>
    </div>

    <div class="hero-stats-grid">
        <div class="fade-in fade-in-delay-1">
            <button class="btn-primary" style="margin-bottom: 20px;">PROGRAM KAMI</button>
            <div class="program-list">
                <div class="program-item-row">
                    <div class="p-dot">✓</div>
                    <div class="p-text">Program Pelatihan Kerja</div>
                </div>
                <div class="program-item-row">
                    <div class="p-dot">✓</div>
                    <div class="p-text">Program Studi Reguler</div>
                </div>
                <div class="program-item-row">
                    <div class="p-dot">✓</div>
                    <div class="p-text">Persiapan Magang</div>
                </div>
            </div>
        </div>

        <div class="hero-cards-row fade-in fade-in-delay-2">
            <img src="{{ asset('assets/image/3.jpg') }}" class="red-card-placeholder" style="object-fit: cover; padding: 0;" alt="Card 1">
            <img src="{{ asset('assets/image/4.jpg') }}" class="red-card-placeholder" style="object-fit: cover; padding: 0;" alt="Card 2">
            <img src="{{ asset('assets/image/5.jpg') }}" class="red-card-placeholder" style="object-fit: cover; padding: 0;" alt="Card 3">
        </div>
    </div>
</div>

<!-- Mobile Welcome Section -->
<div class="mobile-welcome fade-in">
    <h1>Selamat Datang di</h1>
    <p>www.lpkcahayatanusudrajat.com</p>
    <button class="mobile-program-btn">PROGRAM KAMI</button>
    <div class="mobile-program-list">
        <div class="mobile-program-item">
            <div class="mobile-program-dot">✓</div>
            <div class="mobile-program-text">Program Pelatihan Kerja</div>
        </div>
        <div class="mobile-program-item">
            <div class="mobile-program-dot">✓</div>
            <div class="mobile-program-text">Program Studi Reguler</div>
        </div>
        <div class="mobile-program-item">
            <div class="mobile-program-dot">✓</div>
            <div class="mobile-program-text">Persiapan Magang</div>
        </div>
    </div>
</div>

<!-- Mobile Image Gallery -->
<div class="mobile-image-gallery fade-in fade-in-delay-1">
    <img src="{{ asset('assets/image/3.jpg') }}" alt="Program 1">
    <img src="{{ asset('assets/image/4.jpg') }}" alt="Program 2">
    <img src="{{ asset('assets/image/5.jpg') }}" alt="Program 3">
</div>

<!-- Desktop Profile Section -->
<div class="section-content">
    <div class="profile-layout">
        <img src="{{ asset('assets/image/6.png') }}" class="fade-in" style="object-fit: cover; display: block;" alt="Profile LPK">
        <div class="profile-info">
            <h2 class="section-title fade-in">
                <span class="text-red">{{ __('Profil LPK') }}</span>
                <span class="divider-v"></span>
                <span>{{ __('Cahaya Tanu Sudrajat') }}</span>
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
                    {{ __('Tahun Pengalaman') }}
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

    <div class="programs-header fade-in">
        <h2>{{ __('Program Pelatihan Unggulan') }}</h2>
        <p class="fade-in fade-in-delay-1">{{ __('Untuk mendukung kesuksesan peserta didik, kami menyediakan berbagai program yang disesuaikan dengan minat dan tujuan karier, di antaranya:') }}</p>
    </div>

    <div class="program-grid">
        @foreach($featuredPrograms as $program)
        <div class="program-card fade-in fade-in-delay-{{ $loop->iteration }}">
            @if($program->featured_image)
                <img src="{{ asset($program->featured_image) }}" class="pc-image" style="object-fit: cover;" alt="{{ $program->name }}">
            @else
                <img src="{{ asset('assets/image/galeri/b' . (($loop->index % 8) + 1) . '.jpeg') }}" class="pc-image" style="object-fit: cover;" onerror="this.src='{{ asset('assets/image/placeholder.jpg') }}'" alt="{{ $program->name }}">
            @endif
            <div class="card-content">
                <h3 class="pc-title">{{ $program->name }}</h3>
                <p class="pc-desc">{{ Str::limit($program->description, 100) }}</p>
                <a href="{{ route('programs.show', $program->slug) }}" class="pc-arrow">
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
        @endforeach
    </div>

    <div class="dream-layout">
        <div class="dream-content">
            <div class="dream-subtitle fade-in">{{ __('Wujudkan') }}</div>
            <h2 class="dream-title fade-in">{{ __('Mimpi Kalian Untuk Berkarir di Jepang') }}</h2>
            <div class="dream-tagline fade-in fade-in-delay-1">{{ __('Bersama LPK Cahaya Tanu Sudrajat') }}</div>

            <div class="dream-buttons">
                <div class="db-row fade-in fade-in-delay-2">
                    <div class="db-item bg-pink">
                        <div class="db-dot"><i class="fas fa-check"></i></div>Mentor Profesional
                    </div>
                    <div class="db-item bg-red">
                        <div class="db-dot"><i class="fas fa-check"></i></div>Lembaga Resmi
                    </div>
                </div>
                <div class="db-row fade-in fade-in-delay-3">
                    <div class="db-item bg-pink">
                        <div class="db-dot"><i class="fas fa-check"></i></div>Kurikulum Lengkap
                    </div>
                    <div class="db-item bg-red">
                        <div class="db-dot"><i class="fas fa-check"></i></div>Pasti Berangkat
                    </div>
                </div>
                <div class="db-row fade-in fade-in-delay-4">
                    <div class="db-item bg-pink">
                        <div class="db-dot"><i class="fas fa-check"></i></div>Bersetifikat
                    </div>
                    <div class="db-item bg-red">
                        <div class="db-dot"><i class="fas fa-check"></i></div>Pendampingan Penuh
                    </div>
                </div>
            </div>
        </div>

        <div class="dream-image-placeholder fade-in fade-in-delay-2">
            <img src="{{ asset('assets/image/11.png') }}" style="width: 100%; height: 100%; object-fit: cover; border-radius: 14px;" alt="Dream Career">
            <div class="dream-left-box">
                <h3 class="dream-box-title">LPK Cahaya<br>Tanu Sudrajat</h3>
                <p class="dream-box-desc">Wujudkan impian Anda merintis karir di Jepang</p>
                <p class="dream-box-desc">dengan langkah pasti dan masa depan yang cerah</p>
            </div>
        </div>
    </div>

    <div class="gallery-section">
        <h2 style="font-size: 40px; margin-bottom: 10px;" class="fade-in">{{ __('Galeri Alumni') }}</h2>
        <p style="color: #767676; font-weight: 600;" class="fade-in fade-in-delay-1">{{ __('Menjadi lembaga kerja profesional yang mencetak tenaga kerja terampil') }}</p>

        <div class="gallery-grid">
            @foreach($galleryPhotos->take(8) as $photo)
            <div class="gallery-item fade-in fade-in-delay-{{ ($loop->index % 4) + 1 }}">
                @if(Str::startsWith($photo->path, 'assets/'))
                     <img src="{{ asset($photo->path) }}" alt="{{ $photo->caption }}">
                @else
                     <img src="{{ asset('storage/' . $photo->path) }}" alt="{{ $photo->caption }}">
                @endif
            </div>
            @endforeach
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

<!-- Mobile Programs Section -->
<div class="mobile-programs fade-in">
    <div class="mobile-programs-header">
        <h2>Program Pelatihan Unggulan</h2>
        <p>Persiapan SSW (Tokutei Ginoi) dengan kurikulum terbaik</p>
    </div>
    <div class="mobile-program-grid">
        @foreach($featuredPrograms as $program)
        <div class="mobile-program-card fade-in fade-in-delay-{{ $loop->iteration }}">
            @if($program->featured_image)
                <img src="{{ asset('storage/' . $program->featured_image) }}" alt="{{ $program->name }}">
            @else
                <img src="{{ asset('assets/image/galeri/b' . (($loop->index % 8) + 1) . '.jpeg') }}" onerror="this.src='{{ asset('assets/image/placeholder.jpg') }}'" alt="{{ $program->name }}">
            @endif
            <div class="mobile-program-card-content">
                <h3 class="mobile-program-card-title">{{ Str::limit($program->name, 20) }}</h3>
                <p class="mobile-program-card-desc">{{ Str::limit($program->description, 50) }}</p>
                <a href="{{ route('programs.show', $program->slug) }}" class="mobile-program-card-arrow">
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
        @endforeach
    </div>
</div>

<!-- Mobile Dream Section -->
<div class="mobile-dream fade-in">
    <div class="mobile-dream-content">
        <div class="mobile-dream-subtitle">Wujudkan</div>
        <h2 class="mobile-dream-title">Mimpi Kalian Untuk Berkarir di Jepang</h2>
        <div class="mobile-dream-tagline">Bersama LPK Cahaya Tanu Sudrajat</div>
    </div>
    <div class="mobile-dream-buttons">
        <div class="mobile-db-item bg-pink">
            <div class="mobile-db-dot"></div>
            Mentor Profesional
        </div>
        <div class="mobile-db-item bg-red">
            <div class="mobile-db-dot"></div>
            Lembaga Resmi
        </div>
        <div class="mobile-db-item bg-pink">
            <div class="mobile-db-dot"></div>
            Kurikulum Lengkap
        </div>
        <div class="mobile-db-item bg-red">
            <div class="mobile-db-dot"></div>
            Pasti Berangkat
        </div>
        <div class="mobile-db-item bg-pink">
            <div class="mobile-db-dot"></div>
            Bersetifikat
        </div>
        <div class="mobile-db-item bg-red">
            <div class="mobile-db-dot"></div>
            Pendampingan Penuh
        </div>
    </div>
    <div class="mobile-dream-image fade-in fade-in-delay-1">
        <img src="{{ asset('assets/image/11.png') }}" alt="Dream Career">
        <div class="mobile-dream-box">
            <h3 class="mobile-dream-box-title">LPK Cahaya Tanu Sudrajat</h3>
            <p class="mobile-dream-box-desc">Wujudkan impian Anda merintis karir di Jepang dengan langkah pasti dan masa depan yang cerah</p>
        </div>
    </div>
</div>

<!-- Mobile Gallery Section -->
<div class="mobile-gallery fade-in">
    <div class="mobile-gallery-header">
        <h2>Galeri Alumni</h2>
        <p>Menjadi lembaga kerja profesional yang mencetak tenaga kerja terampil</p>
    </div>
    <div class="mobile-gallery-grid">
        @foreach($galleryPhotos->take(8) as $photo)
        <div class="mobile-gallery-item fade-in fade-in-delay-{{ ($loop->index % 4) + 1 }}">
            @if(Str::startsWith($photo->path, 'assets/'))
                 <img src="{{ asset($photo->path) }}" alt="{{ $photo->caption }}">
            @else
                 <img src="{{ asset('storage/' . $photo->path) }}" alt="{{ $photo->caption }}">
            @endif
        </div>
        @endforeach
    </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    
    // --- 1. DESKTOP SLIDER ---
    const slides = document.querySelectorAll('.slide');
    const dots = document.querySelectorAll('.slider-dot');
    
    if (slides.length > 0) {
      let currentSlide = 0;
      const slideInterval = 3000;

      function showSlide(index) {
        slides.forEach(s => s.classList.remove('active'));
        dots.forEach(d => d.classList.remove('active'));
        
        if (index >= slides.length) index = 0;
        if (index < 0) index = slides.length - 1;

        slides[index].classList.add('active');
        if(dots[index]) dots[index].classList.add('active');
        currentSlide = index;
      }

      function nextSlide() { showSlide(currentSlide + 1); }
      setInterval(nextSlide, slideInterval);

      dots.forEach((dot, index) => {
        dot.addEventListener('click', () => showSlide(index));
      });
    }

    // --- 2. MOBILE HERO SLIDER (SWIPE + AUTO) ---
    const mobileHeroWrapper = document.getElementById('mobileHeroWrapper');
    const mobileSlides = document.querySelectorAll('.mobile-hero-slide');
    const mobileDots = document.querySelectorAll('.mobile-slider-dot');
    
    if (mobileHeroWrapper && mobileSlides.length > 0) {
        let mobileCurrentIndex = 0;
        let startX = 0;
        let isDragging = false;
        
        // Function to update slide
        function updateMobileSlide() {
            mobileHeroWrapper.style.transform = `translateX(-${mobileCurrentIndex * 100}%)`;
            mobileDots.forEach((dot, index) => {
                if (index === mobileCurrentIndex) dot.classList.add('active');
                else dot.classList.remove('active');
            });
        }
        
        // Auto Slide
        setInterval(() => {
            if(!isDragging) {
                mobileCurrentIndex++;
                if (mobileCurrentIndex >= mobileSlides.length) mobileCurrentIndex = 0;
                updateMobileSlide();
            }
        }, 3000);
        
        // Touch Events for Swipe
        mobileHeroWrapper.addEventListener('touchstart', (e) => {
            startX = e.touches[0].clientX;
            isDragging = true;
        });

        mobileHeroWrapper.addEventListener('touchmove', (e) => {
            if (!isDragging) return;
        });

        mobileHeroWrapper.addEventListener('touchend', (e) => {
            isDragging = false;
            const endX = e.changedTouches[0].clientX;
            const diffX = startX - endX;

            if (Math.abs(diffX) > 50) { // Threshold 50px
                if (diffX > 0) {
                    // Swipe Left (Next)
                    mobileCurrentIndex++;
                    if (mobileCurrentIndex >= mobileSlides.length) mobileCurrentIndex = 0;
                } else {
                    // Swipe Right (Prev)
                    mobileCurrentIndex--;
                    if (mobileCurrentIndex < 0) mobileCurrentIndex = mobileSlides.length - 1;
                }
                updateMobileSlide();
            }
        });
        
        // Dots Click
        mobileDots.forEach((dot, index) => {
            dot.addEventListener('click', () => {
                mobileCurrentIndex = index;
                updateMobileSlide();
            });
        });
    }

  });
</script>
@endsection