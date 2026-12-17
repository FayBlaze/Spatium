@extends('layouts.admin')

@section('title', 'Manajemen Admin')
@section('header', 'Manajemen Admin')

@section('content')
<div class="flex justify-end">
    <a href="{{ route('admin.admins.create') }}" class="sp-add" aria-label="Tambah Admin" title="Tambah Admin"><x-icon name="plus" /></a>
</div>

<div class="bg-white rounded-xl border border-slate-200 overflow-x-auto">
    <table aria-label="Daftar admin" class="sp-list min-w-full text-sm">
        <thead class="bg-slate-50 border-b border-slate-200 text-left text-xs text-slate-600">
            <tr>
                <th scope="col" class="px-4 py-3">Nama</th>
                <th scope="col" class="px-4 py-3">Email</th>
                <th scope="col" class="px-4 py-3">Peran</th>
                <th scope="col" class="px-4 py-3">Gedung</th>
                <th scope="col" class="px-4 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach($admins as $item)
                <tr>
                    <td class="px-4 py-3 font-medium text-slate-900">{{ $item->nama }}</td>
                    <td class="px-4 py-3">{{ $item->email }}</td>
                    <td class="px-4 py-3">{{ $item->peran->label() }}</td>
                    <td class="px-4 py-3">{{ $item->building?->nama ?? 'Semua Gedung' }}</td>
                    <td class="px-4 py-3 text-right space-x-2">
                        <a href="{{ route('admin.admins.edit', $item) }}" class="sp-list-action"><x-icon name="edit" /> Ubah</a>
                        @if(auth('admin')->id() !== $item->id)
                            <form method="POST" action="{{ route('admin.admins.destroy', $item) }}" class="inline" onsubmit="return confirm('Hapus akun admin ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="sp-list-action sp-remove"><x-icon name="delete" /> Hapus</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div>{{ $admins->links() }}</div>
@endsection
