@props(['status'])

@php
    $styles = match ($status) {
        'menunggu' => 'bg-amber-100 text-amber-800',
        'diproses' => 'bg-blue-100 text-blue-800',
        'selesai' => 'bg-emerald-100 text-emerald-800',
        'ditolak' => 'bg-red-100 text-red-800',
        default => 'bg-slate-100 text-slate-700',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold {$styles}"]) }}>
    {{ ucfirst($status) }}
</span>
