<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\StatusRuangan;
use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Room;
use App\Models\Patron;
use App\Models\Borrowing;
use App\Models\BorrowingDetail;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        /** @var Admin $admin */
        $admin = $request->user('admin');

        $rooms = Room::query()->forAdmin($admin);

        $borrowings = Borrowing::query()->forAdmin($admin);

        $details = BorrowingDetail::query()
            ->active()
            ->whereHas('room', fn ($query) => $query->forAdmin($admin));

        $upcomingDetails = (clone $details)
            ->where(function ($query) {
                $query
                    ->whereDate('tanggal_selesai', '>=', today())
                    ->orWhereDate('tanggal', '>', today())
                    ->orWhere(function ($query) {
                        $query->whereDate('tanggal', today())
                            ->where('jam_selesai', '>', now()->format('H:i:s'));
                    });
            });

        $stats = [
            'total_rooms' => (clone $rooms)->count(),

            'maintenance_rooms' => (clone $rooms)
                ->where('status', StatusRuangan::MAINTENANCE)
                ->count(),

            'total_patrons' => Patron::query()->count(),

            'active_borrowings' => (clone $upcomingDetails)
                ->where('validasi', true)
                ->distinct()
                ->count('borrowings_id'),

            'pending_validations' => (clone $upcomingDetails)
                ->where('validasi', false)
                ->count(),
        ];

        $pendingValidations = (clone $upcomingDetails)
            ->where('validasi', false)
            ->with(['borrowing.patron', 'room.building'])
            ->latest()
            ->limit(10)
            ->get();

        $recentBorrowings = (clone $borrowings)
            ->with(['patron', 'details.room.building'])
            ->latest()
            ->limit(10)
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'pendingValidations',
            'recentBorrowings'
        ));
    }
}
