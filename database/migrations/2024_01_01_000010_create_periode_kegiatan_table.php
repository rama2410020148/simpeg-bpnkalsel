<?php
/**
 * MIGRATION: create_periode_kegiatan_table
 * Jalankan: php artisan migrate
 * Atau buat tabel langsung via phpMyAdmin menggunakan SQL di bawah.
 *
 * ── SQL LANGSUNG (phpMyAdmin) ────────────────────────────────
 *
 * CREATE TABLE `periode_kegiatan` (
 *   `id_periode`        INT(11)       NOT NULL AUTO_INCREMENT,
 *   `id_jenis_usulan`   INT(11)       NOT NULL,
 *   `judul`             VARCHAR(200)  NOT NULL,
 *   `deskripsi`         TEXT              NULL,
 *   `tanggal_buka`      DATETIME      NOT NULL,
 *   `tanggal_tutup`     DATETIME      NOT NULL,
 *   `batas_kantah`      DATETIME          NULL COMMENT 'Batas verifikasi Kantah (opsional)',
 *   `status`            ENUM('draft','aktif','ditutup') NOT NULL DEFAULT 'draft',
 *   `notif_terkirim`    TINYINT(1)    NOT NULL DEFAULT 0,
 *   `created_by`        INT(11)       NOT NULL,
 *   `created_at`        DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
 *   `updated_at`        DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 *   PRIMARY KEY (`id_periode`),
 *   INDEX `idx_status`         (`status`),
 *   INDEX `idx_jenis_usulan`   (`id_jenis_usulan`),
 *   INDEX `idx_tanggal_buka`   (`tanggal_buka`),
 *   INDEX `idx_tanggal_tutup`  (`tanggal_tutup`),
 *   CONSTRAINT `fk_periode_jenis`
 *     FOREIGN KEY (`id_jenis_usulan`) REFERENCES `jenis_usulan`(`id_jenis_usulan`)
 *     ON UPDATE CASCADE ON DELETE RESTRICT,
 *   CONSTRAINT `fk_periode_creator`
 *     FOREIGN KEY (`created_by`) REFERENCES `pengguna`(`id_pengguna`)
 *     ON UPDATE CASCADE ON DELETE RESTRICT
 * ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('periode_kegiatan', function (Blueprint $table) {
            $table->increments('id_periode');
            $table->integer('id_jenis_usulan');
            $table->string('judul', 200);
            $table->text('deskripsi')->nullable();
            $table->dateTime('tanggal_buka');
            $table->dateTime('tanggal_tutup');
            $table->dateTime('batas_kantah')->nullable()
                  ->comment('Batas waktu verifikasi Kantah (opsional)');
            $table->enum('status', ['draft', 'aktif', 'ditutup'])->default('draft');
            $table->tinyInteger('notif_terkirim')->default(0)
                  ->comment('0=belum, 1=sudah dikirim ke semua user');
            $table->integer('created_by');
            $table->timestamps();

            $table->index('status');
            $table->index('id_jenis_usulan');
            $table->index('tanggal_buka');
            $table->index('tanggal_tutup');

            $table->foreign('id_jenis_usulan', 'fk_periode_jenis')
                  ->references('id_jenis_usulan')->on('jenis_usulan')
                  ->onUpdate('cascade')->onDelete('restrict');

            $table->foreign('created_by', 'fk_periode_creator')
                  ->references('id_pengguna')->on('pengguna')
                  ->onUpdate('cascade')->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('periode_kegiatan');
    }
};
