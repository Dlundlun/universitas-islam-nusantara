@extends('layouts.app')

@section('title', 'Fasilitas Kampus — Universitas Islam Nusantara')
@section('meta_description', 'Fasilitas kampus Universitas Islam Nusantara untuk mendukung kegiatan akademik dan pembinaan mahasiswa.')

@section('content')
    <section class="relative bg-primary text-on-primary py-gutter-xl overflow-hidden">
        <div class="geo-pattern absolute inset-0 pointer-events-none" aria-hidden="true"></div>
        <div class="relative max-w-7xl mx-auto px-page-margin flex flex-col gap-gutter-sm">
            <nav aria-label="Breadcrumb" class="flex items-center gap-gutter-xs text-body-sm text-on-chrome-dark">
                <a href="{{ route('home') }}" class="hover:text-accent transition-colors duration-150">Beranda</a>
                <span aria-hidden="true">/</span>
                <span class="text-on-primary font-bold">Fasilitas</span>
            </nav>
            <h1 class="font-headline text-headline-lg text-on-primary">Fasilitas Kampus</h1>
            <p class="text-body-md text-on-chrome-dark max-w-2xl">Lingkungan belajar yang teduh, asri, dan lengkap untuk menopang kegiatan akademik, ibadah, serta pembinaan karakter mahasiswa.</p>
        </div>
    </section>

    <div class="h-1 bg-gradient-to-r from-primary via-accent to-primary" aria-hidden="true"></div>

    <section class="bg-surface py-section">
        <div class="max-w-7xl mx-auto px-page-margin flex flex-col gap-gutter-xl">
            <x-section-heading eyebrow="Lingkungan Belajar Teduh" title="Sarana & Prasarana" description="Setiap fasilitas dirancang untuk mendukung keseimbangan antara penguasaan ilmu, pengamalan ibadah, dan kebersamaan sivitas akademika." />

            <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg items-stretch">
                @foreach($fasilitas as $item)
                    <article class="h-full flex flex-col bg-surface border border-outline-subtle rounded-md overflow-hidden shadow-sm hover:border-accent hover:shadow-md transition-all duration-150">
                        <div class="w-full h-64 bg-primary-container overflow-hidden">
                            <img src="{{ $item['gambar'] }}" alt="{{ $item['nama'] }}" class="w-full h-full object-cover" loading="lazy">
                        </div>
                        <div class="p-gutter-lg flex flex-col gap-gutter-xs flex-1">
                            <span class="material-symbols-outlined text-headline-sm text-accent" aria-hidden="true">{{ $item['ikon'] }}</span>
                            <h3 class="font-title text-title-lg text-on-surface">{{ $item['nama'] }}</h3>
                            <p class="text-body-md text-on-surface-variant">{{ $item['deskripsi'] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endsection
