@extends('layouts.admin')

@section('title', 'Tambah Admin')
@section('header', 'Tambah Akun Admin')

@section('content')
<form method="POST" action="{{ route('admin.admins.store') }}" class="bg-white rounded-xl border border-slate-200 p-6 space-y-4 max-w-2xl">
    @csrf
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Nama</label>
        <input type="text" name="nama" value="{{ old('nama') }}" required class="w-full rounded-lg border-slate-300 text-sm">
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Email</label>
        <input type="email" name="email" value="{{ old('email') }}" required class="w-full rounded-lg border-slate-300 text-sm">
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Password</label>
            <input type="password" minlength="8" autocomplete="new-password" name="password" required class="w-full rounded-lg border-slate-300 text-sm">
            <p class="mt-1 text-xs text-slate-600">Minimal 8 karakter. Ulangi kata sandi yang sama di kolom konfirmasi.</p>
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Konfirmasi Password</label>
            <input type="password" minlength="8" autocomplete="new-password" name="password_confirmation" required class="w-full rounded-lg border-slate-300 text-sm">
        </div>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Peran</label>
            <select name="peran" id="admin-peran" required class="w-full rounded-lg border-slate-300 text-sm">
                @foreach($peranOptions as $peran)
                    <option value="{{ $peran->value }}" @selected(old('peran', 'biasa') === $peran->value)>{{ $peran->label() }}</option>
                @endforeach
            </select>
        </div>
        <div id="building-select-wrapper">
            <label class="block text-sm font-medium text-slate-700 mb-1">Gedung</label>
            <select name="buildings_id" class="w-full rounded-lg border-slate-300 text-sm">
                <option value="">-- Pilih Gedung --</option>
                @foreach($buildings as $building)
                    <option value="{{ $building->id }}" @selected(old('buildings_id') == $building->id)>{{ $building->nama }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="flex gap-3 pt-4 border-t border-slate-100">
        <button type="submit" class="px-5 py-2 rounded-lg bg-slate-900 text-white text-sm font-medium"><x-icon name="check" /> Simpan</button>
        <a href="{{ route('admin.admins.index') }}" class="px-5 py-2 rounded-lg border border-slate-300 text-sm">Batal</a>
    </div>
</form>

<script>
    (function () {
        const peran = document.getElementById('admin-peran');
        const wrapper = document.getElementById('building-select-wrapper');
        function toggle() {
            const isBiasa = peran.value === 'biasa';
            wrapper.style.display = isBiasa ? 'block' : 'none';
            const building = wrapper.querySelector('select');
            building.required = isBiasa;
            building.disabled = !isBiasa;
        }
        peran.addEventListener('change', toggle);
        toggle();
    })();
</script>
@endsection
