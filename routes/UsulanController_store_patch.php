<?php
/**
 * PATCH untuk UsulanController.php — method store()
 *
 * Tambahkan validasi periode aktif SEBELUM menyimpan usulan.
 * Ganti method store() yang lama dengan versi ini.
 */

use App\Models\PeriodeKegiatan; // tambahkan di bagian use atas controller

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
