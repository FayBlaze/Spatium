@extends('layouts.admin')

@section('title', 'Daftar Peminjaman')
@section('header', 'Manajemen Peminjaman')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
    <form method="GET" class="sp-filters">
        <input type="text" aria-label="Cari peminjaman" name="search" value="{{ request('search') }}" placeholder="Kode / peminjam / keperluan..." class="rounded-lg border-slate-300 text-sm">
        <select aria-label="Jenis ruangan" name="jenis" class="rounded-lg border-slate-300 text-sm">
            <option value="">Semua Jenis</option>
            @foreach($jenisOptions as $jenis)
                <option value="{{ $jenis->value }}" @selected(request('jenis') === $jenis->value)>{{ $jenis->label() }}</option>
            @endforeach
        </select>
        <select aria-label="Status validasi" name="validasi" class="rounded-lg border-slate-300 text-sm">
            <option value="">Semua Validasi</option>
            <option value="1" @selected(request('validasi') === '1')>Tervalidasi</option>
            <option value="0" @selected(request('validasi') === '0')>Menunggu Validasi</option>
        </select>
        <label class="inline-flex items-center gap-1.5 text-xs text-slate-600">
            <input type="checkbox" name="show_cancelled" value="1" @checked($showTrashed) class="rounded border-slate-300">
            <span>Tampilkan Dibatalkan</span>
        </label>
        <button type="submit" class="px-4 py-2 rounded-lg bg-slate-800 text-white text-sm"><x-icon aria-label="Cari peminjaman" name="search" /> Filter</button>
        <a href="{{ route('admin.borrowings.index') }}" class="sp-reset">Reset</a>
    </form>

    <a href="{{ route('admin.borrowings.create') }}" class="sp-add" aria-label="Buat Peminjaman" title="Buat Peminjaman"><x-icon name="plus" /></a>
</div>

<div class="bg-white rounded-xl border border-slate-200 overflow-x-auto">
    <table aria-label="Daftar peminjaman" class="sp-list min-w-full text-sm">
        <thead class="bg-slate-50 border-b border-slate-200 text-left text-xs text-slate-600">
            <tr>
                <th scope="col" class="px-4 py-3">Kode</th>
                <th scope="col" class="px-4 py-3">Peminjam</th>
                <th scope="col" class="px-4 py-3">Ruangan &amp; Jadwal</th>
                <th scope="col" class="px-4 py-3">Admin</th>
                <th scope="col" class="px-4 py-3">Status</th>
                <th scope="col" class="px-4 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($borrowings as $borrowing)
                <tr class="{{ $borrowing->trashed() ? 'bg-slate-50 opacity-70' : '' }}">
                    <td class="px-4 py-3 font-mono text-xs">{{ $borrowing->kode }}</td>
                    <td class="px-4 py-3">
                        <div class="font-medium text-slate-900">{{ $borrowing->patron->nama }}</div>
                        <div class="text-xs text-slate-500">{{ $borrowing->patron->uid }}</div>
                    </td>
                    <td class="px-4 py-3">
                        @foreach($borrowing->details as $detail)
                            <div class="font-medium">{{ $detail->room->nama }} ({{ $detail->room->building->nama }})</div>
                            <div class="text-xs text-slate-600">{{ $detail->formattedSchedule() }}</div>
                        @endforeach
                    </td>
                    <td class="px-4 py-3 text-xs text-slate-600">{{ $borrowing->admin->nama }}</td>
                    <td class="px-4 py-3">
                        @if($borrowing->trashed())
                            <span class="px-2 py-0.5 rounded-full text-xs bg-slate-200 text-slate-700">Dibatalkan</span>
                        @elseif($borrowing->hasEnded())
                            <span class="text-xs text-slate-600">{{ $borrowing->hasPendingValidation() ? 'Kedaluwarsa' : 'Selesai' }}</span>
                        @elseif($borrowing->hasPendingValidation())
                            <span class="px-2 py-0.5 rounded-full text-xs bg-amber-100 text-amber-800">Perlu Validasi</span>
                        @else
                            <span class="px-2 py-0.5 rounded-full text-xs bg-emerald-100 text-emerald-800">Terkonfirmasi</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-right">
                        <a href="{{ route('admin.borrowings.show', $borrowing->id) }}" class="sp-list-action font-medium"><x-icon name="external" /> Detail</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-4 py-8 text-center text-slate-500">Belum ada data peminjaman.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div>{{ $borrowings->links() }}</div>
@endsection
