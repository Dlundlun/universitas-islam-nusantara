@extends('layouts.admin')

@php
    $editing = $link->exists;
@endphp

@section('title', ($editing ? 'Ubah' : 'Tambah') . ' Tautan')
@section('page_title', ($editing ? 'Ubah' : 'Tambah') . ' Tautan')

@section('header_action')
    <a href="{{ route('admin.site-links.index') }}" class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded border border-outline bg-surface text-on-surface font-label text-label-md hover:bg-surface-cream">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
        <span>Kembali</span>
    </a>
@endsection

@section('content')
    <form method="POST" action="{{ $editing ? route('admin.site-links.update', $link) : route('admin.site-links.store') }}" class="bg-surface border border-outline-subtle rounded-md p-gutter-xl flex flex-col gap-gutter-lg max-w-4xl" novalidate>
        @csrf
        @if($editing)
            @method('PUT')
        @endif

        <div class="flex flex-col gap-gutter-xs">
            <h2 class="font-headline text-headline-sm text-primary">Informasi Tautan</h2>
            <p class="text-body-sm text-on-surface-variant">Lengkapa detail tautan sebelum diterbitkan ke portal publik.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg">
            <label class="md:col-span-2 flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md text-on-surface">Group <span class="text-error">*</span></span>
                <input type="text" name="group_name" value="{{ old('group_name', $link->group_name) }}" required maxlength="100" list="link-groups"
                    class="px-gutter-md py-gutter-sm rounded border border-outline bg-surface text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary @error('group_name') border-error @enderror">
                <datalist id="link-groups">
                    <option value="sistem-informasi"></option>
                    <option value="layanan-portal"></option>
                </datalist>
                @error('group_name') <span class="text-body-sm text-error">{{ $message }}</span> @enderror
            </label>

            <label class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md text-on-surface">Label <span class="text-error">*</span></span>
                <input type="text" name="label" value="{{ old('label', $link->label) }}" required maxlength="255" placeholder="Contoh: SIAKAD"
                    class="px-gutter-md py-gutter-sm rounded border border-outline bg-surface text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary @error('label') border-error @enderror">
                @error('label') <span class="text-body-sm text-error">{{ $message }}</span> @enderror
            </label>

            <label class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md text-on-surface">URL <span class="text-error">*</span></span>
                <input type="text" name="url" value="{{ old('url', $link->url) }}" required maxlength="255" placeholder="https://example.com"
                    class="px-gutter-md py-gutter-sm rounded border border-outline bg-surface text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary @error('url') border-error @enderror">
                @error('url') <span class="text-body-sm text-error">{{ $message }}</span> @enderror
            </label>

            <label class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md text-on-surface">Slug (opsional)</span>
                <input type="text" name="slug" value="{{ old('slug', $link->slug) }}" placeholder="Otomatis dari label"
                    class="px-gutter-md py-gutter-sm rounded border border-outline bg-surface text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary @error('slug') border-error @enderror">
                <span class="text-body-sm text-on-surface-variant">Kosongkan untuk membuat slug unik otomatis.</span>
                @error('slug') <span class="text-body-sm text-error">{{ $message }}</span> @enderror
            </label>
        </div>

        <div class="pt-gutter-md border-t border-outline-subtle flex flex-col gap-gutter-sm">
            <label class="inline-flex items-center gap-gutter-sm cursor-pointer w-fit">
                <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $link->is_published)) class="rounded border-outline text-primary focus:ring-primary">
                <span class="font-label text-label-md text-on-surface">Terbitkan ke portal publik</span>
            </label>
            <p class="text-body-sm text-on-surface-variant">Aktifkan untuk menampilkan tautan di halaman footer.</p>
        </div>

        <div class="flex flex-wrap items-center gap-gutter-sm pt-gutter-md border-t border-outline-subtle">
            <button type="submit" class="inline-flex items-center gap-gutter-sm px-gutter-lg py-gutter-sm rounded bg-accent text-on-accent font-label text-label-lg hover:opacity-90 transition-colors duration-150">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
                <span>{{ $editing ? 'Simpan Perubahan' : 'Simpan Tautan' }}</span>
            </button>
            <a href="{{ route('admin.site-links.index') }}" class="px-gutter-lg py-gutter-sm rounded border border-outline bg-surface text-on-surface font-label text-label-lg hover:bg-surface-cream">Batal</a>
        </div>
    </form>
@endsection