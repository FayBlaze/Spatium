@extends('layouts.admin')

@section('title', 'Manajemen Patron')
@section('header', 'Manajemen Patron')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
    <form method="GET" class="sp-filters">
        <input type="text" name="search" value="{{ $search }}" placeholder="Cari NIM / nama / instansi..." class="rounded-lg border-slate-300 text-sm w-64">
        <button type="submit" class="px-4 py-2 rounded-lg bg-slate-800 text-white text-sm"><x-icon name="search" /> Cari</button>
    </form>
    <a href="{{ route('admin.patrons.create') }}" class="sp-add" aria-label="Daftarkan Patron" title="Daftarkan Patron"><x-icon name="plus" /></a>
</div>

<div class="bg-white rounded-xl border border-slate-200 overflow-x-auto">
    <table class="min-w-full text-sm">
        <thead class="bg-slate-50 border-b border-slate-200 text-left text-xs uppercase text-slate-500">
            <tr>
                <th class="px-4 py-3">NIM / UID</th>
                <th class="px-4 py-3">Nama</th>
                <th class="px-4 py-3">Instansi</th>
                <th class="px-4 py-3">No. HP</th>
                <th class="px-4 py-3">Riwayat</th>
                <th class="px-4 py-3 text-right">Aksi</th>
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
                        <a href="{{ route('admin.patrons.edit', $patron) }}" class="text-indigo-600 hover:underline"><x-icon name="edit" /> Edit</a>
                        @if($patron->borrowings_count === 0)
                            <form method="POST" action="{{ route('admin.patrons.destroy', $patron) }}" class="inline" onsubmit="return confirm('Hapus patron ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-rose-600 hover:underline"><x-icon name="delete" /> Hapus</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-4 py-8 text-center text-slate-500">Belum ada data patron.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div>{{ $patrons->links() }}</div>
@endsection
