@props([
    'status' => 'unknown',
    'size' => 'normal', // normal, pill
])

@php
$badgeConfig = [
    'active' => ['class' => 'bg-success', 'label' => 'Active'],
    'inactive' => ['class' => 'bg-secondary', 'label' => 'Inactive'],
    'failed' => ['class' => 'bg-danger', 'label' => 'Failed'],
    'pending' => ['class' => 'bg-warning text-dark', 'label' => 'Pending'],
    'paid' => ['class' => 'bg-success', 'label' => 'Paid'],
    'overdue' => ['class' => 'bg-danger', 'label' => 'Overdue'],
    'cancelled' => ['class' => 'bg-secondary', 'label' => 'Cancelled'],
    'completed' => ['class' => 'bg-success', 'label' => 'Completed'],
    'online' => ['class' => 'bg-success', 'label' => 'Online'],
    'offline' => ['class' => 'bg-danger', 'label' => 'Offline'],
    'synced' => ['class' => 'bg-success', 'label' => 'Synced'],
    'unsynced' => ['class' => 'bg-warning text-dark', 'label' => 'Unsynced'],
];

$config = $badgeConfig[strtolower($status)] ?? ['class' => 'bg-secondary', 'label' => ucfirst($status)];
$sizeClass = $size === 'pill' ? 'rounded-pill px-3 py-2' : '';
@endphp

<span class="badge {{ $config['class'] }} {{ $sizeClass }}">
    {{ $config['label'] }}
</span>