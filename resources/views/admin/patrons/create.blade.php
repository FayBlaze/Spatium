@extends('layouts.admin')

@section('title', 'Daftarkan Patron')
@section('header', 'Daftarkan Patron Baru')

@section('content')
<form method="POST" action="{{ route('admin.patrons.store') }}" class="bg-white rounded-xl border border-slate-200 p-6 space-y-4 max-w-2xl">
    @csrf
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">NIM / UID</label>
        <input type="text" name="uid" value="{{ old('uid') }}" required class="w-full rounded-lg border-slate-300 text-sm">
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Nama Lengkap</label>
        <input type="text" name="nama" value="{{ old('nama') }}" required class="w-full rounded-lg border-slate-300 text-sm">
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Instansi / Fakultas / Unit</label>
        <input type="text" name="instansi" value="{{ old('instansi') }}" required class="w-full rounded-lg border-slate-300 text-sm">
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Nomor HP</label>
        <input type="text" name="no_hp" value="{{ old('no_hp') }}" placeholder="081234567890" required class="w-full rounded-lg border-slate-300 text-sm">
    </div>
    <div class="flex gap-3 pt-4 border-t border-slate-100">
        <button type="submit" class="px-5 py-2 rounded-lg bg-slate-900 text-white text-sm font-medium hover:bg-slate-800"><x-icon name="check" /> Simpan</button>
        <a href="{{ route('admin.patrons.index') }}" class="px-5 py-2 rounded-lg border border-slate-300 text-sm text-slate-700">Batal</a>
    </div>
</form>
@endsection
