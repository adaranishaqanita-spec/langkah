<button
    type="button"
    data-theme-toggle
    aria-pressed="false"
    aria-label="Ubah mode terang atau gelap"
    {{ $attributes->merge(['class' => 'inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-md border border-line bg-surface text-ink transition-colors hover:bg-cream']) }}
>
    <x-icon name="sun" data-theme-icon="sun" class="h-4 w-4" />
    <x-icon name="moon" data-theme-icon="moon" class="hidden h-4 w-4" />
</button>
