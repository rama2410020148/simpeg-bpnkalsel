<?php
namespace App\Http\Controllers;
use App\Models\{Usulan,BerkasUsulan,JenisUsulan,Notifikasi,Pengguna};
use App\Models\PeriodeKegiatan;
use Illuminate\Http\Request; use Illuminate\Support\Facades\{Auth,DB,Storage};
class UsulanController extends Controller {
    public function index(Request $request){
        $user=Auth::user(); $query=Usulan::with(['pengguna','jenisUsulan','kantah']);
        if($user->isPegawai()) $query->where('id_pengguna',$user->id_pengguna);
        elseif($user->isAdminKantah()) $query->where('id_kantah',$user->id_kantah);
        if($request->filled('status')) $query->where('status',$request->status);
        if($request->filled('jenis'))  $query->where('id_jenis_usulan',$request->jenis);
        if($request->filled('q')){$q=$request->q;$query->where(fn($s)=>$s->whereHas('pengguna',fn($p)=>$p->where('nama_lengkap','LIKE',"%$q%")->orWhere('nip','LIKE',"%$q%"))->orWhere('no_usulan','LIKE',"%$q%"));}
        $usulan=$query->orderByDesc('tanggal_pengajuan')->paginate(15);
        $jenisOptions=JenisUsulan::where('status_aktif',1)->get();
        return view('usulan.index',compact('usulan','jenisOptions','user'));
    }
    public function create(){
        $jenis=JenisUsulan::where('status_aktif',1)->get();
        return view('usulan.create',compact('jenis'));
    }
    public function store(Request $request)
{
    $request->validate([
        'id_jenis_usulan'    => 'required|exists:jenis_usulan,id_jenis_usulan',
        'keterangan_pengaju' => 'nullable|string|max:2000',
        'berkas.*'           => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
    ]);

    $user = Auth::user();

    // ── CEK PERIODE AKTIF ─────────────────────────────────────
    $periode = PeriodeKegiatan::getPeriodeAktif((int) $request->id_jenis_usulan);

    if (!$periode) {
        return back()
            ->withInput()
            ->with('error',
                'Pengajuan tidak dapat dilakukan. '
                . 'Belum ada periode kegiatan yang dibuka oleh Admin Kanwil '
                . 'untuk jenis usulan ini. Pantau notifikasi untuk informasi pembukaan periode.');
    }
    // ─────────────────────────────────────────────────────────

    DB::transaction(function () use ($request, $user, $periode) {
        $usulan = Usulan::create([
            'no_usulan'          => Usulan::generateNoUsulan(),
            'id_pengguna'        => $user->id_pengguna,
            'id_jenis_usulan'    => $request->id_jenis_usulan,
            'id_kantah'          => $user->id_kantah,
            'tanggal_pengajuan'  => now(),
            'keterangan_pengaju' => $request->keterangan_pengaju,
            'status'             => Usulan::STATUS_MENUNGGU_KANTAH,
        ]);

        if ($request->hasFile('berkas')) {
            foreach ($request->file('berkas') as $idx => $file) {
                $namaLabel = $request->nama_berkas[$idx] ?? $file->getClientOriginalName();
                $path = $file->store("usulan/{$usulan->id_usulan}", 'public');
                BerkasUsulan::create([
                    'id_usulan'      => $usulan->id_usulan,
                    'nama_berkas'    => $namaLabel,
                    'path_file'      => $path,
                    'nama_file_asli' => $file->getClientOriginalName(),
                    'jenis_file'     => $file->getClientOriginalExtension(),
                    'ukuran_file'    => (int) ($file->getSize() / 1024),
                    'uploaded_at'    => now(),
                ]);
            }
        }

        // Notifikasi ke Admin Kantah
        foreach (Pengguna::where('role','admin_kantah')
                         ->where('id_kantah', $user->id_kantah)->get() as $admin) {
            Notifikasi::create([
                'id_pengguna' => $admin->id_pengguna,
                'id_usulan'   => $usulan->id_usulan,
                'judul'       => 'Usulan Baru Masuk',
                'pesan'       => "Terdapat usulan baru dari {$user->nama_lengkap}: "
                                 . "{$usulan->no_usulan} ({$usulan->jenisUsulan->nama_jenis}). "
                                 . "Periode: {$periode->judul}."
                                 . ($periode->batas_kantah
                                    ? " Batas verifikasi Kantah: "
                                      . $periode->batas_kantah->format('d M Y H:i').'.'
                                    : ''),
                'status_baca' => 0,
                'created_at'  => now(),
            ]);
        }
    });

    return redirect()->route('usulan.index')
        ->with('success', 'Usulan berhasil diajukan.');
    }
    public function show(Usulan $usulan){
        $usulan->load(['pengguna','jenisUsulan','kantah','berkas','verifikatorKantah','verifikatorKanwil']);
        return view('usulan.show',compact('usulan'));
    }
    public function destroyBerkas(BerkasUsulan $berkas){
        Storage::disk('public')->delete($berkas->path_file); $berkas->delete();
        return back()->with('success','Berkas berhasil dihapus.');
    }
}
