{{-- resources/views/layouts/navbar.blade.php --}}

<nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">Nama Perusahaan</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}">{{ __('Home') }}</a>
                </li>
                <li class="nav-item">
                    {{-- TAMBAHKAN LINK INI --}}
                    <a class="nav-link" href="{{ route('about') }}">{{ __('Tentang Kami') }}</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('program.index') }}">{{ __('Program') }}</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('gallery.index') }}">{{ __('Galeri') }}</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('blog.index') }}">{{ __('Blog') }}</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link btn btn-primary text-white ms-lg-2" href="{{ route('contact.show') }}">{{ __('Hubungi Kami') }}</a>
                </li>
                <li class="nav-item dropdown ms-lg-3">
                    <a class="nav-link dropdown-toggle" href="#" id="languageDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false" style="display: flex; align-items: center; gap: 5px;">
                        <i class="fas fa-globe"></i> {{ strtoupper(app()->getLocale()) }}
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="languageDropdown">
                        <li>
                            <a class="dropdown-item {{ app()->getLocale() == 'id' ? 'active' : '' }}" href="{{ route('lang.switch', 'id') }}">
                                <img src="https://flagcdn.com/w20/id.png" alt="Indonesia" style="width: 20px; margin-right: 8px;"> Indonesia
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item {{ app()->getLocale() == 'en' ? 'active' : '' }}" href="{{ route('lang.switch', 'en') }}">
                                <img src="https://flagcdn.com/w20/us.png" alt="English" style="width: 20px; margin-right: 8px;"> English
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item {{ app()->getLocale() == 'ja' ? 'active' : '' }}" href="{{ route('lang.switch', 'ja') }}">
                                <img src="https://flagcdn.com/w20/jp.png" alt="Japan" style="width: 20px; margin-right: 8px;"> 日本語
                            </a>
                        </li>
                    </ul>
            </ul>
        </div>
    </div>
</nav>