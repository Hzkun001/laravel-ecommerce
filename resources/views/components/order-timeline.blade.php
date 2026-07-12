@props(['status'])

@php
    $steps = [
        'unpaid'    => ['label' => 'Belum Bayar', 'icon' => 'bx-wallet'],
        'paid'      => ['label' => 'Dibayar',     'icon' => 'bx-check-shield'],
        'shipped'   => ['label' => 'Dikirim',     'icon' => 'bx-package'],
        'completed' => ['label' => 'Selesai',     'icon' => 'bx-check-double'],
    ];

    $currentIndex = array_search($status, array_keys($steps));
    if ($currentIndex === false) $currentIndex = -1; // For cancelled or unknown
@endphp

@if($status === 'cancelled')
    <div class="alert alert-danger mb-4 text-center">
        <i class="bx bx-x-circle fs-4 mb-2"></i><br>
        <strong>Pesanan Dibatalkan</strong>
    </div>
@else
    <div class="d-flex justify-content-between position-relative mb-4">
        <!-- Connecting Line -->
        <div class="position-absolute top-50 start-0 w-100 translate-middle-y" style="height: 4px; background-color: #e9ecef; z-index: 0; left: 10% !important; width: 80% !important;">
            @if($currentIndex > 0)
                <div class="bg-primary h-100" style="width: {{ ($currentIndex / (count($steps) - 1)) * 100 }}%; transition: width 0.5s ease;"></div>
            @endif
        </div>

        @foreach($steps as $key => $step)
            @php
                $stepIndex = $loop->index;
                $isCompleted = $stepIndex <= $currentIndex;
                $isCurrent = $stepIndex === $currentIndex;
                
                $bgColor = $isCompleted ? 'bg-primary text-white' : 'bg-light text-muted';
                $borderColor = $isCompleted ? 'border-primary' : 'border-light';
                $fontWeight = $isCurrent ? 'fw-bold text-primary' : 'text-muted';
            @endphp

            <div class="text-center position-relative" style="z-index: 1; width: 80px;">
                <div class="d-flex align-items-center justify-content-center rounded-circle border border-3 {{ $borderColor }} {{ $bgColor }} mx-auto mb-2" style="width: 45px; height: 45px;">
                    <i class="bx {{ $step['icon'] }} fs-4"></i>
                </div>
                <small class="{{ $fontWeight }}" style="font-size: 11px; display: block; line-height: 1.2;">{{ $step['label'] }}</small>
            </div>
        @endforeach
    </div>
@endif
