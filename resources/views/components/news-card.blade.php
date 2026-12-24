@props(['item'])

<article {{ $attributes->merge(['class' => 'h-full flex flex-col bg-surface border border-outline-subtle rounded-md overflow-hidden shadow-sm hover:shadow-md transition-shadow duration-150']) }}>
    <a href="{{ route('berita.show', $item->slug) }}" class="block overflow-hidden bg-primary-container">
        @if($item->image)
            <img src="{{ $item->image }}" alt="{{ $item->title }}" class="w-full h-52 object-cover hover:scale-[1.02] transition-transform duration-300" loading="lazy">
        @else
            <div class="w-full h-52 flex items-center justify-center"><span class="material-symbols-outlined text-headline-lg text-primary/40" aria-hidden="true">article</span></div>
        @endif
    </a>
    <div class="p-gutter-lg flex flex-col gap-gutter-sm flex-1">
        <div class="flex items-center justify-between gap-gutter-sm">
            <span class="inline-flex items-center px-gutter-sm py-[2px] rounded-full bg-accent-container text-on-accent-container text-label-sm">{{ $item->category }}</span>
            <span class="text-body-sm text-on-surface-variant">{{ $item->display_date }}</span>
        </div>
        <h3 class="font-headline text-headline-sm text-primary">
            <a href="{{ route('berita.show', $item->slug) }}" class="hover:text-primary-dark transition-colors duration-150">{{ $item->title }}</a>
        </h3>
        <p class="text-body-md text-on-surface-variant flex-1">{{ $item->excerpt }}</p>
        <a href="{{ route('berita.show', $item->slug) }}" class="inline-flex items-center gap-gutter-xs text-label-lg text-primary hover:text-primary-dark mt-gutter-xs">
            <span>Baca Selengkapnya</span>
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
        </a>
    </div>
</article>
