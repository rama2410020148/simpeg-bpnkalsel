<?php
namespace App\Http\Controllers;
use App\Models\{Usulan,Notifikasi,Pengguna};
use Illuminate\Http\Request; use Illuminate\Support\Facades\{Auth,DB};
class VerifikasiController extends Controller {
    public function show(Usulan $usulan){
        $usulan->load(['pengguna','jenisUsulan','kantah','berkas','verifikatorKantah','verifikatorKanwil']);
        return view('usulan.verifikasi',compact('usulan'));
    }
    public function prosesKantah(Request $request,Usulan $usulan){
        $request->validate(['aksi'=>'required|in:setujui,kembalikan,tolak','catatan_kantah'=>'nullable|string|max:2000']);
        $user=Auth::user();
        DB::transaction(function() use($request,$usulan,$user){
            $statusBaru=match($request->aksi){'setujui'=>Usulan::STATUS_MENUNGGU_KANWIL,'kembalikan'=>Usulan::STATUS_PERBAIKAN_KANTAH,'tolak'=>Usulan::STATUS_DITOLAK};
            $usulan->update(['status'=>$statusBaru,'catatan_kantah'=>$request->catatan_kantah,'tanggal_verif_kantah'=>now(),'id_verifikator_kantah'=>$user->id_pengguna]);
            $pesan=match($request->aksi){'setujui'=>"Usulan {$usulan->no_usulan} disetujui Kantah dan diteruskan ke Kanwil.",'kembalikan'=>"Usulan {$usulan->no_usulan} dikembalikan. Catatan: {$request->catatan_kantah}",'tolak'=>"Usulan {$usulan->no_usulan} ditolak. Catatan: {$request->catatan_kantah}"};
            Notifikasi::create(['id_pengguna'=>$usulan->id_pengguna,'id_usulan'=>$usulan->id_usulan,'judul'=>'Pembaruan Status Usulan','pesan'=>$pesan,'status_baca'=>0,'created_at'=>now()]);
            if($request->aksi==='setujui'){foreach(Pengguna::where('role','admin_kanwil')->get() as $admin){Notifikasi::create(['id_pengguna'=>$admin->id_pengguna,'id_usulan'=>$usulan->id_usulan,'judul'=>'Usulan Baru dari Kantah','pesan'=>"Usulan {$usulan->no_usulan} siap diverifikasi.",'status_baca'=>0,'created_at'=>now()]);}}
        });
        return redirect()->route('usulan.index')->with('success','Verifikasi Kantah berhasil diproses.');
    }
    public function prosesKanwil(Request $request,Usulan $usulan){
        $request->validate(['aksi'=>'required|in:setujui,kembalikan,tolak','catatan_kanwil'=>'nullable|string|max:2000']);
        $user=Auth::user();
        DB::transaction(function() use($request,$usulan,$user){
            $statusBaru=match($request->aksi){'setujui'=>Usulan::STATUS_DISETUJUI_KANWIL,'kembalikan'=>Usulan::STATUS_PERBAIKAN_KANWIL,'tolak'=>Usulan::STATUS_DITOLAK};
            $usulan->update(['status'=>$statusBaru,'catatan_kanwil'=>$request->catatan_kanwil,'tanggal_verif_kanwil'=>now(),'id_verifikator_kanwil'=>$user->id_pengguna]);
            $pesan=match($request->aksi){'setujui'=>"Usulan {$usulan->no_usulan} DISETUJUI Kanwil dan siap dikirim ke pusat.",'kembalikan'=>"Usulan {$usulan->no_usulan} dikembalikan Kanwil. Catatan: {$request->catatan_kanwil}",'tolak'=>"Usulan {$usulan->no_usulan} DITOLAK Kanwil. Catatan: {$request->catatan_kanwil}"};
            Notifikasi::create(['id_pengguna'=>$usulan->id_pengguna,'id_usulan'=>$usulan->id_usulan,'judul'=>'Keputusan Akhir Usulan','pesan'=>$pesan,'status_baca'=>0,'created_at'=>now()]);
        });
        return redirect()->route('usulan.index')->with('success','Verifikasi Kanwil berhasil diproses.');
    }
}
