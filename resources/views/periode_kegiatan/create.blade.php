{{-- resources/views/periode_kegiatan/create.blade.php --}}
@extends('layouts.app')
@section('title','Buat Periode Kegiatan')
@section('page-title','Buat Periode Kegiatan Baru')

@section('content')
<div class="row justify-content-center">
  <div class="col-lg-8">

    <div class="alert alert-info border-0 small mb-3">
      <i class="bi bi-lightbulb-fill me-2"></i>
      Periode yang dibuat akan tersimpan sebagai <strong>Draft</strong> terlebih dahulu.
      Aktifkan periode saat siap untuk membuka pengajuan dan mengirim notifikasi ke seluruh
      Pegawai dan Admin Kantah.
    </div>

    <form method="POST" action="{{ route('periode.store') }}">
      @csrf

      <div class="card border-0 shadow-sm mb-3">
        <div class="card-header bg-white border-bottom">
          <h6 class="mb-0 fw-semibold">
            <i class="bi bi-calendar-event me-2 text-primary"></i>Informasi Kegiatan
          </h6>
        </div>
        <div class="card-body">
          <div class="row g-3">

            {{-- Jenis Usulan --}}
            <div class="col-md-12">
              <label class="form-label small fw-semibold">
                Jenis Usulan / Kegiatan <span class="text-danger">*</span>
              </label>
              <select name="id_jenis_usulan"
                      class="form-select @error('id_jenis_usulan') is-invalid @enderror"
                      required>
                <option value="">-- Pilih Jenis Kegiatan --</option>
                @foreach($jenisOptions as $j)
                <option value="{{ $j->id_jenis_usulan }}"
                        {{ old('id_jenis_usulan')==$j->id_jenis_usulan?'selected':'' }}>
                  {{ $j->nama_jenis }} ({{ $j->kode_jenis }})
                </option>
                @endforeach
              </select>
              @error('id_jenis_usulan')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            {{-- Judul --}}
            <div class="col-md-12">
              <label class="form-label small fw-semibold">
                Judul Periode <span class="text-danger">*</span>
              </label>
              <input type="text" name="judul"
                     class="form-control @error('judul') is-invalid @enderror"
                     placeholder="Contoh: Kenaikan Pangkat Periode April 2025"
                     value="{{ old('judul') }}" maxlength="200" required>
              @error('judul')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            {{-- Deskripsi --}}
            <div class="col-md-12">
              <label class="form-label small fw-semibold">
                Deskripsi / Informasi Tambahan
              </label>
              <textarea name="deskripsi" rows="3"
                        class="form-control @error('deskripsi') is-invalid @enderror"
                        placeholder="Tuliskan persyaratan khusus, catatan, atau informasi penting lainnya...">{{ old('deskripsi') }}</textarea>
              @error('deskripsi')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
              <div class="form-text">
                Teks ini akan disertakan dalam notifikasi yang dikirim ke Pegawai dan Kantah.
              </div>
            </div>

          </div>
        </div>
      </div>

      <div class="card border-0 shadow-sm mb-3">
        <div class="card-header bg-white border-bottom">
          <h6 class="mb-0 fw-semibold">
            <i class="bi bi-clock me-2 text-primary"></i>Pengaturan Waktu
          </h6>
        </div>
        <div class="card-body">
          <div class="row g-3">

            {{-- Tanggal Buka --}}
            <div class="col-md-6">
              <label class="form-label small fw-semibold">
                Tanggal & Waktu Buka <span class="text-danger">*</span>
              </label>
              <input type="datetime-local" name="tanggal_buka"
                     class="form-control @error('tanggal_buka') is-invalid @enderror"
                     value="{{ old('tanggal_buka') }}"
                     min="{{ now()->format('Y-m-d\TH:i') }}"
                     required>
              @error('tanggal_buka')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
              <div class="form-text">
                Pegawai mulai bisa mengajukan usulan sejak waktu ini.
              </div>
            </div>

            {{-- Tanggal Tutup --}}
            <div class="col-md-6">
              <label class="form-label small fw-semibold">
                Tanggal & Waktu Tutup <span class="text-danger">*</span>
              </label>
              <input type="datetime-local" name="tanggal_tutup"
                     class="form-control @error('tanggal_tutup') is-invalid @enderror"
                     value="{{ old('tanggal_tutup') }}"
                     required>
              @error('tanggal_tutup')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
              <div class="form-text">
                Pengajuan otomatis dikunci setelah waktu ini.
              </div>
            </div>

            {{-- Batas Kantah --}}
            <div class="col-md-12">
              <label class="form-label small fw-semibold">
                Batas Waktu Verifikasi Kantah
                <span class="text-muted fw-normal">(opsional)</span>
              </label>
              <input type="datetime-local" name="batas_kantah"
                     class="form-control @error('batas_kantah') is-invalid @enderror"
                     value="{{ old('batas_kantah') }}">
              @error('batas_kantah')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
              <div class="form-text">
                Jika diisi, Admin Kantah akan menerima peringatan batas waktu verifikasi.
                Harus di antara tanggal buka dan tutup.
              </div>
            </div>

          </div>

          {{-- Preview timeline --}}
          <div class="alert alert-light border mt-3 mb-0 small" id="timelinePreview"
               style="display:none;">
            <h6 class="fw-semibold mb-2"><i class="bi bi-diagram-3 me-1"></i>Preview Timeline</h6>
            <div id="timelineContent"></div>
          </div>

        </div>
      </div>

      <div class="d-flex gap-2 justify-content-end">
        <a href="{{ route('periode.index') }}" class="btn btn-secondary">
          <i class="bi bi-arrow-left me-1"></i>Batal
        </a>
        <button type="submit" class="btn btn-primary">
          <i class="bi bi-save me-1"></i>Simpan sebagai Draft
        </button>
      </div>

    </form>
  </div>
</div>
@endsection

@push('scripts')
<script>
const buka   = document.querySelector('[name=tanggal_buka]');
const tutup  = document.querySelector('[name=tanggal_tutup]');
const kantah = document.querySelector('[name=batas_kantah]');
const prev   = document.getElementById('timelinePreview');
const cont   = document.getElementById('timelineContent');

function updatePreview() {
  if (!buka.value || !tutup.value) { prev.style.display = 'none'; return; }
  prev.style.display = '';
  const b = new Date(buka.value);
  const t = new Date(tutup.value);
  const diffDays = Math.ceil((t - b) / 86400000);
  let html = `
    <div class="d-flex gap-2 align-items-center mb-1">
      <span class="badge bg-success">Buka</span>
      <span>${b.toLocaleDateString('id-ID',{day:'numeric',month:'long',year:'numeric',hour:'2-digit',minute:'2-digit'})}</span>
    </div>`;
  if (kantah.value) {
    const k = new Date(kantah.value);
    html += `
    <div class="d-flex gap-2 align-items-center mb-1">
      <span class="badge bg-warning text-dark">Batas Kantah</span>
      <span>${k.toLocaleDateString('id-ID',{day:'numeric',month:'long',year:'numeric',hour:'2-digit',minute:'2-digit'})}</span>
    </div>`;
  }
  html += `
    <div class="d-flex gap-2 align-items-center">
      <span class="badge bg-danger">Tutup</span>
      <span>${t.toLocaleDateString('id-ID',{day:'numeric',month:'long',year:'numeric',hour:'2-digit',minute:'2-digit'})}</span>
      <span class="text-muted">(durasi ${diffDays} hari)</span>
    </div>`;
  cont.innerHTML = html;

  // Sinkronisasi min untuk tanggal_tutup
  tutup.min = buka.value;
  if (kantah.value) {
    kantah.min = buka.value;
    kantah.max = tutup.value;
  }
}

buka.addEventListener('change', updatePreview);
tutup.addEventListener('change', updatePreview);
kantah.addEventListener('change', updatePreview);
</script>
@endpush
