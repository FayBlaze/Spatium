@extends('layouts.admin')

@section('title', 'Manajemen Peminjam')
@section('header', 'Manajemen Peminjam')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
    <form method="GET" class="sp-filters">
        <input type="text" aria-label="Cari peminjam" name="search" value="{{ $search }}" placeholder="Cari NIM / nama / instansi..." class="rounded-lg border-slate-300 text-sm w-64">
        <button type="submit" class="px-4 py-2 rounded-lg bg-slate-800 text-white text-sm"><x-icon aria-label="Cari peminjam" name="search" /> Cari</button>
        <a href="{{ route('admin.patrons.index') }}" class="sp-reset">Reset</a>
    </form>
    <a href="{{ route('admin.patrons.create') }}" class="sp-add" aria-label="Daftarkan Peminjam" title="Daftarkan Peminjam"><x-icon name="plus" /></a>
</div>

<div class="bg-white rounded-xl border border-slate-200 overflow-x-auto">
    <table aria-label="Daftar peminjam" class="sp-list min-w-full text-sm">
        <thead class="bg-slate-50 border-b border-slate-200 text-left text-xs text-slate-600">
            <tr>
                <th scope="col" class="px-4 py-3">NIM / UID</th>
                <th scope="col" class="px-4 py-3">Nama</th>
                <th scope="col" class="px-4 py-3">Instansi</th>
                <th scope="col" class="px-4 py-3">No. HP</th>
                <th scope="col" class="px-4 py-3">Riwayat</th>
                <th scope="col" class="px-4 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($patrons as $patron)
                <tr>
                    <td class="px-4 py-3 font-mono text-xs">{{ $patron->uid }}</td>
                    <td class="px-4 py-3 font-medium text-slate-900">{{ $patron->nama }}</td>
                    <td class="px-4 py-3">{{ $patron->instansi }}</td>
                    <td class="px-4 py-3">{{ $patron->no_hp }}</td>
                    <td class="px-4 py-3">{{ $patron->borrowings_count }}</td>
                    <td class="px-4 py-3 text-right space-x-2">
                        <a href="{{ route('admin.patrons.edit', $patron) }}" class="sp-list-action"><x-icon name="edit" /> Ubah</a>
                        @if($patron->borrowings_count === 0)
                            <form method="POST" action="{{ route('admin.patrons.destroy', $patron) }}" class="inline" onsubmit="return confirm('Hapus peminjam ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="sp-list-action sp-remove"><x-icon name="delete" /> Hapus</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-4 py-8 text-center text-slate-500">Belum ada data peminjam.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div>{{ $patrons->links() }}</div>
@endsection
