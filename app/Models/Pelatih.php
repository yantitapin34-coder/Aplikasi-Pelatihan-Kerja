<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nama', 'bidang_keahlian', 'no_hp', 'asal', 'nama_lembaga'])]
class Pelatih extends Model
{
    use HasFactory;

    protected $table = 'pelatihs';

    public const ASAL = ['Instruktur Dinas', 'Lembaga atau Perusahaan', 'Tenaga Ahli'];

    public function pelatihans(): HasMany
    {
        return $this->hasMany(Pelatihan::class, 'pelatih_id');
    }

    /** Contoh: "Instruktur Dinas" atau "Lembaga atau Perusahaan (PT Karya)". */
    public function getAsalLengkapAttribute(): string
    {
        return $this->nama_lembaga ? $this->asal.' ('.$this->nama_lembaga.')' : $this->asal;
    }
}
