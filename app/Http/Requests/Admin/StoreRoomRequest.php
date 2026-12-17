<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Enums\JenisRuangan;
use App\Enums\StatusRuangan;
use App\Models\Admin;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreRoomRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var Admin|null $admin */
        $admin = $this->user('admin');

        if (! $admin) {
            return false;
        }

        if ($admin->isSuperAdmin()) {
            return true;
        }

        return $admin->buildings_id !== null;
    }

    protected function prepareForValidation(): void
    {
        /** @var Admin|null $admin */
        $admin = $this->user('admin');

        $merge = [
            'sound' => $this->boolean('sound'),
            'projector' => $this->boolean('projector'),
            'videotron' => $this->boolean('videotron'),
            'perlu_validasi' => $this->input('jenis') === JenisRuangan::AULA->value
                ? $this->boolean('perlu_validasi')
                : false,
        ];

        if ($admin && ! $admin->isSuperAdmin()) {
            $merge['buildings_id'] = $admin->buildings_id;
        }

        $this->merge($merge);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'buildings_id' => ['required', 'integer', 'exists:buildings,id'],
            'nama' => ['required', 'string', 'max:255'],
            'jenis' => ['required', Rule::enum(JenisRuangan::class)],
            'kapasitas' => ['required', 'integer', 'min:1', 'max:100000'],
            'sound' => ['required', 'boolean'],
            'projector' => ['required', 'boolean'],
            'videotron' => ['required', 'boolean'],
            'perlu_validasi' => ['required', 'boolean'],
            'status' => ['required', Rule::enum(StatusRuangan::class)],
            'hapus_foto' => ['sometimes', 'boolean'],
            'foto' => ['prohibited_if:hapus_foto,1', 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'buildings_id.required' => 'Gedung wajib dipilih.',
            'foto.prohibited_if' => 'Pilih foto pengganti atau hapus foto lama, lalu simpan kembali.',
            'foto.image' => 'File foto harus berupa gambar yang valid.',
            'foto.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
        ];
    }
}