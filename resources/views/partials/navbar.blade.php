<!-- Sticky Navbar (Desktop & Mobile) -->
<nav class="navbar">
    <div class="logo">
        <a href="{{ route('home') }}">
            <img src="{{ asset('assets/image/logo.png') }}" alt="LPK Logo">
        </a>
    </div>
    <div class="nav-links">
        <a href="{{ route('home') }}" class="nav-item {{ request()->routeIs('home') ? 'active' : '' }}">{{ __('Home') }}</a>
        <a href="{{ route('about') }}" class="nav-item {{ request()->routeIs('about') ? 'active' : '' }}">{{ __('Tentang Kami') }}</a>
        <div class="nav-item dropdown">
            {{ __('Program') }}
            <div class="dropdown-menu">
                @foreach($navbarPrograms as $program)
                    <a href="{{ route('programs.show', $program->slug) }}" class="dropdown-item">
                        <i class="fas fa-check dropdown-icon"></i>{{ $program->name }}
                    </a>
                @endforeach
            </div>
        </div>
        <a href="{{ route('gallery.index') }}" class="nav-item {{ request()->routeIs('gallery.index') ? 'active' : '' }}">{{ __('Galeri') }}</a>
        <a href="{{ route('blog.index') }}" class="nav-item {{ request()->routeIs('blog.index') ? 'active' : '' }}">{{ __('Blog') }}</a>
        <a href="{{ route('contact.show') }}" class="nav-item {{ request()->routeIs('contact.show') ? 'active' : '' }}">{{ __('Hubungi Kami') }}</a>

        <div class="nav-item dropdown">
            <a href="#" class="nav-link dropdown-toggle" style="display: flex; align-items: center; gap: 5px; color: inherit; text-decoration: none;">
                <i class="fas fa-globe"></i> {{ strtoupper(app()->getLocale()) }}
            </a>
            <div class="dropdown-menu dropdown-menu-end">
                <a href="#" onclick="event.preventDefault(); changeLanguage('id');" class="dropdown-item">
                    <img src="https://flagcdn.com/w20/id.png" alt="ID" style="width: 20px; margin-right: 8px;"> Indonesia
                </a>
                <a href="#" onclick="event.preventDefault(); changeLanguage('en');" class="dropdown-item">
                    <img src="https://flagcdn.com/w20/us.png" alt="EN" style="width: 20px; margin-right: 8px;"> English
                </a>
                <a href="#" onclick="event.preventDefault(); changeLanguage('ja');" class="dropdown-item">
                    <img src="https://flagcdn.com/w20/jp.png" alt="JA" style="width: 20px; margin-right: 8px;"> 日本語
                </a>
            </div>
        </div>
    </div>
    <!-- Mobile Menu Toggle -->
    <div class="mobile-menu-toggle">
        <i class="fas fa-bars"></i>
    </div>
</nav>

<!-- Mobile Menu -->
<div class="mobile-menu-overlay"></div>
<div class="mobile-menu">
    <div class="mobile-menu-header">
        <div class="mobile-menu-title">{{ __('Menu') }}</div>
        <div class="mobile-menu-close">
            <i class="fas fa-times"></i>
        </div>
    </div>
    <div class="mobile-nav-links">
        <a href="{{ route('home') }}" class="mobile-nav-item">{{ __('Home') }}</a>
        <a href="{{ route('about') }}" class="mobile-nav-item">{{ __('Tentang Kami') }}</a>
        <div class="mobile-dropdown mobile-nav-item">
            <div class="mobile-dropdown-toggle">
                <span>{{ __('Program') }}</span>
                <i class="fas fa-chevron-down"></i>
            </div>
            <div class="mobile-dropdown-menu">
                @foreach($navbarPrograms as $program)
                    <a href="{{ route('programs.show', $program->slug) }}" class="mobile-dropdown-item">{{ $program->name }}</a>
                @endforeach
            </div>
        </div>
        <a href="{{ route('gallery.index') }}" class="mobile-nav-item">{{ __('Galeri') }}</a>
        <a href="{{ route('blog.index') }}" class="mobile-nav-item">{{ __('Blog') }}</a>
        <a href="{{ route('contact.show') }}" class="mobile-nav-item">{{ __('Hubungi Kami') }}</a>
        
        <hr style="margin: 15px 0; border: 0; border-top: 1px solid #eee;">
        
        <!-- Mobile Language Dropdown -->
        <div class="mobile-dropdown mobile-nav-item">
            <div class="mobile-dropdown-toggle">
                <span><i class="fas fa-globe" style="margin-right: 8px;"></i> {{ __('Language') }} ({{ strtoupper(app()->getLocale()) }})</span>
                <i class="fas fa-chevron-down"></i>
            </div>
            <div class="mobile-dropdown-menu">
                <a href="#" onclick="event.preventDefault(); changeLanguage('id');" class="mobile-dropdown-item">
                     <img src="https://flagcdn.com/w20/id.png" alt="ID" style="width: 20px; margin-right: 5px;"> Indonesia
                </a>
                <a href="#" onclick="event.preventDefault(); changeLanguage('en');" class="mobile-dropdown-item">
                    <img src="https://flagcdn.com/w20/us.png" alt="EN" style="width: 20px; margin-right: 5px;"> English
                </a>
                <a href="#" onclick="event.preventDefault(); changeLanguage('ja');" class="mobile-dropdown-item">
                    <img src="https://flagcdn.com/w20/jp.png" alt="JA" style="width: 20px; margin-right: 5px;"> 日本語
                </a>
            </div>
        </div>
    </div>
</div>

<div class="nav-line"></div>