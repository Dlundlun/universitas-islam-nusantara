@props([
    'eyebrow' => null,
    'title',
    'description' => null,
])

<div {{ $attributes->merge(['class' => 'flex flex-col gap-gutter-xs']) }}>
    <div class="flex items-end justify-between gap-gutter-md">
        <div class="flex flex-col gap-gutter-xs max-w-2xl">
            @if($eyebrow)
                <span class="text-label-md text-warning">{{ $eyebrow }}</span>
            @endif
            <h2 class="font-headline text-headline-lg text-primary">{{ $title }}</h2>
            <div class="w-20 h-0.5 bg-accent"></div>
            @if($description)
                <p class="text-body-md text-on-surface-variant pt-gutter-xs">{{ $description }}</p>
            @endif
        </div>
        @if(isset($aside))
            <div class="shrink-0 hidden sm:block">
                {{ $aside }}
            </div>
        @endif
    </div>
    @if(isset($aside))
        <div class="sm:hidden mt-gutter-xs">
            {{ $aside }}
        </div>
    @endif
</div>
