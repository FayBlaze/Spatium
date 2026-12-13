<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePatronRequest;
use App\Models\Patron;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PatronController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();

        $patrons = Patron::query()
            ->withCount(['borrowings' => fn ($q) => $q->withTrashed()])
            ->when($search !== '', function ($q) use ($search): void {
                $q->where(function ($sub) use ($search): void {
                    $sub->where('uid', 'like', "%{$search}%")
                        ->orWhere('nama', 'like', "%{$search}%")
                        ->orWhere('instansi', 'like', "%{$search}%")
                        ->orWhere('no_hp', 'like', "%{$search}%");
                });
            })
            ->orderBy('nama')
            ->paginate(15)
            ->withQueryString();

        return view('admin.patrons.index', [
            'patrons' => $patrons,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('admin.patrons.create');
    }

    public function store(StorePatronRequest $request): RedirectResponse
    {
        Patron::query()->create($request->validated());

        return redirect()
            ->route('admin.patrons.index')
            ->with('success', 'Patron berhasil didaftarkan.');
    }

    public function edit(Patron $patron): View
    {
        return view('admin.patrons.edit', compact('patron'));
    }

    public function update(StorePatronRequest $request, Patron $patron): RedirectResponse
    {
        $patron->update($request->validated());

        return redirect()
            ->route('admin.patrons.index')
            ->with('success', 'Data patron berhasil diperbarui.');
    }

    public function destroy(Patron $patron): RedirectResponse
    {
        if ($patron->hasBorrowingHistory()) {
            return back()->with('error', 'Patron tidak dapat dihapus karena sudah memiliki riwayat peminjaman.');
        }

        $patron->delete();

        return redirect()
            ->route('admin.patrons.index')
            ->with('success', 'Data patron berhasil dihapus.');
    }
}