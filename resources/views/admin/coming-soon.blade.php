@extends('layouts.admin')

@section('title', $judul)
@section('page_title', $judul)

@section('content')
    <div class="max-w-xl mx-auto bg-surface border border-outline-subtle rounded-md p-gutter-xl flex flex-col items-center gap-gutter-md text-center shadow-sm">
        <div class="w-16 h-16 rounded-full bg-primary-container text-primary flex items-center justify-center">
            <span class="material-symbols-outlined text-headline-md" aria-hidden="true">construction</span>
        </div>
        <span class="text-label-md text-warning">Modul Admin</span>
        <h2 class="font-headline text-headline-md text-primary">{{ $judul }}</h2>
        <p class="text-body-md text-on-surface-variant">Modul ini hanya tersedia untuk Admin dan belum tersedia pada tahap pengembangan ini. Konten publik terkait masih dikelola melalui halaman profil, program studi, dan fasilitas.</p>
        <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-gutter-sm px-gutter-lg py-gutter-sm rounded bg-primary text-on-primary font-label text-label-lg hover:bg-primary-dark transition-colors duration-150">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">dashboard</span>
            <span>Kembali ke Dashboard</span>
        </a>
    </div>
@endsection
