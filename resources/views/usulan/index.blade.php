@extends('layouts.app')
@section('title','Daftar Usulan')
@section('page-title','Monitoring Status Usulan')
@section('content')
<div class="card border-0 shadow-sm mb-3">
  <div class="card-body py-2">
    <form method="GET" class="row g-2 align-items-end">
      <div class="col-md-4"><input type="text" name="q" class="form-control form-control-sm" placeholder="Cari nama pegawai / no. usulan..." value="{{ request('q') }}"></div>
      <div class="col-md-2">
        <select name="status" class="form-select form-select-sm">
          <option value="">Semua Status</option>
          @foreach(['menunggu_kantah'=>'Menunggu Kantah','perbaikan_kantah'=>'Perbaikan Kantah','disetujui_kantah'=>'Disetujui Kantah','menunggu_kanwil'=>'Menunggu Kanwil','perbaikan_kanwil'=>'Perbaikan Kanwil','disetujui_kanwil'=>'Disetujui','ditolak'=>'Ditolak'] as $val=>$lbl)
          <option value="{{ $val }}" {{ request('status')==$val?'selected':'' }}>{{ $lbl }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-2">
        <select name="jenis" class="form-select form-select-sm">
          <option value="">Semua Jenis</option>
          @foreach($jenisOptions as $j)<option value="{{ $j->id_jenis_usulan }}" {{ request('jenis')==$j->id_jenis_usulan?'selected':'' }}>{{ $j->nama_jenis }}</option>@endforeach
        </select>
      </div>
      <div class="col-md-2"><button type="submit" class="btn btn-sm btn-primary w-100"><i class="bi bi-search me-1"></i>Filter</button></div>
      <div class="col-md-2">
        @if(auth()->user()->isPegawai())
        <a href="{{ route('usulan.create') }}" class="btn btn-sm btn-success w-100"><i class="bi bi-plus-circle me-1"></i>Ajukan Baru</a>
        @else
        <a href="{{ route('laporan.status') }}" class="btn btn-sm btn-outline-secondary w-100"><i class="bi bi-file-earmark-text me-1"></i>Laporan</a>
        @endif
      </div>
    </form>
  </div>
</div>
<div class="card border-0 shadow-sm">
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
          <tr>
            <th class="ps-3 small">No. Usulan</th>
            <th class="small">Pegawai</th>
            <th class="small">Jenis Usulan</th>
            @if(!auth()->user()->isPegawai())<th class="small">Kantah</th>@endif
            <th class="small">Tgl Pengajuan</th>
            <th class="small">Status</th>
            <th class="text-center small">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($usulan as $u)
          <tr>
            <td class="ps-3 fw-semibold small">{{ $u->no_usulan }}</td>
            <td><div class="fw-semibold small">{{ $u->pengguna->nama_lengkap }}</div><div class="text-muted" style="font-size:11px;">{{ $u->pengguna->nip }}</div></td>
            <td class="small">{{ $u->jenisUsulan->nama_jenis }}</td>
            @if(!auth()->user()->isPegawai())<td class="small">{{ Str::limit($u->kantah->nama_kantah,25) }}</td>@endif
            <td class="small">{{ $u->tanggal_pengajuan->format('d M Y') }}</td>
            <td>
              @php $cls=match($u->kelompok_status){'Pending'=>'warning text-dark','Revisi'=>'danger','Diterima'=>'success','Ditolak'=>'secondary',default=>'light text-dark'}; @endphp
              <span class="badge bg-{{ $cls }} status-badge">{{ $u->label_status }}</span>
            </td>
            <td class="text-center">
              <a href="{{ route('usulan.show',$u) }}" class="btn btn-sm btn-outline-primary me-1"><i class="bi bi-eye"></i></a>
              @if(auth()->user()->isAdminKantah()&&$u->status==='menunggu_kantah')
              <a href="{{ route('verifikasi.kantah.show',$u) }}" class="btn btn-sm btn-success"><i class="bi bi-check2-circle"></i></a>
              @endif
              @if(auth()->user()->isAdminKanwil()&&$u->status==='menunggu_kanwil')
              <a href="{{ route('verifikasi.kanwil.show',$u) }}" class="btn btn-sm btn-success"><i class="bi bi-check2-circle"></i></a>
              @endif
            </td>
          </tr>
          @empty
          <tr><td colspan="{{ auth()->user()->isPegawai()?6:7 }}" class="text-center py-5 text-muted"><i class="bi bi-inbox d-block fs-2 mb-2"></i>Tidak ada usulan ditemukan.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
  @if($usulan->hasPages())<div class="card-footer bg-white">{{ $usulan->withQueryString()->links() }}</div>@endif
</div>
@endsection
