@php
    $label = match ($status) {
        'pending' => 'Pending',
        'diproses' => 'Diproses',
        'dikirim' => 'Dikirim',
        'selesai' => 'Selesai',
        'rejected' => 'Rejected',
        'confirmed' => 'Diproses',
        default => $status,
    };
    $class = match ($status) {
        'pending' => 'text-bg-warning text-dark',
        'diproses' => 'text-bg-info text-dark',
        'dikirim' => 'text-bg-primary',
        'selesai' => 'text-bg-success',
        'rejected' => 'text-bg-danger',
        'confirmed' => 'text-bg-info text-dark',
        default => 'text-bg-secondary',
    };
@endphp
<span class="badge {{ $class }}">{{ $label }}</span>
