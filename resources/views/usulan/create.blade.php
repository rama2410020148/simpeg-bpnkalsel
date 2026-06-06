@extends('layouts.app')
@section('title','Ajukan Usulan')
@section('page-title','Pengajuan Usulan Kepegawaian')
@section('content')
{{-- ── Banner info periode aktif ── --}}
<div id="bannerPeriode" class="alert alert-success border-0 shadow-sm mb-3" style="display:none;">
  <div class="d-flex align-items-start gap-2">
    <i class="bi bi-calendar-check-fill fs-5 mt-1 text-success"></i>
    <div>
      <strong class="d-block" id="bannerJudul"></strong>
      <span id="bannerTutup" class="small"></span>
      <span id="bannerKantah" class="small d-block text-muted"></span>
    </div>
  </div>
</div>

<div id="bannerTutupPeriode" class="alert alert-danger border-0 shadow-sm mb-3" style="display:none;">
  <div class="d-flex align-items-center gap-2">
    <i class="bi bi-lock-fill text-danger"></i>
    <div>
      <strong>Pengajuan Tidak Tersedia</strong>
      <p class="mb-0 small" id="pesanTutup">
        Belum ada periode pengajuan yang dibuka oleh Admin Kanwil untuk jenis usulan ini.
        Pantau notifikasi untuk mengetahui pembukaan periode.
      </p>
    </div>
  </div>
</div>

<div class="row justify-content-center">
  <div class="col-lg-8">
    <form method="POST" action="{{ route('usulan.store') }}" enctype="multipart/form-data">
      @csrf
      <div class="card border-0 shadow-sm mb-3">
        <div class="card-header bg-white border-bottom"><h6 class="mb-0 fw-semibold"><i class="bi bi-person-badge me-2 text-primary"></i>Data Pengaju</h6></div>
        <div class="card-body">
          <div class="row g-3">
            <div class="col-md-6"><label class="form-label small text-muted">Nama Lengkap</label><input class="form-control bg-light" value="{{ auth()->user()->nama_lengkap }}" readonly></div>
            <div class="col-md-6"><label class="form-label small text-muted">NIP</label><input class="form-control bg-light" value="{{ auth()->user()->nip }}" readonly></div>
            <div class="col-md-6"><label class="form-label small text-muted">Jabatan</label><input class="form-control bg-light" value="{{ auth()->user()->jabatan }}" readonly></div>
            <div class="col-md-6"><label class="form-label small text-muted">Pangkat / Golongan</label><input class="form-control bg-light" value="{{ auth()->user()->pangkat }} / {{ auth()->user()->golongan }}" readonly></div>
            <div class="col-md-6"><label class="form-label small text-muted">Kantor Pertanahan</label><input class="form-control bg-light" value="{{ auth()->user()->kantah?->nama_kantah ?? '-' }}" readonly></div>
          </div>
        </div>
      </div>
      <div class="card border-0 shadow-sm mb-3">
        <div class="card-header bg-white border-bottom"><h6 class="mb-0 fw-semibold"><i class="bi bi-file-earmark-text me-2 text-primary"></i>Detail Usulan</h6></div>
        <div class="card-body">
          <div class="mb-3">
            <label class="form-label small fw-semibold">Jenis Usulan <span class="text-danger">*</span></label>
            <select name="id_jenis_usulan" id="jenisSelect" class="form-select" required>
              <option value="">-- Pilih Jenis Usulan --</option>
              @foreach($jenis as $j)<option value="{{ $j->id_jenis_usulan }}" data-persyaratan="{{ $j->persyaratan }}" {{ old('id_jenis_usulan')==$j->id_jenis_usulan?'selected':'' }}>{{ $j->nama_jenis }}</option>@endforeach
            </select>
          </div>
          <div><label class="form-label small fw-semibold">Keterangan Pengajuan</label><textarea name="keterangan_pengaju" class="form-control" rows="3" placeholder="Tuliskan keterangan tambahan jika diperlukan...">{{ old('keterangan_pengaju') }}</textarea></div>
        </div>
      </div>
      <div class="card border-0 shadow-sm mb-3" id="berkasCard" style="display:none!important">
        <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
          <h6 class="mb-0 fw-semibold"><i class="bi bi-paperclip me-2 text-primary"></i>Berkas Persyaratan</h6>
          <span class="badge bg-warning text-dark" id="berkasCount"></span>
        </div>
        <div class="card-body">
          <div id="berkasContainer"></div>
          <button type="button" class="btn btn-sm btn-outline-primary mt-2" onclick="tambahBerkas()"><i class="bi bi-plus-circle me-1"></i>Tambah Berkas Lain</button>
        </div>
      </div>
      <div class="d-flex gap-2 justify-content-end">
        <a href="{{ route('usulan.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-left me-1"></i>Batal</a>
        
        <button type="submit" id="btnAjukan" class="btn btn-primary" disabled>
         <i class="bi bi-send me-1"></i>Ajukan Usulan
        </button>
        <div id="infoLock" class="text-muted small mt-2">
          <i class="bi bi-info-circle me-1"></i>
          Pilih jenis usulan terlebih dahulu untuk memeriksa ketersediaan periode.
        </div>
      </div>
    </form>
  </div>
</div>
@endsection
@push('scripts')
<script>
document.getElementById('jenisSelect').addEventListener('change',function(){
  const val=this.value,card=document.getElementById('berkasCard'),container=document.getElementById('berkasContainer');
  container.innerHTML='';
  const opt=this.options[this.selectedIndex];
  const persyaratan=opt?opt.dataset.persyaratan:'';
  if(!val||!persyaratan){card.style.setProperty('display','none','important');return;}
  card.style.removeProperty('display');
  const items=persyaratan.split(';').map(s=>s.trim()).filter(Boolean);
  document.getElementById('berkasCount').textContent=items.length+' berkas diperlukan';
  items.forEach((nama,i)=>{
    container.insertAdjacentHTML('beforeend',`
      <div class="border rounded p-3 mb-2 bg-light">
        <div class="row g-2 align-items-center">
          <div class="col-md-5"><label class="form-label small mb-1 fw-semibold text-primary">${i+1}. ${nama}</label><input type="hidden" name="nama_berkas[]" value="${nama}"></div>
          <div class="col-md-7"><input type="file" name="berkas[]" class="form-control form-control-sm" accept=".pdf,.jpg,.jpeg,.png"><div class="text-muted mt-1" style="font-size:11px;">Format: PDF/JPG/PNG • Maks. 5 MB</div></div>
        </div>
      </div>`);
  });
});
function tambahBerkas(){
  document.getElementById('berkasContainer').insertAdjacentHTML('beforeend',`
    <div class="border rounded p-3 mb-2">
      <div class="row g-2 align-items-center">
        <div class="col-md-5"><input type="text" name="nama_berkas[]" class="form-control form-control-sm" placeholder="Nama/Keterangan berkas tambahan"></div>
        <div class="col-md-6"><input type="file" name="berkas[]" class="form-control form-control-sm" accept=".pdf,.jpg,.jpeg,.png"></div>
        <div class="col-md-1 text-end"><button type="button" class="btn btn-sm btn-outline-danger" onclick="this.closest('.border').remove()"><i class="bi bi-trash"></i></button></div>
      </div>
    </div>`);
}
</script>
@endpush

{{-- ── Script cek periode via API ── --}}
@push('scripts')
<script>
const jenisSelect = document.getElementById('jenisSelect');
const btnAjukan   = document.getElementById('btnAjukan');
const infoLock    = document.getElementById('infoLock');
const bannerOk    = document.getElementById('bannerPeriode');
const bannerNo    = document.getElementById('bannerTutupPeriode');
const pesanTutup  = document.getElementById('pesanTutup');
const bannerJudul = document.getElementById('bannerJudul');
const bannerTutup = document.getElementById('bannerTutup');
const bannerKantah= document.getElementById('bannerKantah');

jenisSelect.addEventListener('change', async function () {
  const id = this.value;
  bannerOk.style.display = 'none';
  bannerNo.style.display = 'none';
  btnAjukan.disabled = true;
  infoLock.style.display = '';

  if (!id) return;

  try {
    const res  = await fetch(`/api/periode-aktif/${id}`);
    const data = await res.json();

    if (data.aktif) {
      bannerJudul.textContent = '📋 ' + data.judul;
      bannerTutup.textContent = '⏳ Batas pengajuan: ' + data.tanggal_tutup
                                + (data.sisa_hari !== null
                                   ? ` (${data.sisa_hari} hari lagi)` : '');
      bannerKantah.textContent = data.batas_kantah
        ? 'Batas verifikasi Kantah: ' + data.batas_kantah : '';
      bannerOk.style.display = '';
      btnAjukan.disabled = false;
      infoLock.style.display = 'none';
    } else {
      pesanTutup.textContent = data.pesan;
      bannerNo.style.display = '';
      infoLock.style.display = 'none';
    }
  } catch (e) {
    console.error('Gagal cek periode:', e);
  }
});
</script>
@endpush