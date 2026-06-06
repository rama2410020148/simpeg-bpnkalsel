@extends('layouts.app')
@section('title','Laporan Pegawai')
@section('page-title','Laporan Daftar Pegawai Terdaftar')
@section('content')
<div class="card border-0 shadow-sm mb-3">
  <div class="card-body py-2">
    <form method="GET" class="row g-2 align-items-end">
      <div class="col-md-3"><select name="role" class="form-select form-select-sm"><option value="">Semua Role</option><option value="pegawai" {{ request('role')=='pegawai'?'selected':'' }}>Pegawai</option><option value="admin_kantah" {{ request('role')=='admin_kantah'?'selected':'' }}>Admin Kantah</option><option value="admin_kanwil" {{ request('role')=='admin_kanwil'?'selected':'' }}>Admin Kanwil</option></select></div>
      <div class="col-md-2"><select name="status" class="form-select form-select-sm"><option value="">Semua Status</option><option value="1" {{ request('status')=='1'?'selected':'' }}>Aktif</option><option value="0" {{ request('status')=='0'?'selected':'' }}>Nonaktif</option></select></div>
      <div class="col-md-3"><input type="text" name="kantah" class="form-control form-control-sm" placeholder="Filter Kantah..." value="{{ request('kantah') }}"></div>
      <div class="col-md-2"><button type="submit" class="btn btn-sm btn-primary w-100"><i class="bi bi-search me-1"></i>Filter</button></div>
      <div class="col-md-2"><a href="{{ route('laporan.pegawai') }}" class="btn btn-sm btn-secondary w-100">Reset</a></div>
    </form>
  </div>
</div>
<div class="card border-0 shadow-sm">
  <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
    <h6 class="mb-0 fw-semibold">Daftar Pegawai<span class="badge bg-primary ms-2">{{ $data->total() }}</span></h6>
  </div>
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0 small">
        <thead class="table-light"><tr><th class="ps-3">#</th><th>NIP</th><th>Nama</th><th>Jabatan</th><th>Pangkat/Gol</th><th>Satuan Kerja</th><th>Role</th><th class="text-center">Usulan</th><th class="text-center">Status</th></tr></thead>
        <tbody>
          @forelse($data as $p)
          <tr>
            <td class="ps-3 text-muted">{{ $data->firstItem()+$loop->index }}</td>
            <td class="fw-semibold">{{ $p->nip }}</td>
            <td>{{ $p->nama_lengkap }}</td>
            <td>{{ $p->jabatan??'—' }}</td>
            <td>{{ $p->pangkat }} / {{ $p->golongan }}</td>
            <td>{{ Str::limit($p->nama_satuan_kerja,30) }}</td>
            <td>@php $rc=match($p->peran_sistem){'pegawai'=>'primary','admin_kantah'=>'info','admin_kanwil'=>'dark',default=>'secondary'}; @endphp<span class="badge bg-{{ $rc }}">{{ $p->peran_label }}</span></td>
            <td class="text-center"><span class="badge bg-light text-dark">{{ $p->total_usulan_diajukan }}</span></td>
            <td class="text-center"><span class="badge bg-{{ $p->status_aktif?'success':'secondary' }}">{{ $p->status }}</span></td>
          </tr>
          @empty<tr><td colspan="9" class="text-center py-4 text-muted"><i class="bi bi-people d-block fs-3 mb-2"></i>Tidak ada data pegawai.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
  @if($data->hasPages())<div class="card-footer bg-white">{{ $data->withQueryString()->links() }}</div>@endif
</div>
@endsection
