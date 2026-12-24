@extends('layouts.admin')

@section('title', 'Kelola Program Studi')
@section('page_title', 'Kelola Program Studi')

@section('header_action')
    <a href="{{ route('admin.study-programs.create') }}" class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded bg-accent text-on-accent font-label text-label-md hover:opacity-90 transition-colors duration-150">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
        <span>Tambah Program</span>
    </a>
@endsection

@section('content')
    <form method="GET" action="{{ route('admin.study-programs.index') }}" class="bg-surface border border-outline-subtle rounded-md p-gutter-md flex flex-wrap items-center justify-between gap-gutter-sm mb-gutter-lg">
        <label class="relative flex items-center flex-1 min-w-48">
            <span class="material-symbols-outlined absolute left-3 text-on-surface-variant text-title-md pointer-events-none" aria-hidden="true">search</span>
            <input type="search" name="q" value="{{ $q }}" placeholder="Cari nama program..." class="w-full pl-10 pr-gutter-md py-gutter-xs rounded border border-outline bg-surface text-body-sm text-on-surface focus:border-primary focus:ring-1 focus:ring-primary">
        </label>
        <div class="flex items-center gap-gutter-sm">
            <select name="status" class="rounded border border-outline bg-surface text-body-sm text-on-surface focus:border-primary focus:ring-1 focus:ring-primary">
                <option value="">Semua Status</option>
                <option value="1" @selected(request('status') == '1')>Terbit</option>
                <option value="0" @selected(request('status') == '0')>Draf</option>
            </select>
            <button type="submit" class="px-gutter-md py-gutter-xs rounded bg-primary text-on-primary font-label text-label-md hover:bg-primary-dark">Filter</button>
            <a href="{{ route('admin.study-programs.index') }}" class="px-gutter-sm py-gutter-xs text-label-md text-on-surface-variant hover:text-primary">Reset</a>
        </div>
    </form>

    <div class="w-full rounded-md border border-outline-subtle bg-surface overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead class="bg-surface-cream border-b border-outline-subtle">
                <tr>
                    <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-md text-on-surface">Nama &amp; Fakultas</th>
                    <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-md text-on-surface">Degree &amp; Akreditasi</th>
                    <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-md text-on-surface text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-subtle">
                @forelse($programs as $item)
                    <tr class="hover:bg-surface-cream transition-colors">
                        <td class="px-gutter-md py-gutter-md">
                            <p class="text-body-md font-bold text-on-surface">{{ $item->name }}</p>
                            <span class="text-body-sm text-on-surface-variant">{{ $item->faculty }}</span>
                        </td>
                        <td class="px-gutter-md py-gutter-md">
                            <p class="text-body-sm text-on-surface-variant">{{ $item->degree }}</p>
                            <p class="text-body-xs text-on-surface-variant">{{ $item->accreditation }}</p>
                        </td>
                        <td class="px-gutter-md py-gutter-md text-right whitespace-nowrap">
                            @if($item->is_published)
                                <a href="{{ route('admin.study-programs.edit', $item) }}" class="text-label-md text-primary hover:text-primary-dark">Ubah</a>
                            @endif
                            <form method="POST" action="{{ route('admin.study-programs.destroy', $item) }}" class="inline ml-gutter-md" x-on:submit="if (!confirm('Hapus program ini?')) $event.preventDefault()">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-label-md text-error hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-gutter-md py-gutter-xl text-center text-body-md text-on-surface-variant">Belum ada program studi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-gutter-lg">
        {{ $programs->links() }}
    </div>
@endsection