@extends('layouts.app')
@section('title','Detail Usulan')
@section('page-title','Detail Usulan Kepegawaian')
@section('content')
<div class="row">
  <div class="col-lg-8">
    <div class="card border-0 shadow-sm mb-3">
      <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-semibold"><i class="bi bi-file-earmark-text me-2"></i>{{ $usulan->no_usulan }}</h6>
        @php $cls=match($usulan->kelompok_status){'Pending'=>'warning text-dark','Revisi'=>'danger','Diterima'=>'success','Ditolak'=>'secondary',default=>'light text-dark'}; @endphp
        <span class="badge bg-{{ $cls }} status-badge">{{ $usulan->label_status }}</span>
      </div>
      <div class="card-body">
        <div class="row g-3">
          <div class="col-md-6"><div class="text-muted small">Nama Pegawai</div><div class="fw-semibold">{{ $usulan->pengguna->nama_lengkap }}</div></div>
          <div class="col-md-6"><div class="text-muted small">NIP</div><div class="fw-semibold">{{ $usulan->pengguna->nip }}</div></div>
          <div class="col-md-6"><div class="text-muted small">Jabatan</div><div class="fw-semibold">{{ $usulan->pengguna->jabatan ?? '-' }}</div></div>
          <div class="col-md-6"><div class="text-muted small">Pangkat / Golongan</div><div class="fw-semibold">{{ $usulan->pengguna->pangkat }} / {{ $usulan->pengguna->golongan }}</div></div>
          <div class="col-md-6"><div class="text-muted small">Kantor Pertanahan</div><div class="fw-semibold">{{ $usulan->kantah->nama_kantah }}</div></div>
          <div class="col-md-6"><div class="text-muted small">Jenis Usulan</div><div class="fw-semibold">{{ $usulan->jenisUsulan->nama_jenis }}</div></div>
          <div class="col-md-6"><div class="text-muted small">Tanggal Pengajuan</div><div class="fw-semibold">{{ $usulan->tanggal_pengajuan->format('d M Y H:i') }}</div></div>
          @if($usulan->keterangan_pengaju)
          <div class="col-12"><div class="text-muted small">Keterangan Pengaju</div><div class="small mt-1">{{ $usulan->keterangan_pengaju }}</div></div>
          @endif
        </div>
      </div>
    </div>
    <div class="card border-0 shadow-sm mb-3">
      <div class="card-header bg-white border-bottom d-flex align-items-center justify-content-between">
        <h6 class="mb-0 fw-semibold"><i class="bi bi-paperclip me-2"></i>Berkas Diunggah</h6>
        <span class="badge bg-primary rounded-pill">{{ $usulan->berkas->count() }}</span>
      </div>
      <div class="card-body p-0">
        @forelse($usulan->berkas as $berkas)
        <div class="d-flex align-items-center justify-content-between p-3 border-bottom">
          <div class="d-flex align-items-center gap-3">
            <i class="bi bi-file-earmark-{{ $berkas->jenis_file==='pdf'?'pdf text-danger':'image text-primary' }} fs-4"></i>
            <div><div class="fw-semibold small">{{ $berkas->nama_berkas }}</div><div class="text-muted" style="font-size:11px;">{{ $berkas->nama_file_asli }} · {{ $berkas->ukuran_file }} KB</div></div>
          </div>
          <div class="d-flex gap-2">
            <a href="{{ $berkas->url }}" target="_blank" class="btn btn-sm btn-outline-primary"><i class="bi bi-download me-1"></i>Unduh</a>
            @if(auth()->user()->isPegawai()&&in_array($usulan->status,['draft','perbaikan_kantah','perbaikan_kanwil']))
            <form method="POST" action="{{ route('berkas.destroy',$berkas) }}">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus berkas ini?')"><i class="bi bi-trash"></i></button></form>
            @endif
          </div>
        </div>
        @empty<div class="text-center py-3 text-muted small">Tidak ada berkas diunggah.</div>
        @endforelse
      </div>
    </div>
    @if($usulan->catatan_kantah||$usulan->catatan_kanwil)
    <div class="card border-0 shadow-sm">
      <div class="card-header bg-white border-bottom"><h6 class="mb-0 fw-semibold"><i class="bi bi-chat-left-text me-2"></i>Catatan Verifikasi</h6></div>
      <div class="card-body">
        @if($usulan->catatan_kantah)<div class="mb-3"><div class="fw-semibold small text-primary mb-1">Catatan Admin Kantah:</div><div class="alert alert-primary py-2 small mb-0">{{ $usulan->catatan_kantah }}</div></div>@endif
        @if($usulan->catatan_kanwil)<div><div class="fw-semibold small text-success mb-1">Catatan Admin Kanwil:</div><div class="alert alert-success py-2 small mb-0">{{ $usulan->catatan_kanwil }}</div></div>@endif
      </div>
    </div>
    @endif
  </div>
  <div class="col-lg-4">
    <div class="card border-0 shadow-sm">
      <div class="card-header bg-white border-bottom"><h6 class="mb-0 fw-semibold"><i class="bi bi-clock-history me-2"></i>Riwayat Proses</h6></div>
      <div class="card-body">
        @php $steps=[['Diajukan',$usulan->tanggal_pengajuan,$usulan->pengguna->nama_lengkap,true],['Verifikasi Kantah',$usulan->tanggal_verif_kantah,$usulan->verifikatorKantah?->nama_lengkap,!!$usulan->tanggal_verif_kantah],['Verifikasi Kanwil',$usulan->tanggal_verif_kanwil,$usulan->verifikatorKanwil?->nama_lengkap,!!$usulan->tanggal_verif_kanwil]]; @endphp
        @foreach($steps as $i=>[$title,$tgl,$actor,$done])
        <div class="d-flex gap-3 {{ $i<count($steps)-1?'mb-3':'' }}">
          <div class="text-center" style="flex-shrink:0;">
            <div class="rounded-circle d-flex align-items-center justify-content-center {{ $done?'bg-success':'bg-secondary' }}" style="width:32px;height:32px;"><i class="bi bi-{{ $done?'check':'clock' }} text-white small"></i></div>
            @if($i<count($steps)-1)<div style="width:2px;height:28px;background:#dee2e6;margin:4px auto;"></div>@endif
          </div>
          <div class="pt-1">
            <div class="fw-semibold small">{{ $title }}</div>
            @if($tgl)<div class="text-muted" style="font-size:11px;">{{ \Carbon\Carbon::parse($tgl)->format('d M Y H:i') }}</div><div class="text-muted" style="font-size:11px;">{{ $actor }}</div>
            @else<div class="text-muted small">Belum diproses</div>@endif
          </div>
        </div>
        @endforeach
      </div>
    </div>
    <div class="mt-3">
      @if(auth()->user()->isAdminKantah()&&$usulan->status==='menunggu_kantah')
      <a href="{{ route('verifikasi.kantah.show',$usulan) }}" class="btn btn-success w-100"><i class="bi bi-check2-circle me-1"></i>Verifikasi Usulan Ini</a>
      @elseif(auth()->user()->isAdminKanwil()&&$usulan->status==='menunggu_kanwil')
      <a href="{{ route('verifikasi.kanwil.show',$usulan) }}" class="btn btn-success w-100"><i class="bi bi-check2-circle me-1"></i>Verifikasi Usulan Ini</a>
      @endif
      <a href="{{ route('usulan.index') }}" class="btn btn-outline-secondary w-100 mt-2"><i class="bi bi-arrow-left me-1"></i>Kembali ke Daftar</a>
    </div>
  </div>
</div>
@endsection
