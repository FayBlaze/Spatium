<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\Peran;
use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Building;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function index(): View
    {
        $admins = Admin::query()
            ->with('building')
            ->orderBy('peran')
            ->orderBy('nama')
            ->paginate(15);

        return view('admin.admins.index', compact('admins'));
    }

    public function create(): View
    {
        return view('admin.admins.create', [
            'buildings' => Building::query()->orderBy('nama')->get(),
            'peranOptions' => Peran::cases(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:admins,email'],
            'password' => ['required', 'confirmed', Password::min(8)],
            'peran' => ['required', Rule::enum(Peran::class)],
            'buildings_id' => [
                Rule::requiredIf(fn (): bool => $request->input('peran') === Peran::BIASA->value),
                'nullable',
                'integer',
                'exists:buildings,id',
            ],
        ], [
            'email.unique' => 'Email ini sudah digunakan oleh akun admin lain.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'buildings_id.required' => 'Pilih gedung untuk Admin Gedung.',
        ]);

        if ($validated['peran'] === Peran::SUPER->value) {
            $validated['buildings_id'] = null;
        }

        Admin::query()->create($validated);

        return redirect()
            ->route('admin.admins.index')
            ->with('success', 'Akun admin berhasil ditambahkan.');
    }

    public function edit(Admin $admin): View
    {
        return view('admin.admins.edit', [
            'managedAdmin' => $admin,
            'buildings' => Building::query()->orderBy('nama')->get(),
            'peranOptions' => Peran::cases(),
        ]);
    }

    public function update(Request $request, Admin $admin): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('admins', 'email')->ignore($admin->id)],
            'password' => ['nullable', 'confirmed', Password::min(8)],
            'peran' => ['required', Rule::enum(Peran::class)],
            'buildings_id' => [
                Rule::requiredIf(fn (): bool => $request->input('peran') === Peran::BIASA->value),
                'nullable',
                'integer',
                'exists:buildings,id',
            ],
        ], [
            'email.unique' => 'Email ini sudah digunakan oleh akun admin lain.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'buildings_id.required' => 'Pilih gedung untuk Admin Gedung.',
        ]);

        if ($validated['peran'] === Peran::SUPER->value) {
            $validated['buildings_id'] = null;
        }

        if (empty($validated['password'])) {
            unset($validated['password']);
        }

        if ($request->user('admin')->is($admin) && $validated['peran'] !== Peran::SUPER->value) {
            return back()->withInput($request->except(['password', 'password_confirmation']))
                ->withErrors(['peran' => 'Minta Super Admin lain untuk mengubah peran Anda.']);
        }

        $admin->update($validated);

        return redirect()
            ->route('admin.admins.index')
            ->with('success', 'Akun admin berhasil diperbarui.');
    }

    public function destroy(Request $request, Admin $admin): RedirectResponse
    {
        /** @var Admin $currentAdmin */
        $currentAdmin = $request->user('admin');

        if ((int) $currentAdmin->id === (int) $admin->id) {
            return back()->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }

        if ($admin->borrowings()->withTrashed()->exists()) {
            return back()->with('error', 'Admin tidak dapat dihapus karena memiliki riwayat transaksi peminjaman.');
        }

        $admin->delete();

        return redirect()
            ->route('admin.admins.index')
            ->with('success', 'Akun admin berhasil dihapus.');
    }
}
