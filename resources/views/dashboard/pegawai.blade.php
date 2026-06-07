@extends('layouts.app')
@section('title','Dashboard')
@section('page-title','Dashboard Pegawai')
@section('content')
@include('components.periode-aktif')
<div class="row g-3 mb-4">
  @foreach([['total','Total Usulan','files','primary'],['menunggu','Dalam Proses','hourglass-split','warning'],['revisi','Perlu Perbaikan','arrow-counterclockwise','danger'],['disetujui','Disetujui','check-circle','success']] as [$key,$label,$icon,$color])
  <div class="col-md-3">
    <div class="card border-0 shadow-sm h-100">
      <div class="card-body d-flex align-items-center gap-3">
        <div class="bg-{{ $color }} bg-opacity-10 rounded-3 p-3"><i class="bi bi-{{ $icon }} fs-4 text-{{ $color }}"></i></div>
        <div><div class="text-muted small">{{ $label }}</div><div class="fs-4 fw-bold {{ $color!='primary'?'text-'.$color:'' }}">{{ $stats->$key??0 }}</div></div>
      </div>
    </div>
  </div>
  @endforeach
</div>
<div class="row g-3">
  <div class="col-lg-8">
    <div class="card border-0 shadow-sm">
      <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-semibold"><i class="bi bi-clock-history me-2 text-primary"></i>Usulan Terbaru</h6>
        <a href="{{ route('usulan.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
      </div>
      <div class="card-body p-0">
        <table class="table table-hover align-middle mb-0 small">
          <thead class="table-light"><tr><th class="ps-3">No. Usulan</th><th>Jenis</th><th>Tgl Pengajuan</th><th>Status</th><th></th></tr></thead>
          <tbody>
            @forelse($usulanTerbaru as $u)
            <tr>
                <td class="ps-3 fw-semibold">{{ $u->no_usulan }}</td>
                <td>
                    {{ $u->jenisUsulan?->nama_jenis ?? '-' }}
                </td>
                <td>
                    {{ $u->tanggal_pengajuan?->format('d M Y') ?? '-' }}
                </td>
                @php
                $bg = match($u->kelompok_status) {
                    'Pending'   => 'warning',
                    'Revisi'    => 'danger',
                    'Diterima'  => 'success',
                    default     => 'secondary'
                };
                $text = $u->kelompok_status === 'Pending'
                    ? 'text-dark'
                    : 'text-white';
                @endphp
                <td>
                    <span class="badge bg-{{ $bg }} {{ $text }} status-badge">
                        {{ $u->label_status }}
                    </span>
                </td>
                <td>
                    <a href="{{ route('usulan.show',$u) }}"
                      class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-eye"></i>
                    </a>
                </td>
            </tr>
            @empty
            <tr><td colspan="5" class="text-center py-4 text-muted"><i class="bi bi-inbox d-block fs-3 mb-2"></i>Belum ada usulan.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
  <div class="col-lg-4">
    <div class="card border-0 shadow-sm mb-3">
      <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-semibold"><i class="bi bi-bell me-2"></i>Notifikasi</h6>
        <a href="{{ route('notifikasi.index') }}" class="btn btn-sm btn-outline-secondary">Semua</a>
      </div>
      <div class="card-body p-0">
        @forelse($notif as $n)
        <div class="p-3 border-bottom {{ $n->status_baca?'':'bg-primary bg-opacity-5' }}">
          <div class="fw-semibold small">{{ $n->judul }}</div>
          <div class="text-muted small mt-1" style="font-size:12px;">{{ \Illuminate\Support\Str::limit($n->pesan, 80) }}</div>
          <div class="text-muted mt-1" style="font-size:10px;">
            {{ $n->created_at?->diffForHumans() ?? '-' }}
        </div>
        </div>
        @empty<div class="text-center py-4 text-muted small"><i class="bi bi-bell-slash d-block fs-3 mb-2"></i>Tidak ada notifikasi baru.</div>
        @endforelse
      </div>
    </div>
    <div class="card border-0 shadow-sm">
      <div class="card-body text-center py-4">
        <i class="bi bi-plus-circle fs-1 text-primary mb-3 d-block"></i>
        <h6 class="fw-semibold">Ajukan Usulan Baru</h6>
        <p class="text-muted small mb-3">Klik tombol di bawah untuk mengajukan usulan kepegawaian.</p>
        <a href="{{ route('usulan.create') }}" class="btn btn-primary"><i class="bi bi-plus me-1"></i>Ajukan Sekarang</a>
      </div>
    </div>
  </div>
</div>
@endsection
