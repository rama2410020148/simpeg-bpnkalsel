<?php
namespace App\Console\Commands;

use App\Models\PeriodeKegiatan;
use App\Models\Pengguna;
use App\Models\Notifikasi;
use Illuminate\Console\Command;

class IngatkanBatasKantah extends Command
{
    protected $signature   = 'periode:ingatkan-kantah';
    protected $description = 'Mengirim pengingat ke Admin Kantah yang mendekati batas waktu verifikasi';

    public function handle(): int
    {
        // Cari periode aktif yang batas_kantah-nya dalam 24 jam ke depan
        $periodeMenujuBatas = PeriodeKegiatan::aktifSekarang()
            ->whereNotNull('batas_kantah')
            ->where('batas_kantah', '>', now())
            ->where('batas_kantah', '<=', now()->addHours(24))
            ->with('jenisUsulan')
            ->get();

        if ($periodeMenujuBatas->isEmpty()) {
            $this->info('[periode:ingatkan-kantah] Tidak ada pengingat yang perlu dikirim.');
            return Command::SUCCESS;
        }

        foreach ($periodeMenujuBatas as $periode) {
            $adminKantahList = Pengguna::where('role', 'admin_kantah')
                ->where('status_aktif', 1)
                ->get();

            // Hitung usulan yang masih menunggu verifikasi Kantah
            $menunggu = \App\Models\Usulan::where('id_jenis_usulan', $periode->id_jenis_usulan)
                ->where('status', 'menunggu_kantah')
                ->whereBetween('tanggal_pengajuan', [
                    $periode->tanggal_buka,
                    $periode->tanggal_tutup,
                ])->count();

            if ($menunggu === 0) {
                $this->info("[periode:ingatkan-kantah] Tidak ada usulan pending untuk {$periode->judul}.");
                continue;
            }

            $notifikasi = $adminKantahList->map(fn($admin) => [
                'id_pengguna' => $admin->id_pengguna,
                'id_usulan'   => null,
                'judul'       => "⚠️ Pengingat: Batas Verifikasi Kantah Hampir Tiba",
                'pesan'       => "Batas waktu verifikasi Kantah untuk periode \"{$periode->judul}\" "
                                 . "({$periode->jenisUsulan->nama_jenis}) adalah "
                                 . $periode->batas_kantah->format('d M Y H:i') . " WIB. "
                                 . "Masih ada {$menunggu} usulan yang menunggu verifikasi Anda. "
                                 . "Segera lakukan verifikasi sebelum batas waktu.",
                'status_baca' => 0,
                'created_at'  => now(),
            ])->toArray();

            foreach (array_chunk($notifikasi, 100) as $chunk) {
                Notifikasi::insert($chunk);
            }

            $this->info("[periode:ingatkan-kantah] Pengingat dikirim ke {$adminKantahList->count()} Admin Kantah untuk \"{$periode->judul}\".");
        }

        return Command::SUCCESS;
    }
}
