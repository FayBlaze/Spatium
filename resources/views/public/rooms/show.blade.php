@extends('layouts.public')

@section('title', $room->nama)

@section('content')
<div class="space-y-6">
    <a href="{{ route('public.rooms.index') }}" class="inline-flex items-center text-sm text-slate-600 hover:text-slate-900">&larr; Kembali ke Katalog</a>

    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden grid grid-cols-1 lg:grid-cols-2">
        <div class="bg-slate-200 min-h-72">
            @if($room->foto_url)
                <img src="{{ $room->foto_url }}" alt="{{ $room->nama }}" class="w-full h-full object-cover">
            @else
                <div class="w-full h-full flex items-center justify-center text-slate-400">Tidak ada foto ruangan</div>
            @endif
        </div>
        <div class="p-6 space-y-5">
            <div class="flex flex-wrap items-center gap-2">
                <x-availability-badge :status="$availability" />
                <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-700">{{ $room->jenis->label() }}</span>
                @if($room->requiresValidation())
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800 border border-indigo-200">Perlu Validasi</span>
                @endif
            </div>

            <div>
                <h1 class="text-2xl font-bold text-slate-900">{{ $room->nama }}</h1>
                <p class="text-sm text-slate-600 mt-1">{{ $room->building->nama }}</p>
            </div>

            <dl class="grid grid-cols-2 gap-4 text-sm border-t border-b border-slate-100 py-4">
                <div>
                    <dt class="text-slate-500">Kapasitas</dt>
                    <dd class="font-semibold text-slate-900">{{ $room->kapasitas }} orang</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Status Ruangan</dt>
                    <dd class="font-semibold text-slate-900">{{ $room->status->label() }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Sound System</dt>
                    <dd class="font-semibold text-slate-900">{{ $room->sound ? 'Tersedia' : 'Tidak Tersedia' }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Projector</dt>
                    <dd class="font-semibold text-slate-900">{{ $room->projector ? 'Tersedia' : 'Tidak Tersedia' }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Videotron</dt>
                    <dd class="font-semibold text-slate-900">{{ $room->videotron ? 'Tersedia' : 'Tidak Tersedia' }}</dd>
                </div>
            </dl>

            <form method="GET" action="{{ route('public.rooms.show', $room) }}" class="bg-slate-50 p-4 rounded-lg border border-slate-200 space-y-3">
                <div class="text-xs font-semibold uppercase tracking-wide text-slate-600">Cek Ketersediaan Jadwal</div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                    <input type="date" name="tanggal" value="{{ $checkDate }}" class="rounded-lg border-slate-300 text-sm">
                    @if($room->isKelas())
                        <input type="time" name="jam_mulai" value="{{ $checkJamMulai }}" class="rounded-lg border-slate-300 text-sm">
                        <input type="time" name="jam_selesai" value="{{ $checkJamSelesai }}" class="rounded-lg border-slate-300 text-sm">
                    @endif
                </div>
                <button type="submit" class="px-4 py-2 rounded-lg bg-slate-900 text-white text-xs font-medium hover:bg-slate-800">Periksa</button>
            </form>

            <p class="text-xs text-slate-500">Untuk melakukan peminjaman ruangan, silakan hubungi admin gedung terkait.</p>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 p-6">
        <h2 class="text-base font-semibold text-slate-900 mb-4">Jadwal Peminjaman Aktif Mendatang</h2>
        @if($upcomingBookings->isEmpty())
            <p class="text-sm text-slate-500">Belum ada jadwal peminjaman aktif untuk ruangan ini.</p>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="border-b border-slate-200 text-left text-xs uppercase text-slate-500">
                        <tr>
                            <th class="py-2 pr-4">Jadwal</th>
                            <th class="py-2 pr-4">Keperluan</th>
                            <th class="py-2">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($upcomingBookings as $detail)
                            <tr>
                                <td class="py-2.5 pr-4 font-medium text-slate-900">{{ $detail->formattedSchedule() }}</td>
                                <td class="py-2.5 pr-4 text-slate-600">{{ $detail->borrowing->keperluan }}</td>
                                <td class="py-2.5">
                                    @if($detail->validasi)
                                        <span class="px-2 py-0.5 rounded-full text-xs bg-emerald-100 text-emerald-800">Terkonfirmasi</span>
                                    @else
                                        <span class="px-2 py-0.5 rounded-full text-xs bg-amber-100 text-amber-800">Menunggu Validasi</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection