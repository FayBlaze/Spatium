<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Admin;
use App\Models\Borrowing;

class BorrowingPolicy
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

    public function view(Admin $admin, Borrowing $borrowing): bool
    {
        return $this->belongsToAdminBuilding($admin, $borrowing);
    }

    public function create(Admin $admin): bool
    {
        return $admin->buildings_id !== null;
    }

    public function validate(Admin $admin, Borrowing $borrowing): bool
    {
        return $this->belongsToAdminBuilding($admin, $borrowing);
    }

    public function delete(Admin $admin, Borrowing $borrowing): bool
    {
        return $this->belongsToAdminBuilding($admin, $borrowing);
    }

    private function belongsToAdminBuilding(Admin $admin, Borrowing $borrowing): bool
    {
        if ($admin->buildings_id === null) {
            return false;
        }

        return Borrowing::withTrashed()->whereKey($borrowing->id)->forAdmin($admin)->exists();
    }
}
