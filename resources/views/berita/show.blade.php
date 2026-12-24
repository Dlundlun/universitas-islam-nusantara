@extends('layouts.app')

@section('title', $berita->title . ' — Universitas Islam Nusantara')
@section('meta_description', $berita->excerpt)

@section('content')
    <section class="bg-surface-cream py-gutter-xl">
        <div class="max-w-7xl mx-auto px-page-margin">
            <div class="flex flex-wrap items-center justify-between gap-gutter-md pb-gutter-lg border-b border-outline-subtle">
                <nav aria-label="Breadcrumb" class="flex items-center gap-gutter-xs text-body-sm text-on-surface-variant">
                    <a href="{{ route('home') }}" class="hover:text-primary transition-colors duration-150">Beranda</a>
                    <span aria-hidden="true">/</span>
                    <a href="{{ route('berita.index') }}" class="hover:text-primary transition-colors duration-150">Berita</a>
                    <span aria-hidden="true">/</span>
                    <span class="text-primary font-bold">{{ $berita->category }}</span>
                </nav>
                <a href="{{ route('berita.index') }}" class="inline-flex items-center gap-gutter-xs text-label-md text-primary hover:text-primary-dark transition-colors duration-150">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                    <span>Kembali ke Daftar Berita</span>
                </a>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl pt-gutter-xl">
                <article class="lg:col-span-8 bg-surface border border-outline-subtle rounded-md p-gutter-xl flex flex-col gap-gutter-lg">
                    <header class="flex flex-col gap-gutter-sm">
                        <span class="w-fit px-gutter-sm py-gutter-xs rounded-full bg-accent-container text-on-accent-container text-label-sm">{{ $berita->category }}</span>
                        <h1 class="font-headline text-headline-lg text-primary text-balance">{{ $berita->title }}</h1>
                        <div class="flex flex-wrap items-center gap-gutter-md text-body-sm text-on-surface-variant pt-gutter-xs">
                            <span class="inline-flex items-center gap-gutter-xs">
                                <span class="material-symbols-outlined text-title-md text-accent" aria-hidden="true">calendar_today</span>
                                {{ $berita->display_date }}
                            </span>
                            <span class="inline-flex items-center gap-gutter-xs">
                                <span class="material-symbols-outlined text-title-md text-accent" aria-hidden="true">person</span>
                                {{ $berita->author?->name ?? 'Humas Universitas Islam Nusantara' }}
                            </span>
                        </div>
                    </header>

                    @if($berita->image)
                        <figure class="flex flex-col gap-gutter-xs">
                            <img src="{{ $berita->image }}" alt="{{ $berita->title }}" class="w-full h-[280px] md:h-[420px] object-cover rounded-md border border-outline-subtle bg-primary-container">
                            <figcaption class="text-body-sm text-on-surface-variant">Dokumentasi: {{ $berita->title }}.</figcaption>
                        </figure>
                    @endif

                    <div class="flex flex-col gap-gutter-md text-body-lg text-on-surface-variant leading-relaxed">
                        @foreach(preg_split("/\n\s*\n/", trim($berita->content)) as $paragraph)
                            <p>{{ trim($paragraph) }}</p>
                        @endforeach
                    </div>

                    <div class="pt-gutter-lg border-t border-outline-subtle flex flex-wrap items-center justify-between gap-gutter-md">
                        <a href="{{ route('berita.index', ['kategori' => $berita->category]) }}" class="inline-flex items-center gap-gutter-xs text-label-md text-primary hover:text-primary-dark transition-colors duration-150">
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">sell</span>
                            <span>Kategori: {{ $berita->category }}</span>
                        </a>
                        <a href="{{ route('berita.index') }}" class="inline-flex items-center gap-gutter-sm px-gutter-lg py-gutter-sm rounded border border-primary text-primary font-label hover:bg-primary-container transition-colors duration-150">
                            <span class="text-label-lg">Lihat Berita Lainnya</span>
                        </a>
                    </div>
                </article>

                <aside class="lg:col-span-4 flex flex-col gap-gutter-lg">
                    <div class="bg-surface border border-outline-subtle rounded-md p-gutter-lg flex flex-col gap-gutter-md">
                        <div class="flex flex-col gap-gutter-xs">
                            <span class="text-label-md text-warning">Baca Juga</span>
                            <h2 class="font-headline text-headline-sm text-primary">Berita Terkait</h2>
                            <div class="w-16 h-0.5 bg-accent"></div>
                        </div>

                        <div class="flex flex-col divide-y divide-outline-subtle">
                            @foreach($terkait as $item)
                                <a href="{{ route('berita.show', $item->slug) }}" class="group flex gap-gutter-md py-gutter-md first:pt-0 last:pb-0">
                                    @if($item->image)
                                        <img src="{{ $item->image }}" alt="{{ $item->title }}" class="w-20 h-20 rounded object-cover border border-outline-subtle bg-primary-container shrink-0" loading="lazy">
                                    @endif
                                    <div class="flex flex-col gap-gutter-xs">
                                        <span class="text-label-sm text-accent">{{ $item->category }}</span>
                                        <h3 class="font-title text-title-md text-on-surface group-hover:text-primary transition-colors duration-150 leading-snug">{{ $item->title }}</h3>
                                        <span class="text-body-sm text-on-surface-variant">{{ $item->display_date }}</span>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>

                    <div class="bg-primary text-on-primary rounded-md p-gutter-lg flex flex-col gap-gutter-md relative overflow-hidden">
                        <div class="geo-pattern absolute inset-0 pointer-events-none opacity-60" aria-hidden="true"></div>
                        <div class="relative flex flex-col gap-gutter-sm">
                            <span class="text-label-md text-accent">Profil Kampus</span>
                            <h3 class="font-headline text-headline-sm text-on-primary">Kenali UNINUS Lebih Dekat</h3>
                            <p class="text-body-sm text-on-chrome-dark">Pelajari visi, misi, dan nilai yang menjadi landasan Universitas Islam Nusantara.</p>
                            <a href="{{ route('profil') }}" class="inline-flex items-center gap-gutter-xs text-label-lg text-accent hover:underline mt-gutter-xs">
                                <span>Lihat Profil</span>
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                            </a>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </section>
@endsection
