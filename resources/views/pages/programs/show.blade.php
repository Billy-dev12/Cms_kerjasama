@extends('layouts.app')

@section('title', $program->title)

@section('content')
    <div class="container py-5">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('program.index') }}">Program</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ Str::limit($program->title, 40) }}</li>
            </ol>
        </nav>

        <article class="bg-white p-4 p-md-5 shadow-lg rounded">
            <h1 class="mb-4 text-primary">{{ $program->title }}</h1>
            
            @if ($program->thumbnail)
                <img src="{{ asset('uploads/' . $program->thumbnail) }}" class="img-fluid rounded mb-4" alt="{{ $program->title }}">
            @endif

            {{-- Konten Utama Program (dari TinyMCE/Filament) --}}
            <section class="program-content mb-5">
                {!! $program->description !!} 
            </section>
            
            <hr>

            <div class="row text-muted">
                <div class="col-md-6">
                    <p><strong><i class="bi bi-calendar-check me-2"></i> Tanggal Publikasi:</strong> {{ $program->created_at->translatedFormat('d F Y') }}</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <a href="{{ route('contact.show') }}" class="btn btn-success btn-lg mt-3">Daftar Sekarang <i class="bi bi-send-fill ms-2"></i></a>
                </div>
            </div>
        </article>
        
    </div>
@endsection