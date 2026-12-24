@extends('layouts.app')

@section('title', 'Profil — Universitas Islam Nusantara')
@section('meta_description', 'Profil, visi, misi, dan nilai Universitas Islam Nusantara.')

@section('content')
    <section class="relative bg-primary text-on-primary py-gutter-xl overflow-hidden">
        <div class="geo-pattern absolute inset-0 pointer-events-none" aria-hidden="true"></div>
        <div class="relative max-w-7xl mx-auto px-page-margin flex flex-col gap-gutter-sm">
            <nav aria-label="Breadcrumb" class="flex items-center gap-gutter-xs text-body-sm text-on-chrome-dark">
                <a href="{{ route('home') }}" class="hover:text-accent transition-colors duration-150">Beranda</a>
                <span aria-hidden="true">/</span>
                <span class="text-on-primary font-bold">Profil</span>
            </nav>
            <h1 class="font-headline text-headline-lg text-on-primary">Profil Universitas</h1>
            <p class="text-body-md text-on-chrome-dark max-w-2xl">Mengenal jati diri, cita-cita, dan arah pengabdian Universitas Islam Nusantara dalam membina generasi berilmu dan berakhlak.</p>
        </div>
    </section>

    <div class="h-1 bg-gradient-to-r from-primary via-accent to-primary" aria-hidden="true"></div>

    <section class="bg-surface py-section">
        <div class="max-w-7xl mx-auto px-page-margin flex flex-col gap-gutter-xl">
            <x-section-heading eyebrow="Jati Diri Kampus" title="Visi & Misi" description="Arah pengembangan Universitas Islam Nusantara sebagai kampus Islam yang unggul, moderat, dan bermanfaat." />

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
                <div class="lg:col-span-5 bg-primary text-on-primary rounded-md p-gutter-xl flex flex-col gap-gutter-md">
                    <div class="flex items-center gap-gutter-sm">
                        <span class="material-symbols-outlined text-accent text-headline-sm" aria-hidden="true">travel_explore</span>
                        <h3 class="font-headline text-headline-md text-on-primary">Visi</h3>
                    </div>
                    <div class="w-16 h-0.5 bg-accent"></div>
                    <p class="font-headline text-headline-sm text-on-chrome-dark italic leading-relaxed">“{{ $visi }}”</p>
                </div>

                <div class="lg:col-span-7 bg-surface-cream border border-outline-subtle rounded-md p-gutter-xl flex flex-col gap-gutter-md">
                    <div class="flex items-center gap-gutter-sm border-b border-outline-subtle pb-gutter-md">
                        <span class="material-symbols-outlined text-accent text-headline-sm" aria-hidden="true">fact_check</span>
                        <h3 class="font-headline text-headline-md text-primary">Misi</h3>
                    </div>
                    <ol class="flex flex-col gap-gutter-md list-none">
                        @foreach($misi as $index => $item)
                            <li class="flex items-start gap-gutter-md">
                                <span class="w-8 h-8 rounded bg-primary text-on-primary font-headline text-title-md flex items-center justify-center shrink-0">{{ $index + 1 }}</span>
                                <p class="text-body-md text-on-surface-variant pt-gutter-xs">{{ $item }}</p>
                            </li>
                        @endforeach
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-surface-cream py-section border-y border-outline-subtle">
        <div class="max-w-7xl mx-auto px-page-margin flex flex-col gap-gutter-xl">
            <x-section-heading eyebrow="Nilai Utama" title="Nilai yang Kami Junjung" description="Tiga nilai utama yang menjiwai seluruh kegiatan akademik dan pengabdian di UNINUS." />

            <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg">
                @foreach($nilai as $item)
                    <article class="bg-surface border border-outline-subtle rounded-md p-gutter-xl flex flex-col gap-gutter-md shadow-sm hover:border-accent transition-colors duration-150">
                        <div class="w-12 h-12 rounded bg-primary-container text-primary flex items-center justify-center">
                            <span class="material-symbols-outlined text-headline-sm" aria-hidden="true">{{ $item['ikon'] }}</span>
                        </div>
                        <h3 class="font-headline text-headline-sm text-primary">{{ $item['judul'] }}</h3>
                        <p class="text-body-md text-on-surface-variant">{{ $item['deskripsi'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="bg-surface py-section">
        <div class="max-w-7xl mx-auto px-page-margin">
            <div class="bg-primary rounded-md p-gutter-xl md:p-section flex flex-col md:flex-row items-start md:items-center justify-between gap-gutter-xl relative overflow-hidden">
                <div class="geo-pattern absolute inset-0 pointer-events-none opacity-70" aria-hidden="true"></div>
                <div class="relative flex flex-col gap-gutter-sm max-w-2xl">
                    <span class="text-label-md text-accent">Universitas Islam Nusantara</span>
                    <h2 class="font-headline text-headline-lg text-on-primary">Bersama Membangun Peradaban yang Berakhlak</h2>
                    <p class="text-body-md text-on-chrome-dark">UNINUS hadir sebagai ruang tumbuhnya ilmu, karakter, dan pengabdian bagi masyarakat.</p>
                </div>
                <a href="{{ route('program-studi') }}" class="relative inline-flex items-center gap-gutter-sm px-gutter-lg py-gutter-sm rounded bg-accent text-on-accent font-label hover:opacity-90 transition-colors duration-150 shrink-0">
                    <span class="text-label-lg">Jelajahi Program Studi</span>
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                </a>
            </div>
        </div>
    </section>
@endsection
