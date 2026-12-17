@php($isEdit = isset($room))
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label for="field-buildings_id" class="block text-sm font-medium text-slate-700 mb-1">Gedung</label>
        <select id="field-buildings_id" @error('buildings_id') aria-invalid="true" aria-describedby="field-buildings_id-error" @enderror name="buildings_id" required class="w-full rounded-lg border-slate-300 text-sm">
            @foreach($buildings as $building)
                <option value="{{ $building->id }}" @selected(old('buildings_id', $room->buildings_id ?? '') == $building->id)>
                    {{ $building->nama }}
                </option>
            @endforeach
        </select>
        @error('buildings_id')<p id="field-buildings_id-error" class="mt-1 text-sm text-rose-700">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="field-nama" class="block text-sm font-medium text-slate-700 mb-1">Nama Ruangan</label>
        <input type="text" id="field-nama" @error('nama') aria-invalid="true" aria-describedby="field-nama-error" @enderror name="nama" value="{{ old('nama', $room->nama ?? '') }}" required class="w-full rounded-lg border-slate-300 text-sm">
        @error('nama')<p id="field-nama-error" class="mt-1 text-sm text-rose-700">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="room-jenis" class="block text-sm font-medium text-slate-700 mb-1">Jenis Ruangan</label>
        <select @error('jenis') aria-invalid="true" aria-describedby="room-jenis-error" @enderror name="jenis" id="room-jenis" required class="w-full rounded-lg border-slate-300 text-sm">
            @foreach($jenisOptions as $jenis)
                <option value="{{ $jenis->value }}" @selected(old('jenis', $room->jenis->value ?? '') === $jenis->value)>
                    {{ $jenis->label() }}
                </option>
            @endforeach
        </select>
        @error('jenis')<p id="room-jenis-error" class="mt-1 text-sm text-rose-700">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="field-kapasitas" class="block text-sm font-medium text-slate-700 mb-1">Kapasitas</label>
        <input type="number" id="field-kapasitas" @error('kapasitas') aria-invalid="true" aria-describedby="field-kapasitas-error" @enderror name="kapasitas" min="1" value="{{ old('kapasitas', $room->kapasitas ?? '') }}" required class="w-full rounded-lg border-slate-300 text-sm">
        @error('kapasitas')<p id="field-kapasitas-error" class="mt-1 text-sm text-rose-700">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="field-status" class="block text-sm font-medium text-slate-700 mb-1">Status</label>
        <select id="field-status" @error('status') aria-invalid="true" aria-describedby="field-status-error" @enderror name="status" required class="w-full rounded-lg border-slate-300 text-sm">
            @foreach($statusOptions as $status)
                <option value="{{ $status->value }}" @selected(old('status', $room->status->value ?? 'tersedia') === $status->value)>
                    {{ $status->label() }}
                </option>
            @endforeach
        </select>
        @error('status')<p id="field-status-error" class="mt-1 text-sm text-rose-700">{{ $message }}</p>@enderror
    </div>

    <div data-room-photo>
        <label for="field-foto" class="block text-sm font-medium text-slate-700">Foto ruangan</label>
        <div data-drop class="rounded-xl border border-dashed border-slate-300 bg-slate-50 p-3">
            <img data-preview @if($isEdit && $room->foto_url) src="{{ $room->foto_url }}" @else hidden @endif
                 class="mb-3 h-36 w-full rounded-lg bg-slate-100 object-contain" alt="Pratinjau foto ruangan">
            <p id="photo-hint" class="mb-2 text-xs text-slate-600">Pilih atau seret foto ke sini. JPG, PNG, atau WebP hingga 2 MB.</p>
            <input id="field-foto" type="file" name="foto" accept="image/jpeg,image/png,image/webp"
                   aria-describedby="photo-hint photo-feedback @error('foto')field-foto-error @enderror"
                   @error('foto') aria-invalid="true" @enderror
                   class="w-full text-sm file:mr-2 file:cursor-pointer file:font-semibold file:text-slate-900">
            <p id="photo-feedback" role="status" class="mt-1 text-xs text-rose-700"></p>
            @error('foto')<p id="field-foto-error" class="text-sm text-rose-700">{{ $message }}</p>@enderror
            <button type="button" data-clear hidden class="mt-2 text-sm font-medium underline">Batalkan pilihan</button>
            @if($isEdit && $room->foto_url)
                <label class="mt-2 flex items-center gap-2 text-sm text-rose-800">
                    <input type="checkbox" name="hapus_foto" value="1">
                    Hapus foto saat disimpan
                </label>
            @endif
        </div>
    </div>
</div>

<div class="pt-2 flex flex-wrap gap-6 text-sm">
    <label class="inline-flex items-center gap-2">
        <input type="checkbox" name="sound" value="1" @checked(old('sound', $room->sound ?? false)) class="rounded border-slate-300">
        <span>Pengeras suara</span>
    </label>
    <label class="inline-flex items-center gap-2">
        <input type="checkbox" name="projector" value="1" @checked(old('projector', $room->projector ?? false)) class="rounded border-slate-300">
        <span>Proyektor</span>
    </label>
    <label class="inline-flex items-center gap-2">
        <input type="checkbox" name="videotron" value="1" @checked(old('videotron', $room->videotron ?? false)) class="rounded border-slate-300">
        <span>Videotron</span>
    </label>
    <label id="perlu-validasi-wrapper" class="inline-flex items-center gap-2">
        <input type="checkbox" name="perlu_validasi" value="1" @checked(old('perlu_validasi', $room->perlu_validasi ?? false)) class="rounded border-slate-300">
        <span>Perlu Validasi (Khusus Aula)</span>
    </label>
</div>

<script>
    (function () {
        const jenisSelect = document.getElementById('room-jenis');
        const wrapper = document.getElementById('perlu-validasi-wrapper');
        function toggleValidationOption() {
            const isAula = jenisSelect.value === 'aula';
            wrapper.style.display = isAula ? 'inline-flex' : 'none';
            if (!isAula) {
                wrapper.querySelector('input').checked = false;
            }
        }
        jenisSelect.addEventListener('change', toggleValidationOption);
        toggleValidationOption();
    })();
</script>
