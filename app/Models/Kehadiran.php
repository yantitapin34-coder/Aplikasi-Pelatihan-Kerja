<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['pertemuan_id', 'peserta_pelatihan_id', 'status'])]
class Kehadiran extends Model
{
    use HasFactory;

    protected $table = 'kehadirans';

    public function pertemuan(): BelongsTo
    {
        return $this->belongsTo(Pertemuan::class);
    }

    public function pesertaPelatihan(): BelongsTo
    {
        return $this->belongsTo(PesertaPelatihan::class);
    }
}
