<?php
namespace App\Http\Controllers;

use App\Models\PeriodeKegiatan;
use App\Models\JenisUsulan;
use App\Models\Pengguna;
use App\Models\Notifikasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PeriodeKegiatanController extends Controller
{
    // ── Daftar semua periode ──────────────────────────────────
    public function index(Request $request)
    {
        $query = PeriodeKegiatan::with(['jenisUsulan', 'pembuat'])
            ->orderByDesc('tanggal_buka');

        if ($request->filled('status'))
            $query->where('status', $request->status);
        if ($request->filled('jenis'))
            $query->where('id_jenis_usulan', $request->jenis);

        $periodeList = $query->paginate(15)->withQueryString();
        $jenisOptions = JenisUsulan::where('status_aktif', 1)->get();

        // Otomatis tutup periode yang sudah melewati batas waktu
        PeriodeKegiatan::sudahBerakhir()->update(['status' => 'ditutup']);

        return view('periode_kegiatan.index',
            compact('periodeList', 'jenisOptions'));
    }

    // ── Form buat periode baru ────────────────────────────────
    public function create()
    {
        $jenisOptions = JenisUsulan::where('status_aktif', 1)->get();
        return view('periode_kegiatan.create', compact('jenisOptions'));
    }

    // ── Simpan periode baru (status draft) ───────────────────
    public function store(Request $request)
    {
        $request->validate([
            'id_jenis_usulan' => 'required|exists:jenis_usulan,id_jenis_usulan',
            'judul'           => 'required|string|max:200',
            'deskripsi'       => 'nullable|string|max:2000',
            'tanggal_buka'    => 'required|date|after_or_equal:today',
            'tanggal_tutup'   => 'required|date|after:tanggal_buka',
            'batas_kantah'    => 'nullable|date|after:tanggal_buka|before:tanggal_tutup',
        ], [
            'tanggal_buka.after_or_equal' => 'Tanggal buka tidak boleh sebelum hari ini.',
            'tanggal_tutup.after'         => 'Tanggal tutup harus setelah tanggal buka.',
            'batas_kantah.after'          => 'Batas verifikasi Kantah harus setelah tanggal buka.',
            'batas_kantah.before'         => 'Batas verifikasi Kantah harus sebelum tanggal tutup.',
        ]);

        PeriodeKegiatan::create([
            'id_jenis_usulan' => $request->id_jenis_usulan,
            'judul'           => $request->judul,
            'deskripsi'       => $request->deskripsi,
            'tanggal_buka'    => $request->tanggal_buka,
            'tanggal_tutup'   => $request->tanggal_tutup,
            'batas_kantah'    => $request->batas_kantah,
            'status'          => 'draft',
            'notif_terkirim'  => 0,
            'created_by'      => Auth::user()->id_pengguna,
        ]);

        return redirect()->route('periode.index')
            ->with('success', 'Periode kegiatan berhasil dibuat sebagai Draft.');
    }

    // ── Detail periode ────────────────────────────────────────
    public function show(PeriodeKegiatan $periode)
    {
        $periode->load(['jenisUsulan', 'pembuat']);
        $statistik = [
            'total_usulan'    => DB::table('usulan')
                ->where('id_jenis_usulan', $periode->id_jenis_usulan)
                ->whereBetween('tanggal_pengajuan',
                    [$periode->tanggal_buka, $periode->tanggal_tutup])
                ->count(),
            'disetujui'       => DB::table('usulan')
                ->where('id_jenis_usulan', $periode->id_jenis_usulan)
                ->whereBetween('tanggal_pengajuan',
                    [$periode->tanggal_buka, $periode->tanggal_tutup])
                ->where('status', 'disetujui_kanwil')->count(),
            'dalam_proses'    => DB::table('usulan')
                ->where('id_jenis_usulan', $periode->id_jenis_usulan)
                ->whereBetween('tanggal_pengajuan',
                    [$periode->tanggal_buka, $periode->tanggal_tutup])
                ->whereIn('status', ['menunggu_kantah','disetujui_kantah','menunggu_kanwil'])->count(),
        ];

        return view('periode_kegiatan.show', compact('periode', 'statistik'));
    }

    // ── Form edit ─────────────────────────────────────────────
    public function edit(PeriodeKegiatan $periode)
    {
        if ($periode->status === 'ditutup') {
            return back()->with('error', 'Periode yang sudah ditutup tidak dapat diedit.');
        }
        $jenisOptions = JenisUsulan::where('status_aktif', 1)->get();
        return view('periode_kegiatan.edit', compact('periode', 'jenisOptions'));
    }

    // ── Update periode ────────────────────────────────────────
    public function update(Request $request, PeriodeKegiatan $periode)
    {
        if ($periode->status === 'ditutup') {
            return back()->with('error', 'Periode yang sudah ditutup tidak dapat diubah.');
        }

        $request->validate([
            'judul'        => 'required|string|max:200',
            'deskripsi'    => 'nullable|string|max:2000',
            'tanggal_buka' => 'required|date',
            'tanggal_tutup'=> 'required|date|after:tanggal_buka',
            'batas_kantah' => 'nullable|date|after:tanggal_buka|before:tanggal_tutup',
        ]);

        $periode->update([
            'judul'        => $request->judul,
            'deskripsi'    => $request->deskripsi,
            'tanggal_buka' => $request->tanggal_buka,
            'tanggal_tutup'=> $request->tanggal_tutup,
            'batas_kantah' => $request->batas_kantah,
        ]);

        return redirect()->route('periode.show', $periode)
            ->with('success', 'Data periode kegiatan berhasil diperbarui.');
    }

    // ── AKTIVASI: Buka periode & kirim notifikasi ─────────────
    public function aktifkan(PeriodeKegiatan $periode)
    {
        if ($periode->status !== 'draft') {
            return back()->with('error', 'Hanya periode berstatus Draft yang dapat diaktifkan.');
        }

        // Cek jika sudah ada periode aktif untuk jenis usulan yang sama
        $sudahAda = PeriodeKegiatan::aktifSekarang()
            ->where('id_jenis_usulan', $periode->id_jenis_usulan)
            ->where('id_periode', '!=', $periode->id_periode)
            ->exists();

        if ($sudahAda) {
            return back()->with('error',
                'Sudah ada periode aktif untuk jenis usulan ini. Tutup periode sebelumnya terlebih dahulu.');
        }

        DB::transaction(function () use ($periode) {
        $periode->update([
            'status' => 'aktif',
            'tanggal_buka' => now()
        ]);

        // Kirim notifikasi ke SEMUA pengguna aktif
            $semuaPengguna = Pengguna::where('status_aktif', 1)
            ->whereIn('role', ['admin_kantah', 'pegawai'])
            ->get();

            $notifikasi = $semuaPengguna->map(fn($p) => [
                'id_pengguna' => $p->id_pengguna,
                'id_usulan'   => null,
                'judul'       => "Kegiatan Dibuka: {$periode->jenisUsulan->nama_jenis}",
                'pesan'       => "Admin Kanwil telah membuka periode pengajuan untuk kegiatan "
                                 . "{$periode->jenisUsulan->nama_jenis}. "
                                 . "Judul: {$periode->judul}. "
                                 . "Batas pengajuan: "
                                 . $periode->tanggal_tutup->format('d M Y H:i') . ". "
                                 . ($periode->deskripsi ? $periode->deskripsi : ''),
                'status_baca' => 0,
                'created_at'  => now(),
            ])->toArray();

            // Insert notifikasi dalam batch (efisien)
            foreach (array_chunk($notifikasi, 100) as $chunk) {
                Notifikasi::insert($chunk);
            }

            $periode->update(['notif_terkirim' => 1]);
        });

        return redirect()->route('periode.show', $periode)
            ->with('success',
                "Periode kegiatan berhasil DIAKTIFKAN. Notifikasi telah dikirim ke seluruh "
                . Pengguna::where('status_aktif', 1)->count() . " pengguna.");
    }

    // ── TUTUP periode secara manual ───────────────────────────
    public function tutup(PeriodeKegiatan $periode)
    {
        if ($periode->status !== 'aktif') {
            return back()->with('error', 'Hanya periode aktif yang dapat ditutup.');
        }

        DB::transaction(function () use ($periode) {
            $periode->update(['status' => 'ditutup']);

            // Notifikasi penutupan ke semua pengguna aktif
            $semuaPengguna = Pengguna::where('status_aktif', 1)
            ->whereIn('role', ['admin_kantah', 'pegawai'])
            ->get();

            $notifikasi = $semuaPengguna->map(fn($p) => [
                'id_pengguna' => $p->id_pengguna,
                'id_usulan'   => null,
                'judul'       => "Periode Ditutup: {$periode->jenisUsulan->nama_jenis}",
                'pesan'       => "Periode pengajuan untuk kegiatan {$periode->jenisUsulan->nama_jenis} "
                                 . "({$periode->judul}) telah DITUTUP. "
                                 . "Pengajuan tidak lagi diterima.",
                'status_baca' => 0,
                'created_at'  => now(),
            ])->toArray();

            foreach (array_chunk($notifikasi, 100) as $chunk) {
                Notifikasi::insert($chunk);
            }
        });

        return redirect()->route('periode.show', $periode)
            ->with('success', 'Periode kegiatan berhasil ditutup.');
    }

    // ── Hapus periode (hanya draft) ───────────────────────────
    public function destroy(PeriodeKegiatan $periode)
    {
        if ($periode->status !== 'draft') {
            return back()->with('error',
                'Hanya periode berstatus Draft yang dapat dihapus.');
        }
        $judul = $periode->judul;
        $periode->delete();
        return redirect()->route('periode.index')
            ->with('success', "Periode \"{$judul}\" berhasil dihapus.");
    }

    // ── API: cek periode aktif (dipanggil dari form pengajuan) ─
    public function cekAktif(int $idJenisUsulan)
    {
        $periode = PeriodeKegiatan::getPeriodeAktif($idJenisUsulan);
        if (!$periode) {
            return response()->json([
                'aktif'   => false,
                'pesan'   => 'Tidak ada periode pengajuan yang sedang dibuka untuk jenis usulan ini.',
            ]);
        }
        return response()->json([
            'aktif'          => true,
            'judul'          => $periode->judul,
            'tanggal_tutup'  => $periode->tanggal_tutup->format('d M Y H:i'),
            'sisa_hari'      => $periode->sisa_hari,
            'batas_kantah'   => $periode->batas_kantah?->format('d M Y H:i'),
        ]);
    }

    // ── Rekap usulan per periode (Admin Kanwil) ───────────────
    public function rekapUsulan(Request $request, PeriodeKegiatan $periode)
    {
        $periode->load('jenisUsulan');

        $query = \App\Models\Usulan::with(['pengguna', 'kantah'])
            ->where('id_jenis_usulan', $periode->id_jenis_usulan)
            ->whereBetween('tanggal_pengajuan', [
                $periode->tanggal_buka,
                $periode->tanggal_tutup,
            ]);

        if ($request->filled('status'))
            $query->where('status', $request->status);
        if ($request->filled('kantah'))
            $query->where('id_kantah', $request->kantah);

        $usulanList = $query->orderByDesc('tanggal_pengajuan')->paginate(20)->withQueryString();
        $kantahList = \App\Models\Kantah::orderBy('nama_kantah')->get();

        $statistik = [
            'total'    => $query->toBase()->count(),
            'menunggu' => (clone $query)->whereIn('status', ['menunggu_kantah', 'disetujui_kantah', 'menunggu_kanwil'])->count(),
            'disetujui'=> (clone $query)->where('status', 'disetujui_kanwil')->count(),
            'ditolak'  => (clone $query)->where('status', 'ditolak')->count(),
        ];

        return view('periode_kegiatan.usulan_per_periode',
            compact('periode', 'usulanList', 'kantahList', 'statistik'));
    }
}