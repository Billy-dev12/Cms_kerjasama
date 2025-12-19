@extends('layouts.app')

@section('title', 'Daftar Semua Program')

@section('content')
    <div class="container py-5">
        <h1 class="text-center mb-5 text-primary">Katalog Program Kami</h1>

        @if ($programs->count() > 0)
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
                @foreach ($programs as $program)
                    <div class="col">
                        <div class="card h-100 shadow-sm border-0">
                            {{-- Tampilkan thumbnail, sesuaikan path file upload Anda --}}
                            @if ($program->thumbnail)
                                <img src="{{ asset('storage/' . $program->thumbnail) }}" class="card-img-top"
                                    alt="{{ $program->title }}" style="height: 200px; object-fit: cover;">
                            @else
                                <img src="https://via.placeholder.com/400x200?text=No+Image" class="card-img-top" alt="No Image">
                            @endif

                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title">{{ $program->title }}</h5>
                                {{-- Tampilkan deskripsi singkat --}}
                                <p class="card-text text-muted">{{ Str::limit(strip_tags($program->description), 80) }}</p>

                                <div class="mt-auto pt-3">
                                    <a href="{{ route('program.show', $program->slug) }}"
                                        class="btn btn-sm btn-outline-primary">Lihat Detail <i class="bi bi-arrow-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Tampilkan Pagination Link --}}
            <div class="mt-5 d-flex justify-content-center">
                {{ $programs->links('vendor.pagination.bootstrap-5') }}
                {{-- Pastikan Anda menjalankan php artisan vendor:publish --tag=laravel-pagination jika linknya error --}}
            </div>

        @else
            <div class="alert alert-info text-center">
                Belum ada program yang dipublikasikan saat ini.
            </div>
        @endif
    </div>
@endsection