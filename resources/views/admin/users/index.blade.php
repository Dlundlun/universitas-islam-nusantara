@extends('layouts.admin')

@section('title', 'Kelola Pengguna')
@section('page_title', 'Kelola Pengguna')

@section('header_action')
    <a href="{{ route('admin.users.create') }}" class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded bg-accent text-on-accent font-label text-label-md hover:opacity-90 transition-colors duration-150">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
        <span>Tambah Pengguna</span>
    </a>
@endsection

@section('content')
    <form method="GET" action="{{ route('admin.users.index') }}" class="bg-surface border border-outline-subtle rounded-md p-gutter-md flex flex-wrap items-center justify-between gap-gutter-sm mb-gutter-lg">
        <label class="relative flex items-center flex-1 min-w-48">
            <span class="material-symbols-outlined absolute left-3 text-on-surface-variant text-title-md pointer-events-none" aria-hidden="true">search</span>
            <input type="search" name="q" value="{{ $q }}" placeholder="Cari nama atau email..." class="w-full pl-10 pr-gutter-md py-gutter-xs rounded border border-outline bg-surface text-body-sm text-on-surface focus:border-primary focus:ring-1 focus:ring-primary">
        </label>
        <button type="submit" class="px-gutter-md py-gutter-xs rounded bg-primary text-on-primary font-label text-label-md hover:bg-primary-dark">Cari</button>
    </form>

    <div class="w-full rounded-md border border-outline-subtle bg-surface overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead class="bg-surface-cream border-b border-outline-subtle">
                <tr>
                    <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-md text-on-surface">Nama</th>
                    <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-md text-on-surface">Email</th>
                    <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-md text-on-surface">Peran</th>
                    <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-md text-on-surface text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-subtle">
                @forelse($users as $item)
                    <tr class="hover:bg-surface-cream transition-colors">
                        <td class="px-gutter-md py-gutter-md text-body-md font-bold text-on-surface">{{ $item->name }}</td>
                        <td class="px-gutter-md py-gutter-md text-body-sm text-on-surface-variant">{{ $item->email }}</td>
                        <td class="px-gutter-md py-gutter-md">
                            <span class="px-gutter-sm py-gutter-xs rounded-full text-label-sm {{ $item->isAdmin() ? 'bg-primary-container text-on-primary-container' : 'bg-accent-container text-on-accent-container' }}">{{ ucfirst($item->role) }}</span>
                        </td>
                        <td class="px-gutter-md py-gutter-md text-right whitespace-nowrap">
                            <a href="{{ route('admin.users.edit', $item) }}" class="text-label-md text-primary hover:text-primary-dark">Ubah</a>
                            @if($item->id !== auth()->id())
                                <form method="POST" action="{{ route('admin.users.destroy', $item) }}" class="inline ml-gutter-md" x-on:submit="if (!confirm('Hapus pengguna ini?')) $event.preventDefault()">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-label-md text-error hover:underline">Hapus</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-gutter-md py-gutter-xl text-center text-body-md text-on-surface-variant">Pengguna tidak ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-gutter-lg">
        {{ $users->links() }}
    </div>
@endsection
