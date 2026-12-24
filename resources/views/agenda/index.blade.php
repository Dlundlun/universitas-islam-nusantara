@extends('layouts.app')

@section('title', 'Agenda Kajian & Jadwal Kegiatan — Universitas Islam Nusantara')
@section('meta_description', 'Jadwal majelis ilmu, kajian rutin, dan kegiatan keagamaan Universitas Islam Nusantara.')

@section('content')
    <section class="relative bg-primary text-on-primary py-gutter-xl overflow-hidden">
        <div class="geo-pattern absolute inset-0 pointer-events-none" aria-hidden="true"></div>
        <div class="relative max-w-7xl mx-auto px-page-margin flex flex-col gap-gutter-sm">
            <nav aria-label="Breadcrumb" class="flex items-center gap-gutter-xs text-body-sm text-on-chrome-dark">
                <a href="{{ route('home') }}" class="hover:text-accent transition-colors duration-150">Beranda</a>
                <span aria-hidden="true">/</span>
                <span class="text-on-primary font-bold">Agenda Kajian</span>
            </nav>
            <h1 class="font-headline text-headline-lg text-on-primary">Agenda Kajian &amp; Jadwal Kegiatan</h1>
            <p class="text-body-md text-on-chrome-dark max-w-2xl">Jadwal majelis ilmu, bedah kitab turats, dan seminar keislaman yang terbuka bagi sivitas akademika maupun masyarakat umum.</p>
        </div>
    </section>

    <div class="h-1 bg-gradient-to-r from-primary via-accent to-primary" aria-hidden="true"></div>

    <section class="max-w-7xl mx-auto px-page-margin pt-gutter-xl pb-gutter-lg">
        <form method="GET" action="{{ route('agenda.index') }}" class="bg-surface border border-outline-subtle rounded-md p-gutter-lg grid grid-cols-1 md:grid-cols-12 gap-gutter-md items-end">
            <label class="md:col-span-5 flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md text-on-surface">Kategori Kajian</span>
                <select name="kategori" class="w-full px-gutter-md py-gutter-sm rounded border border-outline bg-surface text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary">
                    <option value="">Semua Kategori</option>
                    @foreach($kategori as $kat)
                        <option value="{{ $kat }}" @selected($kategoriAktif === $kat)>{{ $kat }}</option>
                    @endforeach
                </select>
            </label>

            <label class="md:col-span-4 flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md text-on-surface">Bulan Pelaksanaan</span>
                <select name="bulan" class="w-full px-gutter-md py-gutter-sm rounded border border-outline bg-surface text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary">
                    <option value="">Semua Bulan</option>
                    @foreach($bulan as $nilai => $label)
                        <option value="{{ $nilai }}" @selected($bulanAktif === $nilai)>{{ $label }}</option>
                    @endforeach
                </select>
            </label>

            <div class="md:col-span-3 flex flex-wrap items-center gap-gutter-sm justify-end">
                <button type="submit" class="px-gutter-lg py-gutter-sm rounded bg-accent text-on-accent font-label text-label-md hover:opacity-90 transition-colors duration-150">Terapkan</button>
                <a href="{{ route('agenda.index') }}" class="px-gutter-md py-gutter-sm rounded border border-primary text-primary hover:bg-primary-container font-label text-label-md transition-colors duration-150">Reset</a>
            </div>
        </form>
    </section>

    <section class="max-w-7xl mx-auto px-page-margin pb-section flex flex-col gap-gutter-xl">
        <div class="flex flex-col gap-gutter-md">
            <div class="flex flex-wrap items-end justify-between gap-gutter-md border-b border-outline-subtle pb-gutter-md">
                <div class="flex flex-col gap-gutter-xs">
                    <span class="text-label-md text-warning">Mendatang</span>
                    <h2 class="font-headline text-headline-md text-primary">Agenda Kajian Terdekat</h2>
                    <div class="w-20 h-0.5 bg-accent"></div>
                </div>
                <span class="text-body-sm text-on-surface-variant">{{ $agenda->total() }} agenda ditemukan</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
                @forelse($agenda as $item)
                    <article class="h-full flex flex-col justify-between bg-surface border border-outline-subtle rounded-md p-gutter-lg gap-gutter-md hover:border-primary transition-colors duration-150">
                        <header class="flex items-start justify-between gap-gutter-md">
                            <div class="flex flex-col gap-gutter-xs">
                                <span class="w-fit px-gutter-sm py-gutter-xs rounded-full bg-primary-container text-on-primary-container text-label-sm">{{ $item->category }}</span>
                                <h3 class="font-title text-title-lg text-on-surface">
                                    <a href="{{ route('agenda.show', $item->slug) }}" class="hover:text-primary transition-colors duration-150">{{ $item->title }}</a>
                                </h3>
                            </div>
                            <div class="shrink-0 flex flex-col items-center justify-center px-gutter-md py-gutter-sm rounded bg-surface-cream border border-outline-subtle text-center">
                                <span class="font-headline text-headline-sm text-primary tabular-nums">{{ $item->starts_at->format('d') }}</span>
                                <span class="text-label-sm text-on-surface-variant">{{ $item->starts_at->translatedFormat('M Y') }}</span>
                            </div>
                        </header>
                        <div class="flex flex-col gap-gutter-xs text-body-sm text-on-surface-variant">
                            <p class="flex items-center gap-gutter-sm"><span class="material-symbols-outlined text-title-md text-accent" aria-hidden="true">person</span>{{ $item->speaker }}</p>
                            <p class="flex items-center gap-gutter-sm"><span class="material-symbols-outlined text-title-md text-accent" aria-hidden="true">location_on</span>{{ $item->location }}</p>
                        </div>
                        <footer class="pt-gutter-sm border-t border-outline-subtle flex items-center justify-between gap-gutter-sm">
                            <span class="text-label-sm text-primary tabular-nums">{{ $item->formatted_time }}</span>
                            <a href="{{ route('agenda.show', $item->slug) }}" class="inline-flex items-center gap-gutter-xs text-label-md text-primary hover:text-primary-dark">
                                <span>Lihat Detail</span>
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                            </a>
                        </footer>
                    </article>
                @empty
                    <div class="md:col-span-2 lg:col-span-3 bg-surface border border-outline-subtle rounded-md p-gutter-xl text-center flex flex-col items-center gap-gutter-sm">
                        <span class="material-symbols-outlined text-headline-lg text-accent" aria-hidden="true">event_busy</span>
                        <h3 class="font-headline text-headline-sm text-primary">Belum ada agenda mendatang</h3>
                        <p class="text-body-md text-on-surface-variant">Coba ubah filter kategori atau bulan, atau lihat arsip agenda yang telah lewat di bawah.</p>
                    </div>
                @endforelse
            </div>

            {{ $agenda->links() }}
        </div>

        @if($agendaLewat->isNotEmpty())
            <div class="flex flex-col gap-gutter-md pt-gutter-xl border-t border-outline-subtle">
                <div class="flex flex-col gap-gutter-xs">
                    <span class="text-label-md text-on-surface-variant">Arsip</span>
                    <h2 class="font-headline text-headline-md text-primary">Agenda yang Telah Lewat</h2>
                    <div class="w-20 h-0.5 bg-accent"></div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
                    @foreach($agendaLewat as $item)
                        <article class="h-full flex flex-col justify-between bg-surface-muted border border-outline-subtle rounded-md p-gutter-lg gap-gutter-md">
                            <header class="flex items-start justify-between gap-gutter-md">
                                <div class="flex flex-col gap-gutter-xs">
                                    <div class="flex flex-wrap items-center gap-gutter-xs">
                                        <span class="w-fit px-gutter-sm py-gutter-xs rounded-full bg-primary-container text-on-primary-container text-label-sm">{{ $item->category }}</span>
                                        <span class="w-fit px-gutter-sm py-gutter-xs rounded-full bg-error-container text-on-error-container text-label-sm">Selesai</span>
                                    </div>
                                    <h3 class="font-title text-title-lg text-on-surface">
                                        <a href="{{ route('agenda.show', $item->slug) }}" class="hover:text-primary transition-colors duration-150">{{ $item->title }}</a>
                                    </h3>
                                </div>
                                <div class="shrink-0 flex flex-col items-center justify-center px-gutter-md py-gutter-sm rounded bg-surface border border-outline-subtle text-center">
                                    <span class="font-headline text-headline-sm text-primary tabular-nums">{{ $item->starts_at->format('d') }}</span>
                                    <span class="text-label-sm text-on-surface-variant">{{ $item->starts_at->translatedFormat('M Y') }}</span>
                                </div>
                            </header>
                            <div class="flex flex-col gap-gutter-xs text-body-sm text-on-surface-variant">
                                <p class="flex items-center gap-gutter-sm"><span class="material-symbols-outlined text-title-md text-accent" aria-hidden="true">person</span>{{ $item->speaker }}</p>
                                <p class="flex items-center gap-gutter-sm"><span class="material-symbols-outlined text-title-md text-accent" aria-hidden="true">location_on</span>{{ $item->location }}</p>
                            </div>
                            <footer class="pt-gutter-sm border-t border-outline-subtle flex items-center justify-between gap-gutter-sm">
                                <span class="text-label-sm text-on-surface-variant tabular-nums">{{ $item->formatted_time }}</span>
                                <a href="{{ route('agenda.show', $item->slug) }}" class="inline-flex items-center gap-gutter-xs text-label-md text-primary hover:text-primary-dark">
                                    <span>Lihat Detail</span>
                                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                                </a>
                            </footer>
                        </article>
                    @endforeach
                </div>
            </div>
        @endif
    </section>
@endsection
