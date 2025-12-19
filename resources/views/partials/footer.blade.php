<!-- Desktop Footer -->
<footer class="footer">
    <div style="padding: 0 64px;">
        <div class="footer-content">
            <!-- Column 1: Logo & About -->
            <div>
                <div class="footer-logo">
                    <img src="{{ asset('assets/image/logo_putih.png') }}" alt="LPK Logo">
                </div>
                <p style="color: #ccc; font-size: 14px; line-height: 1.6; margin-bottom: 20px;">
                    {{ __('LPK Cahaya Tanu Sudrajat adalah lembaga pelatihan kerja terpercaya untuk persiapan karir di Jepang.') }}
                </p>
                <div class="footer-social">
                    <a href="https://www.instagram.com/kinasih_lpkcts/" title="Instagram" target="_blank"><i class="fab fa-instagram"></i></a>
                    <a href="#" title="Facebook" target="_blank"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" title="LinkedIn" target="_blank"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>

            <!-- Column 2: Program -->
            <div>
                <h3 class="footer-title">{{ __('Program') }}</h3>
                <ul class="footer-list">
                    @foreach($navbarPrograms as $program)
                    <li>
                        <i class="fas fa-check"></i>
                        <a href="{{ route('programs.show', $program->slug) }}">{{ $program->name }}</a>
                    </li>
                    @endforeach
                </ul>
            </div>

            <!-- Column 3: Perusahaan -->
            <div>
                <h3 class="footer-title">{{ __('Perusahaan') }}</h3>
                <ul class="footer-list">
                    <li>
                        <i class="fas fa-chevron-right"></i>
                        <a href="{{ route('about') }}">{{ __('Tentang Kami') }}</a>
                    </li>
                    <li>
                        <i class="fas fa-chevron-right"></i>
                        <a href="{{ route('team.index') }}">{{ __('Tim Kami') }}</a>
                    </li>
                    <li>
                        <i class="fas fa-chevron-right"></i>
                        <a href="{{ route('blog.index') }}">{{ __('Blog & Artikel') }}</a>
                    </li>
                </ul>
            </div>

            <!-- Column 4: Kontak -->
            <div>
                <h3 class="footer-title">{{ __('Hubungi Kami') }}</h3>
                <ul class="footer-list">
                    <li>
                        <i class="fas fa-map-marker-alt"></i>
                        <a href="#">Jl. Caringin No.113, Babakan Ciparay, Kec. Babakan Ciparay, Kota Bandung, Jawa Barat 40223</a>
                    </li>
                    <li>
                        <i class="fas fa-phone"></i>
                        <a href="tel:+6281321161615">+62 813-2116-1615</a>
                    </li>
                    <li>
                        <i class="fas fa-envelope"></i>
                        <a href="mailto:cahayatanusudrajat@gmail.com">cahayatanusudrajat@gmail.com</a>
                    </li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; {{ date('Y') }} LPK Cahaya Tanu Sudrajat. {{ __('Semua hak dilindungi.') }} | {{ __('Trusted Partner For Study & Career In Japan') }}</p>
        </div>
    </div>
</footer>

<!-- Mobile Footer -->
<div class="mobile-footer">
    <div class="mobile-footer-logo">
        <img src="{{ asset('assets/image/logo_putih.png') }}" alt="LPK Logo">
        <span>LPK Cahaya Tanu Sudrajat</span>
    </div>
    <p class="mobile-footer-desc">
        {{ __('LPK Cahaya Tanu Sudrajat adalah lembaga pelatihan kerja terpercaya untuk persiapan karir di Jepang.') }}
    </p>
    <div class="mobile-footer-social">
        <a href="https://www.instagram.com/kinasih_lpkcts/" title="Instagram" target="_blank"><i class="fab fa-instagram"></i></a>
        <a href="#" title="Facebook" target="_blank"><i class="fab fa-facebook-f"></i></a>
        <a href="#" title="LinkedIn" target="_blank"><i class="fab fa-linkedin-in"></i></a>
    </div>
    <div class="mobile-footer-links">
        <div class="mobile-footer-column">
            <h3>{{ __('Program') }}</h3>
                <ul class="mobile-footer-list">
                    @foreach($navbarPrograms as $program)
                    <li><a href="{{ route('programs.show', $program->slug) }}">{{ $program->name }}</a></li>
                    @endforeach
                </ul>
        </div>
        <div class="mobile-footer-column">
            <h3>{{ __('Perusahaan') }}</h3>
            <ul class="mobile-footer-list">
                <li><a href="{{ route('about') }}">{{ __('Tentang Kami') }}</a></li>
                <li><a href="{{ route('team.index') }}">{{ __('Tim Kami') }}</a></li>
                <li><a href="{{ route('blog.index') }}">{{ __('Blog & Artikel') }}</a></li>
            </ul>
        </div>
    </div>
    <div class="mobile-footer-bottom">
        <p>&copy; {{ date('Y') }} LPK Cahaya Tanu Sudrajat. {{ __('Semua hak dilindungi.') }} | {{ __('Trusted Partner For Study & Career In Japan') }}</p>
    </div>
</div>