@extends('layouts.admin')

@section('title', 'Detail Peminjaman ' . $borrowing->kode)
@section('header', 'Detail Peminjaman')

@section('content')
<div class="space-y-6 max-w-4xl">
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.borrowings.index') }}" class="text-sm text-slate-600 hover:text-slate-900">&larr; Kembali ke Daftar Peminjaman</a>
        @if($borrowing->canCancel())
            <form method="POST" action="{{ route('admin.borrowings.destroy', $borrowing) }}" onsubmit="return confirm('Batalkan peminjaman ini? Jadwal ruangan akan dilepaskan.')">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-4 py-2 rounded-lg bg-rose-600 text-white text-sm font-medium hover:bg-rose-700">
                    Batalkan Peminjaman
                </button>
            </form>
        @endif
    </div>

    <div class="bg-white rounded-xl border border-slate-200 p-6 space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 pb-4">
            <div>
                <div class="text-xs uppercase text-slate-500">Kode Booking</div>
                <div class="text-xl font-bold font-mono text-slate-900">{{ $borrowing->kode }}</div>
            </div>
            <div>
                @if($borrowing->trashed())
                    <span class="px-3 py-1 rounded-full text-xs font-medium bg-slate-200 text-slate-700">Dibatalkan ({{ $borrowing->deleted_at->format('d M Y H:i') }})</span>
                @elseif($borrowing->hasEnded())
                    <span class="text-xs text-slate-600">{{ $borrowing->hasPendingValidation() ? 'Kedaluwarsa' : 'Selesai' }}</span>
                @elseif($borrowing->hasPendingValidation())
                    <span class="px-3 py-1 rounded-full text-xs font-medium bg-amber-100 text-amber-800">Menunggu Validasi</span>
                @else
                    <span class="px-3 py-1 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800">Terkonfirmasi</span>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-sm">
            <div>
                <h3 class="text-xs uppercase font-semibold text-slate-500 mb-2">Informasi Peminjam</h3>
                <dl class="space-y-1">
                    <div><span class="text-slate-500">NIM / UID:</span> <span class="font-medium">{{ $borrowing->patron->uid }}</span></div>
                    <div><span class="text-slate-500">Nama:</span> <span class="font-medium">{{ $borrowing->patron->nama }}</span></div>
                    <div><span class="text-slate-500">Instansi:</span> {{ $borrowing->patron->instansi }}</div>
                    <div><span class="text-slate-500">No. HP:</span> {{ $borrowing->patron->no_hp }}</div>
                </dl>
            </div>
            <div>
                <h3 class="text-xs uppercase font-semibold text-slate-500 mb-2">Informasi Transaksi</h3>
                <dl class="space-y-1">
                    <div><span class="text-slate-500">Admin Pembuat:</span> <span class="font-medium">{{ $borrowing->admin->nama }}</span></div>
                    <div><span class="text-slate-500">Jenis:</span> {{ $borrowing->jenis->label() }}</div>
                    <div><span class="text-slate-500">Dibuat Pada:</span> {{ $borrowing->created_at->format('d M Y H:i') }}</div>
                </dl>
            </div>
        </div>

        <div class="border-t border-slate-100 pt-4 text-sm">
            <h3 class="text-xs uppercase font-semibold text-slate-500 mb-1">Keperluan</h3>
            <p class="text-slate-800">{{ $borrowing->keperluan }}</p>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 p-6">
        <h2 class="text-base font-semibold text-slate-900 mb-4">Detail Ruangan &amp; Jadwal</h2>
        <div class="divide-y divide-slate-100">
            @foreach($borrowing->details as $detail)
                <div class="py-3 flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <div class="font-semibold text-slate-900">{{ $detail->room->nama }} &mdash; {{ $detail->room->building->nama }}</div>
                        <div class="text-sm text-slate-600 mt-0.5">Jadwal: {{ $detail->formattedSchedule() }}</div>
                    </div>
                    <div class="flex items-center gap-3">
                        @if($detail->trashed())
                            <span class="px-2.5 py-1 rounded-full text-xs bg-slate-200 text-slate-700">Dibatalkan</span>
                        @elseif($detail->hasEnded())
                            <span class="text-xs text-slate-600">{{ $detail->validasi ? 'Selesai' : 'Kedaluwarsa' }}</span>
                        @elseif($detail->validasi)
                            <span class="px-2.5 py-1 rounded-full text-xs bg-emerald-100 text-emerald-800 font-medium">Tervalidasi</span>
                        @else
                            <span class="px-2.5 py-1 rounded-full text-xs bg-amber-100 text-amber-800 font-medium">Belum Divalidasi</span>
                            <form method="POST" action="{{ route('admin.borrowings.validate', [$borrowing, $detail]) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="px-3.5 py-1.5 rounded-lg bg-emerald-600 text-white text-xs font-semibold hover:bg-emerald-700">
                                    Konfirmasi Validasi
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
