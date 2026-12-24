@extends('layouts.app')

@section('title', 'Beranda — Universitas Islam Nusantara')

@section('meta_description', 'Portal resmi Universitas Islam Nusantara. Informasi profil, program studi, fasilitas, berita, dan kegiatan kampus.')

@section('content')
    {{-- Hero Slider --}}
    @if($heroSlideCount > 0)
    <section class="relative bg-gradient-to-br from-primary to-primary-dark text-on-primary overflow-hidden">
        <div class="geo-pattern absolute inset-0 pointer-events-none" aria-hidden="true"></div>
        <div class="relative max-w-7xl mx-auto px-page-margin py-section">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center min-h-[420px]">
                <div class="lg:col-span-7 flex flex-col gap-gutter-lg">
                    <span class="inline-flex items-center gap-gutter-xs w-fit px-gutter-md py-gutter-xs rounded-full bg-chrome-dark text-accent border border-accent text-label-sm">
                        <span class="material-symbols-outlined text-label-lg" aria-hidden="true">verified</span>
                        <span>{{ $slides[0]['badge'] ?? '' }}</span>
                    </span>
                    <h1 class="font-display text-display-lg-mobile md:text-display-lg text-on-primary text-balance">{{ $slides[0]['title'] ?? '' }}</h1>
                    <p class="font-body text-body-lg text-on-chrome-dark max-w-prose text-pretty">{{ $slides[0]['description'] ?? '' }}</p>
                    <div class="flex flex-wrap items-center gap-gutter-md">
                        <a href="{{ $slides[0]['primaryCta']['url'] ?? '#' }}" class="inline-flex items-center gap-gutter-sm px-gutter-lg py-gutter-sm rounded bg-accent text-on-accent font-label hover:opacity-90 transition-colors duration-150">
                            <span class="text-label-lg">{{ $slides[0]['primaryCta']['label'] ?? '' }}</span>
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                        </a>
                        <a href="{{ $slides[0]['secondaryCta']['url'] ?? '#' }}" class="inline-flex items-center gap-gutter-sm px-gutter-lg py-gutter-sm rounded border border-on-chrome-dark text-on-chrome-dark font-label hover:bg-chrome-dark transition-colors duration-150">
                            <span class="text-label-lg">{{ $slides[0]['secondaryCta']['label'] ?? '' }}</span>
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-5">
                    <div class="relative rounded-md overflow-hidden border-2 border-accent shadow-lg bg-chrome-dark/30">
                        <img src="{{ $slides[0]['image'] ?? 'https://images.unsplash.com/photo-1562774053-701939374585?w=1200&h=800&fit=crop&q=80' }}" alt="{{ $slides[0]['title'] ?? 'Slide Hero' }}" class="w-full h-[280px] md:h-[420px] object-cover" loading="eager">
                        <div class="absolute inset-0 bg-gradient-to-t from-chrome-dark/40 to-transparent pointer-events-none" aria-hidden="true"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @else
<!-- Hero banner statis ketika tidak ada slide di DB -->
    <section class="relative bg-gradient-to-br from-primary to-primary-dark text-on-primary overflow-hidden">
        <div class="geo-pattern absolute inset-0 pointer-events-none" aria-hidden="true"></div>
        <div class="relative max-w-7xl mx-auto px-page-margin py-section">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center min-h-[420px]">
                <div class="lg:col-span-7 flex flex-col gap-gutter-lg">
                    <span class="inline-flex items-center gap-gutter-xs w-fit px-gutter-md py-gutter-xs rounded-full bg-chrome-dark text-accent border border-accent text-label-sm">
                        <span class="material-symbols-outlined text-label-lg" aria-hidden="true">verified</span>
                    </span>
                    <h1 class="font-display text-display-lg-mobile md:text-display-lg text-on-primary text-balance">Universitas Islam Nusantara</h1>
                    <p class="font-body text-body-lg text-on-chrome-dark max-w-prose text-pretty">Portal informasi kampus untuk mahasiswa, dosen, dan calon mahasiswa.</p>
                </div>

                <div class="lg:col-span-5">
                    <div class="relative rounded-md overflow-hidden border-2 border-accent shadow-lg bg-chrome-dark/30">
                        <img src="https://images.unsplash.com/photo-1562774053-701939374585?w=1200&h=800&fit=crop&q=80" alt="Universitas Islam Nusantara" class="w-full h-[280px] md:h-[420px] object-cover" loading="eager">
                        <div class="absolute inset-0 bg-gradient-to-t from-chrome-dark/40 to-transparent pointer-events-none" aria-hidden="true"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @endif

    {{-- Pengumuman Terbaru --}}
    <section class="py-16 bg-surface">
        <div class="relative max-w-7xl mx-auto px-page-margin">
            <div class="px-6">
                <h2 class="font-headline text-headline-lg text-primary mb-6">Pengumuman Terbaru</h2>
                @if($pengumuman->isNotEmpty())
                <div class="space-y-4">
                    @foreach($pengumuman as $item)
                    <div class="flex items-start gap-4">
                        <a href="{{ route('pengumuman.show', $item->slug) }}" class="w-10 h-10 rounded bg-primary text-on-accent flex items-center justify-center font-label text-sm flex-shrink-0">
                            <span class="material-symbols-outlined" aria-hidden="true">article</span>
                        </a>
                        <div class="flex-1 min-w-0">
                            <h3 class="font-body text-body-md text-on-primary hover:text-primary transition-colors duration-150">
                                {{ $item->title }}
                            </h3>
                            <p class="text-body-sm text-on-chroma-dark opacity-80">{{ $item->excerpt }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <p class="text-body-sm text-on-chroma-dark">Belum ada pengumuman terbit.</p>
                @endif
            </div>
        </div>
    </section>

    {{-- Agenda Kajian Terdekat --}}
    <section class="py-16">
        <div class="relative max-w-7xl mx-auto px-page-margin">
            <div class="px-6">
                <h2 class="font-headline text-headline-lg text-primary mb-6">Agenda Kajian Terdekat</h2>
                @if($agendaTerdekat->isNotEmpty())
                <div class="space-y-4">
                    @foreach($agendaTerdekat as $item)
                    <div class="flex items-start gap-4">
                        <a href="{{ route('agenda.show', $item->slug) }}" class="w-10 h-10 rounded bg-primary text-on-accent flex items-center justify-center font-label text-sm flex-shrink-0">
                            <span class="material-symbols-outlined" aria-hidden="true">event</span>
                        </a>
                        <div class="flex-1 min-w-0">
                            <h3 class="font-body text-body-md text-on-primary hover:text-primary transition-colors duration-150">
                                {{ $item->title }}
                            </h3>
                            <p class="text-body-sm text-on-chroma-dark opacity-80">
                                {$item->starts_at->format('d F Y H:i')} WIB
                            </p>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <p class="text-body-sm text-on-chroma-dark">Belum ada agenda kajian mendatang.</p>
                @endif
            </div>
        </div>
    </section>

    {{-- Berita Terbaru --}}
    <section class="py-16 bg-surface">
        <div class="relative max-w-7xl mx-auto px-page-margin">
            <div class="px-6">
                <h2 class="font-headline text-headline-lg text-primary mb-6">Berita Terbaru</h2>
                @if($beritaTerbaru->isNotEmpty())
                <div class="space-y-4">
                    @foreach($beritaTerbaru as $item)
                    <div class="flex items-start gap-4">
                        <a href="#" class="w-10 h-10 rounded bg-primary text-on-accent flex items-center justify-center font-label text-sm flex-shrink-0">
                            <span class="material-symbols-outlined" aria-hidden="true">article</span>
                        </a>
                        <div class="flex-1 min-w-0">
                            <h3 class="font-body text-body-md text-on-primary hover:text-primary transition-colors duration-150">
                                {{ $item->title }}
                            </h3>
                            <p class="text-body-sm text-on-chroma-dark opacity-80">{{ $item->excerpt }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <p class="text-body-sm text-on-chroma-dark">Belum ada berita terbaru.</p>
                @endif
            </div>
        </div>
    </section>
@endsection