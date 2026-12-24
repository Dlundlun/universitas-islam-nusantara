@extends('layouts.admin')

@section('title', $judul)
@section('page_title', $judul)

@section('header_action')
    <a href="{{ route('admin.posts.create', ['type' => $type]) }}" class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded bg-accent text-on-accent font-label text-label-md hover:opacity-90 transition-colors duration-150">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
        <span>Tambah {{ $type === 'berita' ? 'Berita' : 'Pengumuman' }}</span>
    </a>
@endsection

@section('content')
    <form method="GET" action="{{ route('admin.posts.index', ['type' => $type]) }}" class="bg-surface border border-outline-subtle rounded-md p-gutter-md flex flex-wrap items-center justify-between gap-gutter-sm mb-gutter-lg">
        <label class="relative flex items-center flex-1 min-w-48">
            <span class="material-symbols-outlined absolute left-3 text-on-surface-variant text-title-md pointer-events-none" aria-hidden="true">search</span>
            <input type="search" name="q" value="{{ $q }}" placeholder="Cari judul {{ $type }}..." class="w-full pl-10 pr-gutter-md py-gutter-xs rounded border border-outline bg-surface text-body-sm text-on-surface focus:border-primary focus:ring-1 focus:ring-primary">
        </label>
        <div class="flex items-center gap-gutter-sm">
            <select name="status" class="rounded border border-outline bg-surface text-body-sm text-on-surface focus:border-primary focus:ring-1 focus:ring-primary">
                <option value="">Semua Status</option>
                <option value="terbit" @selected($status === 'terbit')>Terbit</option>
                <option value="draf" @selected($status === 'draf')>Draf</option>
            </select>
            <button type="submit" class="px-gutter-md py-gutter-xs rounded bg-primary text-on-primary font-label text-label-md hover:bg-primary-dark">Filter</button>
            <a href="{{ route('admin.posts.index', ['type' => $type]) }}" class="px-gutter-sm py-gutter-xs text-label-md text-on-surface-variant hover:text-primary">Reset</a>
        </div>
    </form>

    <div class="w-full rounded-md border border-outline-subtle bg-surface overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead class="bg-surface-cream border-b border-outline-subtle">
                <tr>
                    <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-md text-on-surface">Judul &amp; Kategori</th>
                    <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-md text-on-surface">Tanggal Terbit</th>
                    <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-md text-on-surface">Status</th>
                    <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-md text-on-surface text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-subtle">
                @forelse($posts as $item)
                    <tr class="hover:bg-surface-cream transition-colors">
                        <td class="px-gutter-md py-gutter-md">
                            <p class="text-body-md font-bold text-on-surface">{{ $item->title }}</p>
                            <span class="text-body-sm text-on-surface-variant">{{ $item->category }}</span>
                        </td>
                        <td class="px-gutter-md py-gutter-md text-body-sm text-on-surface-variant tabular-nums">{{ $item->display_date }}</td>
                        <td class="px-gutter-md py-gutter-md">
                            <span class="px-gutter-sm py-gutter-xs rounded-full text-label-sm {{ $item->is_published ? 'bg-primary-container text-on-primary-container' : 'bg-accent-container text-on-accent-container' }}">{{ $item->is_published ? 'Terbit' : 'Draf' }}</span>
                        </td>
                        <td class="px-gutter-md py-gutter-md text-right whitespace-nowrap">
                            @if($item->is_published)
                                <a href="{{ route($type === 'berita' ? 'berita.show' : 'pengumuman.show', $item->slug) }}" target="_blank" class="text-label-md text-on-surface-variant hover:text-primary mr-gutter-md">Lihat</a>
                            @endif
                            <a href="{{ route('admin.posts.edit', ['type' => $type, 'post' => $item]) }}" class="text-label-md text-primary hover:text-primary-dark">Ubah</a>
                            <form method="POST" action="{{ route('admin.posts.destroy', ['type' => $type, 'post' => $item]) }}" class="inline ml-gutter-md" x-on:submit="if (!confirm('Hapus konten ini?')) $event.preventDefault()">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-label-md text-error hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-gutter-md py-gutter-xl text-center text-body-md text-on-surface-variant">Belum ada {{ $type }} yang cocok.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-gutter-lg">
        {{ $posts->links() }}
    </div>
@endsection
