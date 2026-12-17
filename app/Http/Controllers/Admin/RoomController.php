<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\JenisRuangan;
use App\Enums\StatusRuangan;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreRoomRequest;
use App\Models\Admin;
use App\Models\Building;
use App\Models\Room;
use App\Services\RoomAvailabilityService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RoomController extends Controller
{
    public function __construct(
        private readonly RoomAvailabilityService $availabilityService
    ) {}

    public function index(Request $request): View
    {
        /** @var Admin $admin */
        $admin = $request->user('admin');
        $this->authorize('viewAny', Room::class);

        $rooms = Room::query()
            ->with('building')
            ->forAdmin($admin)
            ->when($request->filled('buildings_id') && $admin->isSuperAdmin(), fn ($q) => $q->where('buildings_id', $request->integer('buildings_id')))
            ->when($request->filled('jenis'), fn ($q) => $q->where('jenis', $request->string('jenis')->toString()))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')->toString()))
            ->orderBy('buildings_id')
            ->orderBy('nama')
            ->paginate(15)
            ->withQueryString();

        $availabilityMap = [];
        foreach ($rooms as $room) {
            $availabilityMap[$room->id] = $this->availabilityService->getAvailabilityStatus($room);
        }

        return view('admin.rooms.index', [
            'rooms' => $rooms,
            'buildings' => $admin->isSuperAdmin()
                ? Building::query()->orderBy('nama')->get()
                : Building::query()->whereKey($admin->buildings_id)->get(),
            'jenisOptions' => JenisRuangan::cases(),
            'statusOptions' => StatusRuangan::cases(),
            'availabilityMap' => $availabilityMap,
        ]);
    }

    public function create(Request $request): View
    {
        /** @var Admin $admin */
        $admin = $request->user('admin');
        $this->authorize('create', Room::class);

        return view('admin.rooms.create', [
            'buildings' => $admin->isSuperAdmin()
                ? Building::query()->orderBy('nama')->get()
                : Building::query()->whereKey($admin->buildings_id)->get(),
            'jenisOptions' => JenisRuangan::cases(),
            'statusOptions' => StatusRuangan::cases(),
        ]);
    }

    public function store(StoreRoomRequest $request): RedirectResponse
    {
        $this->authorize('create', Room::class);

        $this->saveRoom($request, new Room());

        return redirect()
            ->route('admin.rooms.index')
            ->with('success', 'Ruangan berhasil ditambahkan.');
    }

    public function edit(Request $request, Room $room): View
    {
        /** @var Admin $admin */
        $admin = $request->user('admin');
        $this->authorize('update', $room);

        return view('admin.rooms.edit', [
            'room' => $room,
            'buildings' => $admin->isSuperAdmin()
                ? Building::query()->orderBy('nama')->get()
                : Building::query()->whereKey($admin->buildings_id)->get(),
            'jenisOptions' => JenisRuangan::cases(),
            'statusOptions' => StatusRuangan::cases(),
        ]);
    }

    public function update(StoreRoomRequest $request, Room $room): RedirectResponse
    {
        $this->authorize('update', $room);

        $data = $request->validated();

        if ($room->borrowingDetails()->withTrashed()->exists()
            && ((int) $data['buildings_id'] !== (int) $room->buildings_id
                || $data['jenis'] !== $room->jenis->value)) {
            return back()->withInput()->with('error', 'Gedung dan jenis ruangan dengan riwayat peminjaman tidak dapat diubah.');
        }

        if ($data['status'] === StatusRuangan::MAINTENANCE->value
            && $room->borrowingDetails()->upcoming()->exists()) {
            return back()->withInput()->with('error', 'Selesaikan atau batalkan jadwal sebelum mengaktifkan maintenance.');
        }

        $this->saveRoom($request, $room);

        return redirect()
            ->route('admin.rooms.index')
            ->with('success', 'Data ruangan berhasil diperbarui.');
    }

    private function saveRoom(StoreRoomRequest $request, Room $room): void
    {
        $data = $request->safe()->except(['foto', 'hapus_foto']);
        $newPath = null;
        if ($request->hasFile('foto')) {
            try {
                $newPath = $request->file('foto')->store('rooms', 'public');
            } catch (\Throwable $error) {
                report($error);
            }
            if (!$newPath) {
                throw ValidationException::withMessages(['foto' => 'Foto gagal disimpan. Silakan coba lagi.']);
            }
            $data['foto'] = $newPath;
        } elseif ($request->boolean('hapus_foto')) {
            $data['foto'] = null;
        }

        try {
            $previous = DB::transaction(function () use ($room, $data) {
                if ($room->exists) {
                    $room = Room::query()->lockForUpdate()->findOrFail($room->getKey());
                    $this->authorize('update', $room);
                }
                $previous = $room->foto;
                $room->fill($data);
                if (!$room->save()) {
                    throw new \RuntimeException('Ruangan gagal disimpan.');
                }

                return $previous;
            });
        } catch (\Throwable $error) {
            if ($newPath) {
                $this->removePhoto($newPath);
            }
            throw $error;
        }

        if ($previous && array_key_exists('foto', $data) && $previous !== $newPath) {
            DB::afterCommit(fn () => $this->removePhoto($previous));
        }
    }

    private function removePhoto(string $path): void
    {
        if (!preg_match('~^rooms/[^/]+$~D', $path)) {
            return;
        }
        try {
            if (!Room::withTrashed()->where('foto', $path)->exists()
                && !Storage::disk('public')->delete($path)) {
                logger()->warning('Foto ruangan gagal dihapus.', ['path' => $path]);
            }
        } catch (\Throwable $error) {
            report($error);
        }
    }

    public function destroy(Room $room): RedirectResponse
    {
        $this->authorize('delete', $room);

        $hasActiveBorrowings = $room->borrowingDetails()->upcoming()->exists();
        if ($hasActiveBorrowings) {
            return back()->with('error', 'Ruangan tidak dapat dihapus karena masih memiliki peminjaman aktif.');
        }

        $room->delete();

        return redirect()
            ->route('admin.rooms.index')
            ->with('success', 'Ruangan berhasil dihapus.');
    }
}
