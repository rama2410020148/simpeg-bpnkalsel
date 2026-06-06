@extends('layouts.app')
@section('title','Status Pengajuan')
@section('page-title','Laporan Status Pengajuan Usulan')
@section('content')
<div class="row g-3 mb-4">
  @foreach(['Pending'=>['warning text-dark','hourglass-split'],'Revisi'=>['danger','arrow-counterclockwise'],'Diterima'=>['success','check-circle'],'Ditolak'=>['secondary','x-circle']] as $label=>[$cls,$icon])
  <div class="col-md-3">
    <div class="card border-0 shadow-sm">
      <div class="card-body d-flex align-items-center gap-3">
        <div class="bg-{{ explode(' ',$cls)[0] }} bg-opacity-10 rounded-3 p-3"><i class="bi bi-{{ $icon }} fs-4 text-{{ explode(' ',$cls)[0] }}"></i></div>
        <div><div class="text-muted small">{{ $label }}</div><div class="fs-4 fw-bold">{{ $ringkasan[$label]??0 }}</div></div>
      </div>
    </div>
  </div>
  @endforeach
</div>
<div class="card border-0 shadow-sm mb-3"><div class="card-body py-2"><form method="GET" class="row g-2 align-items-end">
  <div class="col-md-2"><select name="kelompok" class="form-select form-select-sm"><option value="">Semua Status</option>@foreach(['Pending','Revisi','Diterima','Ditolak'] as $k)<option value="{{ $k }}" {{ request('kelompok')==$k?'selected':'' }}>{{ $k }}</option>@endforeach</select></div>
  <div class="col-md-2"><select name="jenis" class="form-select form-select-sm"><option value="">Semua Jenis</option>@foreach(['KP'=>'Kenaikan Pangkat','JF'=>'Jab. Fungsional','IB'=>'Izin Belajar','TB'=>'Tugas Belajar','IPG'=>'IPG','UD'=>'Ujian Dinas','UPKP'=>'UPKP','KRS'=>'KRS'] as $v=>$l)<option value="{{ $v }}" {{ request('jenis')==$v?'selected':'' }}>{{ $l }}</option>@endforeach</select></div>
  <div class="col-md-3"><input type="text" name="kantah" class="form-control form-control-sm" placeholder="Filter Kantah..." value="{{ request('kantah') }}"></div>
  <div class="col-md-2"><button type="submit" class="btn btn-sm btn-primary w-100"><i class="bi bi-search me-1"></i>Filter</button></div>
  <div class="col-md-2"><a href="{{ route('laporan.status') }}" class="btn btn-sm btn-secondary w-100">Reset</a></div>
</form></div></div>
<div class="card border-0 shadow-sm"><div class="card-body p-0"><div class="table-responsive">
  <table class="table table-hover align-middle mb-0 small">
    <thead class="table-light"><tr><th class="ps-3">No. Usulan</th><th>Pegawai</th><th>Jenis</th><th>Kantah</th><th>Tgl Pengajuan</th><th class="text-center">Berkas</th><th>Status</th></tr></thead>
    <tbody>
      @forelse($data as $row)
      <tr>
        <td class="ps-3 fw-semibold">{{ $row->no_usulan }}</td>
        <td><div class="fw-semibold">{{ $row->nama_pegawai }}</div><div class="text-muted" style="font-size:11px;">{{ $row->nip }}</div></td>
        <td>{{ $row->jenis_usulan }}</td>
        <td>{{ Str::limit($row->nama_kantah,25) }}</td>
        <td>{{ \Carbon\Carbon::parse($row->tanggal_pengajuan)->format('d M Y') }}</td>
        <td class="text-center"><span class="badge bg-light text-dark">{{ $row->jumlah_berkas }}</span></td>
        <td>@php $c2=match($row->kelompok_status){'Pending'=>'warning text-dark','Revisi'=>'danger','Diterima'=>'success',default=>'secondary'}; @endphp<span class="badge bg-{{ $c2 }} status-badge">{{ $row->kelompok_status }}</span></td>
      </tr>
      @empty<tr><td colspan="7" class="text-center py-4 text-muted">Tidak ada data.</td></tr>
      @endforelse
    </tbody>
  </table>
</div></div>@if($data->hasPages())<div class="card-footer bg-white">{{ $data->withQueryString()->links() }}</div>@endif</div>
@endsection
