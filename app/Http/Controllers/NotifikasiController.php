<?php
namespace App\Http\Controllers;
use App\Models\Notifikasi; use Illuminate\Support\Facades\Auth;
class NotifikasiController extends Controller {
    public function index()
    {
        $notifikasi = Notifikasi::where('id_pengguna', Auth::user()->id_pengguna)
            ->with('usulan')
            ->orderBy('status_baca', 'asc') // belum dibaca di atas
            ->orderByDesc('created_at')     // terbaru di atas
            ->paginate(20);

        return view('notifikasi.index', compact('notifikasi'));
    }
    public function tandaiBaca(Notifikasi $notifikasi){$notifikasi->update(['status_baca'=>1]);return back();}
    public function tandaiSemuaBaca(){
        Notifikasi::where('id_pengguna',Auth::user()->id_pengguna)->where('status_baca',0)->update(['status_baca'=>1]);
        return back()->with('success','Semua notifikasi ditandai telah dibaca.');
    }
    public function count(){
        return response()->json(['count'=>Notifikasi::where('id_pengguna',Auth::user()->id_pengguna)->where('status_baca',0)->count()]);
    }
}
