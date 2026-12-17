@extends('layouts.admin')

@section('title', 'Edit Patron')
@section('header', 'Edit Data Patron')

@section('content')
<form method="POST" action="{{ route('admin.patrons.update', $patron) }}" class="bg-white rounded-xl border border-slate-200 p-6 space-y-4 max-w-2xl">
    @csrf
    @method('PUT')
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">NIM / UID</label>
        <input type="text" name="uid" value="{{ old('uid', $patron->uid) }}" required class="w-full rounded-lg border-slate-300 text-sm">
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Nama Lengkap</label>
        <input type="text" name="nama" value="{{ old('nama', $patron->nama) }}" required class="w-full rounded-lg border-slate-300 text-sm">
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Instansi / Fakultas / Unit</label>
        <input type="text" name="instansi" value="{{ old('instansi', $patron->instansi) }}" required class="w-full rounded-lg border-slate-300 text-sm">
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Nomor HP</label>
        <input type="text" name="no_hp" value="{{ old('no_hp', $patron->no_hp) }}" required class="w-full rounded-lg border-slate-300 text-sm">
    </div>
    <div class="flex gap-3 pt-4 border-t border-slate-100">
        <button type="submit" class="px-5 py-2 rounded-lg bg-slate-900 text-white text-sm font-medium hover:bg-slate-800"><x-icon name="check" /> Perbarui</button>
        <a href="{{ route('admin.patrons.index') }}" class="px-5 py-2 rounded-lg border border-slate-300 text-sm text-slate-700">Batal</a>
    </div>
</form>
@endsection
