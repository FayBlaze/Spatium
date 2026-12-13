<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Admin;
use App\Models\Room;

class RoomPolicy
{
    public function before(Admin $admin, string $ability): ?bool
    {
        if ($admin->isSuperAdmin()) {
            return true;
        }

        return null;
    }

    public function viewAny(Admin $admin): bool
    {
        return $admin->buildings_id !== null;
    }

    public function view(Admin $admin, Room $room): bool
    {
        return $admin->canManageBuilding((int) $room->buildings_id);
    }

    public function create(Admin $admin): bool
    {
        return $admin->buildings_id !== null;
    }

    public function update(Admin $admin, Room $room): bool
    {
        return $admin->canManageBuilding((int) $room->buildings_id);
    }

    public function delete(Admin $admin, Room $room): bool
    {
        return $admin->canManageBuilding((int) $room->buildings_id);
    }
}