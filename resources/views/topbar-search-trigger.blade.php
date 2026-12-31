@php
    use Filament\Support\Icons\Heroicon;
@endphp

<button
    type="button"
    data-fm-search-open
    aria-expanded="false"
    aria-label="{{ __('filament-panels::global-search.field.label') }}"
    class="fm-topbar-search-trigger"
>
    {{ \Filament\Support\generate_icon_html(Heroicon::OutlinedMagnifyingGlass) }}
</button>
