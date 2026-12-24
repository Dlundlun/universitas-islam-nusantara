@extends('layouts.admin')

@section('title', 'Dashboard Ringkasan')
@section('page_title', 'Dashboard Ringkasan')

@section('header_action')
    <a href="{{ route('admin.agenda.create') }}" class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded bg-accent text-on-accent font-label text-label-md hover:opacity-90 transition-colors duration-150">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
        <span>Tambah Agenda</span>
    </a>
@endsection

@section('content')
    <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-lg" aria-label="Ringkasan Konten">
        <div class="bg-surface border border-outline-subtle rounded-md p-gutter-lg flex flex-col gap-gutter-xs">
            <div class="flex items-center justify-between">
                <span class="text-label-md text-on-surface-variant">Agenda Mendatang</span>
                <span class="material-symbols-outlined text-title-lg text-accent" aria-hidden="true">event_available</span>
            </div>
            <p class="font-headline text-headline-lg text-primary tabular-nums">{{ $statistik['agenda_mendatang'] }}</p>
            <span class="text-body-sm text-on-surface-variant">{{ $statistik['agenda_bulan_ini'] }} kajian bulan ini</span>
        </div>

        <div class="bg-surface border border-outline-subtle rounded-md p-gutter-lg flex flex-col gap-gutter-xs">
            <div class="flex items-center justify-between">
                <span class="text-label-md text-on-surface-variant">Berita Terbit</span>
                <span class="material-symbols-outlined text-title-lg text-accent" aria-hidden="true">article</span>
            </div>
            <p class="font-headline text-headline-lg text-primary tabular-nums">{{ $statistik['berita_terbit'] }}</p>
            <span class="text-body-sm text-on-surface-variant">Tampil di portal publik</span>
        </div>

        <div class="bg-surface border border-outline-subtle rounded-md p-gutter-lg flex flex-col gap-gutter-xs">
            <div class="flex items-center justify-between">
                <span class="text-label-md text-on-surface-variant">Pengumuman Resmi</span>
                <span class="material-symbols-outlined text-title-lg text-accent" aria-hidden="true">campaign</span>
            </div>
            <p class="font-headline text-headline-lg text-primary tabular-nums">{{ $statistik['pengumuman_terbit'] }}</p>
            <span class="text-body-sm text-on-surface-variant">Aktif di beranda portal</span>
        </div>

        <div class="bg-surface border border-outline-subtle rounded-md p-gutter-lg flex flex-col gap-gutter-xs">
            <div class="flex items-center justify-between">
                <span class="text-label-md text-on-surface-variant">Peran Aktif</span>
                <span class="material-symbols-outlined text-title-lg text-accent" aria-hidden="true">verified_user</span>
            </div>
            <p class="font-headline text-headline-sm text-primary">{{ ucfirst(auth()->user()->role) }}</p>
            <span class="text-body-sm text-on-surface-variant">{{ auth()->user()->isAdmin() ? 'Akses seluruh modul' : 'Berita, pengumuman & agenda' }}</span>
        </div>
    </section>

    <section class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl mt-gutter-xl">
        <div class="lg:col-span-8 flex flex-col gap-gutter-md">
            <div class="flex items-center justify-between">
                <h2 class="font-headline text-headline-sm text-primary">Jadwal Kajian Mendatang</h2>
                <a href="{{ route('admin.agenda.index') }}" class="text-label-md text-primary hover:text-primary-dark">Kelola Semua →</a>
            </div>

            <div class="w-full rounded-md border border-outline-subtle bg-surface overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-surface-cream border-b border-outline-subtle">
                        <tr>
                            <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-md text-on-surface">Judul Agenda</th>
                            <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-md text-on-surface">Pemateri</th>
                            <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-md text-on-surface">Tanggal</th>
                            <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-md text-on-surface">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-subtle">
                        @forelse($jadwalMendatang as $item)
                            <tr class="hover:bg-surface-cream transition-colors">
                                <td class="px-gutter-md py-gutter-md">
                                    <a href="{{ route('admin.agenda.edit', $item) }}" class="text-body-md font-bold text-on-surface hover:text-primary">{{ $item->title }}</a>
                                    <span class="block text-body-sm text-on-surface-variant">{{ $item->category }}</span>
                                </td>
                                <td class="px-gutter-md py-gutter-md text-body-sm text-on-surface-variant">{{ $item->speaker }}</td>
                                <td class="px-gutter-md py-gutter-md text-body-sm text-on-surface-variant tabular-nums">{{ $item->starts_at->translatedFormat('d M Y') }}</td>
                                <td class="px-gutter-md py-gutter-md">
                                    <span class="px-gutter-sm py-gutter-xs rounded-full text-label-sm {{ $item->is_published ? 'bg-primary-container text-on-primary-container' : 'bg-accent-container text-on-accent-container' }}">{{ $item->is_published ? 'Terbit' : 'Draf' }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-gutter-md py-gutter-xl text-center text-body-md text-on-surface-variant">Belum ada agenda mendatang.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <aside class="lg:col-span-4 flex flex-col gap-gutter-md">
            <h2 class="font-headline text-headline-sm text-primary">Aktivitas Terakhir</h2>
            <div class="bg-surface border border-outline-subtle rounded-md p-gutter-lg flex flex-col divide-y divide-outline-subtle">
                @forelse($aktivitas as $item)
                    <div class="py-gutter-sm first:pt-0 last:pb-0 flex flex-col gap-gutter-xs">
                        <p class="text-body-md text-on-surface">{{ $item['jenis'] }}: <strong>{{ $item['judul'] }}</strong> {{ $item['status'] }}</p>
                        <span class="text-body-sm text-on-surface-variant">{{ $item['waktu'] }}</span>
                    </div>
                @empty
                    <p class="text-body-sm text-on-surface-variant">Belum ada aktivitas konten.</p>
                @endforelse
            </div>
        </aside>
    </section>
@endsection
