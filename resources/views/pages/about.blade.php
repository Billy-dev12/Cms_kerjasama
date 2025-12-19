{{-- resources/views/pages/about.blade.php --}}

@extends('layouts.app')

@section('title', 'Tentang Kami')

@section('content')
    <div class="container py-5">
        <h1 class="text-center mb-4">Tentang Kami</h1>
        
        <div class="row mb-5">
            <div class="col-md-8 offset-md-2 text-center">
                <p class="lead">Kami adalah pusat pendidikan dan pelatihan bahasa dan budaya yang berkomitmen penuh untuk membuka peluang karir global bagi generasi muda Indonesia.</p>
                <img src="/images/about-us-hero.jpg" class="img-fluid rounded shadow" alt="Tim Kami">
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body">
                        <h2 class="card-title text-primary"><i class="bi bi-eye-fill me-2"></i> Visi</h2>
                        <p class="card-text">Menjadi lembaga terdepan dalam mempersiapkan tenaga kerja profesional yang kompeten dan berdaya saing global, khususnya di pasar Asia Timur.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body">
                        <h2 class="card-title text-success"><i class="bi bi-geo-alt-fill me-2"></i> Misi</h2>
                        <ul class="list-unstyled">
                            <li><i class="bi bi-check-lg me-2"></i> Menyediakan kurikulum pelatihan yang sesuai standar industri.</li>
                            <li><i class="bi bi-check-lg me-2"></i> Menciptakan lingkungan belajar yang disiplin dan profesional.</li>
                            <li><i class="bi bi-check-lg me-2"></i> Memberikan bimbingan karir yang berkelanjutan.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        
        {{-- Bagian Sejarah Perusahaan (Opsional) --}}
        <hr class="my-5">
        <h2 class="text-center mb-4">Sejarah Singkat</h2>
        <p>Didirikan pada tahun 2010, kami memulai perjalanan dari sebuah komunitas kecil yang fokus pada pertukaran budaya hingga berkembang menjadi lembaga pelatihan formal yang telah meluluskan ratusan alumni yang bekerja di luar negeri.</p>

    </div>
@endsection