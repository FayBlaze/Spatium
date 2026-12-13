<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Models\Patron;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePatronRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user('admin') !== null;
    }

    protected function prepareForValidation(): void
    {
        if ($this->filled('no_hp')) {
            $this->merge([
                'no_hp' => preg_replace('/[\s\-]+/', '', (string) $this->input('no_hp')),
            ]);
        }

        if ($this->filled('uid')) {
            $this->merge([
                'uid' => trim((string) $this->input('uid')),
            ]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $patron = $this->route('patron');
        $patronId = $patron instanceof Patron ? $patron->id : null;

        return [
            'uid' => [
                'required',
                'string',
                'max:50',
                Rule::unique('patrons', 'uid')->ignore($patronId),
            ],
            'nama' => ['required', 'string', 'max:255'],
            'instansi' => ['required', 'string', 'max:255'],
            'no_hp' => [
                'required',
                'string',
                'regex:/^(\+62|62|0)[0-9]{8,14}$/',
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'uid.required' => 'NIM / UID wajib diisi.',
            'uid.unique' => 'NIM / UID sudah terdaftar.',
            'no_hp.required' => 'Nomor HP wajib diisi.',
            'no_hp.regex' => 'Format nomor HP tidak valid (contoh: 081234567890 atau +6281234567890).',
        ];
    }
}