@extends('layouts.admin')

@php
    $editing = $user->exists;
@endphp

@section('title', ($editing ? 'Ubah' : 'Tambah') . ' Pengguna')
@section('page_title', ($editing ? 'Ubah' : 'Tambah') . ' Pengguna')

@section('header_action')
    <a href="{{ route('admin.users.index') }}" class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded border border-outline bg-surface text-on-surface font-label text-label-md hover:bg-surface-cream">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
        <span>Kembali</span>
    </a>
@endsection

@section('content')
    <form method="POST" action="{{ $editing ? route('admin.users.update', $user) : route('admin.users.store') }}" class="bg-surface border border-outline-subtle rounded-md p-gutter-xl flex flex-col gap-gutter-lg max-w-2xl" novalidate>
        @csrf
        @if($editing)
            @method('PUT')
        @endif

        <label class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-md text-on-surface">Nama Lengkap <span class="text-error">*</span></span>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" required maxlength="255"
                class="px-gutter-md py-gutter-sm rounded border border-outline bg-surface text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary @error('name') border-error @enderror">
            @error('name') <span class="text-body-sm text-error">{{ $message }}</span> @enderror
        </label>

        <label class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-md text-on-surface">Email <span class="text-error">*</span></span>
            <input type="email" name="email" value="{{ old('email', $user->email) }}" required maxlength="255"
                class="px-gutter-md py-gutter-sm rounded border border-outline bg-surface text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary @error('email') border-error @enderror">
            @error('email') <span class="text-body-sm text-error">{{ $message }}</span> @enderror
        </label>

        <label class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-md text-on-surface">Peran <span class="text-error">*</span></span>
            <select name="role" required class="px-gutter-md py-gutter-sm rounded border border-outline bg-surface text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary @error('role') border-error @enderror">
                <option value="editor" @selected(old('role', $user->role ?? 'editor') === 'editor')>Editor — Berita, Pengumuman, Agenda Kajian</option>
                <option value="admin" @selected(old('role', $user->role) === 'admin')>Admin — Seluruh Modul</option>
            </select>
            @error('role') <span class="text-body-sm text-error">{{ $message }}</span> @enderror
        </label>

        <label class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-md text-on-surface">Kata Sandi {{ $editing ? '(kosongkan jika tidak diubah)' : '*' }}</span>
            <input type="password" name="password" {{ $editing ? '' : 'required' }} minlength="8" autocomplete="new-password"
                class="px-gutter-md py-gutter-sm rounded border border-outline bg-surface text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary @error('password') border-error @enderror">
            @error('password') <span class="text-body-sm text-error">{{ $message }}</span> @enderror
        </label>

        <label class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-md text-on-surface">Konfirmasi Kata Sandi</span>
            <input type="password" name="password_confirmation" {{ $editing ? '' : 'required' }} minlength="8" autocomplete="new-password"
                class="px-gutter-md py-gutter-sm rounded border border-outline bg-surface text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary">
        </label>

        <div class="flex flex-wrap items-center gap-gutter-sm pt-gutter-md border-t border-outline-subtle">
            <button type="submit" class="inline-flex items-center gap-gutter-sm px-gutter-lg py-gutter-sm rounded bg-accent text-on-accent font-label text-label-lg hover:opacity-90 transition-colors duration-150">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
                <span>{{ $editing ? 'Simpan Perubahan' : 'Simpan Pengguna' }}</span>
            </button>
            <a href="{{ route('admin.users.index') }}" class="px-gutter-lg py-gutter-sm rounded border border-outline bg-surface text-on-surface font-label text-label-lg hover:bg-surface-cream">Batal</a>
        </div>
    </form>
@endsection
