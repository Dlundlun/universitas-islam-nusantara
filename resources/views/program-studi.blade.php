@extends('layouts.app')

@section('title', 'Program Studi — Universitas Islam Nusantara')
@section('meta_description', 'Daftar program studi Universitas Islam Nusantara.')

@section('content')
    <section class="relative bg-primary text-on-primary py-gutter-xl overflow-hidden">
        <div class="geo-pattern absolute inset-0 pointer-events-none" aria-hidden="true"></div>
        <div class="relative max-w-7xl mx-auto px-page-margin flex flex-col gap-gutter-sm">
            <nav aria-label="Breadcrumb" class="flex items-center gap-gutter-xs text-body-sm text-on-chrome-dark">
                <a href="{{ route('home') }}" class="hover:text-accent transition-colors duration-150">Beranda</a>
                <span aria-hidden="true">/</span>
                <span class="text-on-primary font-bold">Program Studi</span>
            </nav>
            <h1 class="font-headline text-headline-lg text-on-primary">Program Studi Unggulan</h1>
            <p class="text-body-md text-on-chrome-dark max-w-2xl">Kurikulum terintegrasi antara ilmu keislaman klasik, sains terapan, dan kebutuhan profesional masa depan.</p>
        </div>
    </section>

    <div class="h-1 bg-gradient-to-r from-primary via-accent to-primary" aria-hidden="true"></div>

    <section class="bg-surface py-section">
        <div class="max-w-7xl mx-auto px-page-margin flex flex-col gap-gutter-xl">
            <x-section-heading eyebrow="Akademik & Fakultas" title="Direktori Program Studi" description="Pilihan program sarjana hingga pascasarjana yang diselenggarakan di lingkungan Universitas Islam Nusantara." />

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
                @foreach($programStudi as $prodi)
                    <article class="h-full flex flex-col gap-gutter-sm p-gutter-lg rounded-md bg-surface-cream border border-outline-subtle hover:border-primary hover:bg-surface transition-colors duration-150">
                        <header class="flex items-center gap-gutter-md">
                            <div class="w-11 h-11 rounded bg-primary text-on-primary flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-title-lg" aria-hidden="true">{{ $prodi->icon ?: 'school' }}</span>
                            </div>
                            <div>
                                <h3 class="font-title text-title-lg text-on-surface">{{ $prodi->name }}</h3>
                                <p class="text-body-sm text-on-surface-variant">{{ $prodi->faculty }}{{ $prodi->degree ? ' • ' . $prodi->degree : '' }}</p>
                            </div>
                        </header>
                        <p class="text-body-md text-on-surface-variant">{{ $prodi->description }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endsection
