@props([
    'formattedDate' => '',
])

@if (filled($formattedDate))
    <span
        class="fm-topbar-date"
        aria-label="{{ $formattedDate }}"
    >{{ $formattedDate }}</span>
@endif
