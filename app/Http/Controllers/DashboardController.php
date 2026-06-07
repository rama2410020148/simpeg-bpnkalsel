<?php
namespace App\Http\Controllers;
use App\Models\Usulan; use App\Models\Notifikasi;
use Illuminate\Support\Facades\Auth; use Illuminate\Support\Facades\DB;
class DashboardController extends Controller {
    public function index(){
        $user=Auth::user();
        $notif = Notifikasi::where(
            'id_pengguna',
            $user->id_pengguna
        )
        ->where('status_baca', 0)
        ->latest('created_at')
        ->take(10)
        ->get();
        if($user->isPegawai()) return $this->dashboardPegawai($user,$notif);
        if($user->isAdminKantah()) return $this->dashboardAdminKantah($user,$notif);
        return $this->dashboardAdminKanwil($user,$notif);
    }
    private function dashboardPegawai($user,$notif){
        $stats=Usulan::where('id_pengguna',$user->id_pengguna)->selectRaw("COUNT(*) AS total,SUM(status='menunggu_kantah') AS menunggu,SUM(status IN('perbaikan_kantah','perbaikan_kanwil')) AS revisi,SUM(status='disetujui_kanwil') AS disetujui")->first();
        $usulanTerbaru = Usulan::with('jenisUsulan')
        ->where('id_pengguna',$user->id_pengguna)
        ->latest('tanggal_pengajuan')
        ->take(5)
        ->get();
        return view('dashboard.pegawai',compact('user','stats','usulanTerbaru','notif'));
    }
    private function dashboardAdminKantah($user,$notif){
        $stats=Usulan::where('id_kantah',$user->id_kantah)->selectRaw("COUNT(*) AS total,SUM(status='menunggu_kantah') AS menunggu,SUM(status IN('perbaikan_kantah','perbaikan_kanwil')) AS revisi,SUM(status='disetujui_kanwil') AS disetujui")->first();
        $usulanMasuk = Usulan::with([
            'pengguna',
            'jenisUsulan'
        ])
        ->withCount('berkas')
        ->where('id_kantah',$user->id_kantah)
        ->where('status','menunggu_kantah')
        ->latest('tanggal_pengajuan')
        ->take(5)
        ->get();
        return view('dashboard.admin_kantah',compact('user','stats','usulanMasuk','notif'));
    }
    private function dashboardAdminKanwil($user,$notif){
        $stats=Usulan::selectRaw("COUNT(*) AS total,SUM(status NOT IN('draft')) AS total_masuk,SUM(status='menunggu_kanwil') AS menunggu,SUM(status IN('perbaikan_kantah','perbaikan_kanwil')) AS revisi,SUM(status='disetujui_kanwil') AS disetujui,SUM(status='ditolak') AS ditolak")->first();
        $rekapKantah=DB::table('v_rekap_usulan_per_kantah')->orderByDesc('total_usulan')->take(5)->get();
        $rekapJenis=DB::table('v_rekap_usulan_per_jenis')->orderByDesc('total_usulan')->get();
        $usulanTerbaru=Usulan::with(['pengguna','jenisUsulan','kantah'])->where('status','menunggu_kanwil')->orderByDesc('tanggal_pengajuan')->take(5)->get();
        return view('dashboard.admin_kanwil',compact('user','stats','rekapKantah','rekapJenis','usulanTerbaru','notif'));
    }
}
