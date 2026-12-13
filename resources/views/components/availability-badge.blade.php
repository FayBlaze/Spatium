@props(['status'])

@php
    $classes = match ($status['code'] ?? 'tersedia') {
        'maintenance' => 'bg-amber-100 text-amber-800 border-amber-200',
        'digunakan' => 'bg-rose-100 text-rose-800 border-rose-200',
        default => 'bg-emerald-100 text-emerald-800 border-emerald-200',
    };
@endphp

<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium border {{ $classes }}">
    {{ $status['label'] ?? 'Tersedia' }}
</span>