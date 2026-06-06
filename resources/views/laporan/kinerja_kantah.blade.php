@extends('layouts.app')
@section('title','Kinerja Kantah')
@section('page-title','Laporan Monitoring Kinerja Kantor Pertanahan')
@section('content')
<div class="row g-3 mb-4">
  @foreach([['total_usulan','Total Usulan','files','primary'],['usulan_disetujui','Disetujui','check-circle','success'],['usulan_revisi','Revisi','arrow-counterclockwise','warning'],['pegawai_aktif','Pegawai Aktif','people','info']] as [$key,$label,$icon,$color])
  <div class="col-md-3"><div class="card border-0 shadow-sm text-center"><div class="card-body py-3"><i class="bi bi-{{ $icon }} fs-3 text-{{ $color }} mb-2 d-block"></i><div class="text-muted small">{{ $label }}</div><div class="fs-3 fw-bold text-{{ $color }}">{{ number_format($total->$key) }}</div></div></div></div>
  @endforeach
</div>
<div class="card border-0 shadow-sm">
  <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
    <h6 class="mb-0 fw-semibold">Performa 13 Kantor Pertanahan</h6>
    <span class="text-muted small">Diurutkan: Volume terbanyak</span>
  </div>
  <div class="card-body p-0"><div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead class="table-light"><tr><th class="ps-3">#</th><th>Kantor Pertanahan</th><th class="text-center">Pegawai</th><th class="text-center">Total</th><th class="text-center">Disetujui</th><th class="text-center">Revisi</th><th class="text-center">Ditolak</th><th class="text-center">% Disetujui</th><th class="text-center">Rata Durasi</th></tr></thead>
      <tbody>
        @foreach($data as $i=>$row)
        <tr>
          <td class="ps-3 text-muted small">{{ $i+1 }}</td>
          <td><div class="fw-semibold small">{{ $row->nama_kantah }}</div><div class="text-muted" style="font-size:11px;">{{ $row->kabupaten_kota }}</div></td>
          <td class="text-center small">{{ $row->total_pegawai_aktif }}</td>
          <td class="text-center fw-semibold">{{ $row->total_usulan }}</td>
          <td class="text-center text-success fw-semibold">{{ $row->usulan_disetujui }}</td>
          <td class="text-center text-warning fw-semibold">{{ $row->usulan_revisi }}</td>
          <td class="text-center text-danger fw-semibold">{{ $row->usulan_ditolak }}</td>
          <td class="text-center">
            @if($row->persen_disetujui!==null)<span class="badge bg-{{ $row->persen_disetujui>=80?'success':($row->persen_disetujui>=60?'warning':'danger') }}">{{ $row->persen_disetujui }}%</span>
            @else<span class="text-muted small">—</span>@endif
          </td>
          <td class="text-center small">{{ $row->rata_durasi_proses_hari?$row->rata_durasi_proses_hari.' hr':'—' }}</td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div></div>
</div>
@endsection
