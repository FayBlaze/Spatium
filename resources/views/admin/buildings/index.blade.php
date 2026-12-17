@extends('layouts.admin')

@section('title', 'Manajemen Gedung')
@section('header', 'Manajemen Gedung')

@section('content')
<div class="flex justify-end">
    <a href="{{ route('admin.buildings.create') }}" class="sp-add" aria-label="Tambah Gedung" title="Tambah Gedung"><x-icon name="plus" /></a>
</div>

<div class="bg-white rounded-xl border border-slate-200 overflow-x-auto">
    <table aria-label="Daftar gedung" class="sp-list min-w-full text-sm">
        <thead class="bg-slate-50 border-b border-slate-200 text-left text-xs text-slate-600">
            <tr>
                <th scope="col" class="px-4 py-3">Kode</th>
                <th scope="col" class="px-4 py-3">Nama Gedung</th>
                <th scope="col" class="px-4 py-3">Alamat</th>
                <th scope="col" class="px-4 py-3">Ruangan</th>
                <th scope="col" class="px-4 py-3">Admin</th>
                <th scope="col" class="px-4 py-3 text-right">Aksi</th>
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
                        <a href="{{ route('admin.buildings.edit', $building) }}" class="sp-list-action"><x-icon name="edit" /> Ubah</a>
                        <form method="POST" action="{{ route('admin.buildings.destroy', $building) }}" class="inline" onsubmit="return confirm('Hapus gedung ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="sp-list-action sp-remove"><x-icon name="delete" /> Hapus</button>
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
