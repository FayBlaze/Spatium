<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Building extends Model
{
    use HasFactory;

    protected $table = 'buildings';

    protected $fillable = [
        'nama',
        'kode',
        'alamat',
    ];

    public function admins(): HasMany
    {
        return $this->hasMany(Admin::class, 'buildings_id');
    }

    public function rooms(): HasMany
    {
        return $this->hasMany(Room::class, 'buildings_id');
    }
}