@php
    $inAdmin = auth()->check() && request()->is('admin*');
@endphp
@extends($inAdmin ? 'layouts.admin' : 'layouts.app')

@section('title', '403 Akses Ditolak')
@section('page_title', 'Akses Ditolak')

@section('content')
    <div class="max-w-xl mx-auto my-gutter-xl bg-surface border border-outline-subtle rounded-md p-gutter-xl flex flex-col items-center gap-gutter-md text-center shadow-sm">
        <div class="w-16 h-16 rounded-full bg-error-container text-error flex items-center justify-center">
            <span class="material-symbols-outlined text-headline-md" aria-hidden="true">lock</span>
        </div>
        <span class="text-label-md text-error">403 • Akses Ditolak</span>
        <h1 class="font-headline text-headline-md text-primary">Anda tidak memiliki hak akses</h1>
        <p class="text-body-md text-on-surface-variant">Akun dengan peran <strong>{{ auth()->user()?->isEditor() ? 'Editor' : 'Tamu' }}</strong> hanya dapat mengelola Berita, Pengumuman, dan Agenda Kajian. Modul Manajemen Pengguna dan pengaturan portal lainnya hanya tersedia untuk Admin.</p>
        <div class="flex flex-wrap items-center justify-center gap-gutter-sm pt-gutter-sm">
            @if($inAdmin)
                <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-gutter-sm px-gutter-lg py-gutter-sm rounded bg-primary text-on-primary font-label text-label-lg hover:bg-primary-dark transition-colors duration-150">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">dashboard</span>
                    <span>Kembali ke Dashboard</span>
                </a>
                <a href="{{ route('admin.posts.index', ['type' => 'berita']) }}" class="inline-flex items-center gap-gutter-sm px-gutter-lg py-gutter-sm rounded border border-outline bg-surface text-on-surface font-label text-label-lg hover:bg-surface-cream">Kelola Berita</a>
            @else
                <a href="{{ route('home') }}" class="inline-flex items-center gap-gutter-sm px-gutter-lg py-gutter-sm rounded bg-primary text-on-primary font-label text-label-lg hover:bg-primary-dark">Kembali ke Beranda</a>
                <a href="{{ route('admin.login') }}" class="inline-flex items-center gap-gutter-sm px-gutter-lg py-gutter-sm rounded border border-outline bg-surface text-on-surface font-label text-label-lg hover:bg-surface-cream">Login Admin</a>
            @endif
        </div>
    </div>
@endsection
