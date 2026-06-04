<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $table = 'projects';

    protected $fillable = [
        'kode_proyek',
        'nama_proyek',
        'deskripsi',
        'alamat_proyek',
        'nilai_proyek',
        'nilai_diajukan',
        'nilai_disetujui',
        'path_gambar',
        'path_file',
        'status_persetujuan',
        'catatan_persetujuan',
        'tanggal_persetujuan',
        'disetujui_oleh',
        'dibuat_oleh',
        'aktif',
    ];

    protected $casts = [
        'nilai_proyek'       => 'decimal:2',
        'nilai_diajukan'     => 'decimal:2',
        'nilai_disetujui'    => 'decimal:2',
        'tanggal_persetujuan'=> 'datetime',
        'aktif'              => 'boolean',
    ];

    /* ==========================
     |  ACCESSOR URL FILE
     |========================== */

    public function getUrlGambarAttribute()
    {
        return $this->path_gambar
            ? asset('storage/' . $this->path_gambar)
            : null;
    }

    public function getUrlFileAttribute()
    {
        return $this->path_file
            ? asset('storage/' . $this->path_file)
            : null;
    }

    /* ==========================
     |  HELPER STATUS
     |========================== */

    public function sudahDisetujui(): bool
    {
        return $this->status_persetujuan === 'disetujui';
    }

    public function ditolak(): bool
    {
        return $this->status_persetujuan === 'ditolak';
    }

    public function menunggu(): bool
    {
        return $this->status_persetujuan === 'menunggu';
    }
}
