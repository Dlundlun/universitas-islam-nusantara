@extends('layouts.admin')

@php
    $editing = $agenda->exists;
@endphp

@section('title', ($editing ? 'Ubah' : 'Tambah') . ' Agenda Kajian')
@section('page_title', ($editing ? 'Ubah' : 'Tambah') . ' Agenda Kajian')

@section('header_action')
    <a href="{{ route('admin.agenda.index') }}" class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded border border-outline bg-surface text-on-surface font-label text-label-md hover:bg-surface-cream">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
        <span>Kembali</span>
    </a>
@endsection

@section('content')
    <form method="POST" action="{{ $editing ? route('admin.agenda.update', $agenda) : route('admin.agenda.store') }}" class="bg-surface border border-outline-subtle rounded-md p-gutter-xl flex flex-col gap-gutter-lg max-w-4xl" novalidate>
        @csrf
        @if($editing)
            @method('PUT')
        @endif

        <div class="flex flex-col gap-gutter-xs">
            <h2 class="font-headline text-headline-sm text-primary">Informasi Agenda Kajian</h2>
            <p class="text-body-sm text-on-surface-variant">Lengkapi detail kegiatan kajian sebelum diterbitkan ke portal publik.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg">
            <label class="md:col-span-2 flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md text-on-surface">Judul Agenda <span class="text-error">*</span></span>
                <input type="text" name="title" value="{{ old('title', $agenda->title) }}" required maxlength="255" placeholder="Contoh: Kajian Rutin Tafsir Al-Qur'an"
                    class="px-gutter-md py-gutter-sm rounded border border-outline bg-surface text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary @error('title') border-error @enderror">
                @error('title') <span class="text-body-sm text-error">{{ $message }}</span> @enderror
            </label>

            <label class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md text-on-surface">Slug (opsional)</span>
                <input type="text" name="slug" value="{{ old('slug', $agenda->slug) }}" placeholder="Otomatis dari judul"
                    class="px-gutter-md py-gutter-sm rounded border border-outline bg-surface text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary @error('slug') border-error @enderror">
                <span class="text-body-sm text-on-surface-variant">Kosongkan untuk membuat slug unik otomatis.</span>
                @error('slug') <span class="text-body-sm text-error">{{ $message }}</span> @enderror
            </label>

            <label class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md text-on-surface">Kategori <span class="text-error">*</span></span>
                <input type="text" name="category" value="{{ old('category', $agenda->category) }}" required maxlength="100" list="agenda-categories" placeholder="Contoh: Kajian Rutin"
                    class="px-gutter-md py-gutter-sm rounded border border-outline bg-surface text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary @error('category') border-error @enderror">
                <datalist id="agenda-categories">
                    @foreach(['Kajian Rutin', 'Kuliah Umum', 'Tafsir & Hadis', 'Fiqih Muamalah', 'Tasawuf & Akhlak', 'Pemikiran Islam'] as $kat)
                        <option value="{{ $kat }}"></option>
                    @endforeach
                </datalist>
                @error('category') <span class="text-body-sm text-error">{{ $message }}</span> @enderror
            </label>

            <label class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md text-on-surface">Pemateri <span class="text-error">*</span></span>
                <input type="text" name="speaker" value="{{ old('speaker', $agenda->speaker) }}" required maxlength="255" placeholder="Nama lengkap pemateri"
                    class="px-gutter-md py-gutter-sm rounded border border-outline bg-surface text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary @error('speaker') border-error @enderror">
                @error('speaker') <span class="text-body-sm text-error">{{ $message }}</span> @enderror
            </label>

            <label class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md text-on-surface">Tempat <span class="text-error">*</span></span>
                <input type="text" name="location" value="{{ old('location', $agenda->location) }}" required maxlength="255" placeholder="Contoh: Masjid Kampus Al-Hikmah"
                    class="px-gutter-md py-gutter-sm rounded border border-outline bg-surface text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary @error('location') border-error @enderror">
                @error('location') <span class="text-body-sm text-error">{{ $message }}</span> @enderror
            </label>

            <label class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md text-on-surface">Waktu Mulai <span class="text-error">*</span></span>
                <input type="datetime-local" name="starts_at" value="{{ old('starts_at', $agenda->starts_at?->format('Y-m-d\TH:i')) }}" required
                    class="px-gutter-md py-gutter-sm rounded border border-outline bg-surface text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary @error('starts_at') border-error @enderror">
                @error('starts_at') <span class="text-body-sm text-error">{{ $message }}</span> @enderror
            </label>

            <label class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md text-on-surface">Waktu Selesai <span class="text-error">*</span></span>
                <input type="datetime-local" name="ends_at" value="{{ old('ends_at', $agenda->ends_at?->format('Y-m-d\TH:i')) }}" required
                    class="px-gutter-md py-gutter-sm rounded border border-outline bg-surface text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary @error('ends_at') border-error @enderror">
                @error('ends_at') <span class="text-body-sm text-error">{{ $message }}</span> @enderror
            </label>

            <label class="md:col-span-2 flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md text-on-surface">Deskripsi <span class="text-error">*</span></span>
                <textarea name="description" rows="5" required placeholder="Ringkasan materi dan sasaran peserta kajian..." class="px-gutter-md py-gutter-sm rounded border border-outline bg-surface text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary @error('description') border-error @enderror">{{ old('description', $agenda->description) }}</textarea>
                @error('description') <span class="text-body-sm text-error">{{ $message }}</span> @enderror
            </label>

            <label class="md:col-span-2 flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md text-on-surface">URL Gambar (opsional)</span>
                <input type="text" name="image" value="{{ old('image', $agenda->image) }}" maxlength="2048" placeholder="https://... atau path dari storage"
                    class="px-gutter-md py-gutter-sm rounded border border-outline bg-surface text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary @error('image') border-error @enderror">
                @error('image') <span class="text-body-sm text-error">{{ $message }}</span> @enderror
            </label>
        </div>

        <div class="pt-gutter-md border-t border-outline-subtle flex flex-col gap-gutter-sm">
            <label class="inline-flex items-center gap-gutter-sm cursor-pointer w-fit">
                <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $agenda->is_published)) class="rounded border-outline text-primary focus:ring-primary">
                <span class="font-label text-label-md text-on-surface">Terbitkan ke portal publik</span>
            </label>
            <p class="text-body-sm text-on-surface-variant">Aktifkan untuk menampilkan agenda ini pada halaman Agenda Kajian.</p>
        </div>

        <div class="flex flex-wrap items-center gap-gutter-sm pt-gutter-md border-t border-outline-subtle">
            <button type="submit" class="inline-flex items-center gap-gutter-sm px-gutter-lg py-gutter-sm rounded bg-accent text-on-accent font-label text-label-lg hover:opacity-90 transition-colors duration-150">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
                <span>{{ $editing ? 'Simpan Perubahan' : 'Simpan Agenda' }}</span>
            </button>
            <a href="{{ route('admin.agenda.index') }}" class="px-gutter-lg py-gutter-sm rounded border border-outline bg-surface text-on-surface font-label text-label-lg hover:bg-surface-cream">Batal</a>
        </div>
    </form>
@endsection
