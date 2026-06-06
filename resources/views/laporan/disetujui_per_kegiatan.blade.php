@extends('layouts.app')
@section('title','Usulan Disetujui')
@section('page-title','Laporan Daftar Usulan Disetujui per Kegiatan')
@section('content')
<div class="row g-2 mb-4">
  @foreach($rekap as $r)
  <div class="col-md-2"><div class="card border-0 shadow-sm text-center"><div class="card-body py-3"><div class="fw-bold fs-4 text-success">{{ $r->jumlah }}</div><div class="text-muted small">{{ $r->kegiatan }}</div></div></div></div>
  @endforeach
</div>
<div class="card border-0 shadow-sm mb-3"><div class="card-body py-2">
  <form method="GET" class="row g-2 align-items-end">
    <div class="col-md-3"><select name="kode_jenis" class="form-select form-select-sm"><option value="">Semua Jenis</option>@foreach($rekap as $r)<option value="{{ $r->kegiatan }}" {{ request('kode_jenis')==$r->kegiatan?'selected':'' }}>{{ $r->kegiatan }}</option>@endforeach</select></div>
    <div class="col-md-3"><input type="text" name="kantah" class="form-control form-control-sm" placeholder="Filter Kantah..." value="{{ request('kantah') }}"></div>
    <div class="col-md-2"><select name="tahun" class="form-select form-select-sm"><option value="">Semua Tahun</option><option value="{{ now()->year }}" {{ request('tahun')==now()->year?'selected':'' }}>{{ now()->year }}</option><option value="{{ now()->year-1 }}" {{ request('tahun')==now()->year-1?'selected':'' }}>{{ now()->year-1 }}</option></select></div>
    <div class="col-md-2"><button type="submit" class="btn btn-sm btn-primary w-100"><i class="bi bi-search me-1"></i>Filter</button></div>
    <div class="col-md-2"><a href="{{ route('laporan.disetujui') }}" class="btn btn-sm btn-secondary w-100">Reset</a></div>
  </form>
</div></div>
<div class="card border-0 shadow-sm">
  <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
    <h6 class="mb-0 fw-semibold">Usulan Siap Dikirim ke Pusat<span class="badge bg-success ms-2">{{ $data->total() }}</span></h6>
  </div>
  <div class="card-body p-0"><div class="table-responsive">
    <table class="table table-hover align-middle mb-0 small">
      <thead class="table-light"><tr><th class="ps-3">No. Usulan</th><th>NIP</th><th>Nama Pegawai</th><th>Pangkat/Gol</th><th>Kegiatan</th><th>Kantah</th><th>Tgl Disetujui</th><th class="text-center">Durasi</th><th class="text-center">Berkas</th></tr></thead>
      <tbody>
        @forelse($data as $row)
        <tr>
          <td class="ps-3 fw-semibold">{{ $row->no_usulan }}</td>
          <td>{{ $row->nip }}</td>
          <td>{{ $row->nama_pegawai }}</td>
          <td>{{ $row->pangkat }}/{{ $row->golongan }}</td>
          <td><span class="badge bg-primary">{{ $row->kegiatan }}</span></td>
          <td>{{ Str::limit($row->nama_kantah,22) }}</td>
          <td>{{ \Carbon\Carbon::parse($row->tanggal_disetujui)->format('d M Y') }}</td>
          <td class="text-center"><span class="badge bg-{{ $row->durasi_proses_hari<=14?'success':'warning' }}">{{ $row->durasi_proses_hari }} hr</span></td>
          <td class="text-center"><span class="badge bg-light text-dark">{{ $row->jumlah_berkas_terlampir }}</span></td>
        </tr>
        @empty<tr><td colspan="9" class="text-center py-4 text-muted"><i class="bi bi-inbox d-block fs-3 mb-2"></i>Tidak ada data disetujui.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div></div>
  @if($data->hasPages())<div class="card-footer bg-white">{{ $data->withQueryString()->links() }}</div>@endif
</div>
@endsection
