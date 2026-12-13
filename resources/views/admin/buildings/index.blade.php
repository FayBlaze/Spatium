@extends('layouts.admin')

@section('title', 'Manajemen Gedung')
@section('header', 'Manajemen Gedung')

@section('content')
<div class="flex justify-end">
    <a href="{{ route('admin.buildings.create') }}" class="px-4 py-2 rounded-lg bg-slate-900 text-white text-sm font-medium hover:bg-slate-800">+ Tambah Gedung</a>
</div>

<div class="bg-white rounded-xl border border-slate-200 overflow-x-auto">
    <table class="min-w-full text-sm">
        <thead class="bg-slate-50 border-b border-slate-200 text-left text-xs uppercase text-slate-500">
            <tr>
                <th class="px-4 py-3">Kode</th>
                <th class="px-4 py-3">Nama Gedung</th>
                <th class="px-4 py-3">Alamat</th>
                <th class="px-4 py-3">Ruangan</th>
                <th class="px-4 py-3">Admin</th>
                <th class="px-4 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($buildings as $building)
                <tr>
                    <td class="px-4 py-3 font-mono text-xs">{{ $building->kode ?? '-' }}</td>
                    <td class="px-4 py-3 font-medium text-slate-900">{{ $building->nama }}</td>
                    <td class="px-4 py-3 text-slate-600">{{ $building->alamat ?? '-' }}</td>
                    <td class="px-4 py-3">{{ $building->rooms_count }}</td>
                    <td class="px-4 py-3">{{ $building->admins_count }}</td>
                    <td class="px-4 py-3 text-right space-x-2">
                        <a href="{{ route('admin.buildings.edit', $building) }}" class="text-indigo-600 hover:underline">Edit</a>
                        <form method="POST" action="{{ route('admin.buildings.destroy', $building) }}" class="inline" onsubmit="return confirm('Hapus gedung ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-rose-600 hover:underline">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-4 py-8 text-center text-slate-500">Belum ada data gedung.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div>{{ $buildings->links() }}</div>
@endsection
