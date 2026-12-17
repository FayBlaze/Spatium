@extends('layouts.admin')

@section('title', 'Dashboard')
@section('header', 'Dashboard Admin')

@section('content')
@php
    $today = now()->locale('id');
    $schedule = static function ($detail) {
        $date = static fn ($value) => $value->copy()->locale('id')->translatedFormat('j M Y');
        if ($detail->tanggal_mulai && $detail->tanggal_selesai) {
            $start = $date($detail->tanggal_mulai);
            return $detail->tanggal_mulai->equalTo($detail->tanggal_selesai)
                ? $start : $start.' – '.$date($detail->tanggal_selesai);
        }
        if (!$detail->tanggal) {
            return 'Jadwal belum tersedia';
        }
        return $date($detail->tanggal).' · '.substr($detail->jam_mulai, 0, 5).'–'.substr($detail->jam_selesai, 0, 5);
    };
    $cards = [
        ['total_rooms', 'Total ruangan', 'room', 'bg-blue-50 text-blue-700', $stats['maintenance_rooms'].' dalam perawatan'],
        ['total_patrons', 'Total peminjam', 'people', 'bg-violet-50 text-violet-700', 'Peminjam terdaftar'],
        ['active_borrowings', 'Peminjaman aktif', 'calendar', 'bg-emerald-50 text-emerald-700', 'Terjadwal atau berlangsung'],
        ['pending_validations', 'Menunggu validasi', 'shield', 'bg-amber-50 text-amber-800', 'Jadwal yang perlu ditinjau'],
    ];
@endphp

<div class="flex flex-wrap items-center justify-between gap-2">
    <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-slate-900 break-words min-w-0">
        Halo, {{ auth('admin')->user()->nama }}
    </h2>
    <time datetime="{{ $today->toDateString() }}" class="text-sm text-slate-600">
        <x-icon name="calendar" /> {{ $today->translatedFormat('l, j F Y') }}
    </time>
</div>

<dl class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
    @foreach($cards as [$key, $label, $icon, $tone, $caption])
        <div class="relative rounded-xl border border-slate-200 bg-white p-5">
            <dt class="pr-11 text-sm font-medium text-slate-600">
                {{ $label }}
                <span class="absolute right-4 top-4 grid size-10 place-items-center rounded-xl [&_svg]:mr-0 [&_svg]:size-5 {{ $tone }}">
                    <x-icon :name="$icon" />
                </span>
            </dt>
            <dd class="mt-1 text-3xl font-bold tabular-nums text-slate-900">
                {{ $stats[$key] }}
                <span class="mt-2 block text-xs font-normal text-slate-600">{{ $caption }}</span>
            </dd>
        </div>
    @endforeach
</dl>

@if($pendingValidations->isNotEmpty())
<div class="bg-white rounded-xl border border-slate-200 p-4 sm:p-6">
    <h2 class="text-base font-semibold text-slate-900 mb-4">Jadwal menunggu validasi</h2>
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="border-b border-slate-200 text-left text-xs uppercase text-slate-500">
                <tr>
                    <th class="py-2 pr-4">Kode</th>
                    <th class="py-2 pr-4">Ruangan</th>
                    <th class="py-2 pr-4">Peminjam</th>
                    <th class="py-2 pr-4">Jadwal</th>
                    <th class="py-2">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($pendingValidations as $detail)
                    <tr>
                        <td class="py-2.5 pr-4 font-mono text-xs">{{ $detail->borrowing->kode }}</td>
                        <td class="py-2.5 pr-4">{{ $detail->room->nama }} ({{ $detail->room->building->nama }})</td>
                        <td class="py-2.5 pr-4">{{ $detail->borrowing->patron->nama }}</td>
                        <td class="py-2.5 pr-4">{{ $schedule($detail) }}</td>
                        <td class="py-2.5">
                            <a href="{{ route('admin.borrowings.show', $detail->borrowing) }}" class="text-slate-800 hover:underline font-medium"><x-icon name="external" /> Tinjau</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif

<section aria-labelledby="recent-title" class="overflow-hidden rounded-xl border border-slate-200 bg-white">
    <div class="flex flex-wrap items-center justify-between gap-3 px-5 py-4">
        <h2 id="recent-title" class="font-semibold text-slate-900">Peminjaman terbaru</h2>
        <a href="{{ route('admin.borrowings.index') }}" class="text-sm font-medium text-slate-700 hover:underline">
            Lihat semua peminjaman &rarr;
        </a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm" aria-labelledby="recent-title">
            <thead class="border-y border-slate-200 bg-slate-50 text-xs text-slate-600">
                <tr>
                    <th scope="col" class="px-5 py-3">Kode dan jenis</th>
                    <th scope="col" class="px-5 py-3">Peminjam</th>
                    <th scope="col" class="px-5 py-3">Ruangan dan jadwal</th>
                    <th scope="col" class="px-5 py-3">Status</th>
                    <th scope="col" class="px-5 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse($recentBorrowings as $borrowing)
                    @forelse($borrowing->details as $detail)
                        @php
                            $start = $detail->tanggal_mulai ?? $detail->tanggal;
                            $startTime = $detail->tanggal_mulai ? '00:00' : substr((string) $detail->jam_mulai, 0, 5);
                            $ended = $start && $detail->hasEnded();
                            [$status, $color] = match (true) {
                                !$start => ['Tanpa jadwal', 'bg-slate-100 text-slate-700'],
                                $ended && !$detail->validasi => ['Kedaluwarsa', 'bg-rose-50 text-rose-800'],
                                $ended => ['Selesai', 'bg-slate-100 text-slate-700'],
                                !$detail->validasi => ['Menunggu validasi', 'bg-amber-50 text-amber-800'],
                                ($start->toDateString().' '.$startTime) > $today->format('Y-m-d H:i') => ['Terjadwal', 'bg-blue-50 text-blue-800'],
                                default => ['Berlangsung', 'bg-emerald-50 text-emerald-800'],
                            };
                        @endphp
                        <tr class="hover:bg-slate-50">
                            <th scope="row" class="px-5 py-4 font-normal">
                                <span class="whitespace-nowrap font-mono text-xs">{{ $borrowing->kode }}</span>
                                <span class="block text-xs text-slate-500">{{ $borrowing->jenis->label() }}</span>
                            </th>
                            <td class="px-5 py-4">{{ $borrowing->patron->nama }}</td>
                            <td class="px-5 py-4">
                                <span class="font-medium">{{ $detail->room->nama }}</span>
                                <span class="block whitespace-nowrap text-xs text-slate-600">{{ $schedule($detail) }}</span>
                            </td>
                            <td class="px-5 py-4">
                                <span class="inline-block whitespace-nowrap rounded-full px-3 py-1 text-xs font-medium {{ $color }}">{{ $status }}</span>
                            </td>
                            <td class="px-5 py-4 text-right">
                                <a href="{{ route('admin.borrowings.show', $borrowing) }}" class="inline-block rounded-lg border border-slate-300 px-3 py-2 font-medium hover:bg-slate-100">
                                    Detail<span class="sr-only"> {{ $borrowing->kode }} {{ $detail->room->nama }}</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-4">
                                <a class="underline" href="{{ route('admin.borrowings.show', $borrowing) }}">{{ $borrowing->kode }}</a>
                                · Tidak ada jadwal
                            </td>
                        </tr>
                    @endforelse
                @empty
                    <tr><td colspan="5" class="py-8 text-center text-slate-600">Belum ada data peminjaman.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
<a href="{{ route('admin.borrowings.create') }}" class="sp-add dashboard-add" aria-label="Buat peminjaman" title="Buat peminjaman"><x-icon name="plus" /></a>
@endsection
