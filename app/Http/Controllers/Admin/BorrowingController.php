<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\JenisRuangan;
use App\Enums\StatusRuangan;
use App\Exceptions\BookingConflictException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreBorrowingRequest;
use App\Models\Admin;
use App\Models\Borrowing;
use App\Models\BorrowingDetail;
use App\Models\Patron;
use App\Models\Room;
use App\Services\BorrowingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BorrowingController extends Controller
{
    public function __construct(
        private readonly BorrowingService $borrowingService
    ) {}

    public function index(Request $request): View
    {
        /** @var Admin $admin */
        $admin = $request->user('admin');
        $this->authorize('viewAny', Borrowing::class);

        $showTrashed = $request->boolean('show_cancelled');

        $borrowings = Borrowing::query()
            ->when($showTrashed, fn ($q) => $q->withTrashed())
            ->with([
                'patron',
                'admin',
                'details' => fn ($q) => $q->when($showTrashed, fn ($dq) => $dq->withTrashed())->with('room.building'),
            ])
            ->forAdmin($admin)
            ->when($request->filled('jenis'), fn ($q) => $q->where('jenis', $request->string('jenis')->toString()))
            ->when($request->filled('validasi'), function ($q) use ($request, $showTrashed): void {
                $isValidated = $request->string('validasi')->toString() === '1';
                $q->whereHas('details', fn ($dq) => $dq
                    ->when($showTrashed && $isValidated, fn ($rows) => $rows->withTrashed())
                    ->when(! $isValidated, fn ($rows) => $rows->upcoming())
                    ->where('validasi', $isValidated));
            })
            ->when($request->filled('search'), function ($q) use ($request): void {
                $search = $request->string('search')->trim()->toString();
                $q->where(function ($sub) use ($search): void {
                    $sub->where('kode', 'like', "%{$search}%")
                        ->orWhere('keperluan', 'like', "%{$search}%")
                        ->orWhereHas('patron', fn ($pq) => $pq->where('nama', 'like', "%{$search}%")->orWhere('uid', 'like', "%{$search}%"));
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.borrowings.index', [
            'borrowings' => $borrowings,
            'jenisOptions' => JenisRuangan::cases(),
            'showTrashed' => $showTrashed,
        ]);
    }

    public function create(Request $request): View
    {
        /** @var Admin $admin */
        $admin = $request->user('admin');
        $this->authorize('create', Borrowing::class);

        $rooms = Room::query()
            ->with('building')
            ->forAdmin($admin)
            ->where('status', StatusRuangan::TERSEDIA)
            ->orderBy('buildings_id')
            ->orderBy('nama')
            ->get();

        $patrons = Patron::query()
            ->orderBy('nama')
            ->get();

        return view('admin.borrowings.create', [
            'rooms' => $rooms,
            'patrons' => $patrons,
            'jenisOptions' => JenisRuangan::cases(),
        ]);
    }

    public function store(StoreBorrowingRequest $request): RedirectResponse
    {
        $this->authorize('create', Borrowing::class);

        /** @var Admin $admin */
        $admin = $request->user('admin');

        try {
            $borrowing = $this->borrowingService->create($request->validated(), $admin);
        } catch (BookingConflictException $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }

        $message = $borrowing->hasPendingValidation()
            ? "Peminjaman {$borrowing->kode} berhasil dibuat dan menunggu konfirmasi validasi."
            : "Peminjaman {$borrowing->kode} berhasil dibuat dan terkonfirmasi.";

        return redirect()
            ->route('admin.borrowings.show', $borrowing)
            ->with('success', $message);
    }

    public function show(int $borrowingId): View
    {
        $borrowing = Borrowing::withTrashed()
            ->with([
                'patron',
                'admin.building',
                'details' => fn ($q) => $q->withTrashed()->with(['room' => fn ($rq) => $rq->withTrashed()->with('building')]),
            ])
            ->findOrFail($borrowingId);

        $this->authorize('view', $borrowing);

        return view('admin.borrowings.show', compact('borrowing'));
    }

    public function validateDetail(Borrowing $borrowing, BorrowingDetail $detail): RedirectResponse
    {
        $this->authorize('validate', $borrowing);

        if ((int) $detail->borrowings_id !== (int) $borrowing->id) {
            abort(404);
        }

        if ($borrowing->trashed() || $detail->trashed()) {
            return back()->with('error', 'Peminjaman yang sudah dibatalkan tidak dapat divalidasi.');
        }

        try {
            $this->borrowingService->validateDetail($detail);
        } catch (BookingConflictException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()
            ->route('admin.borrowings.show', $borrowing)
            ->with('success', 'Peminjaman berhasil divalidasi.');
    }

    public function destroy(Borrowing $borrowing): RedirectResponse
    {
        $this->authorize('delete', $borrowing);

        try {
            $this->borrowingService->cancel($borrowing);
        } catch (BookingConflictException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()
            ->route('admin.borrowings.index')
            ->with('success', "Peminjaman {$borrowing->kode} berhasil dibatalkan.");
    }
}
