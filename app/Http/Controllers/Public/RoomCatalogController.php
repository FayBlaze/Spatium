<?php

declare(strict_types=1);

namespace App\Http\Controllers\Public;

use App\Enums\JenisRuangan;
use App\Http\Controllers\Controller;
use App\Models\Building;
use App\Models\Room;
use App\Services\RoomAvailabilityService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RoomCatalogController extends Controller
{
    public function __construct(
        private readonly RoomAvailabilityService $availabilityService
    ) {}

    public function index(Request $request): View
    {
        $this->validateFilters($request);
        $selectedBuilding = $request->integer('buildings_id') ?: null;
        $selectedJenis = $request->string('jenis')->toString() ?: null;
        $selectedDate = $request->string('tanggal')->toString() ?: now()->toDateString();
        $selectedJamMulai = $request->string('jam_mulai')->toString() ?: null;
        $selectedJamSelesai = $request->string('jam_selesai')->toString() ?: null;

        $rooms = Room::query()
            ->with('building')
            ->when($selectedBuilding, fn ($q) => $q->where('buildings_id', $selectedBuilding))
            ->when(
                $selectedJenis && in_array($selectedJenis, array_column(JenisRuangan::cases(), 'value'), true),
                fn ($q) => $q->where('jenis', $selectedJenis)
            )
            ->orderBy('buildings_id')
            ->orderBy('nama')
            ->paginate(12)
            ->withQueryString();

        $availabilityMap = [];
        foreach ($rooms as $room) {
            $availabilityMap[$room->id] = $this->availabilityService->getAvailabilityStatus(
                $room,
                $selectedDate,
                $selectedJamMulai,
                $selectedJamSelesai
            );
        }

        return view('public.rooms.index', [
            'rooms' => $rooms,
            'buildings' => Building::query()->orderBy('nama')->get(),
            'jenisOptions' => JenisRuangan::cases(),
            'availabilityMap' => $availabilityMap,
            'filters' => [
                'buildings_id' => $selectedBuilding,
                'jenis' => $selectedJenis,
                'tanggal' => $selectedDate,
                'jam_mulai' => $selectedJamMulai,
                'jam_selesai' => $selectedJamSelesai,
            ],
        ]);
    }

    public function show(Request $request, Room $room): View
    {
        $this->validateFilters($request);
        $room->load('building');

        $checkDate = $request->string('tanggal')->toString() ?: now()->toDateString();
        $checkJamMulai = $request->string('jam_mulai')->toString() ?: null;
        $checkJamSelesai = $request->string('jam_selesai')->toString() ?: null;

        $availability = $this->availabilityService->getAvailabilityStatus(
            $room,
            $checkDate,
            $checkJamMulai,
            $checkJamSelesai
        );

        $upcomingBookings = $this->availabilityService->getUpcomingBookings($room);

        return view('public.rooms.show', [
            'room' => $room,
            'availability' => $availability,
            'upcomingBookings' => $upcomingBookings,
            'checkDate' => $checkDate,
            'checkJamMulai' => $checkJamMulai,
            'checkJamSelesai' => $checkJamSelesai,
        ]);
    }

    private function validateFilters(Request $request): void
    {
        $request->validate([
            'tanggal' => ['nullable', 'date_format:Y-m-d'],
            'jam_mulai' => ['nullable', 'required_with:jam_selesai', 'date_format:H:i'],
            'jam_selesai' => ['nullable', 'required_with:jam_mulai', 'date_format:H:i', 'after:jam_mulai'],
            'buildings_id' => ['nullable', 'integer', 'exists:buildings,id'],
            'jenis' => ['nullable', 'string', \Illuminate\Validation\Rule::enum(JenisRuangan::class)],
        ], [
            'jam_mulai.required_with' => 'Lengkapi jam mulai dan jam selesai.',
            'jam_selesai.required_with' => 'Lengkapi jam mulai dan jam selesai.',
            'jam_selesai.after' => 'Jam selesai harus setelah jam mulai.',
            'tanggal.date_format' => 'Tanggal tidak valid.',
        ]);
    }
}
