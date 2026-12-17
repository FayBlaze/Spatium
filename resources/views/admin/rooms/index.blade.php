@extends('layouts.admin')

@section('title', 'Manajemen Ruangan')
@section('header', 'Manajemen Ruangan')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
    <form method="GET" class="sp-filters">
        @if(auth('admin')->user()->isSuperAdmin())
            <select aria-label="Gedung" name="buildings_id" class="rounded-lg border-slate-300 text-sm">
                <option value="">Semua Gedung</option>
                @foreach($buildings as $building)
                    <option value="{{ $building->id }}" @selected(request('buildings_id') == $building->id)>{{ $building->nama }}</option>
                @endforeach
            </select>
        @endif
        <select aria-label="Jenis ruangan" name="jenis" class="rounded-lg border-slate-300 text-sm">
            <option value="">Semua Jenis</option>
            @foreach($jenisOptions as $jenis)
                <option value="{{ $jenis->value }}" @selected(request('jenis') === $jenis->value)>{{ $jenis->label() }}</option>
            @endforeach
        </select>
        <select aria-label="Status ruangan" name="status" class="rounded-lg border-slate-300 text-sm">
            <option value="">Semua Status</option>
            @foreach($statusOptions as $status)
                <option value="{{ $status->value }}" @selected(request('status') === $status->value)>{{ $status->label() }}</option>
            @endforeach
        </select>
        <button type="submit" class="px-4 py-2 rounded-lg bg-slate-800 text-white text-sm"><x-icon aria-label="Cari peminjam" name="search" /> Filter</button>
        <a href="{{ route('admin.rooms.index') }}" class="sp-reset">Reset</a>
    </form>

    <a href="{{ route('admin.rooms.create') }}" class="sp-add" aria-label="Tambah Ruangan" title="Tambah Ruangan"><x-icon name="plus" /></a>
</div>

<div class="bg-white rounded-xl border border-slate-200 overflow-x-auto">
    <table aria-label="Daftar ruangan" class="sp-list min-w-full text-sm">
        <thead class="bg-slate-50 border-b border-slate-200 text-left text-xs text-slate-600">
            <tr>
                <th scope="col" class="px-4 py-3">Ruangan</th>
                <th scope="col" class="px-4 py-3">Gedung</th>
                <th scope="col" class="px-4 py-3">Jenis</th>
                <th scope="col" class="px-4 py-3">Kapasitas</th>
                <th scope="col" class="px-4 py-3">Fasilitas</th>
                <th scope="col" class="px-4 py-3">Ketersediaan</th>
                <th scope="col" class="px-4 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($rooms as $room)
                <tr>
                    <td class="px-4 py-3 font-medium text-slate-900">
                        @if($room->foto_url)
                            <img src="{{ $room->foto_url }}" alt="" loading="lazy" class="mr-2 inline-block size-12 rounded-lg object-cover">
                        @endif
                        {{ $room->nama }}
                        @if($room->requiresValidation())
                            <span class="ml-1 px-2 py-0.5 rounded-full text-xs bg-indigo-100 text-indigo-700">Perlu Validasi</span>
                        @endif
                    </td>
                    <td class="px-4 py-3">{{ $room->building->nama }}</td>
                    <td class="px-4 py-3">{{ $room->jenis->label() }}</td>
                    <td class="px-4 py-3">{{ $room->kapasitas }}</td>
                    <td class="px-4 py-3 text-xs text-slate-600">
                        {{ collect(['Pengeras suara' => $room->sound, 'Proyektor' => $room->projector, 'Videotron' => $room->videotron])->filter()->keys()->join(', ') ?: '-' }}
                    </td>
                    <td class="px-4 py-3">
                        <x-availability-badge :status="$availabilityMap[$room->id]" />
                    </td>
                    <td class="px-4 py-3 text-right space-x-2">
                        <a href="{{ route('admin.rooms.edit', $room) }}" class="sp-list-action"><x-icon name="edit" /> Ubah</a>
                        <form method="POST" action="{{ route('admin.rooms.destroy', $room) }}" class="inline" onsubmit="return confirm('Hapus ruangan ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="sp-list-action sp-remove"><x-icon name="delete" /> Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="px-4 py-8 text-center text-slate-500">Belum ada data ruangan.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div>{{ $rooms->links() }}</div>
@endsection
