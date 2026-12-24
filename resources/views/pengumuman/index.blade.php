@extends('layouts.app')

@section('title', 'Pengumuman — Universitas Islam Nusantara')
@section('meta_description', 'Pengumuman resmi Universitas Islam Nusantara untuk civitas akademika dan masyarakat.')

@section('content')
    <section class="relative bg-primary text-on-primary py-gutter-xl overflow-hidden">
        <div class="geo-pattern absolute inset-0 pointer-events-none" aria-hidden="true"></div>
        <div class="relative max-w-7xl mx-auto px-page-margin flex flex-col gap-gutter-sm">
            <nav aria-label="Breadcrumb" class="flex items-center gap-gutter-xs text-body-sm text-on-chrome-dark">
                <a href="{{ route('home') }}" class="hover:text-accent transition-colors duration-150">Beranda</a>
                <span aria-hidden="true">/</span>
                <span class="text-on-primary font-bold">Pengumuman</span>
            </nav>
            <h1 class="font-headline text-headline-lg text-on-primary">Pengumuman Resmi</h1>
            <p class="text-body-md text-on-chrome-dark max-w-2xl">Informasi akademik, layanan kampus, kemahasiswaan, dan edaran resmi dari Universitas Islam Nusantara.</p>
        </div>
    </section>

    <div class="h-1 bg-gradient-to-r from-primary via-accent to-primary" aria-hidden="true"></div>

    <section class="max-w-7xl mx-auto px-page-margin py-gutter-xl flex flex-col gap-gutter-lg">
        <div class="flex flex-wrap items-center gap-gutter-sm" aria-label="Filter Kategori Pengumuman">
            <a href="{{ route('pengumuman.index') }}" class="px-gutter-md py-gutter-xs rounded-full text-label-md transition-colors duration-150 {{ empty($kategoriAktif) ? 'bg-primary text-on-primary' : 'bg-surface text-on-surface border border-outline-subtle hover:border-primary' }}">Semua</a>
            @foreach($kategori as $kat)
                <a href="{{ route('pengumuman.index', ['kategori' => $kat]) }}" class="px-gutter-md py-gutter-xs rounded-full text-label-md transition-colors duration-150 {{ $kategoriAktif === $kat ? 'bg-primary text-on-primary' : 'bg-surface text-on-surface border border-outline-subtle hover:border-primary' }}">{{ $kat }}</a>
            @endforeach
        </div>

        <div class="flex flex-col gap-gutter-md">
            @forelse($pengumuman as $item)
                <article class="bg-surface border border-outline-subtle rounded-md p-gutter-lg flex flex-col md:flex-row md:items-start gap-gutter-lg hover:border-primary transition-colors duration-150">
                    <div class="shrink-0 w-20 flex flex-row md:flex-col items-center justify-center gap-gutter-xs md:gap-0 px-gutter-md py-gutter-sm rounded bg-surface-cream border border-outline-subtle">
                        <span class="font-headline text-headline-sm text-primary tabular-nums">{{ $item->published_at?->format('d') ?? $item->created_at->format('d') }}</span>
                        <span class="text-label-sm text-on-surface-variant">{{ $item->published_at?->translatedFormat('M Y') ?? $item->created_at->translatedFormat('M Y') }}</span>
                    </div>
                    <div class="flex-1 flex flex-col gap-gutter-xs">
                        <span class="w-fit px-gutter-sm py-gutter-xs rounded-full bg-primary-container text-on-primary-container text-label-sm">{{ $item->category }}</span>
                        <h2 class="font-headline text-headline-sm text-on-surface">
                            <a href="{{ route('pengumuman.show', $item->slug) }}" class="hover:text-primary transition-colors duration-150">{{ $item->title }}</a>
                        </h2>
                        <p class="text-body-md text-on-surface-variant">{{ $item->excerpt }}</p>
                        <a href="{{ route('pengumuman.show', $item->slug) }}" class="inline-flex items-center gap-gutter-xs text-label-md text-primary hover:text-primary-dark pt-gutter-xs w-fit">
                            <span>Baca Selengkapnya</span>
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                        </a>
                    </div>
                </article>
            @empty
                <div class="bg-surface border border-outline-subtle rounded-md p-gutter-xl text-center flex flex-col items-center gap-gutter-sm">
                    <span class="material-symbols-outlined text-headline-lg text-accent" aria-hidden="true">campaign</span>
                    <h2 class="font-headline text-headline-sm text-primary">Belum ada pengumuman</h2>
                    <p class="text-body-md text-on-surface-variant">Pengumuman resmi akan tampil di halaman ini setelah diterbitkan.</p>
                </div>
            @endforelse
        </div>

        <div class="pt-gutter-sm">
            {{ $pengumuman->links() }}
        </div>
    </section>
@endsection
