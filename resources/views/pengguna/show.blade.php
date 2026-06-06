{{-- resources/views/pengguna/show.blade.php --}}
@extends('layouts.app')
@section('title','Detail Pengguna')
@section('page-title','Detail Pengguna')

@section('content')
<div class="row g-3">

  {{-- Kolom Kiri: Info pengguna --}}
  <div class="col-lg-4">

    {{-- Kartu profil --}}
    <div class="card border-0 shadow-sm mb-3">
      <div class="card-body text-center py-4">
        <div class="rounded-circle bg-primary bg-opacity-10 d-inline-flex align-items-center
                    justify-content-center mb-3"
             style="width:72px;height:72px;">
          <span class="fw-bold fs-3 text-primary">
            {{ strtoupper(substr($pengguna->nama_lengkap, 0, 2)) }}
          </span>
        </div>
        <h6 class="fw-semibold mb-1">{{ $pengguna->nama_lengkap }}</h6>
        <p class="text-muted small mb-2">{{ $pengguna->nip }}</p>

        @php $rc = match($pengguna->role) {
          'pegawai'      => 'primary',
          'admin_kantah' => 'info',
          'admin_kanwil' => 'dark',
          default        => 'secondary',
        }; @endphp
        <span class="badge bg-{{ $rc }} mb-2">
          {{ match($pengguna->role) {
            'pegawai'      => 'Pegawai',
            'admin_kantah' => 'Admin Kantah',
            'admin_kanwil' => 'Admin Kanwil',
            default        => $pengguna->role,
          } }}
        </span>
        <br>
        <span class="badge bg-{{ $pengguna->status_aktif ? 'success' : 'secondary' }}">
          {{ $pengguna->status_aktif ? 'Aktif' : 'Nonaktif' }}
        </span>
      </div>
    </div>

    {{-- Aksi cepat --}}
    <div class="card border-0 shadow-sm">
      <div class="card-header bg-white border-bottom">
        <h6 class="mb-0 fw-semibold small">Aksi</h6>
      </div>
      <div class="card-body d-flex flex-column gap-2">
        <a href="{{ route('pengguna.edit', $pengguna) }}"
           class="btn btn-warning btn-sm">
          <i class="bi bi-pencil me-1"></i>Edit Data Pengguna
        </a>

        @if($pengguna->id_pengguna !== auth()->user()->id_pengguna)
        <form method="POST"
              action="{{ route('pengguna.toggle-status', $pengguna) }}">
          @csrf @method('PATCH')
          <button type="submit"
                  class="btn btn-sm w-100 btn-outline-{{ $pengguna->status_aktif ? 'secondary' : 'success' }}"
                  onclick="return confirm('{{ $pengguna->status_aktif ? 'Nonaktifkan' : 'Aktifkan' }} akun ini?')">
            <i class="bi bi-{{ $pengguna->status_aktif ? 'person-slash' : 'person-check' }} me-1"></i>
            {{ $pengguna->status_aktif ? 'Nonaktifkan Akun' : 'Aktifkan Akun' }}
          </button>
        </form>
        @endif

        <a href="{{ route('pengguna.index') }}"
           class="btn btn-outline-secondary btn-sm">
          <i class="bi bi-arrow-left me-1"></i>Kembali ke Daftar
        </a>
      </div>
    </div>
  </div>

  {{-- Kolom Kanan: Detail --}}
  <div class="col-lg-8">

    {{-- Data lengkap --}}
    <div class="card border-0 shadow-sm mb-3">
      <div class="card-header bg-white border-bottom">
        <h6 class="mb-0 fw-semibold">
          <i class="bi bi-info-circle me-2 text-primary"></i>Informasi Lengkap
        </h6>
      </div>
      <div class="card-body">
        <div class="row g-3">
          <div class="col-md-6">
            <div class="text-muted small">NIP</div>
            <div class="fw-semibold">{{ $pengguna->nip }}</div>
          </div>
          <div class="col-md-6">
            <div class="text-muted small">Nama Lengkap</div>
            <div class="fw-semibold">{{ $pengguna->nama_lengkap }}</div>
          </div>
          <div class="col-md-6">
            <div class="text-muted small">Alamat E-mail</div>
            <div class="fw-semibold">{{ $pengguna->email }}</div>
          </div>
          <div class="col-md-6">
            <div class="text-muted small">Satuan Kerja</div>
            <div class="fw-semibold">
              {{ $pengguna->kantah?->nama_kantah ?? 'Kantor Wilayah' }}
            </div>
          </div>
          <div class="col-md-6">
            <div class="text-muted small">Jabatan</div>
            <div class="fw-semibold">{{ $pengguna->jabatan ?? '—' }}</div>
          </div>
          <div class="col-md-6">
            <div class="text-muted small">Pangkat / Golongan</div>
            <div class="fw-semibold">
              {{ $pengguna->pangkat ?? '—' }}
              {{ $pengguna->golongan ? '/ '.$pengguna->golongan : '' }}
            </div>
          </div>
          <div class="col-md-6">
            <div class="text-muted small">Tanggal Didaftarkan</div>
            <div class="fw-semibold">
              {{ \Carbon\Carbon::parse($pengguna->created_at)->format('d M Y H:i') }}
            </div>
          </div>
          <div class="col-md-6">
            <div class="text-muted small">Total Usulan Diajukan</div>
            <div class="fw-semibold">
              <span class="badge bg-primary fs-6">{{ $totalUsulan }}</span>
            </div>
          </div>
        </div>
      </div>
    </div>

    {{-- Riwayat usulan terbaru --}}
    @if($pengguna->isPegawai())
    <div class="card border-0 shadow-sm">
      <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-semibold">
          <i class="bi bi-clock-history me-2"></i>Usulan Terbaru
        </h6>
        @if($totalUsulan > 5)
        <a href="{{ route('usulan.index', ['q' => $pengguna->nip]) }}"
           class="btn btn-sm btn-outline-primary">
          Lihat Semua ({{ $totalUsulan }})
        </a>
        @endif
      </div>
      <div class="card-body p-0">
        @forelse($usulanTerbaru as $u)
        <div class="d-flex align-items-center justify-content-between
                    p-3 border-bottom">
          <div>
            <div class="fw-semibold small">{{ $u->no_usulan }}</div>
            <div class="text-muted" style="font-size:11px;">
              {{ $u->jenisUsulan->nama_jenis }} ·
              {{ $u->tanggal_pengajuan->format('d M Y') }}
            </div>
          </div>
          <div class="d-flex align-items-center gap-2">
            @php $cls = match($u->kelompok_status) {
              'Pending'  => 'warning text-dark',
              'Revisi'   => 'danger',
              'Diterima' => 'success',
              'Ditolak'  => 'secondary',
              default    => 'light text-dark',
            }; @endphp
            <span class="badge bg-{{ $cls }}" style="font-size:10px;">
              {{ $u->kelompok_status }}
            </span>
            <a href="{{ route('usulan.show', $u) }}"
               class="btn btn-sm btn-outline-secondary">
              <i class="bi bi-eye"></i>
            </a>
          </div>
        </div>
        @empty
        <div class="text-center py-4 text-muted small">
          <i class="bi bi-inbox d-block fs-3 mb-2"></i>
          Belum ada usulan.
        </div>
        @endforelse
      </div>
    </div>
    @endif

  </div>
</div>
@endsection
