{{--
  resources/views/components/periode-aktif.blade.php
  (Buat folder components jika belum ada)

  CARA PAKAI di dashboard/pegawai.blade.php dan dashboard/admin_kantah.blade.php:
  Tambahkan sebelum row g-3 utama:

  @include('components.periode-aktif')
--}}

@php
  use App\Models\PeriodeKegiatan;
  $periodeAktifList = PeriodeKegiatan::aktifSekarang()
      ->with('jenisUsulan')
      ->orderBy('tanggal_tutup')
      ->get();
@endphp

@if($periodeAktifList->count())
<div class="mb-4">
  <h6 class="fw-semibold mb-2">
    <i class="bi bi-calendar-event text-success me-2"></i>
    Periode Kegiatan Sedang Berlangsung
  </h6>
  <div class="row g-2">
    @foreach($periodeAktifList as $pk)
    <div class="col-md-6">
      <div class="card border-success border-opacity-50 shadow-sm">
        <div class="card-body py-3">
          <div class="d-flex justify-content-between align-items-start">
            <div>
              <span class="badge bg-success mb-1">
                {{ $pk->jenisUsulan->nama_jenis }}
              </span>
              <div class="fw-semibold small">{{ $pk->judul }}</div>
              <div class="text-muted" style="font-size:11px;">
                <i class="bi bi-door-closed me-1"></i>
                Tutup: {{ $pk->tanggal_tutup->format('d M Y H:i') }} WIB
              </div>
              @if($pk->batas_kantah && auth()->user()->isAdminKantah())
              <div class="text-warning" style="font-size:11px;">
                <i class="bi bi-hourglass-split me-1"></i>
                Batas verifikasi: {{ $pk->batas_kantah->format('d M Y H:i') }}
              </div>
              @endif
            </div>
            <div class="text-end">
              <div class="fw-bold text-success">{{ $pk->sisa_hari }}</div>
              <div class="text-muted" style="font-size:10px;">hari lagi</div>
            </div>
          </div>
          @if(auth()->user()->isPegawai())
          <div class="mt-2">
            <a href="{{ route('usulan.create') }}?jenis={{ $pk->id_jenis_usulan }}"
               class="btn btn-sm btn-success w-100">
              <i class="bi bi-plus-circle me-1"></i>Ajukan Sekarang
            </a>
          </div>
          @endif
        </div>
      </div>
    </div>
    @endforeach
  </div>
</div>
@endif
