@extends('layouts.admin')

@section('title', 'Ubah Admin')
@section('header', 'Ubah Akun Admin')

@section('content')
<form method="POST" action="{{ route('admin.admins.update', $managedAdmin) }}" class="sp-editor bg-white rounded-xl border border-slate-200 p-4 sm:p-6 space-y-4 max-w-2xl">
    @csrf
    <p class="text-sm text-slate-600"><span class="font-bold text-rose-700">*</span> Wajib diisi</p>
    @method('PUT')
    <div>
        <label for="field-nama" class="block text-sm font-medium text-slate-700 mb-1">Nama</label>
        <input type="text" id="field-nama" @error('nama') aria-invalid="true" aria-describedby="field-nama-error" @enderror name="nama" value="{{ old('nama', $managedAdmin->nama) }}" required class="w-full rounded-lg border-slate-300 text-sm">
        @error('nama')<p id="field-nama-error" class="mt-1 text-sm text-rose-700">{{ $message }}</p>@enderror
    </div>
    <div>
        <label for="field-email" class="block text-sm font-medium text-slate-700 mb-1">Email</label>
        <input type="email" id="field-email" @error('email') aria-invalid="true" aria-describedby="field-email-error" @enderror name="email" value="{{ old('email', $managedAdmin->email) }}" required class="w-full rounded-lg border-slate-300 text-sm">
        @error('email')<p id="field-email-error" class="mt-1 text-sm text-rose-700">{{ $message }}</p>@enderror
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label for="field-password" class="block text-sm font-medium text-slate-700 mb-1">Kata Sandi Baru (Opsional)</label>
            <div class="relative">
                <input type="password" minlength="8" autocomplete="new-password" id="field-password" @error('password') aria-invalid="true" aria-describedby="field-password-error" @enderror name="password" class="pr-12! w-full rounded-lg border-slate-300 text-sm">
                <button type="button" hidden data-password-toggle aria-controls="field-password" aria-label="Tampilkan kata sandi" title="Tampilkan kata sandi" class="absolute inset-y-0 right-0 w-11 rounded-lg text-slate-600">
                    <svg class="mx-auto size-5" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                        <path d="M2 12Q12-3 22 12Q12 27 2 12Z"/>
                        <circle cx="12" cy="12" r="3"/>
                        <path data-eye-slash d="M3 3l18 18" visibility="hidden"/>
                    </svg>
                </button>
            </div>
            @error('password')<p id="field-password-error" class="mt-1 text-sm text-rose-700">{{ $message }}</p>@enderror
            <p class="mt-1 text-xs text-slate-600">Minimal 8 karakter. Ulangi kata sandi yang sama di kolom konfirmasi.</p>
        </div>
        <div>
            <label for="field-password_confirmation" class="block text-sm font-medium text-slate-700 mb-1">Konfirmasi Kata Sandi Baru</label>
            <div class="relative">
                <input type="password" minlength="8" autocomplete="new-password" id="field-password_confirmation" @error('password_confirmation') aria-invalid="true" aria-describedby="field-password_confirmation-error" @enderror name="password_confirmation" class="pr-12! w-full rounded-lg border-slate-300 text-sm">
                <button type="button" hidden data-password-toggle aria-controls="field-password_confirmation" aria-label="Tampilkan kata sandi" title="Tampilkan kata sandi" class="absolute inset-y-0 right-0 w-11 rounded-lg text-slate-600">
                    <svg class="mx-auto size-5" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                        <path d="M2 12Q12-3 22 12Q12 27 2 12Z"/>
                        <circle cx="12" cy="12" r="3"/>
                        <path data-eye-slash d="M3 3l18 18" visibility="hidden"/>
                    </svg>
                </button>
            </div>
            @error('password_confirmation')<p id="field-password_confirmation-error" class="mt-1 text-sm text-rose-700">{{ $message }}</p>@enderror
        </div>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label for="admin-peran" class="block text-sm font-medium text-slate-700 mb-1">Peran</label>
            <select @error('peran') aria-invalid="true" aria-describedby="admin-peran-error" @enderror name="peran" id="admin-peran" required class="w-full rounded-lg border-slate-300 text-sm">
                @foreach($peranOptions as $peran)
                    <option value="{{ $peran->value }}" @selected(old('peran', $managedAdmin->peran->value) === $peran->value)>{{ $peran->label() }}</option>
                @endforeach
            </select>
            @error('peran')<p id="admin-peran-error" class="mt-1 text-sm text-rose-700">{{ $message }}</p>@enderror
        </div>
        <div id="building-select-wrapper">
            <label for="field-buildings_id" class="block text-sm font-medium text-slate-700 mb-1">Gedung</label>
            <select id="field-buildings_id" @error('buildings_id') aria-invalid="true" aria-describedby="field-buildings_id-error" @enderror name="buildings_id" class="w-full rounded-lg border-slate-300 text-sm">
                <option value="">-- Pilih Gedung --</option>
                @foreach($buildings as $building)
                    <option value="{{ $building->id }}" @selected(old('buildings_id', $managedAdmin->buildings_id) == $building->id)>{{ $building->nama }}</option>
                @endforeach
            </select>
            @error('buildings_id')<p id="field-buildings_id-error" class="mt-1 text-sm text-rose-700">{{ $message }}</p>@enderror
        </div>
    </div>
    <div class="sp-actions flex flex-wrap gap-3 pt-4 border-t border-slate-100">
        <button type="submit" class="px-5 py-2 rounded-lg bg-slate-900 text-white text-sm font-medium"><x-icon name="check" /> Perbarui</button>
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
