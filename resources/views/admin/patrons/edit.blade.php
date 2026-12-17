@extends('layouts.admin')

@section('title', 'Ubah Peminjam')
@section('header', 'Ubah Data Peminjam')

@section('content')
<form method="POST" action="{{ route('admin.patrons.update', $patron) }}" class="sp-editor bg-white rounded-xl border border-slate-200 p-4 sm:p-6 space-y-4 max-w-2xl">
    @csrf
    <p class="text-sm text-slate-600"><span class="font-bold text-rose-700">*</span> Wajib diisi</p>
    @method('PUT')
    <div>
        <label for="field-uid" class="block text-sm font-medium text-slate-700 mb-1">NIM / UID</label>
        <input type="text" id="field-uid" @error('uid') aria-invalid="true" aria-describedby="field-uid-error" @enderror name="uid" value="{{ old('uid', $patron->uid) }}" required class="w-full rounded-lg border-slate-300 text-sm">
        @error('uid')<p id="field-uid-error" class="mt-1 text-sm text-rose-700">{{ $message }}</p>@enderror
    </div>
    <div>
        <label for="field-nama" class="block text-sm font-medium text-slate-700 mb-1">Nama Lengkap</label>
        <input type="text" id="field-nama" @error('nama') aria-invalid="true" aria-describedby="field-nama-error" @enderror name="nama" value="{{ old('nama', $patron->nama) }}" required class="w-full rounded-lg border-slate-300 text-sm">
        @error('nama')<p id="field-nama-error" class="mt-1 text-sm text-rose-700">{{ $message }}</p>@enderror
    </div>
    <div>
        <label for="field-instansi" class="block text-sm font-medium text-slate-700 mb-1">Instansi / Fakultas / Unit</label>
        <input type="text" id="field-instansi" @error('instansi') aria-invalid="true" aria-describedby="field-instansi-error" @enderror name="instansi" value="{{ old('instansi', $patron->instansi) }}" required class="w-full rounded-lg border-slate-300 text-sm">
        @error('instansi')<p id="field-instansi-error" class="mt-1 text-sm text-rose-700">{{ $message }}</p>@enderror
    </div>
    <div>
        <label for="field-no_hp" class="block text-sm font-medium text-slate-700 mb-1">Nomor HP</label>
        <input type="tel" id="field-no_hp" @error('no_hp') aria-invalid="true" aria-describedby="field-no_hp-error" @enderror name="no_hp" value="{{ old('no_hp', $patron->no_hp) }}" required class="w-full rounded-lg border-slate-300 text-sm">
        @error('no_hp')<p id="field-no_hp-error" class="mt-1 text-sm text-rose-700">{{ $message }}</p>@enderror
    </div>
    <div class="sp-actions flex flex-wrap gap-3 pt-4 border-t border-slate-100">
        <button type="submit" class="px-5 py-2 rounded-lg bg-slate-900 text-white text-sm font-medium hover:bg-slate-800"><x-icon name="check" /> Perbarui</button>
        <a href="{{ route('admin.patrons.index') }}" class="px-5 py-2 rounded-lg border border-slate-300 text-sm text-slate-700">Batal</a>
    </div>
</form>
@endsection
