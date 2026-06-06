<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request; use Illuminate\Support\Facades\DB;
class LaporanController extends Controller {
    public function pegawai(Request $request){
        $data=DB::table('v_lap_daftar_pegawai')->when($request->filled('kantah'),fn($q)=>$q->where('nama_satuan_kerja','LIKE','%'.$request->kantah.'%'))->when($request->filled('status'),fn($q)=>$q->where('status_aktif',$request->status))->when($request->filled('role'),fn($q)=>$q->where('peran_sistem',$request->role))->paginate(20);
        return view('laporan.pegawai',compact('data'));
    }
    public function statusPengajuan(Request $request){
        $data=DB::table('v_lap_status_pengajuan')->when($request->filled('kelompok'),fn($q)=>$q->where('kelompok_status',$request->kelompok))->when($request->filled('kantah'),fn($q)=>$q->where('nama_kantah','LIKE','%'.$request->kantah.'%'))->when($request->filled('jenis'),fn($q)=>$q->where('kode_jenis',$request->jenis))->orderByDesc('tanggal_pengajuan')->paginate(20);
        $ringkasan=DB::table('v_lap_status_pengajuan')->selectRaw('kelompok_status,COUNT(*) AS jumlah')->groupBy('kelompok_status')->pluck('jumlah','kelompok_status');
        return view('laporan.status_pengajuan',compact('data','ringkasan'));
    }
    public function berkasPerPeriode(Request $request){
        $tahun=$request->get('tahun',now()->year);
        $data=DB::table('v_lap_berkas_masuk_per_periode')->where('tahun',$tahun)->when($request->filled('kantah'),fn($q)=>$q->where('nama_kantah','LIKE','%'.$request->kantah.'%'))->selectRaw('periode,nama_bulan,bulan_angka,SUM(jumlah_masuk) AS total_masuk,SUM(jumlah_disetujui) AS total_disetujui,SUM(jumlah_revisi) AS total_revisi,SUM(jumlah_ditolak) AS total_ditolak')->groupBy('periode','nama_bulan','bulan_angka')->orderBy('bulan_angka')->get();
        $tahunOptions=DB::table('usulan')->selectRaw('YEAR(tanggal_pengajuan) AS tahun')->distinct()->orderByDesc('tahun')->pluck('tahun');
        return view('laporan.berkas_per_periode',compact('data','tahun','tahunOptions'));
    }
    public function disetujuiPerKegiatan(Request $request){
        $data=DB::table('v_lap_usulan_disetujui_per_kegiatan')->when($request->filled('kode_jenis'),fn($q)=>$q->where('kode_jenis',$request->kode_jenis))->when($request->filled('kantah'),fn($q)=>$q->where('nama_kantah','LIKE','%'.$request->kantah.'%'))->when($request->filled('tahun'),fn($q)=>$q->whereYear('tanggal_disetujui',$request->tahun))->orderBy('kegiatan')->paginate(20);
        $rekap=DB::table('v_lap_usulan_disetujui_per_kegiatan')->selectRaw('kegiatan,COUNT(*) AS jumlah')->groupBy('kegiatan')->orderByDesc('jumlah')->get();
        return view('laporan.disetujui_per_kegiatan',compact('data','rekap'));
    }
    public function kinerjaKantah(){
        $data=DB::table('v_lap_monitoring_kinerja_kantah')->get();
        $total=(object)['total_usulan'=>$data->sum('total_usulan'),'usulan_disetujui'=>$data->sum('usulan_disetujui'),'usulan_revisi'=>$data->sum('usulan_revisi'),'usulan_ditolak'=>$data->sum('usulan_ditolak'),'pegawai_aktif'=>$data->sum('total_pegawai_aktif')];
        return view('laporan.kinerja_kantah',compact('data','total'));
    }
    public function durasiPenyelesaian(Request $request){
        $data=DB::table('v_lap_durasi_penyelesaian')->when($request->filled('kantah'),fn($q)=>$q->where('nama_kantah','LIKE','%'.$request->kantah.'%'))->when($request->filled('kategori'),fn($q)=>$q->where('kategori_kecepatan',$request->kategori))->orderByDesc('durasi_total_hari')->paginate(20);
        $ringkasanKategori=DB::table('v_lap_durasi_penyelesaian')->where('label_penyelesaian','LIKE','%Selesai%')->selectRaw('kategori_kecepatan,COUNT(*) AS jumlah')->groupBy('kategori_kecepatan')->pluck('jumlah','kategori_kecepatan');
        $rataRataPerKantah=DB::table('v_lap_durasi_penyelesaian')->where('label_penyelesaian','LIKE','%Selesai%')->selectRaw('nama_kantah,ROUND(AVG(durasi_total_hari),1) AS rata_total,ROUND(AVG(durasi_tahap_kantah_hari),1) AS rata_kantah,ROUND(AVG(durasi_tahap_kanwil_hari),1) AS rata_kanwil')->groupBy('nama_kantah')->orderBy('rata_total')->get();
        return view('laporan.durasi_penyelesaian',compact('data','ringkasanKategori','rataRataPerKantah'));
    }
}
