@extends('layouts.app')

@section('title', 'Berita — Universitas Islam Nusantara')
@section('meta_description', 'Berita dan kabar terbaru dari Universitas Islam Nusantara.')

@section('content')
    <section class="relative bg-primary text-on-primary py-gutter-xl overflow-hidden">
        <div class="geo-pattern absolute inset-0 pointer-events-none" aria-hidden="true"></div>
        <div class="relative max-w-7xl mx-auto px-page-margin flex flex-col gap-gutter-sm">
            <nav aria-label="Breadcrumb" class="flex items-center gap-gutter-xs text-body-sm text-on-chrome-dark">
                <a href="{{ route('home') }}" class="hover:text-accent transition-colors duration-150">Beranda</a>
                <span aria-hidden="true">/</span>
                <span class="text-on-primary font-bold">Berita Kampus</span>
            </nav>
            <h1 class="font-headline text-headline-lg text-on-primary">Berita & Warta Kampus</h1>
            <p class="text-body-md text-on-chrome-dark max-w-2xl">Liputan resmi kegiatan akademik, prestasi mahasiswa, pengabdian masyarakat, serta perkembangan riset di lingkungan Universitas Islam Nusantara.</p>
        </div>
    </section>

    <div class="h-1 bg-gradient-to-r from-primary via-accent to-primary" aria-hidden="true"></div>

    <section class="max-w-7xl mx-auto px-page-margin pt-gutter-xl pb-gutter-lg">
        <div class="bg-surface border border-outline-subtle rounded-md p-gutter-lg flex flex-col lg:flex-row items-start lg:items-center justify-between gap-gutter-md">
            <div class="flex flex-wrap items-center gap-gutter-sm" aria-label="Filter Kategori Berita">
                <a href="{{ route('berita.index', array_filter(['q' => $q])) }}" class="px-gutter-md py-gutter-xs rounded-full text-label-md transition-colors duration-150 {{ empty($kategoriAktif) ? 'bg-primary text-on-primary' : 'bg-surface-cream text-on-surface border border-outline-subtle hover:border-primary' }}">Semua</a>
                @foreach($kategori as $kat)
                    <a href="{{ route('berita.index', array_filter(['kategori' => $kat, 'q' => $q])) }}" class="px-gutter-md py-gutter-xs rounded-full text-label-md transition-colors duration-150 {{ $kategoriAktif === $kat ? 'bg-primary text-on-primary' : 'bg-surface-cream text-on-surface border border-outline-subtle hover:border-primary' }}">{{ $kat }}</a>
                @endforeach
            </div>

            <form action="{{ route('berita.index') }}" method="GET" class="w-full lg:w-auto">
                @if($kategoriAktif)
                    <input type="hidden" name="kategori" value="{{ $kategoriAktif }}">
                @endif
                <label class="relative flex items-center w-full sm:w-72">
                    <span class="material-symbols-outlined absolute left-3 text-on-surface-variant text-title-md pointer-events-none" aria-hidden="true">search</span>
                    <input type="search" name="q" value="{{ $q }}" placeholder="Cari judul berita..." class="w-full pl-10 pr-gutter-md py-gutter-xs rounded border border-outline bg-surface text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:ring-1 focus:ring-primary outline-none">
                </label>
            </form>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-page-margin pb-section flex flex-col gap-gutter-xl">
        @if($beritaUtama)
            <article class="bg-surface border border-outline-subtle rounded-md overflow-hidden grid grid-cols-1 lg:grid-cols-12 shadow-sm">
                <a href="{{ route('berita.show', $beritaUtama->slug) }}" class="lg:col-span-6 block bg-primary-container">
                    @if($beritaUtama->image)
                        <img src="{{ $beritaUtama->image }}" alt="{{ $beritaUtama->title }}" class="w-full h-72 lg:h-full object-cover">
                    @else
                        <div class="w-full h-72 lg:h-full flex items-center justify-center"><span class="material-symbols-outlined text-headline-lg text-primary/40" aria-hidden="true">article</span></div>
                    @endif
                </a>
                <div class="lg:col-span-6 p-gutter-xl flex flex-col justify-center gap-gutter-md">
                    <div class="flex flex-wrap items-center gap-gutter-sm">
                        <span class="inline-flex items-center px-gutter-sm py-[2px] rounded-full bg-accent-container text-on-accent-container text-label-sm">{{ $beritaUtama->category }}</span>
                        <span class="text-body-sm text-on-surface-variant inline-flex items-center gap-gutter-xs">
                            <span class="material-symbols-outlined text-accent text-label-lg" aria-hidden="true">calendar_today</span>
                            {{ $beritaUtama->display_date }}
                        </span>
                    </div>
                    <p class="text-label-md text-warning">Berita Utama</p>
                    <h2 class="font-headline text-headline-md text-primary">
                        <a href="{{ route('berita.show', $beritaUtama->slug) }}" class="hover:text-primary-dark transition-colors duration-150">{{ $beritaUtama->title }}</a>
                    </h2>
                    <p class="text-body-md text-on-surface-variant max-w-prose">{{ $beritaUtama->excerpt }}</p>
                    <div class="pt-gutter-xs">
                        <a href="{{ route('berita.show', $beritaUtama->slug) }}" class="inline-flex items-center gap-gutter-sm px-gutter-lg py-gutter-sm rounded bg-primary text-on-primary font-label hover:bg-primary-dark transition-colors duration-150">
                            <span class="text-label-lg">Baca Selengkapnya</span>
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                        </a>
                    </div>
                </div>
            </article>
        @endif

        @if(count($beritaLainnya))
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
                @foreach($beritaLainnya as $item)
                    <x-news-card :item="$item" />
                @endforeach
            </div>
        @endif

        @if($berita->isEmpty())
            <div class="bg-surface border border-outline-subtle rounded-md p-gutter-xl text-center flex flex-col items-center gap-gutter-sm">
                <span class="material-symbols-outlined text-headline-lg text-accent" aria-hidden="true">search_off</span>
                <h2 class="font-headline text-headline-sm text-primary">Berita tidak ditemukan</h2>
                <p class="text-body-md text-on-surface-variant">Coba gunakan kata kunci lain atau pilih kategori yang berbeda.</p>
                <a href="{{ route('berita.index') }}" class="inline-flex items-center gap-gutter-xs text-label-lg text-primary hover:text-primary-dark mt-gutter-sm">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                    <span>Lihat semua berita</span>
                </a>
            </div>
        @endif

        <div class="pt-gutter-sm">
            {{ $berita->links() }}
        </div>
    </section>
@endsection
