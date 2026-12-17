@extends('layouts.admin')

@section('title', 'Ubah Gedung')
@section('header', 'Ubah Gedung')

@section('content')
<form method="POST" action="{{ route('admin.buildings.update', $building) }}" class="sp-editor bg-white rounded-xl border border-slate-200 p-4 sm:p-6 space-y-4 max-w-2xl">
    @csrf
    <p class="text-sm text-slate-600"><span class="font-bold text-rose-700">*</span> Wajib diisi</p>
    @method('PUT')
    <div>
        <label for="field-nama" class="block text-sm font-medium text-slate-700 mb-1">Nama Gedung</label>
        <input type="text" id="field-nama" @error('nama') aria-invalid="true" aria-describedby="field-nama-error" @enderror name="nama" value="{{ old('nama', $building->nama) }}" required class="w-full rounded-lg border-slate-300 text-sm">
        @error('nama')<p id="field-nama-error" class="mt-1 text-sm text-rose-700">{{ $message }}</p>@enderror
    </div>
    <div>
        <label for="field-kode" class="block text-sm font-medium text-slate-700 mb-1">Kode Gedung (Opsional)</label>
        <input type="text" id="field-kode" @error('kode') aria-invalid="true" aria-describedby="field-kode-error" @enderror name="kode" value="{{ old('kode', $building->kode) }}" class="w-full rounded-lg border-slate-300 text-sm">
        @error('kode')<p id="field-kode-error" class="mt-1 text-sm text-rose-700">{{ $message }}</p>@enderror
    </div>
    <div>
        <label for="field-alamat" class="block text-sm font-medium text-slate-700 mb-1">Alamat</label>
        <textarea id="field-alamat" @error('alamat') aria-invalid="true" aria-describedby="field-alamat-error" @enderror name="alamat" rows="3" class="w-full rounded-lg border-slate-300 text-sm">{{ old('alamat', $building->alamat) }}</textarea>
        @error('alamat')<p id="field-alamat-error" class="mt-1 text-sm text-rose-700">{{ $message }}</p>@enderror
    </div>
    <div class="sp-actions flex flex-wrap gap-3 pt-4 border-t border-slate-100">
        <button type="submit" class="px-5 py-2 rounded-lg bg-slate-900 text-white text-sm font-medium"><x-icon name="check" /> Perbarui</button>
        <a href="{{ route('admin.buildings.index') }}" class="px-5 py-2 rounded-lg border border-slate-300 text-sm">Batal</a>
    </div>
</form>
@endsection
