@props(['status'])

@php
    $map = [
        'paid'      => ['class' => 'bg-success',   'label' => '✓ PAID'],
        'unpaid'    => ['class' => 'bg-warning',   'label' => 'UNPAID'],
        'shipped'   => ['class' => 'bg-info',      'label' => 'SHIPPED'],
        'completed' => ['class' => 'bg-primary',   'label' => 'SELESAI'],
        'cancelled' => ['class' => 'bg-danger',    'label' => 'DIBATALKAN'],
    ];

    $badge = $map[$status] ?? ['class' => 'bg-secondary', 'label' => strtoupper($status)];
@endphp

<span class="badge {{ $badge['class'] }} shadow-sm">{{ $badge['label'] }}</span>
