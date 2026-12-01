<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nama', 'kota', 'alamat', 'telepon', 'email'])]
class Toko extends Model
{
    use HasFactory;

    public function karyawans(): HasMany
    {
        return $this->hasMany(Karyawan::class);
    }
}
