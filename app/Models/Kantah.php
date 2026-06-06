<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Kantah extends Model {
    protected $table='kantah'; protected $primaryKey='id_kantah'; public $timestamps=false;
    protected $fillable=['nama_kantah','kode_kantah','alamat','kabupaten_kota','telepon'];
    public function pengguna(){return $this->hasMany(Pengguna::class,'id_kantah','id_kantah');}
    public function usulan(){return $this->hasMany(Usulan::class,'id_kantah','id_kantah');}
}
