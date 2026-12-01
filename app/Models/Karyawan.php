<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['toko_id', 'nama', 'nip', 'email', 'telepon', 'jabatan', 'gaji', 'tanggal_masuk'])]
class Karyawan extends Model
{
    use HasFactory;

    public function toko(): BelongsTo
    {
        return $this->belongsTo(Toko::class);
    }
}
