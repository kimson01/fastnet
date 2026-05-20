@props([
    'type' => 'button', // button, link, submit
    'style' => 'primary', // primary, warning, danger, success, secondary
    'size' => 'sm', // sm, md, lg
    'icon' => null, // lucide icon name
    'label' => null,
    'href' => null,
    'dataAttributes' => [],
])

@php
$buttonClasses = [
    'btn',
    'rounded-3',
    'action-btn',
];

$styleClasses = [
    'primary' => 'btn-primary',
    'warning' => 'btn-warning',
    'danger' => 'btn-danger',
    'success' => 'btn-success',
    'secondary' => 'btn-secondary',
];

$sizeClasses = [
    'sm' => 'btn-sm',
    'md' => '',
    'lg' => 'btn-lg',
];

$buttonClasses[] = $styleClasses[$style] ?? $styleClasses['primary'];
$buttonClasses[] = $sizeClasses[$size] ?? $sizeClasses['sm'];

$dataAttrs = '';
foreach ($dataAttributes as $key => $value) {
    $dataAttrs .= sprintf(' data-%s="%s"', $key, htmlspecialchars($value));
}
@endphp

@if($type === 'link')

<a href="{{ $href }}"
   class="{{ implode(' ', $buttonClasses) }}"
   {{ $dataAttrs }}>

    @if($icon)
    <i data-lucide="{{ $icon }}"></i>
    @endif

    @if($label)
    {{ $label }}
    @endif

</a>

@elseif($type === 'submit')

<button type="submit"
        class="{{ implode(' ', $buttonClasses) }}"
        {{ $dataAttrs }}>

    @if($icon)
    <i data-lucide="{{ $icon }}"></i>
    @endif

    @if($label)
    {{ $label }}
    @endif

</button>

@else

<button type="button"
        class="{{ implode(' ', $buttonClasses) }}"
        {{ $dataAttrs }}>

    @if($icon)
    <i data-lucide="{{ $icon }}"></i>
    @endif

    @if($label)
    {{ $label }}
    @endif

</button>

@endif