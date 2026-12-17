@extends('layouts.admin')

@section('title', 'Edit Gedung')
@section('header', 'Edit Gedung')

@section('content')
<form method="POST" action="{{ route('admin.buildings.update', $building) }}" class="bg-white rounded-xl border border-slate-200 p-6 space-y-4 max-w-2xl">
    @csrf
    @method('PUT')
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Nama Gedung</label>
        <input type="text" name="nama" value="{{ old('nama', $building->nama) }}" required class="w-full rounded-lg border-slate-300 text-sm">
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Kode Gedung (Opsional)</label>
        <input type="text" name="kode" value="{{ old('kode', $building->kode) }}" class="w-full rounded-lg border-slate-300 text-sm">
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Alamat</label>
        <textarea name="alamat" rows="3" class="w-full rounded-lg border-slate-300 text-sm">{{ old('alamat', $building->alamat) }}</textarea>
    </div>
    <div class="flex gap-3 pt-4 border-t border-slate-100">
        <button type="submit" class="px-5 py-2 rounded-lg bg-slate-900 text-white text-sm font-medium"><x-icon name="check" /> Perbarui</button>
        <a href="{{ route('admin.buildings.index') }}" class="px-5 py-2 rounded-lg border border-slate-300 text-sm">Batal</a>
    </div>
</form>
@endsection
