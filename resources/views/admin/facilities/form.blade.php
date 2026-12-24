@extends('layouts.admin')

@php
    $editing = $facility->exists;
@endphp

@section('title', ($editing ? 'Ubah' : 'Tambah') . ' Fasilitas')
@section('page_title', ($editing ? 'Ubah' : 'Tambah') . ' Fasilitas')

@section('header_action')
    <a href="{{ route('admin.facilities.index') }}" class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded border border-outline bg-surface text-on-surface font-label text-label-md hover:bg-surface-cream">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
        <span>Kembali</span>
    </a>
@endsection

@section('content')
    <form method="POST" action="{{ $editing ? route('admin.facilities.update', $facility) : route('admin.facilities.store') }}" class="bg-surface border border-outline-subtle rounded-md p-gutter-xl flex flex-col gap-gutter-lg max-w-4xl" novalidate>
        @csrf
        @if($editing)
            @method('PUT')
        @endif

        <div class="flex flex-col gap-gutter-xs">
            <h2 class="font-headline text-headline-sm text-primary">Informasi Fasilitas</h2>
            <p class="text-body-sm text-on-surface-variant">Lengkapi detail fasilitas sebelum diterbitkan ke portal publik.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg">
            <label class="md:col-span-2 flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md text-on-surface">Nama <span class="text-error">*</span></span>
                <input type="text" name="name" value="{{ old('name', $facility->name) }}" required maxlength="255" placeholder="Contoh: Masjid Kampus Al-Hikmah"
                    class="px-gutter-md py-gutter-sm rounded border border-outline bg-surface text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary @error('name') border-error @enderror">
                @error('name') <span class="text-body-sm text-error">{{ $message }}</span> @enderror
            </label>

            <label class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md text-on-surface">Slug (opsional)</span>
                <input type="text" name="slug" value="{{ old('slug', $facility->slug) }}" placeholder="Otomatis dari nama"
                    class="px-gutter-md py-gutter-sm rounded border border-outline bg-surface text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary @error('slug') border-error @enderror">
                <span class="text-body-sm text-on-surface-variant">Kosongkan untuk membuat slug unik otomatis.</span>
                @error('slug') <span class="text-body-sm text-error">{{ $message }}</span> @enderror
            </label>

            <label class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md text-on-surface">Deskripsi <span class="text-error">*</span></span>
                <textarea name="description" rows="5" required placeholder="Deskripsi fasilitas..." class="px-gutter-md py-gutter-sm rounded border border-outline bg-surface text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary @error('description') border-error @enderror">{{ old('description', $facility->description) }}</textarea>
                @error('description') <span class="text-body-sm text-error">{{ $message }}</span> @enderror
            </label>

            <label class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md text-on-surface">Ikon <span class="text-error">*</span></span>
                <input type="text" name="icon" value="{{ old('icon', $facility->icon) }}" required maxlength="100" placeholder="Contoh: mosque"
                    class="px-gutter-md py-gutter-sm rounded border border-outline bg-surface text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary @error('icon') border-error @enderror">
                @error('icon') <span class="text-body-sm text-error">{{ $message }}</span> @enderror
            </label>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg">
            <label class="col-span-2 flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md text-on-surface">Gambar <span class="text-error">*</span></span>
                <input type="file" name="image" accept="image/*"
                    class="px-gutter-md py-gutter-sm rounded border border-outline bg-surface text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary @error('image') border-error @enderror">
                @error('image') <span class="text-body-sm text-error">{{ $message }}</span> @enderror
                <p class="text-body-sm text-on-surface-variant mt-gutter-xs">Format: JPG, JPEG, PNG, WebP. Maksimal 2MB.</p>
            </label>

            <label class="md:col-span-2 flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md text-on-surface">Urutan <span class="text-error">*</span></span>
                <input type="number" name="sort_order" value="{{ old('sort_order', $facility->sort_order ?? 1) }}" min="1" required>
                <span class="text-body-sm text-on-surface-variant">Urutannya menentukan urutan tampilan di portal.</span>
            </label>
        </div>

        <div class="pt-gutter-md border-t border-outline-subtle flex flex-col gap-gutter-sm">
            <label class="inline-flex items-center gap-gutter-sm cursor-pointer w-fit">
                <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $facility->is_published)) class="rounded border-outline text-primary focus:ring-primary">
                <span class="font-label text-label-md text-on-surface">Terbitkan ke portal publik</span>
            </label>
            <p class="text-body-sm text-on-surface-variant">Aktifkan untuk menampilkan fasilitas ini di halaman Fasilitas.</p>
        </div>

        <div class="flex flex-wrap items-center gap-gutter-sm pt-gutter-md border-t border-outline-subtle">
            <button type="submit" class="inline-flex items-center gap-gutter-sm px-gutter-lg py-gutter-sm rounded bg-accent text-on-accent font-label text-label-lg hover:opacity-90 transition-colors duration-150">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
                <span>{{ $editing ? 'Simpan Perubahan' : 'Simpan Fasilitas' }}</span>
            </button>
            <a href="{{ route('admin.facilities.index') }}" class="px-gutter-lg py-gutter-sm rounded border border-outline bg-surface text-on-surface font-label text-label-lg hover:bg-surface-cream">Batal</a>
        </div>
    </form>
@endsection