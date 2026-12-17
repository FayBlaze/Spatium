@extends('layouts.public')

@section('title', 'Katalog Ruangan')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Katalog Ketersediaan Ruangan</h1>
            <p class="text-sm text-slate-600 mt-1">Lihat fasilitas dan status ketersediaan aula maupun ruang kelas secara langsung.</p>
        </div>
    </div>

    <form method="GET" action="{{ route('public.rooms.index') }}" class="bg-white p-4 rounded-xl border border-slate-200 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-[1fr_1fr_1.15fr_1fr_1fr_auto] gap-3">
        <div>
            <label class="block text-xs font-medium text-slate-600 mb-1">Gedung</label>
            <select name="buildings_id" class="w-full rounded-lg border-slate-300 text-sm">
                <option value="">Semua Gedung</option>
                @foreach($buildings as $building)
                    <option value="{{ $building->id }}" @selected($filters['buildings_id'] === $building->id)>{{ $building->nama }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-slate-600 mb-1">Jenis Ruangan</label>
            <select name="jenis" class="w-full rounded-lg border-slate-300 text-sm">
                <option value="">Semua Jenis</option>
                @foreach($jenisOptions as $jenis)
                    <option value="{{ $jenis->value }}" @selected($filters['jenis'] === $jenis->value)>{{ $jenis->label() }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-slate-600 mb-1">Tanggal</label>
            <input type="date" name="tanggal" value="{{ $filters['tanggal'] }}" class="w-full rounded-lg border-slate-300 text-sm">
        </div>
        <div>
            <label class="block text-xs font-medium text-slate-600 mb-1">Jam Mulai (Kelas)</label>
            <input type="time" name="jam_mulai" value="{{ $filters['jam_mulai'] }}" class="w-full rounded-lg border-slate-300 text-sm">
        </div>
        <div>
            <label class="block text-xs font-medium text-slate-600 mb-1">Jam Selesai (Kelas)</label>
            <input type="time" name="jam_selesai" value="{{ $filters['jam_selesai'] }}" class="w-full rounded-lg border-slate-300 text-sm">
        </div>
        <div class="flex items-end gap-2">
            <button type="submit" class="flex-1 px-4 py-2 rounded-lg bg-slate-900 text-white text-sm font-medium hover:bg-slate-800"><x-icon name="search" /> Filter</button>
            <a href="{{ route('public.rooms.index') }}" class="px-3 py-2 rounded-lg border border-slate-300 text-slate-700 text-sm hover:bg-slate-50">Reset</a>
        </div>
    </form>

    @if($rooms->isEmpty())
        <div class="bg-white rounded-xl border border-slate-200 p-12 text-center text-slate-500">
            Tidak ada ruangan yang cocok dengan filter yang dipilih.
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($rooms as $room)
                @php($availability = $availabilityMap[$room->id])
                <div class="bg-white rounded-xl border border-slate-200 overflow-hidden flex flex-col hover:shadow-md transition">
                    <div class="h-44 bg-slate-200 relative">
                        @if($room->foto_url)
                            <img src="{{ $room->foto_url }}" alt="{{ $room->nama }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-slate-400 text-sm">Tidak ada foto</div>
                        @endif
                        <div class="absolute top-3 left-3 flex flex-wrap gap-1.5">
                            <x-availability-badge :status="$availability" />
                            @if($room->requiresValidation())
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800 border border-indigo-200">
                                    Perlu Validasi
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="p-5 flex-1 flex flex-col justify-between space-y-4">
                        <div>
                            <div class="flex items-center justify-between text-xs text-slate-500">
                                <span>{{ $room->building->nama }}</span>
                                <span class="uppercase font-semibold">{{ $room->jenis->label() }}</span>
                            </div>
                            <h2 class="text-lg font-semibold text-slate-900 mt-1">{{ $room->nama }}</h2>
                            <p class="text-sm text-slate-600 mt-1">Kapasitas: <span class="font-medium text-slate-900">{{ $room->kapasitas }} orang</span></p>

                            <div class="flex flex-wrap gap-1.5 mt-3">
                                <span class="px-2 py-0.5 rounded text-xs {{ $room->sound ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-400 line-through' }}">Sound</span>
                                <span class="px-2 py-0.5 rounded text-xs {{ $room->projector ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-400 line-through' }}">Projector</span>
                                <span class="px-2 py-0.5 rounded text-xs {{ $room->videotron ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-400 line-through' }}">Videotron</span>
                            </div>
                        </div>

                        <a href="{{ route('public.rooms.show', [$room, 'tanggal' => $filters['tanggal'], 'jam_mulai' => $filters['jam_mulai'], 'jam_selesai' => $filters['jam_selesai']]) }}"
                           class="block text-center w-full py-2 rounded-lg border border-slate-300 text-sm font-medium text-slate-800 hover:bg-slate-50">
                            Lihat Detail &amp; Jadwal
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <div>{{ $rooms->links() }}</div>
    @endif
</div>
@endsection