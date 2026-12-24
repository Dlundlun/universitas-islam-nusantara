@extends('layouts.app')

@section('title', $pengumuman->title . ' — Universitas Islam Nusantara')
@section('meta_description', $pengumuman->excerpt)

@section('content')
    <section class="bg-surface-cream py-gutter-xl">
        <div class="max-w-7xl mx-auto px-page-margin">
            <div class="flex flex-wrap items-center justify-between gap-gutter-md pb-gutter-lg border-b border-outline-subtle">
                <nav aria-label="Breadcrumb" class="flex items-center gap-gutter-xs text-body-sm text-on-surface-variant">
                    <a href="{{ route('home') }}" class="hover:text-primary transition-colors duration-150">Beranda</a>
                    <span aria-hidden="true">/</span>
                    <a href="{{ route('pengumuman.index') }}" class="hover:text-primary transition-colors duration-150">Pengumuman</a>
                    <span aria-hidden="true">/</span>
                    <span class="text-primary font-bold">{{ $pengumuman->category }}</span>
                </nav>
                <a href="{{ route('pengumuman.index') }}" class="inline-flex items-center gap-gutter-xs text-label-md text-primary hover:text-primary-dark transition-colors duration-150">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                    <span>Kembali ke Daftar Pengumuman</span>
                </a>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl pt-gutter-xl">
                <article class="lg:col-span-8 bg-surface border border-outline-subtle rounded-md p-gutter-xl flex flex-col gap-gutter-lg">
                    <header class="flex flex-col gap-gutter-sm">
                        <span class="w-fit px-gutter-sm py-gutter-xs rounded-full bg-primary-container text-on-primary-container text-label-sm">{{ $pengumuman->category }}</span>
                        <h1 class="font-headline text-headline-lg text-primary text-balance">{{ $pengumuman->title }}</h1>
                        <div class="flex flex-wrap items-center gap-gutter-md text-body-sm text-on-surface-variant pt-gutter-xs">
                            <span class="inline-flex items-center gap-gutter-xs">
                                <span class="material-symbols-outlined text-title-md text-accent" aria-hidden="true">calendar_today</span>
                                {{ $pengumuman->display_date }}
                            </span>
                            <span class="inline-flex items-center gap-gutter-xs">
                                <span class="material-symbols-outlined text-title-md text-accent" aria-hidden="true">campaign</span>
                                Pengumuman Resmi UNINUS
                            </span>
                        </div>
                    </header>

                    @if($pengumuman->image)
                        <img src="{{ $pengumuman->image }}" alt="{{ $pengumuman->title }}" class="w-full h-[260px] md:h-[360px] object-cover rounded-md border border-outline-subtle bg-primary-container">
                    @endif

                    <div class="flex flex-col gap-gutter-md text-body-lg text-on-surface-variant leading-relaxed">
                        @foreach(preg_split("/\n\s*\n/", trim($pengumuman->content)) as $paragraph)
                            <p>{{ trim($paragraph) }}</p>
                        @endforeach
                    </div>

                    <div class="pt-gutter-lg border-t border-outline-subtle flex flex-wrap items-center justify-between gap-gutter-md">
                        <a href="{{ route('pengumuman.index', ['kategori' => $pengumuman->category]) }}" class="inline-flex items-center gap-gutter-xs text-label-md text-primary hover:text-primary-dark transition-colors duration-150">
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">sell</span>
                            <span>Kategori: {{ $pengumuman->category }}</span>
                        </a>
                        <a href="{{ route('pengumuman.index') }}" class="inline-flex items-center gap-gutter-sm px-gutter-lg py-gutter-sm rounded border border-primary text-primary font-label hover:bg-primary-container transition-colors duration-150">
                            <span class="text-label-lg">Lihat Pengumuman Lainnya</span>
                        </a>
                    </div>
                </article>

                <aside class="lg:col-span-4 flex flex-col gap-gutter-lg">
                    <div class="bg-surface border border-outline-subtle rounded-md p-gutter-lg flex flex-col gap-gutter-md">
                        <div class="flex flex-col gap-gutter-xs">
                            <span class="text-label-md text-warning">Informasi Lainnya</span>
                            <h2 class="font-headline text-headline-sm text-primary">Pengumuman Terkait</h2>
                            <div class="w-16 h-0.5 bg-accent"></div>
                        </div>
                        <div class="flex flex-col divide-y divide-outline-subtle">
                            @foreach($terkait as $item)
                                <a href="{{ route('pengumuman.show', $item->slug) }}" class="group py-gutter-md first:pt-0 last:pb-0 flex flex-col gap-gutter-xs">
                                    <span class="text-label-sm text-warning">{{ $item->category }} • {{ $item->display_date }}</span>
                                    <h3 class="font-title text-title-md text-on-surface group-hover:text-primary transition-colors duration-150">{{ $item->title }}</h3>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </section>
@endsection
