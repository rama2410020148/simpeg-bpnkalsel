<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Usulan extends Model {
    protected $table='usulan'; protected $primaryKey='id_usulan';
    protected $fillable=['no_usulan','id_pengguna','id_jenis_usulan','id_kantah','tanggal_pengajuan','keterangan_pengaju','status','catatan_kantah','catatan_kanwil','tanggal_verif_kantah','tanggal_verif_kanwil','id_verifikator_kantah','id_verifikator_kanwil'];
    protected $casts=['tanggal_pengajuan'=>'datetime','tanggal_verif_kantah'=>'datetime','tanggal_verif_kanwil'=>'datetime'];
    const STATUS_DRAFT='draft'; const STATUS_MENUNGGU_KANTAH='menunggu_kantah';
    const STATUS_PERBAIKAN_KANTAH='perbaikan_kantah'; const STATUS_DISETUJUI_KANTAH='disetujui_kantah';
    const STATUS_MENUNGGU_KANWIL='menunggu_kanwil'; const STATUS_PERBAIKAN_KANWIL='perbaikan_kanwil';
    const STATUS_DISETUJUI_KANWIL='disetujui_kanwil'; const STATUS_DITOLAK='ditolak';
    public function getLabelStatusAttribute():string{
        return match($this->status){
            'draft'=>'Draft','menunggu_kantah'=>'Menunggu Verifikasi Kantah',
            'perbaikan_kantah'=>'Perlu Perbaikan (Kantah)','disetujui_kantah'=>'Disetujui Kantah',
            'menunggu_kanwil'=>'Menunggu Verifikasi Kanwil','perbaikan_kanwil'=>'Perlu Perbaikan (Kanwil)',
            'disetujui_kanwil'=>'Disetujui — Siap Kirim ke Pusat','ditolak'=>'Ditolak',default=>ucfirst($this->status),
        };
    }
    public function getKelompokStatusAttribute():string{
        return match(true){
            in_array($this->status,['draft','menunggu_kantah','disetujui_kantah','menunggu_kanwil'])=>'Pending',
            in_array($this->status,['perbaikan_kantah','perbaikan_kanwil'])=>'Revisi',
            $this->status==='disetujui_kanwil'=>'Diterima',
            $this->status==='ditolak'=>'Ditolak',default=>'-',
        };
    }
    public static function generateNoUsulan():string{
        $tahun=now()->format('Y'); $bulan=now()->format('m');
        $urutan=self::whereYear('tanggal_pengajuan',$tahun)->whereMonth('tanggal_pengajuan',now()->month)->count()+1;
        return "USL-{$tahun}-{$bulan}-".str_pad($urutan,5,'0',STR_PAD_LEFT);
    }
    public function pengguna(){return $this->belongsTo(Pengguna::class,'id_pengguna','id_pengguna');}
    public function kantah(){return $this->belongsTo(Kantah::class,'id_kantah','id_kantah');}
    public function jenisUsulan(){return $this->belongsTo(JenisUsulan::class,'id_jenis_usulan','id_jenis_usulan');}
    public function berkas(){return $this->hasMany(BerkasUsulan::class,'id_usulan','id_usulan');}
    public function verifikatorKantah(){return $this->belongsTo(Pengguna::class,'id_verifikator_kantah','id_pengguna');}
    public function verifikatorKanwil(){return $this->belongsTo(Pengguna::class,'id_verifikator_kanwil','id_pengguna');}
}
