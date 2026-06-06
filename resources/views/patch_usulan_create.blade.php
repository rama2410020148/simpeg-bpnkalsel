{{--
  PATCH untuk resources/views/usulan/create.blade.php
  Tambahkan kode berikut SETELAH @section('content')
  dan SEBELUM row justify-content-center yang sudah ada.
  Gantikan juga section jenis_usulan select dengan versi yang punya data-attribute
  sehingga bisa dicek via API.
--}}

{{-- ── Banner info periode aktif ── --}}
<div id="bannerPeriode" class="alert alert-success border-0 shadow-sm mb-3" style="display:none;">
  <div class="d-flex align-items-start gap-2">
    <i class="bi bi-calendar-check-fill fs-5 mt-1 text-success"></i>
    <div>
      <strong class="d-block" id="bannerJudul"></strong>
      <span id="bannerTutup" class="small"></span>
      <span id="bannerKantah" class="small d-block text-muted"></span>
    </div>
  </div>
</div>

<div id="bannerTutupPeriode" class="alert alert-danger border-0 shadow-sm mb-3" style="display:none;">
  <div class="d-flex align-items-center gap-2">
    <i class="bi bi-lock-fill text-danger"></i>
    <div>
      <strong>Pengajuan Tidak Tersedia</strong>
      <p class="mb-0 small" id="pesanTutup">
        Belum ada periode pengajuan yang dibuka oleh Admin Kanwil untuk jenis usulan ini.
        Pantau notifikasi untuk mengetahui pembukaan periode.
      </p>
    </div>
  </div>
</div>

{{-- ── Tombol submit dikunci jika tidak ada periode ── --}}
{{-- Ganti tombol "Ajukan Usulan" yang sudah ada dengan ini: --}}
<button type="submit" id="btnAjukan" class="btn btn-primary" disabled>
  <i class="bi bi-send me-1"></i>Ajukan Usulan
</button>
<div id="infoLock" class="text-muted small mt-2">
  <i class="bi bi-info-circle me-1"></i>
  Pilih jenis usulan terlebih dahulu untuk memeriksa ketersediaan periode.
</div>

{{-- ── Script cek periode via API ── --}}
@push('scripts')
<script>
const jenisSelect = document.getElementById('jenisSelect');
const btnAjukan   = document.getElementById('btnAjukan');
const infoLock    = document.getElementById('infoLock');
const bannerOk    = document.getElementById('bannerPeriode');
const bannerNo    = document.getElementById('bannerTutupPeriode');
const pesanTutup  = document.getElementById('pesanTutup');
const bannerJudul = document.getElementById('bannerJudul');
const bannerTutup = document.getElementById('bannerTutup');
const bannerKantah= document.getElementById('bannerKantah');

jenisSelect.addEventListener('change', async function () {
  const id = this.value;
  bannerOk.style.display = 'none';
  bannerNo.style.display = 'none';
  btnAjukan.disabled = true;
  infoLock.style.display = '';

  if (!id) return;

  try {
    const res  = await fetch(`/api/periode-aktif/${id}`);
    const data = await res.json();

    if (data.aktif) {
      bannerJudul.textContent = '📋 ' + data.judul;
      bannerTutup.textContent = '⏳ Batas pengajuan: ' + data.tanggal_tutup
                                + (data.sisa_hari !== null
                                   ? ` (${data.sisa_hari} hari lagi)` : '');
      bannerKantah.textContent = data.batas_kantah
        ? 'Batas verifikasi Kantah: ' + data.batas_kantah : '';
      bannerOk.style.display = '';
      btnAjukan.disabled = false;
      infoLock.style.display = 'none';
    } else {
      pesanTutup.textContent = data.pesan;
      bannerNo.style.display = '';
      infoLock.style.display = 'none';
    }
  } catch (e) {
    console.error('Gagal cek periode:', e);
  }
});
</script>
@endpush
