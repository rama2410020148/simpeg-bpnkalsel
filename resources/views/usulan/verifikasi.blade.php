@extends('layouts.app')
@section('title','Verifikasi Usulan')
@section('page-title','Verifikasi Usulan Kepegawaian')
@section('content')
<div class="row">
  <div class="col-lg-8">
    <div class="card border-0 shadow-sm mb-3">
      <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-semibold"><i class="bi bi-person-badge me-2"></i>Informasi Pengaju</h6>
        @php $cls=match($usulan->kelompok_status){'Pending'=>'warning text-dark','Revisi'=>'danger','Diterima'=>'success',default=>'secondary'}; @endphp
        <span class="badge bg-{{ $cls }} status-badge">{{ $usulan->label_status }}</span>
      </div>
      <div class="card-body">
        <div class="row g-3">
          <div class="col-md-6"><div class="text-muted small">No. Usulan</div><div class="fw-semibold">{{ $usulan->no_usulan }}</div></div>
          <div class="col-md-6"><div class="text-muted small">Jenis Usulan</div><div class="fw-semibold">{{ $usulan->jenisUsulan->nama_jenis }}</div></div>
          <div class="col-md-6"><div class="text-muted small">Nama Pegawai</div><div class="fw-semibold">{{ $usulan->pengguna->nama_lengkap }}</div></div>
          <div class="col-md-6"><div class="text-muted small">NIP</div><div class="fw-semibold">{{ $usulan->pengguna->nip }}</div></div>
          <div class="col-md-6"><div class="text-muted small">Jabatan</div><div class="fw-semibold">{{ $usulan->pengguna->jabatan ?? '-' }}</div></div>
          <div class="col-md-6"><div class="text-muted small">Pangkat / Golongan</div><div class="fw-semibold">{{ $usulan->pengguna->pangkat }} / {{ $usulan->pengguna->golongan }}</div></div>
          <div class="col-md-6"><div class="text-muted small">Tanggal Pengajuan</div><div class="fw-semibold">{{ $usulan->tanggal_pengajuan->format('d M Y H:i') }}</div></div>
          <div class="col-md-6"><div class="text-muted small">Kantah</div><div class="fw-semibold">{{ $usulan->kantah->nama_kantah }}</div></div>
          @if($usulan->keterangan_pengaju)<div class="col-12"><div class="text-muted small">Keterangan Pengaju</div><div class="small">{{ $usulan->keterangan_pengaju }}</div></div>@endif
        </div>
      </div>
    </div>
    <div class="card border-0 shadow-sm mb-3">
      <div class="card-header bg-white border-bottom d-flex align-items-center justify-content-between">
        <h6 class="mb-0 fw-semibold"><i class="bi bi-paperclip me-2"></i>Berkas Diunggah</h6>
        <span class="badge bg-primary rounded-pill">{{ $usulan->berkas->count() }}</span>
      </div>
      <div class="card-body p-0">
        @forelse($usulan->berkas as $b)
        <div class="d-flex align-items-center justify-content-between p-3 border-bottom">
          <div class="d-flex align-items-center gap-3">
            <i class="bi bi-file-earmark-{{ $b->jenis_file==='pdf'?'pdf text-danger':'image text-primary' }} fs-4"></i>
            <div><div class="fw-semibold small">{{ $b->nama_berkas }}</div><div class="text-muted" style="font-size:11px;">{{ $b->nama_file_asli }} · {{ $b->ukuran_file }} KB</div></div>
          </div>
          <a href="{{ $b->url }}" target="_blank" class="btn btn-sm btn-outline-primary"><i class="bi bi-download me-1"></i>Unduh & Periksa</a>
        </div>
        @empty<div class="text-center py-3 text-muted small">Tidak ada berkas diunggah.</div>
        @endforelse
      </div>
    </div>
    @if(
      (auth()->user()->isAdminKantah()&&$usulan->status==='menunggu_kantah')||
      (auth()->user()->isAdminKanwil()&&$usulan->status==='menunggu_kanwil')
    )
    <div class="card border-0 shadow-sm">
      <div class="card-header bg-white border-bottom"><h6 class="mb-0 fw-semibold"><i class="bi bi-clipboard-check me-2 text-success"></i>Keputusan Verifikasi</h6></div>
      <div class="card-body">
        @php
          $action=auth()->user()->isAdminKantah()?route('verifikasi.kantah.proses',$usulan):route('verifikasi.kanwil.proses',$usulan);
          $fieldCatatan=auth()->user()->isAdminKantah()?'catatan_kantah':'catatan_kanwil';
        @endphp
        <form method="POST" action="{{ $action }}">
          @csrf
          <div class="mb-4">
            <label class="form-label small fw-semibold">Catatan Verifikasi</label>
            <textarea name="{{ $fieldCatatan }}" class="form-control" rows="4" placeholder="Tuliskan catatan, alasan persetujuan, atau perbaikan yang diperlukan..."></textarea>
            <div class="form-text">Catatan wajib diisi jika mengembalikan atau menolak usulan.</div>
          </div>
          <div class="d-flex gap-2 justify-content-end flex-wrap">
            @if(auth()->user()->isAdminKanwil())
            <button type="submit" name="aksi" value="tolak" class="btn btn-outline-danger" onclick="return confirm('Yakin ingin menolak usulan ini? Tindakan tidak dapat dibatalkan.')"><i class="bi bi-x-circle me-1"></i>Tolak Usulan</button>
            @endif
            <button type="submit" name="aksi" value="kembalikan" class="btn btn-warning" onclick="return confirm('Kembalikan usulan untuk diperbaiki?')"><i class="bi bi-arrow-counterclockwise me-1"></i>Kembalikan untuk Perbaikan</button>
            <button type="submit" name="aksi" value="setujui" class="btn btn-success" onclick="return confirm('Setujui dan teruskan usulan ini?')">
              <i class="bi bi-check-circle me-1"></i>
              {{ auth()->user()->isAdminKantah()?'Setujui & Teruskan ke Kanwil':'Setujui — Siap ke Pusat' }}
            </button>
          </div>
        </form>
      </div>
    </div>
    @endif
  </div>
  <div class="col-lg-4">
    <div class="card border-0 shadow-sm">
      <div class="card-header bg-white border-bottom"><h6 class="mb-0 fw-semibold"><i class="bi bi-clock-history me-2"></i>Riwayat Verifikasi</h6></div>
      <div class="card-body">
        @php $steps=[['Diajukan',$usulan->tanggal_pengajuan,$usulan->pengguna->nama_lengkap,null,true],['Verifikasi Kantah',$usulan->tanggal_verif_kantah,$usulan->verifikatorKantah?->nama_lengkap,$usulan->catatan_kantah,!!$usulan->tanggal_verif_kantah],['Verifikasi Kanwil',$usulan->tanggal_verif_kanwil,$usulan->verifikatorKanwil?->nama_lengkap,$usulan->catatan_kanwil,!!$usulan->tanggal_verif_kanwil]]; @endphp
        @foreach($steps as $i=>[$title,$tgl,$actor,$catatan,$done])
        <div class="d-flex gap-3 {{ $i<count($steps)-1?'mb-3':'' }}">
          <div class="text-center" style="flex-shrink:0;">
            <div class="rounded-circle d-flex align-items-center justify-content-center {{ $done?'bg-success':'bg-light border' }}" style="width:32px;height:32px;">
              <i class="bi bi-{{ $done?'check text-white':'clock text-secondary' }} small"></i>
            </div>
            @if($i<count($steps)-1)<div style="width:2px;height:30px;background:#dee2e6;margin:4px auto;"></div>@endif
          </div>
          <div class="pt-1">
            <div class="fw-semibold small">{{ $title }}</div>
            @if($tgl)
              <div class="text-muted" style="font-size:11px;">{{ \Carbon\Carbon::parse($tgl)->format('d M Y H:i') }}</div>
              <div class="text-muted" style="font-size:11px;">{{ $actor }}</div>
              @if($catatan)<div class="alert alert-light py-1 px-2 mt-1 small mb-0">{{ $catatan }}</div>@endif
            @else<div class="text-muted small">Belum diproses</div>@endif
          </div>
        </div>
        @endforeach
      </div>
    </div>
    <div class="mt-3"><a href="{{ route('usulan.index') }}" class="btn btn-outline-secondary w-100"><i class="bi bi-arrow-left me-1"></i>Kembali ke Daftar</a></div>
  </div>
</div>
@endsection
