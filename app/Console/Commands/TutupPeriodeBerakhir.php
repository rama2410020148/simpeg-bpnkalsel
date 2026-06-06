<?php
namespace App\Console\Commands;

use App\Models\PeriodeKegiatan;
use App\Models\Pengguna;
use App\Models\Notifikasi;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class TutupPeriodeBerakhir extends Command
{
    protected $signature   = 'periode:tutup';
    protected $description = 'Menutup periode kegiatan yang sudah melewati tanggal tutup dan mengirim notifikasi penutupan';

    public function handle(): int
    {
        $periodeHabisMasa = PeriodeKegiatan::sudahBerakhir()
            ->with('jenisUsulan')
            ->get();

        if ($periodeHabisMasa->isEmpty()) {
            $this->info('[periode:tutup] Tidak ada periode yang perlu ditutup.');
            return Command::SUCCESS;
        }

        foreach ($periodeHabisMasa as $periode) {
            DB::transaction(function () use ($periode) {
                $periode->update(['status' => 'ditutup']);

                // Kirim notifikasi penutupan ke semua pengguna aktif
                $semuaPengguna = Pengguna::where('status_aktif', 1)->get();

                $notifikasi = $semuaPengguna->map(fn($p) => [
                    'id_pengguna' => $p->id_pengguna,
                    'id_usulan'   => null,
                    'judul'       => "Periode Ditutup: {$periode->jenisUsulan->nama_jenis}",
                    'pesan'       => "Periode pengajuan \"{$periode->judul}\" untuk kegiatan "
                                     . "{$periode->jenisUsulan->nama_jenis} telah DITUTUP secara otomatis. "
                                     . "Tanggal penutupan: "
                                     . $periode->tanggal_tutup->format('d M Y H:i') . " WIB.",
                    'status_baca' => 0,
                    'created_at'  => now(),
                ])->toArray();

                foreach (array_chunk($notifikasi, 100) as $chunk) {
                    Notifikasi::insert($chunk);
                }
            });

            $this->info("[periode:tutup] Periode \"{$periode->judul}\" berhasil ditutup.");
        }

        $this->info("[periode:tutup] Total {$periodeHabisMasa->count()} periode ditutup.");
        return Command::SUCCESS;
    }
}
