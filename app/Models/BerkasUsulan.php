<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class BerkasUsulan extends Model {
    protected $table='berkas_usulan'; protected $primaryKey='id_berkas'; public $timestamps=false;
    protected $fillable=['id_usulan','nama_berkas','path_file','nama_file_asli','jenis_file','ukuran_file','uploaded_at'];
    public function usulan(){return $this->belongsTo(Usulan::class,'id_usulan','id_usulan');}
    public function getUrlAttribute():string{return asset('storage/'.$this->path_file);}
}
