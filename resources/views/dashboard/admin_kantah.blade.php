@extends('layouts.app')
@section('title','Dashboard Admin Kantah')
@section('page-title','Dashboard Admin Kantah')
@section('content')
@include('components.periode-aktif')
<div class="row g-3 mb-4">
  @foreach([['total','Total Usulan','files','primary'],['menunggu','Menunggu Verifikasi','inbox','warning'],['revisi','Perlu Revisi','arrow-counterclockwise','danger'],['disetujui','Disetujui','check-circle','success']] as [$key,$label,$icon,$color])
  <div class="col-md-3">
    <div class="card border-0 shadow-sm text-center">
      <div class="card-body py-3">
        <i class="bi bi-{{ $icon }} fs-3 text-{{ $color }} mb-2 d-block"></i>
        <div class="text-muted small">{{ $label }}</div>
        <div class="fs-3 fw-bold {{ $color!='primary'?'text-'.$color:'' }}">{{ $stats->$key??0 }}</div>
      </div>
    </div>
  </div>
  @endforeach
</div>
<div class="card border-0 shadow-sm">
  <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
    <h6 class="mb-0 fw-semibold"><i class="bi bi-inbox me-2 text-warning"></i>Perlu Diverifikasi Segera</h6>
    <a href="{{ route('usulan.index',['status'=>'menunggu_kantah']) }}" class="btn btn-sm btn-outline-warning">Lihat Semua</a>
  </div>
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0 small">
        <thead class="table-light"><tr><th class="ps-3">No. Usulan</th><th>Pegawai</th><th>Jenis Usulan</th><th>Tgl Pengajuan</th><th class="text-center">Berkas</th><th class="text-center">Aksi</th></tr></thead>
        <tbody>
          @forelse($usulanMasuk as $u)
          <tr>
            <td class="ps-3 fw-semibold">{{ $u->no_usulan }}</td>
            <td><div class="fw-semibold">{{ $u->pengguna?->nama_lengkap ?? '-' }}</div><div class="text-muted" style="font-size:11px;">{{ $u->pengguna?->nip ?? '-' }}</div></td>
            <td>{{ $u->jenisUsulan?->nama_jenis ?? '-' }}</td>
            <td>{{ $u->tanggal_pengajuan?->format('d M Y') ?? '-' }}</td>
            <td class="text-center"><span class="badge bg-primary">{{ $u->berkas->count() }}</span></td>
            <td class="text-center"><a href="{{ route('verifikasi.kantah.show',$u) }}" class="btn btn-sm btn-success"><i class="bi bi-check2-circle me-1"></i>Periksa</a></td>
          </tr>
          @empty<tr><td colspan="6" class="text-center py-4 text-muted"><i class="bi bi-check-all d-block fs-3 mb-2"></i>Semua usulan sudah diverifikasi.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
