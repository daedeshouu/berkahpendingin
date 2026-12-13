@php
    $status = $status ?? '';
    $daftarWarna = [
        'diproses' => 'warning',
        'dikirim' => 'info',
        'selesai' => 'success',
        'dibatalkan' => 'danger',
    ];
    $warna = $daftarWarna[$status] ?? 'secondary';
@endphp
<span class="badge text-bg-{{ $warna }}">{{ ucfirst($status) }}</span>