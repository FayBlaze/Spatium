@extends('layouts.public')

@section('title', 'Katalog Ruangan')

@section('content')
<div class="space-y-6">
    <section aria-labelledby="catalog-title" class="relative overflow-hidden rounded-2xl bg-slate-900 px-6 py-8 sm:p-10 text-white">
        <svg aria-hidden="true" class="absolute bottom-0 right-0 hidden lg:block w-2/5" viewBox="0 0 460 200" fill="none">
            <circle cx="326" cy="114" r="85" fill="#23385a"/>
            <g stroke="#7994bc" stroke-linejoin="round" stroke-width="1.5">
                <path fill="#192b47" d="M24 200v-69l113-42 102 39v72"/>
                <path fill="#122039" d="M137 89v111h102v-72Z"/>
                <path d="M36 148l88-32m-88 51 88-32m-88 51 88-32m-70-31v77m25-89v89m25-99v99"/>
                <path fill="#243e62" d="M163 200V77L307 23l127 47v130"/>
                <path fill="#142641" d="M307 23v177h127V70Z"/>
                <path d="M163 94l144-53 127 47M163 117l144-53 127 47M163 140l144-53 127 47M163 163l144-53 127 47M163 186l144-53 127 47"/>
                <path d="M181 87v113m24-122v122m24-131v131m24-139v139m24-148v148m53-150v150m26-141v141m26-131v131m26-122v122"/>
                <path fill="#101c32" d="M246 200v-42l110-41 104 39v44"/>
                <path d="M246 169l110-41 104 39m-104-50v83m-90-38v38m30-50v50m30-61v61m60-61v61m30-50v50"/>
            </g>
        </svg>
        <div class="relative lg:w-3/5">
            <h1 id="catalog-title" class="text-2xl sm:text-4xl font-bold tracking-tight">Katalog Ketersediaan Ruangan</h1>
            <p class="mt-3 text-sm sm:text-base text-slate-200">Pilih gedung dan tanggal untuk melihat jadwal aula atau ruang kelas.</p>
        </div>
    </section>

    <form method="GET" action="{{ route('public.rooms.index') }}" class="bg-white p-4 rounded-xl border border-slate-200 catalog-filters">
        <div>
            <label for="catalog-buildings_id" class="block text-xs font-medium text-slate-600 mb-1">Gedung</label>
            <select id="catalog-buildings_id" name="buildings_id" class="w-full rounded-lg border-slate-300 text-sm">
                <option value="">Semua Gedung</option>
                @foreach($buildings as $building)
                    <option value="{{ $building->id }}" @selected($filters['buildings_id'] === $building->id)>{{ $building->nama }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="catalog-jenis" class="block text-xs font-medium text-slate-600 mb-1">Jenis Ruangan</label>
            <select id="catalog-jenis" name="jenis" class="w-full rounded-lg border-slate-300 text-sm">
                <option value="">Semua Jenis</option>
                @foreach($jenisOptions as $jenis)
                    <option value="{{ $jenis->value }}" @selected($filters['jenis'] === $jenis->value)>{{ $jenis->label() }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="catalog-tanggal" class="block text-xs font-medium text-slate-600 mb-1">Tanggal</label>
            <input type="date" id="catalog-tanggal" name="tanggal" value="{{ $filters['tanggal'] }}" class="w-full rounded-lg border-slate-300 text-sm">
        </div>
        <div>
            <label for="catalog-jam_mulai" class="block text-xs font-medium text-slate-600 mb-1">Jam Mulai (Kelas)</label>
            <input type="time" id="catalog-jam_mulai" name="jam_mulai" value="{{ $filters['jam_mulai'] }}" class="w-full rounded-lg border-slate-300 text-sm">
        </div>
        <div>
            <label for="catalog-jam_selesai" class="block text-xs font-medium text-slate-600 mb-1">Jam Selesai (Kelas)</label>
            <input type="time" id="catalog-jam_selesai" name="jam_selesai" value="{{ $filters['jam_selesai'] }}" class="w-full rounded-lg border-slate-300 text-sm">
        </div>
        <div class="flex gap-2">
            <button type="submit" class="inline-flex items-center justify-center flex-1 px-4 py-2 rounded-lg bg-slate-900 text-white text-sm font-medium hover:bg-slate-800"><x-icon name="search" /> Filter</button>
            <a href="{{ route('public.rooms.index') }}" class="inline-flex items-center justify-center px-3 py-2 rounded-lg border border-slate-300 text-slate-700 text-sm hover:bg-slate-50">Reset</a>
        </div>
    </form>

    <div class="flex items-center justify-between gap-3">
        <h2 class="text-xl font-semibold text-slate-900">Daftar ruangan</h2>
        <span class="text-sm text-slate-600">{{ $rooms->total() }} ruangan</span>
    </div>
    @if($rooms->isEmpty())
        <div class="bg-white rounded-xl border border-slate-200 p-12 text-center text-slate-500">
            Tidak ada ruangan yang cocok dengan filter yang dipilih.
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($rooms as $room)
                @php
                    $availability = $availabilityMap[$room->id];
                @endphp
                <div class="bg-white rounded-xl border border-slate-200 overflow-hidden flex flex-col hover:shadow-md transition">
                    @if($room->foto_url)
                        <img src="{{ $room->foto_url }}" alt="{{ $room->nama }}" loading="lazy" class="w-full h-44 object-cover">
                    @endif
                    <div class="px-5 pt-5">
                        <div class="flex flex-wrap gap-1.5">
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
                            <h3 class="text-lg font-semibold text-slate-900 mt-1">{{ $room->nama }}</h3>
                            <p class="text-sm text-slate-600 mt-1"><x-icon name="people" /> Kapasitas: <span class="font-medium text-slate-900">{{ $room->kapasitas }} orang</span></p>

                            @php
                                $facilities = array_keys(array_filter([
                                    'Pengeras suara' => $room->sound,
                                    'Proyektor' => $room->projector,
                                    'Videotron' => $room->videotron,
                                ]));
                            @endphp
                            <ul aria-label="Fasilitas" class="flex flex-wrap gap-1.5 mt-3">
                                @forelse($facilities as $facility)
                                    <li class="px-2 py-1 rounded-md text-xs bg-slate-100 text-slate-700">{{ $facility }}</li>
                                @empty
                                    <li class="text-sm text-slate-500">Belum ada fasilitas terdaftar</li>
                                @endforelse
                            </ul>
                        </div>

                        <a href="{{ route('public.rooms.show', [$room, 'tanggal' => $filters['tanggal'], 'jam_mulai' => $filters['jam_mulai'], 'jam_selesai' => $filters['jam_selesai']]) }}"
                           class="block text-center w-full py-2.5 rounded-lg border border-slate-300 text-sm font-medium text-slate-800 hover:bg-slate-50">
                            <x-icon name="calendar" /> Lihat Detail &amp; Jadwal
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <div>{{ $rooms->links() }}</div>
    @endif
</div>
@endsection
