<?php
namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
class Pengguna extends Authenticatable {
    use Notifiable;
    protected $table='pengguna'; protected $primaryKey='id_pengguna';
    protected $fillable=['nip','nama_lengkap','email','password','role','id_kantah','jabatan','pangkat','golongan','status_aktif'];
    protected $hidden=['password','remember_token'];
    protected $casts=['password'=>'hashed','status_aktif'=>'boolean'];
    public function kantah(){return $this->belongsTo(Kantah::class,'id_kantah','id_kantah');}
    public function usulan(){return $this->hasMany(Usulan::class,'id_pengguna','id_pengguna');}
    public function notifikasi(){return $this->hasMany(Notifikasi::class,'id_pengguna','id_pengguna');}
    public function isPegawai(){return $this->role==='pegawai';}
    public function isAdminKantah(){return $this->role==='admin_kantah';}
    public function isAdminKanwil(){return $this->role==='admin_kanwil';}
}
