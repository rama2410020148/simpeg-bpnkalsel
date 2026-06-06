@extends('layouts.app')
@section('title','Durasi Penyelesaian')
@section('page-title','Evaluasi Durasi Penyelesaian Layanan')
@section('content')
<div class="row g-3 mb-4">
  @php $kcat=['Cepat (≤ 7 hari)'=>['success','bi-lightning-charge'],'Normal (8–14 hari)'=>['primary','bi-check-circle'],'Lambat (15–30 hari)'=>['warning','bi-clock'],'Sangat Lambat (> 30 hari)'=>['danger','bi-exclamation-triangle']]; @endphp
  @foreach($kcat as $label=>[$color,$icon])
  <div class="col-md-3"><div class="card border-0 shadow-sm text-center"><div class="card-body"><i class="bi {{ $icon }} fs-3 text-{{ $color }} mb-2 d-block"></i><div class="text-muted small mb-1">{{ $label }}</div><div class="fs-3 fw-bold text-{{ $color }}">{{ $ringkasanKategori[$label]??0 }}</div><div class="text-muted" style="font-size:11px;">usulan selesai</div></div></div></div>
  @endforeach
</div>
<div class="card border-0 shadow-sm mb-4">
  <div class="card-header bg-white border-bottom"><h6 class="mb-0 fw-semibold">Rata-rata Durasi per Kantah</h6></div>
  <div class="card-body p-0"><table class="table table-sm align-middle mb-0 small">
    <thead class="table-light"><tr><th class="ps-3">Kantah</th><th class="text-center">Rata Total</th><th class="text-center">Tahap Kantah</th><th class="text-center">Tahap Kanwil</th></tr></thead>
    <tbody>
      @foreach($rataRataPerKantah as $r)
      <tr>
        <td class="ps-3">{{ $r->nama_kantah }}</td>
        <td class="text-center">@php $c=$r->rata_total<=7?'success':($r->rata_total<=14?'primary':($r->rata_total<=30?'warning':'danger')); @endphp<span class="badge bg-{{ $c }}">{{ $r->rata_total }} hr</span></td>
        <td class="text-center">{{ $r->rata_kantah }} hr</td>
        <td class="text-center">{{ $r->rata_kanwil??'—' }} hr</td>
      </tr>
      @endforeach
    </tbody>
  </table></div>
</div>
<div class="card border-0 shadow-sm">
  <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
    <h6 class="mb-0 fw-semibold">Detail per Usulan</h6>
    <form method="GET" class="d-flex gap-2">
      <select name="kategori" class="form-select form-select-sm" style="width:auto;"><option value="">Semua Kategori</option>@foreach(array_keys($kcat) as $k)<option value="{{ $k }}" {{ request('kategori')==$k?'selected':'' }}>{{ $k }}</option>@endforeach</select>
      <input type="text" name="kantah" class="form-control form-control-sm" placeholder="Filter Kantah..." value="{{ request('kantah') }}" style="width:160px;">
      <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-search"></i></button>
    </form>
  </div>
  <div class="card-body p-0"><div class="table-responsive">
    <table class="table table-hover align-middle mb-0 small">
      <thead class="table-light"><tr><th class="ps-3">No. Usulan</th><th>Pegawai</th><th>Jenis</th><th>Kantah</th><th class="text-center">Total</th><th class="text-center">Kantah</th><th class="text-center">Kanwil</th><th class="text-center">Kategori</th></tr></thead>
      <tbody>
        @forelse($data as $row)
        <tr>
          <td class="ps-3">{{ $row->no_usulan }}</td>
          <td>{{ $row->nama_pegawai }}</td>
          <td>{{ $row->kode_jenis }}</td>
          <td>{{ Str::limit($row->nama_kantah,22) }}</td>
          <td class="text-center fw-semibold">{{ $row->durasi_total_hari }} hr</td>
          <td class="text-center">{{ $row->durasi_tahap_kantah_hari }} hr</td>
          <td class="text-center">{{ $row->durasi_tahap_kanwil_hari??'—' }} hr</td>
          <td class="text-center">@php $k=$row->kategori_kecepatan;$bc=str_contains($k,'Cepat')?'success':(str_contains($k,'Normal')?'primary':(str_contains($k,'Sangat')?'danger':'warning')); @endphp<span class="badge bg-{{ $bc }}" style="font-size:10px;">{{ $k }}</span></td>
        </tr>
        @empty<tr><td colspan="8" class="text-center py-4 text-muted">Tidak ada data.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div></div>
  @if($data->hasPages())<div class="card-footer bg-white">{{ $data->withQueryString()->links() }}</div>@endif
</div>
@endsection
