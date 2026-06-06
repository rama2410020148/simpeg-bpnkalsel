<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class PeriodeKegiatan extends Model
{
    protected $table      = 'periode_kegiatan';
    protected $primaryKey = 'id_periode';

    protected $fillable = [
        'id_jenis_usulan', 'judul', 'deskripsi',
        'tanggal_buka', 'tanggal_tutup', 'batas_kantah',
        'status', 'notif_terkirim', 'created_by',
    ];

    protected $casts = [
        'tanggal_buka'   => 'datetime',
        'tanggal_tutup'  => 'datetime',
        'batas_kantah'   => 'datetime',
        'notif_terkirim' => 'boolean',
    ];

    // ── Relasi ────────────────────────────────────────────────
    public function jenisUsulan()
    {
        return $this->belongsTo(JenisUsulan::class, 'id_jenis_usulan', 'id_jenis_usulan');
    }

    public function pembuat()
    {
        return $this->belongsTo(Pengguna::class, 'created_by', 'id_pengguna');
    }

    public function usulan()
    {
        return $this->hasMany(Usulan::class, 'id_periode', 'id_periode');
    }

    // ── Accessor: label status ────────────────────────────────
    public function getLabelStatusAttribute(): string
    {
        return match($this->status) {
            'draft'    => 'Draft',
            'aktif'    => 'Aktif / Dibuka',
            'ditutup'  => 'Ditutup',
            default    => ucfirst($this->status),
        };
    }

    // ── Accessor: apakah sedang aktif & dalam batas waktu ────
    public function getSedangAktifAttribute(): bool
    {
        if ($this->status !== 'aktif') return false;
        $now = now();
        return $now->between($this->tanggal_buka, $this->tanggal_tutup);
    }

    // ── Accessor: sisa hari sampai penutupan ─────────────────
    public function getSisaHariAttribute(): int|null
    {
        if (!$this->sedang_aktif) return null;
        return (int) now()->diffInDays($this->tanggal_tutup, false);
    }

    // ── Scope: hanya periode yang sedang aktif & terbuka ─────
    public function scopeAktifSekarang($query)
    {
        return $query->where('status', 'aktif')
                     ->where('tanggal_buka',  '<=', now())
                     ->where('tanggal_tutup', '>=', now());
    }

    // ── Scope: periode yang sudah berakhir tapi belum ditutup
    public function scopeSudahBerakhir($query)
    {
        return $query->where('status', 'aktif')
                     ->where('tanggal_tutup', '<', now());
    }

    // ── Cek apakah jenis usulan tertentu sedang dibuka ───────
    public static function jenisUsulanDibuka(int $idJenisUsulan): bool
    {
        return self::aktifSekarang()
                   ->where('id_jenis_usulan', $idJenisUsulan)
                   ->exists();
    }

    // ── Ambil periode aktif untuk jenis usulan tertentu ──────
    public static function getPeriodeAktif(int $idJenisUsulan): ?self
    {
        return self::aktifSekarang()
                   ->where('id_jenis_usulan', $idJenisUsulan)
                   ->with('jenisUsulan')
                   ->first();
    }
}
