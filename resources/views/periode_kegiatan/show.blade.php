{{-- resources/views/periode_kegiatan/show.blade.php --}}
@extends('layouts.app')
@section('title','Detail Periode Kegiatan')
@section('page-title','Detail Periode Kegiatan')

@section('content')
<div class="row g-3">

  {{-- Kolom Kiri --}}
  <div class="col-lg-4">
    <div class="card border-0 shadow-sm mb-3">
      <div class="card-body text-center py-4">
        <div class="rounded-circle bg-primary bg-opacity-10 d-inline-flex
                    align-items-center justify-content-center mb-3"
             style="width:72px;height:72px;">
          <i class="bi bi-calendar-event text-primary fs-3"></i>
        </div>
        <h6 class="fw-semibold mb-1">{{ $periode->judul }}</h6>
        <p class="text-muted small mb-2">
          {{ $periode->jenisUsulan->nama_jenis }}
        </p>
        @php $bc = match($periode->status) {
          'aktif'   => 'success',
          'ditutup' => 'secondary',
          default   => 'warning text-dark',
        }; @endphp
        <span class="badge bg-{{ $bc }} fs-6 px-3">
          {{ $periode->label_status }}
        </span>
        @if($periode->sedang_aktif)
        <div class="mt-2">
          <span class="badge bg-success bg-opacity-25 text-success">
            ⏳ {{ $periode->sisa_hari }} hari tersisa
          </span>
        </div>
        @endif
      </div>
    </div>

    {{-- Aksi --}}
    <div class="card border-0 shadow-sm mb-3">
      <div class="card-header bg-white border-bottom">
        <h6 class="mb-0 fw-semibold small">Aksi</h6>
      </div>
      <div class="card-body d-flex flex-column gap-2">
        @if($periode->status === 'draft')
        <form method="POST" action="{{ route('periode.aktifkan', $periode) }}">
          @csrf @method('PATCH')
          <button type="submit" class="btn btn-success w-100"
                  onclick="return confirm('Aktifkan periode dan kirim notifikasi ke SEMUA pengguna?')">
            <i class="bi bi-send-check me-1"></i>Aktifkan & Kirim Notifikasi
          </button>
        </form>
        <a href="{{ route('periode.edit', $periode) }}"
           class="btn btn-warning">
          <i class="bi bi-pencil me-1"></i>Edit Periode
        </a>
        @elseif($periode->status === 'aktif')
        <form method="POST" action="{{ route('periode.tutup', $periode) }}">
          @csrf @method('PATCH')
          <button type="submit" class="btn btn-danger w-100"
                  onclick="return confirm('Tutup periode ini sekarang? Pengajuan tidak lagi diterima.')">
            <i class="bi bi-x-circle me-1"></i>Tutup Periode Sekarang
          </button>
        </form>
        @else
        <div class="alert alert-secondary small mb-0 text-center">
          <i class="bi bi-lock me-1"></i>Periode ini sudah ditutup.
        </div>
        @endif
        <a href="{{ route('periode.index') }}"
           class="btn btn-outline-secondary">
          <i class="bi bi-arrow-left me-1"></i>Kembali
        </a>
      </div>
    </div>

    {{-- Statistik usulan --}}
    <div class="card border-0 shadow-sm">
      <div class="card-header bg-white border-bottom">
        <h6 class="mb-0 fw-semibold small">Statistik Usulan</h6>
      </div>
      <div class="card-body">
        <div class="row g-2 text-center">
          <div class="col-4">
            <div class="fw-bold fs-4">{{ $statistik['total_usulan'] }}</div>
            <div class="text-muted" style="font-size:11px;">Total</div>
          </div>
          <div class="col-4">
            <div class="fw-bold fs-4 text-primary">{{ $statistik['dalam_proses'] }}</div>
            <div class="text-muted" style="font-size:11px;">Proses</div>
          </div>
          <div class="col-4">
            <div class="fw-bold fs-4 text-success">{{ $statistik['disetujui'] }}</div>
            <div class="text-muted" style="font-size:11px;">Disetujui</div>
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- Kolom Kanan --}}
  <div class="col-lg-8">

    {{-- Detail informasi --}}
    <div class="card border-0 shadow-sm mb-3">
      <div class="card-header bg-white border-bottom">
        <h6 class="mb-0 fw-semibold">
          <i class="bi bi-info-circle me-2 text-primary"></i>Informasi Periode
        </h6>
      </div>
      <div class="card-body">
        <div class="row g-3">
          <div class="col-md-12">
            <div class="text-muted small">Judul</div>
            <div class="fw-semibold">{{ $periode->judul }}</div>
          </div>
          <div class="col-md-6">
            <div class="text-muted small">Jenis Kegiatan</div>
            <div class="fw-semibold">{{ $periode->jenisUsulan->nama_jenis }}</div>
          </div>
          <div class="col-md-6">
            <div class="text-muted small">Dibuat Oleh</div>
            <div class="fw-semibold">{{ $periode->pembuat->nama_lengkap ?? '—' }}</div>
          </div>
          <div class="col-md-6">
            <div class="text-muted small">
              <i class="bi bi-door-open text-success me-1"></i>Tanggal Buka
            </div>
            <div class="fw-semibold">
              {{ $periode->tanggal_buka->format('d M Y') }}
              <span class="text-muted">{{ $periode->tanggal_buka->format('H:i') }} WIB</span>
            </div>
          </div>
          <div class="col-md-6">
            <div class="text-muted small">
              <i class="bi bi-door-closed text-danger me-1"></i>Tanggal Tutup
            </div>
            <div class="fw-semibold">
              {{ $periode->tanggal_tutup->format('d M Y') }}
              <span class="text-muted">{{ $periode->tanggal_tutup->format('H:i') }} WIB</span>
            </div>
          </div>
          @if($periode->batas_kantah)
          <div class="col-md-6">
            <div class="text-muted small">
              <i class="bi bi-hourglass-split text-warning me-1"></i>Batas Verifikasi Kantah
            </div>
            <div class="fw-semibold">
              {{ $periode->batas_kantah->format('d M Y') }}
              <span class="text-muted">{{ $periode->batas_kantah->format('H:i') }} WIB</span>
            </div>
          </div>
          @endif
          <div class="col-md-6">
            <div class="text-muted small">Notifikasi Terkirim</div>
            <div>
              @if($periode->notif_terkirim)
                <span class="badge bg-success">
                  <i class="bi bi-check-all me-1"></i>Sudah dikirim ke semua pengguna
                </span>
              @else
                <span class="badge bg-secondary">Belum terkirim</span>
              @endif
            </div>
          </div>
          @if($periode->deskripsi)
          <div class="col-md-12">
            <div class="text-muted small">Deskripsi / Catatan</div>
            <div class="p-3 bg-light rounded small mt-1">
              {{ $periode->deskripsi }}
            </div>
          </div>
          @endif
        </div>
      </div>
    </div>

    {{-- Timeline visual --}}
    <div class="card border-0 shadow-sm">
      <div class="card-header bg-white border-bottom">
        <h6 class="mb-0 fw-semibold">
          <i class="bi bi-diagram-3 me-2 text-primary"></i>Timeline Periode
        </h6>
      </div>
      <div class="card-body">
        @php
          $now = now();
          $totalDurasi = $periode->tanggal_buka->diffInDays($periode->tanggal_tutup);
          $sudahBerjalan = max(0, min($totalDurasi,
            $periode->tanggal_buka->diffInDays($now, false)));
          $pct = $totalDurasi > 0 ? round(($sudahBerjalan / $totalDurasi) * 100) : 0;
          $pct = max(0, min(100, $pct));
        @endphp

        {{-- Progress bar --}}
        <div class="mb-3">
          <div class="d-flex justify-content-between small text-muted mb-1">
            <span>{{ $periode->tanggal_buka->format('d M Y') }}</span>
            <span>{{ $periode->tanggal_tutup->format('d M Y') }}</span>
          </div>
          <div class="progress" style="height:14px;border-radius:8px;">
            <div class="progress-bar
                        {{ $periode->status==='aktif' ? 'bg-success' : 'bg-secondary' }}"
                 style="width:{{ $pct }}%;border-radius:8px;">
              @if($pct > 15) {{ $pct }}% @endif
            </div>
          </div>
          <div class="text-center small text-muted mt-1">
            @if($periode->status === 'aktif')
              Berlangsung · Durasi {{ $totalDurasi }} hari
            @elseif($periode->status === 'draft')
              Belum dimulai · Durasi {{ $totalDurasi }} hari
            @else
              Sudah selesai · Durasi {{ $totalDurasi }} hari
            @endif
          </div>
        </div>

        {{-- Steps timeline --}}
        <div class="d-flex flex-column gap-3">
          <div class="d-flex gap-3">
            <div class="d-flex flex-column align-items-center">
              <div class="rounded-circle d-flex align-items-center justify-content-center
                          {{ $now >= $periode->tanggal_buka ? 'bg-success' : 'bg-light border' }}"
                   style="width:32px;height:32px;flex-shrink:0;">
                <i class="bi bi-{{ $now >= $periode->tanggal_buka ? 'check text-white' : 'door-open text-muted' }} small"></i>
              </div>
              <div style="width:2px;height:28px;background:#dee2e6;margin:4px auto;"></div>
            </div>
            <div class="pt-1">
              <div class="fw-semibold small">Periode Dibuka</div>
              <div class="text-muted" style="font-size:11px;">
                {{ $periode->tanggal_buka->format('d M Y H:i') }} WIB
              </div>
              <div class="text-muted" style="font-size:11px;">Pegawai dapat mengajukan usulan</div>
            </div>
          </div>

          @if($periode->batas_kantah)
          <div class="d-flex gap-3">
            <div class="d-flex flex-column align-items-center">
              <div class="rounded-circle d-flex align-items-center justify-content-center
                          {{ $now >= $periode->batas_kantah ? 'bg-warning' : 'bg-light border' }}"
                   style="width:32px;height:32px;flex-shrink:0;">
                <i class="bi bi-{{ $now >= $periode->batas_kantah ? 'exclamation text-dark' : 'clock text-muted' }} small"></i>
              </div>
              <div style="width:2px;height:28px;background:#dee2e6;margin:4px auto;"></div>
            </div>
            <div class="pt-1">
              <div class="fw-semibold small">Batas Verifikasi Kantah</div>
              <div class="text-muted" style="font-size:11px;">
                {{ $periode->batas_kantah->format('d M Y H:i') }} WIB
              </div>
              <div class="text-muted" style="font-size:11px;">Kantah harus menyelesaikan verifikasi</div>
            </div>
          </div>
          @endif

          <div class="d-flex gap-3">
            <div class="d-flex flex-column align-items-center">
              <div class="rounded-circle d-flex align-items-center justify-content-center
                          {{ $now >= $periode->tanggal_tutup ? 'bg-danger' : 'bg-light border' }}"
                   style="width:32px;height:32px;flex-shrink:0;">
                <i class="bi bi-{{ $now >= $periode->tanggal_tutup ? 'x-circle text-white' : 'door-closed text-muted' }} small"></i>
              </div>
            </div>
            <div class="pt-1">
              <div class="fw-semibold small">Periode Ditutup</div>
              <div class="text-muted" style="font-size:11px;">
                {{ $periode->tanggal_tutup->format('d M Y H:i') }} WIB
              </div>
              <div class="text-muted" style="font-size:11px;">Pengajuan dikunci secara otomatis</div>
            </div>
          </div>
        </div>
      </div>
    </div>

  </div>
</div>
@endsection
