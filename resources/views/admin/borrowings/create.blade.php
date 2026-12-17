@extends('layouts.admin')

@section('title', 'Buat Peminjaman')
@section('header', 'Buat Peminjaman Baru')

@section('content')
<form method="POST" action="{{ route('admin.borrowings.store') }}" class="sp-editor bg-white rounded-xl border border-slate-200 p-4 sm:p-6 space-y-5 max-w-3xl">
    @csrf
    <p class="text-sm text-slate-600"><span class="font-bold text-rose-700">*</span> Wajib diisi</p>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label for="field-patrons_id" class="block text-sm font-medium text-slate-700 mb-1">1. Pilih Peminjam</label>
            <select id="field-patrons_id" @error('patrons_id') aria-invalid="true" aria-describedby="field-patrons_id-error" @enderror name="patrons_id" required class="w-full rounded-lg border-slate-300 text-sm">
                <option value="">-- Pilih Peminjam --</option>
                @foreach($patrons as $patron)
                    <option value="{{ $patron->id }}" @selected(old('patrons_id') == $patron->id)>
                        {{ $patron->uid }} - {{ $patron->nama }} ({{ $patron->instansi }})
                    </option>
                @endforeach
            </select>
            @error('patrons_id')<p id="field-patrons_id-error" class="mt-1 text-sm text-rose-700">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="borrowing-jenis" class="block text-sm font-medium text-slate-700 mb-1">2. Pilih Jenis Ruangan</label>
            <select @error('jenis') aria-invalid="true" aria-describedby="borrowing-jenis-error" @enderror name="jenis" id="borrowing-jenis" required class="w-full rounded-lg border-slate-300 text-sm">
                @foreach($jenisOptions as $jenis)
                    <option value="{{ $jenis->value }}" @selected(old('jenis', 'aula') === $jenis->value)>
                        {{ $jenis->label() }}
                    </option>
                @endforeach
            </select>
            @error('jenis')<p id="borrowing-jenis-error" class="mt-1 text-sm text-rose-700">{{ $message }}</p>@enderror
        </div>
    </div>

    <div>
        <label for="borrowing-room" class="block text-sm font-medium text-slate-700 mb-1">3. Pilih Ruangan</label>
        <select @error('rooms_id') aria-invalid="true" aria-describedby="borrowing-room-error" @enderror name="rooms_id" id="borrowing-room" required class="w-full rounded-lg border-slate-300 text-sm">
            <option value="">-- Pilih Ruangan --</option>
            @foreach($rooms as $room)
                <option value="{{ $room->id }}"
                        data-jenis="{{ $room->jenis->value }}"
                        data-validasi="{{ $room->requiresValidation() ? '1' : '0' }}"
                        @selected(old('rooms_id') == $room->id)>
                    {{ $room->building->nama }} - {{ $room->nama }} (Kapasitas: {{ $room->kapasitas }}){{ $room->requiresValidation() ? ' [Perlu Validasi]' : '' }}
                </option>
            @endforeach
        </select>
        @error('rooms_id')<p id="borrowing-room-error" class="mt-1 text-sm text-rose-700">{{ $message }}</p>@enderror
        <p id="validation-notice" class="hidden text-xs text-indigo-700 mt-1">
            Ruangan ini memerlukan validasi admin setelah peminjaman dibuat.
        </p>
    </div>

    <div id="form-aula" class="grid grid-cols-1 md:grid-cols-2 gap-4 p-4 rounded-lg bg-slate-50 border border-slate-200">
        <div>
            <label for="field-tanggal_mulai" class="block text-sm font-medium text-slate-700 mb-1">Tanggal Mulai</label>
            <input type="date" min="{{ today()->toDateString() }}" id="field-tanggal_mulai" @error('tanggal_mulai') aria-invalid="true" aria-describedby="field-tanggal_mulai-error" @enderror name="tanggal_mulai" value="{{ old('tanggal_mulai') }}" class="w-full rounded-lg border-slate-300 text-sm aula-input">
            @error('tanggal_mulai')<p id="field-tanggal_mulai-error" class="mt-1 text-sm text-rose-700">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="field-tanggal_selesai" class="block text-sm font-medium text-slate-700 mb-1">Tanggal Selesai</label>
            <input type="date" min="{{ today()->toDateString() }}" id="field-tanggal_selesai" @error('tanggal_selesai') aria-invalid="true" aria-describedby="field-tanggal_selesai-error" @enderror name="tanggal_selesai" value="{{ old('tanggal_selesai') }}" class="w-full rounded-lg border-slate-300 text-sm aula-input">
            @error('tanggal_selesai')<p id="field-tanggal_selesai-error" class="mt-1 text-sm text-rose-700">{{ $message }}</p>@enderror
        </div>
    </div>

    <div id="form-kelas" class="hidden grid grid-cols-1 md:grid-cols-3 gap-4 p-4 rounded-lg bg-slate-50 border border-slate-200">
        <div>
            <label for="field-tanggal" class="block text-sm font-medium text-slate-700 mb-1">Tanggal</label>
            <input type="date" min="{{ today()->toDateString() }}" id="field-tanggal" @error('tanggal') aria-invalid="true" aria-describedby="field-tanggal-error" @enderror name="tanggal" value="{{ old('tanggal') }}" class="w-full rounded-lg border-slate-300 text-sm kelas-input">
            @error('tanggal')<p id="field-tanggal-error" class="mt-1 text-sm text-rose-700">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="field-jam_mulai" class="block text-sm font-medium text-slate-700 mb-1">Jam Mulai</label>
            <input type="time" id="field-jam_mulai" @error('jam_mulai') aria-invalid="true" aria-describedby="field-jam_mulai-error" @enderror name="jam_mulai" value="{{ old('jam_mulai') }}" class="w-full rounded-lg border-slate-300 text-sm kelas-input">
            @error('jam_mulai')<p id="field-jam_mulai-error" class="mt-1 text-sm text-rose-700">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="field-jam_selesai" class="block text-sm font-medium text-slate-700 mb-1">Jam Selesai</label>
            <input type="time" id="field-jam_selesai" @error('jam_selesai') aria-invalid="true" aria-describedby="field-jam_selesai-error" @enderror name="jam_selesai" value="{{ old('jam_selesai') }}" class="w-full rounded-lg border-slate-300 text-sm kelas-input">
            @error('jam_selesai')<p id="field-jam_selesai-error" class="mt-1 text-sm text-rose-700">{{ $message }}</p>@enderror
        </div>
    </div>

    <div>
        <label for="field-keperluan" class="block text-sm font-medium text-slate-700 mb-1">Keperluan Peminjaman</label>
        <textarea id="field-keperluan" @error('keperluan') aria-invalid="true" aria-describedby="field-keperluan-error" @enderror name="keperluan" rows="3" required class="w-full rounded-lg border-slate-300 text-sm">{{ old('keperluan') }}</textarea>
        @error('keperluan')<p id="field-keperluan-error" class="mt-1 text-sm text-rose-700">{{ $message }}</p>@enderror
    </div>

    <div class="sp-actions flex flex-wrap gap-3 pt-4 border-t border-slate-100">
        <button type="submit" class="px-5 py-2 rounded-lg bg-slate-900 text-white text-sm font-medium hover:bg-slate-800"><x-icon name="check" /> Simpan Peminjaman</button>
        <a href="{{ route('admin.borrowings.index') }}" class="px-5 py-2 rounded-lg border border-slate-300 text-sm text-slate-700">Batal</a>
    </div>
</form>

<script>
    (function () {
        const jenisSelect = document.getElementById('borrowing-jenis');
        const roomSelect = document.getElementById('borrowing-room');
        const formAula = document.getElementById('form-aula');
        const formKelas = document.getElementById('form-kelas');
        const validationNotice = document.getElementById('validation-notice');

        function syncForm() {
            const jenis = jenisSelect.value;
            const isAula = jenis === 'aula';

            formAula.classList.toggle('hidden', !isAula);
            formKelas.classList.toggle('hidden', isAula);

            formAula.querySelectorAll('input').forEach(el => {
                el.required = isAula;
                el.disabled = !isAula;
            });

            formKelas.querySelectorAll('input').forEach(el => {
                el.required = !isAula;
                el.disabled = isAula;
            });

            Array.from(roomSelect.options).forEach(opt => {
                if (!opt.value) return;
                const matches = opt.dataset.jenis === jenis;
                opt.hidden = !matches;
                opt.disabled = !matches;
            });

            const selectedOpt = roomSelect.options[roomSelect.selectedIndex];
            if (selectedOpt && selectedOpt.value && selectedOpt.dataset.jenis !== jenis) {
                roomSelect.value = '';
            }

            syncValidationNotice();
        }

        function syncValidationNotice() {
            const opt = roomSelect.options[roomSelect.selectedIndex];
            validationNotice.classList.toggle('hidden', !(opt && opt.dataset.validasi === '1'));
        }

        jenisSelect.addEventListener('change', syncForm);
        roomSelect.addEventListener('change', syncValidationNotice);
        syncForm();
    })();
</script>
@endsection
