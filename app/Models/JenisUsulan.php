<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class JenisUsulan extends Model {
    protected $table='jenis_usulan'; protected $primaryKey='id_jenis_usulan'; public $timestamps=false;
    protected $fillable=['nama_jenis','kode_jenis','deskripsi','persyaratan','status_aktif'];
    public function usulan(){return $this->hasMany(Usulan::class,'id_jenis_usulan','id_jenis_usulan');}
    public function getPersyaratanArrayAttribute():array{
        if(!$this->persyaratan) return [];
        return array_map('trim',explode(';',$this->persyaratan));
    }
}
