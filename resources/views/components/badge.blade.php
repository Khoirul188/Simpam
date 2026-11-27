@props(['value'])

@php
    $warna = [
        'baik' => 'success', 'rusak' => 'danger', 'perawatan' => 'warning',
        'dijadwalkan' => 'secondary', 'proses' => 'primary', 'selesai' => 'success', 'dibatalkan' => 'dark',
        'dilaporkan' => 'danger', 'diproses' => 'primary',
        'ringan' => 'info', 'sedang' => 'warning', 'berat' => 'danger',
        'berhasil' => 'success', 'belum_berhasil' => 'warning',
        'admin' => 'primary', 'teknisi' => 'secondary',
    ][$value] ?? 'secondary';
@endphp

<span class="badge bg-{{ $warna }}">{{ ucfirst(str_replace('_', ' ', $value)) }}</span>