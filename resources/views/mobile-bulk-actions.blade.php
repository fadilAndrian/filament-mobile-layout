@props([
    'actions' => [],
])

@if (count($actions) > 0)
    <div class="fm-mobile-bulk-actions">
        @foreach ($actions as $action)
            {{ $action }}
        @endforeach
    </div>
@endif
