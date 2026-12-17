<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Building;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BuildingController extends Controller
{
    public function index(): View
    {
        $buildings = Building::query()
            ->withCount(['rooms', 'admins'])
            ->orderBy('nama')
            ->paginate(15);

        return view('admin.buildings.index', compact('buildings'));
    }

    public function create(): View
    {
        return view('admin.buildings.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'kode' => ['nullable', 'string', 'max:50', 'unique:buildings,kode'],
            'alamat' => ['nullable', 'string', 'max:500'],
        ]);

        Building::query()->create($validated);

        return redirect()
            ->route('admin.buildings.index')
            ->with('success', 'Gedung berhasil ditambahkan.');
    }

    public function edit(Building $building): View
    {
        return view('admin.buildings.edit', compact('building'));
    }

    public function update(Request $request, Building $building): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'kode' => ['nullable', 'string', 'max:50', Rule::unique('buildings', 'kode')->ignore($building->id)],
            'alamat' => ['nullable', 'string', 'max:500'],
        ]);

        $building->update($validated);

        return redirect()
            ->route('admin.buildings.index')
            ->with('success', 'Data gedung berhasil diperbarui.');
    }

    public function destroy(Building $building): RedirectResponse
    {
        if ($building->rooms()->withTrashed()->exists()) {
            return back()->with('error', 'Gedung tidak dapat dihapus karena masih memiliki ruangan.');
        }

        if ($building->admins()->exists()) {
            return back()->with('error', 'Pindahkan admin ke gedung lain sebelum menghapus gedung.');
        }

        $building->delete();

        return redirect()
            ->route('admin.buildings.index')
            ->with('success', 'Gedung berhasil dihapus.');
    }
}
