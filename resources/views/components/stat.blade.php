@props([
    'label' => '',
    'value' => null,
    'hint' => null,
    'tone' => 'neutral',
    'icon' => null,
    'href' => null,
    'delta' => null,
    'deltaTone' => 'neutral',
])

@php
    $rails = [
        'neutral' => 'text-line-strong',
        'accent' => 'text-accent',
        'success' => 'text-success',
        'warn' => 'text-warn',
        'danger' => 'text-danger',
        'info' => 'text-info',
    ];

    $deltaTones = [
        'neutral' => 'text-muted',
        'success' => 'text-success',
        'warn' => 'text-warn',
        'danger' => 'text-danger',
    ];

    $tag = $href ? 'a' : 'div';
@endphp

<{{ $tag }}
    @if ($href) href="{{ $href }}" wire:navigate @endif
    {{ $attributes->merge([
        'class' => 'group relative block overflow-hidden rounded-2xl border border-line bg-canvas/60 px-4 py-4 transition-[border-color,background-color] duration-150 dark:bg-subtle/40 '
            .($href ? 'hover:border-line-strong hover:bg-canvas dark:hover:bg-subtle/70' : ''),
    ]) }}
>
    <div class="flex items-start justify-between gap-2">
        <p class="text-xs font-medium text-muted">{{ $label }}</p>
        @if ($icon)
            <span class="flex size-6 shrink-0 items-center justify-center rounded-full bg-subtle text-ink transition-colors group-hover:bg-line">
                <x-icon :name="$icon" class="size-3.5" />
            </span>
        @endif
    </div>

    <div class="mt-2.5 flex items-end justify-between gap-3">
        <div class="min-w-0">
            <p class="font-mono text-figure font-semibold text-ink tabular-nums">
                {{ $value ?? $slot }}
            </p>

            @if ($hint || $delta)
                <p class="mt-1 flex items-center gap-1.5 text-xs text-muted truncate">
                    @if ($delta)
                        <span class="font-mono font-medium tabular-nums {{ $deltaTones[$deltaTone] ?? $deltaTones['neutral'] }}">{{ $delta }}</span>
                    @endif
                    {{ $hint }}
                </p>
            @endif
        </div>

        {{-- Minimal monochrome barcode accent --}}
        <div class="hidden shrink-0 items-end gap-[2px] h-5 sm:flex" aria-hidden="true">
            <span class="w-[2.5px] h-2.5 rounded-full bg-ink/80"></span>
            <span class="w-[2.5px] h-4 rounded-full bg-ink/80"></span>
            <span class="w-[2.5px] h-3 rounded-full bg-ink/80"></span>
            <span class="w-[2.5px] h-5 rounded-full bg-ink/80"></span>
            <span class="w-[2.5px] h-3.5 rounded-full bg-line-strong"></span>
            <span class="w-[2.5px] h-4 rounded-full bg-line-strong"></span>
            <span class="w-[2.5px] h-2.5 rounded-full bg-line-strong"></span>
        </div>
    </div>
</{{ $tag }}>
