@php
    use Filament\Support\Icons\Heroicon;
@endphp

<button
    type="button"
    data-fm-search-close
    aria-label="{{ __('filament::components/modal.actions.close.label') }}"
    class="fm-topbar-search-close"
>
    {{ \Filament\Support\generate_icon_html(Heroicon::OutlinedXMark) }}
</button>
