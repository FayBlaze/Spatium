<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Enums\JenisRuangan;
use App\Enums\StatusRuangan;
use App\Models\Admin;
use App\Models\Room;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreBorrowingRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var Admin|null $admin */
        $admin = $this->user('admin');

        return $admin !== null && ($admin->isSuperAdmin() || $admin->buildings_id !== null);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $isAula = $this->input('jenis') === JenisRuangan::AULA->value;
        $isKelas = $this->input('jenis') === JenisRuangan::KELAS->value;

        return [
            'patrons_id' => ['required', 'integer', 'exists:patrons,id'],
            'jenis' => ['required', Rule::enum(JenisRuangan::class)],
            'rooms_id' => [
                'required',
                'integer',
                Rule::exists('rooms', 'id')->whereNull('deleted_at'),
            ],
            'keperluan' => ['required', 'string', 'max:1000'],

            'tanggal_mulai' => [
                Rule::requiredIf($isAula),
                'nullable',
                'date_format:Y-m-d',
                'after_or_equal:'.today()->toDateString(),
            ],
            'tanggal_selesai' => [
                Rule::requiredIf($isAula),
                'nullable',
                'date_format:Y-m-d',
                'after_or_equal:tanggal_mulai',
            ],

            'tanggal' => [
                Rule::requiredIf($isKelas),
                'nullable',
                'date_format:Y-m-d',
                'after_or_equal:'.today()->toDateString(),
            ],
            'jam_mulai' => [
                Rule::requiredIf($isKelas),
                'nullable',
                'date_format:H:i',
            ],
            'jam_selesai' => [
                Rule::requiredIf($isKelas),
                'nullable',
                'date_format:H:i',
                'after:jam_mulai',
            ],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                $now = now();
                if ($this->input('jenis') === JenisRuangan::KELAS->value
                    && $this->input('tanggal') === $now->toDateString()
                    && $this->input('jam_mulai') < $now->format('H:i')) {
                    $validator->errors()->add('jam_mulai', 'Jam mulai kelas sudah lewat.');
                }

                /** @var Admin $admin */
                $admin = $this->user('admin');
                $room = Room::query()->find($this->integer('rooms_id'));

                if (! $room) {
                    $validator->errors()->add('rooms_id', 'Ruangan tidak ditemukan.');

                    return;
                }

                if ($room->jenis->value !== $this->input('jenis')) {
                    $validator->errors()->add('rooms_id', 'Jenis ruangan tidak sesuai dengan pilihan jenis peminjaman.');
                }

                if (! $admin->canManageBuilding((int) $room->buildings_id)) {
                    $validator->errors()->add('rooms_id', 'Anda tidak memiliki akses untuk meminjamkan ruangan di gedung lain.');
                }

                if ($room->status === StatusRuangan::MAINTENANCE) {
                    $validator->errors()->add('rooms_id', 'Ruangan sedang dalam status maintenance dan tidak dapat dipesan.');
                }
            },
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'tanggal.after_or_equal' => 'Tanggal kelas tidak boleh sebelum hari ini.',
            'tanggal_mulai.after_or_equal' => 'Tanggal mulai aula tidak boleh sebelum hari ini.',
            'patrons_id.required' => 'Peminjam (patron) wajib dipilih.',
            'rooms_id.required' => 'Ruangan wajib dipilih.',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai tidak boleh lebih awal dari tanggal mulai.',
            'jam_selesai.after' => 'Jam selesai harus lebih besar dari jam mulai.',
        ];
    }
}
