@props(['label', 'value', 'hint' => null])

<div class="card stat h-100">
    <div class="card-body">
        <p class="stat-label">{{ $label }}</p>
        <p class="stat-value num">{{ $value }}</p>
        @if ($hint)
            <p class="stat-hint">{{ $hint }}</p>
        @endif
    </div>
</div>