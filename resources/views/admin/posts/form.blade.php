@extends('layouts.admin')

@php
    $editing = $post->exists;
    $label = $type === 'berita' ? 'Berita' : 'Pengumuman';
@endphp

@section('title', ($editing ? 'Ubah' : 'Tambah') . ' ' . $label)
@section('page_title', ($editing ? 'Ubah' : 'Tambah') . ' ' . $label)

@section('header_action')
    <a href="{{ route('admin.posts.index', ['type' => $type]) }}" class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded border border-outline bg-surface text-on-surface font-label text-label-md hover:bg-surface-cream">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
        <span>Kembali</span>
    </a>
@endsection

@section('content')
    <form method="POST" action="{{ $editing ? route('admin.posts.update', ['type' => $type, 'post' => $post]) : route('admin.posts.store', ['type' => $type]) }}" class="bg-surface border border-outline-subtle rounded-md p-gutter-xl flex flex-col gap-gutter-lg max-w-4xl" novalidate>
        @csrf
        @if($editing)
            @method('PUT')
        @endif

        <div class="flex flex-col gap-gutter-xs">
            <h2 class="font-headline text-headline-sm text-primary">Detail {{ $label }}</h2>
            <p class="text-body-sm text-on-surface-variant">Konten yang diterbitkan akan langsung tampil pada halaman {{ $label }} portal publik.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg">
            <label class="md:col-span-2 flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md text-on-surface">Judul <span class="text-error">*</span></span>
                <input type="text" name="title" value="{{ old('title', $post->title) }}" required maxlength="255"
                    class="px-gutter-md py-gutter-sm rounded border border-outline bg-surface text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary @error('title') border-error @enderror">
                @error('title') <span class="text-body-sm text-error">{{ $message }}</span> @enderror
            </label>

            <label class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md text-on-surface">Slug (opsional)</span>
                <input type="text" name="slug" value="{{ old('slug', $post->slug) }}" placeholder="Otomatis dari judul"
                    class="px-gutter-md py-gutter-sm rounded border border-outline bg-surface text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary @error('slug') border-error @enderror">
                @error('slug') <span class="text-body-sm text-error">{{ $message }}</span> @enderror
            </label>

            <label class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md text-on-surface">Kategori <span class="text-error">*</span></span>
                <input type="text" name="category" value="{{ old('category', $post->category) }}" required maxlength="100"
                    class="px-gutter-md py-gutter-sm rounded border border-outline bg-surface text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary @error('category') border-error @enderror">
                @error('category') <span class="text-body-sm text-error">{{ $message }}</span> @enderror
            </label>

            <label class="md:col-span-2 flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md text-on-surface">Ringkasan <span class="text-error">*</span></span>
                <textarea name="excerpt" rows="3" required maxlength="500" class="px-gutter-md py-gutter-sm rounded border border-outline bg-surface text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary @error('excerpt') border-error @enderror">{{ old('excerpt', $post->excerpt) }}</textarea>
                @error('excerpt') <span class="text-body-sm text-error">{{ $message }}</span> @enderror
            </label>

            <label class="md:col-span-2 flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md text-on-surface">Isi Konten <span class="text-error">*</span></span>
                <textarea name="content" rows="8" required class="px-gutter-md py-gutter-sm rounded border border-outline bg-surface text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary @error('content') border-error @enderror">{{ old('content', $post->content) }}</textarea>
                <span class="text-body-sm text-on-surface-variant">Pisahkan setiap paragraf dengan baris kosong.</span>
                @error('content') <span class="text-body-sm text-error">{{ $message }}</span> @enderror
            </label>

            <label class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md text-on-surface">URL Gambar (opsional)</span>
                <input type="text" name="image" value="{{ old('image', $post->image) }}" maxlength="2048" placeholder="https://... atau path dari storage"
                    class="px-gutter-md py-gutter-sm rounded border border-outline bg-surface text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary @error('image') border-error @enderror">
                @error('image') <span class="text-body-sm text-error">{{ $message }}</span> @enderror
            </label>

            <label class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md text-on-surface">Tanggal Terbit (opsional)</span>
                <input type="datetime-local" name="published_at" value="{{ old('published_at', $post->published_at?->format('Y-m-d\TH:i')) }}"
                    class="px-gutter-md py-gutter-sm rounded border border-outline bg-surface text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary @error('published_at') border-error @enderror">
                @error('published_at') <span class="text-body-sm text-error">{{ $message }}</span> @enderror
            </label>
        </div>

        <div class="pt-gutter-md border-t border-outline-subtle flex flex-col gap-gutter-sm">
            <label class="inline-flex items-center gap-gutter-sm cursor-pointer w-fit">
                <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $post->is_published)) class="rounded border-outline text-primary focus:ring-primary">
                <span class="font-label text-label-md text-on-surface">Terbitkan ke portal publik</span>
            </label>
        </div>

        <div class="flex flex-wrap items-center gap-gutter-sm pt-gutter-md border-t border-outline-subtle">
            <button type="submit" class="inline-flex items-center gap-gutter-sm px-gutter-lg py-gutter-sm rounded bg-accent text-on-accent font-label text-label-lg hover:opacity-90 transition-colors duration-150">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
                <span>{{ $editing ? 'Simpan Perubahan' : 'Simpan ' . $label }}</span>
            </button>
            <a href="{{ route('admin.posts.index', ['type' => $type]) }}" class="px-gutter-lg py-gutter-sm rounded border border-outline bg-surface text-on-surface font-label text-label-lg hover:bg-surface-cream">Batal</a>
        </div>
    </form>
@endsection
