@extends('layouts.admin')

@section('title', 'Dashboard')
@section('header', 'Dashboard Admin')

@section('content')
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
    <div class="bg-white rounded-xl border border-slate-200 p-5">
        <div class="text-xs font-medium text-slate-500 uppercase">Total Ruangan</div>
        <div class="text-2xl font-bold text-slate-900 mt-1">{{ $stats['total_rooms'] }}</div>
        <div class="text-xs text-amber-600 mt-1">{{ $stats['maintenance_rooms'] }} Maintenance</div>
    </div>
    <div class="bg-white rounded-xl border border-slate-200 p-5">
        <div class="text-xs font-medium text-slate-500 uppercase">Total Patron</div>
        <div class="text-2xl font-bold text-slate-900 mt-1">{{ $stats['total_patrons'] }}</div>
    </div>
    <div class="bg-white rounded-xl border border-slate-200 p-5">
        <div class="text-xs font-medium text-slate-500 uppercase">Peminjaman Aktif</div>
        <div class="text-2xl font-bold text-slate-900 mt-1">{{ $stats['active_borrowings'] }}</div>
    </div>
    <div class="bg-white rounded-xl border border-slate-200 p-5">
        <div class="text-xs font-medium text-slate-500 uppercase">Menunggu Validasi</div>
        <div class="text-2xl font-bold text-amber-600 mt-1">{{ $stats['pending_validations'] }}</div>
    </div>
</div>

@if($pendingValidations->isNotEmpty())
<div class="bg-white rounded-xl border border-slate-200 p-6">
    <h2 class="text-base font-semibold text-slate-900 mb-4">Peminjaman Menunggu Validasi</h2>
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
                        <td class="py-2.5 pr-4">{{ $detail->formattedSchedule() }}</td>
                        <td class="py-2.5">
                            <a href="{{ route('admin.borrowings.show', $detail->borrowing) }}" class="text-indigo-600 hover:underline font-medium"><x-icon name="external" /> Tinjau</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif

<div class="bg-white rounded-xl border border-slate-200 p-6">
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-base font-semibold text-slate-900">Peminjaman Terbaru</h2>
        <a href="{{ route('admin.borrowings.create') }}" class="sp-add" aria-label="Buat Peminjaman" title="Buat Peminjaman"><x-icon name="plus" /></a>
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="border-b border-slate-200 text-left text-xs uppercase text-slate-500">
                <tr>
                    <th class="py-2 pr-4">Kode</th>
                    <th class="py-2 pr-4">Jenis</th>
                    <th class="py-2 pr-4">Patron</th>
                    <th class="py-2 pr-4">Ruangan &amp; Jadwal</th>
                    <th class="py-2"><x-icon name="external" /> Detail</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($recentBorrowings as $borrowing)
                    <tr>
                        <td class="py-2.5 pr-4 font-mono text-xs">{{ $borrowing->kode }}</td>
                        <td class="py-2.5 pr-4">{{ $borrowing->jenis->label() }}</td>
                        <td class="py-2.5 pr-4">{{ $borrowing->patron->nama }}</td>
                        <td class="py-2.5 pr-4">
                            @foreach($borrowing->details as $d)
                                <div>{{ $d->room->nama }} &mdash; {{ $d->formattedSchedule() }}</div>
                            @endforeach
                        </td>
                        <td class="py-2.5">
                            <a href="{{ route('admin.borrowings.show', $borrowing) }}" class="text-slate-700 hover:underline font-medium"><x-icon name="external" /> Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-6 text-center text-slate-500">Belum ada data peminjaman.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
