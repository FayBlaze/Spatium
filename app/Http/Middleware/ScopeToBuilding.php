<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Models\Admin;
use App\Models\Borrowing;
use App\Models\Room;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ScopeToBuilding
{
    public function handle(Request $request, Closure $next): Response
    {
        /** @var Admin|null $admin */
        $admin = $request->user('admin');

        if (! $admin) {
            abort(401);
        }

        if ($admin->isSuperAdmin()) {
            return $next($request);
        }

        if ($admin->buildings_id === null) {
            abort(403, 'Akun admin belum terhubung ke gedung manapun.');
        }

        $room = $request->route('room');
        if ($room instanceof Room && ! $admin->canManageBuilding((int) $room->buildings_id)) {
            abort(403, 'Anda tidak dapat mengakses ruangan di gedung lain.');
        }

        $borrowing = $request->route('borrowing');
        if ($borrowing instanceof Borrowing) {
            $hasAccess = $borrowing->details()
                ->withTrashed()
                ->whereHas('room', fn ($q) => $q->withTrashed()->where('buildings_id', $admin->buildings_id))
                ->exists();

            if (! $hasAccess) {
                abort(403, 'Anda tidak dapat mengakses peminjaman di gedung lain.');
            }
        }

        if ($request->filled('buildings_id') && (int) $request->input('buildings_id') !== (int) $admin->buildings_id) {
            abort(403, 'Anda tidak dapat mengakses data gedung lain.');
        }

        $request->attributes->set('scoped_building_id', (int) $admin->buildings_id);

        return $next($request);
    }
}