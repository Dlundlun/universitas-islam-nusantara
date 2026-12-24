@extends('layouts.app')

@section('title', $agenda->title . ' — Universitas Islam Nusantara')
@section('meta_description', $agenda->description)

@section('content')
    <section class="bg-surface-cream py-gutter-xl">
        <div class="max-w-7xl mx-auto px-page-margin">
            <div class="flex flex-wrap items-center justify-between gap-gutter-md pb-gutter-lg border-b border-outline-subtle">
                <nav aria-label="Breadcrumb" class="flex items-center gap-gutter-xs text-body-sm text-on-surface-variant">
                    <a href="{{ route('home') }}" class="hover:text-primary transition-colors duration-150">Beranda</a>
                    <span aria-hidden="true">/</span>
                    <a href="{{ route('agenda.index') }}" class="hover:text-primary transition-colors duration-150">Agenda Kajian</a>
                    <span aria-hidden="true">/</span>
                    <span class="text-primary font-bold">{{ $agenda->category }}</span>
                </nav>
                <a href="{{ route('agenda.index') }}" class="inline-flex items-center gap-gutter-xs text-label-md text-primary hover:text-primary-dark transition-colors duration-150">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                    <span>Kembali ke Daftar Agenda</span>
                </a>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl pt-gutter-xl">
                <article class="lg:col-span-8 bg-surface border border-outline-subtle rounded-md p-gutter-xl flex flex-col gap-gutter-lg">
                    <header class="flex flex-col gap-gutter-sm">
                        <div class="flex flex-wrap items-center gap-gutter-sm">
                            <span class="w-fit px-gutter-sm py-gutter-xs rounded-full bg-primary-container text-on-primary-container text-label-sm">{{ $agenda->category }}</span>
                            @if($agenda->is_past)
                                <span class="w-fit px-gutter-sm py-gutter-xs rounded-full bg-error-container text-on-error-container text-label-sm">Telah Lewat</span>
                            @endif
                        </div>
                        <h1 class="font-headline text-headline-lg text-primary text-balance">{{ $agenda->title }}</h1>
                    </header>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-gutter-md bg-surface-cream border border-outline-subtle rounded-md p-gutter-lg">
                        <div class="flex items-start gap-gutter-sm">
                            <span class="material-symbols-outlined text-accent text-title-lg" aria-hidden="true">calendar_today</span>
                            <div class="flex flex-col">
                                <span class="text-label-sm text-on-surface-variant">Tanggal</span>
                                <span class="text-body-md text-on-surface font-bold">{{ $agenda->starts_at->translatedFormat('d F Y') }}</span>
                            </div>
                        </div>
                        <div class="flex items-start gap-gutter-sm">
                            <span class="material-symbols-outlined text-accent text-title-lg" aria-hidden="true">schedule</span>
                            <div class="flex flex-col">
                                <span class="text-label-sm text-on-surface-variant">Waktu</span>
                                <span class="text-body-md text-on-surface font-bold tabular-nums">{{ $agenda->formatted_time }}</span>
                            </div>
                        </div>
                        <div class="flex items-start gap-gutter-sm">
                            <span class="material-symbols-outlined text-accent text-title-lg" aria-hidden="true">location_on</span>
                            <div class="flex flex-col">
                                <span class="text-label-sm text-on-surface-variant">Tempat</span>
                                <span class="text-body-md text-on-surface font-bold">{{ $agenda->location }}</span>
                            </div>
                        </div>
                    </div>

                    @if($agenda->image)
                        <img src="{{ $agenda->image }}" alt="{{ $agenda->title }}" class="w-full h-[280px] md:h-[380px] object-cover rounded-md border border-outline-subtle bg-primary-container">
                    @endif

                    <div class="flex flex-col gap-gutter-sm">
                        <span class="inline-flex items-center gap-gutter-xs text-label-md text-primary">
                            <span class="material-symbols-outlined text-title-md text-accent" aria-hidden="true">person</span>
                            Pemateri: {{ $agenda->speaker }}
                        </span>
                    </div>

                    <div class="flex flex-col gap-gutter-md text-body-lg text-on-surface-variant leading-relaxed">
                        @foreach(preg_split("/\n\s*\n/", trim($agenda->description)) as $paragraph)
                            <p>{{ trim($paragraph) }}</p>
                        @endforeach
                    </div>

                    <div class="pt-gutter-lg border-t border-outline-subtle flex flex-wrap items-center justify-between gap-gutter-md">
                        <a href="{{ route('agenda.index', ['kategori' => $agenda->category]) }}" class="inline-flex items-center gap-gutter-xs text-label-md text-primary hover:text-primary-dark transition-colors duration-150">
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">sell</span>
                            <span>Kategori: {{ $agenda->category }}</span>
                        </a>
                        <a href="{{ route('agenda.index') }}" class="inline-flex items-center gap-gutter-sm px-gutter-lg py-gutter-sm rounded border border-primary text-primary font-label hover:bg-primary-container transition-colors duration-150">
                            <span class="text-label-lg">Lihat Agenda Lainnya</span>
                        </a>
                    </div>
                </article>

                <aside class="lg:col-span-4 flex flex-col gap-gutter-lg">
                    <div class="bg-surface border border-outline-subtle rounded-md p-gutter-lg flex flex-col gap-gutter-md">
                        <div class="flex flex-col gap-gutter-xs">
                            <span class="text-label-md text-warning">Jadwal Lainnya</span>
                            <h2 class="font-headline text-headline-sm text-primary">Agenda Mendatang</h2>
                            <div class="w-16 h-0.5 bg-accent"></div>
                        </div>
                        <div class="flex flex-col divide-y divide-outline-subtle">
                            @forelse($terkait as $item)
                                <a href="{{ route('agenda.show', $item->slug) }}" class="group py-gutter-md first:pt-0 last:pb-0 flex flex-col gap-gutter-xs">
                                    <span class="text-label-sm text-accent">{{ $item->starts_at->translatedFormat('d F Y') }} • {{ $item->category }}</span>
                                    <h3 class="font-title text-title-md text-on-surface group-hover:text-primary transition-colors duration-150">{{ $item->title }}</h3>
                                    <span class="text-body-sm text-on-surface-variant">{{ $item->location }}</span>
                                </a>
                            @empty
                                <p class="text-body-sm text-on-surface-variant">Belum ada agenda mendatang lainnya.</p>
                            @endforelse
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </section>
@endsection
