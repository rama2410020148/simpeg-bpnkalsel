@extends('layouts.app')
@section('title','Berkas per Periode')
@section('page-title','Laporan Total Berkas Masuk per Periode')
@section('content')
<div class="card border-0 shadow-sm mb-4"><div class="card-body py-2">
  <form method="GET" class="row g-2 align-items-end">
    <div class="col-md-2"><label class="form-label small fw-semibold mb-1">Tahun</label><select name="tahun" class="form-select form-select-sm">@foreach($tahunOptions as $t)<option value="{{ $t }}" {{ $tahun==$t?'selected':'' }}>{{ $t }}</option>@endforeach</select></div>
    <div class="col-md-3"><label class="form-label small fw-semibold mb-1">Filter Kantah</label><input type="text" name="kantah" class="form-control form-control-sm" placeholder="Nama Kantah..." value="{{ request('kantah') }}"></div>
    <div class="col-md-2 align-self-end"><button type="submit" class="btn btn-sm btn-primary w-100"><i class="bi bi-search me-1"></i>Tampilkan</button></div>
  </form>
</div></div>
<div class="card border-0 shadow-sm mb-4">
  <div class="card-header bg-white border-bottom"><h6 class="mb-0 fw-semibold"><i class="bi bi-bar-chart me-2"></i>Tren Bulanan Tahun {{ $tahun }}</h6></div>
  <div class="card-body">
    @php $maxMasuk=$data->max('total_masuk')?:1; @endphp
    @forelse($data as $row)
    <div class="mb-3">
      <div class="d-flex justify-content-between mb-1">
        <span class="fw-semibold small">{{ $row->nama_bulan }}</span>
        <div class="d-flex gap-3" style="font-size:12px;">
          <span class="text-primary">{{ $row->total_masuk }} masuk</span>
          <span class="text-success">{{ $row->total_disetujui }} disetujui</span>
          <span class="text-warning">{{ $row->total_revisi }} revisi</span>
        </div>
      </div>
      <div class="progress" style="height:10px;border-radius:6px;">
        <div class="progress-bar bg-primary" style="width:{{ ($row->total_masuk/$maxMasuk)*100 }}%"></div>
      </div>
    </div>
    @empty<p class="text-muted text-center py-3">Tidak ada data untuk tahun {{ $tahun }}.</p>
    @endforelse
  </div>
</div>
<div class="card border-0 shadow-sm">
  <div class="card-header bg-white border-bottom"><h6 class="mb-0 fw-semibold">Detail Rekapitulasi Bulanan</h6></div>
  <div class="card-body p-0">
    <table class="table table-hover align-middle mb-0 small">
      <thead class="table-light"><tr><th class="ps-3">Periode</th><th class="text-center">Total Masuk</th><th class="text-center">Disetujui</th><th class="text-center">Revisi</th><th class="text-center">Ditolak</th><th class="text-center">% Disetujui</th></tr></thead>
      <tbody>
        @php $gt=0;$gd=0; @endphp
        @forelse($data as $row)
        @php $gt+=$row->total_masuk;$gd+=$row->total_disetujui; @endphp
        <tr>
          <td class="ps-3 fw-semibold">{{ $row->nama_bulan }} {{ $tahun }}</td>
          <td class="text-center fw-bold">{{ $row->total_masuk }}</td>
          <td class="text-center text-success fw-semibold">{{ $row->total_disetujui }}</td>
          <td class="text-center text-warning">{{ $row->total_revisi }}</td>
          <td class="text-center text-danger">{{ $row->total_ditolak }}</td>
          <td class="text-center">@php $pct=$row->total_masuk>0?round($row->total_disetujui/$row->total_masuk*100):0; @endphp<span class="badge bg-{{ $pct>=80?'success':($pct>=60?'warning':'danger') }}">{{ $pct }}%</span></td>
        </tr>
        @empty<tr><td colspan="6" class="text-center py-4 text-muted">Tidak ada data.</td></tr>
        @endforelse
      </tbody>
      @if($data->count())<tfoot class="table-secondary fw-semibold"><tr><td class="ps-3">Total</td><td class="text-center">{{ $gt }}</td><td class="text-center text-success">{{ $gd }}</td><td colspan="3"></td></tr></tfoot>@endif
    </table>
  </div>
</div>
@endsection
