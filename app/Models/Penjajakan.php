<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['nama_perusahaan', 'bidang_usaha', 'alamat', 'nama_kontak', 'no_hp', 'tanggal_penjajakan', 'cara_tahu', 'lowongan', 'catatan', 'petugas_id'])]
class Penjajakan extends Model
{
    protected $table = 'penjajakans';

    public const CARA = ['Survei Lapangan', 'Surat atau Undangan', 'Rujukan Alumni', 'Rapat Penempatan', 'Datang Langsung', 'Lainnya'];

    protected function casts(): array
    {
        return ['tanggal_penjajakan' => 'date'];
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }
}
