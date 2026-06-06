{{-- resources/views/periode_kegiatan/edit.blade.php --}}
@extends('layouts.app')
@section('title','Edit Periode Kegiatan')
@section('page-title','Edit Periode Kegiatan')

@section('content')
<div class="row justify-content-center">
  <div class="col-lg-8">

    <form method="POST" action="{{ route('periode.update', $periode) }}">
      @csrf @method('PUT')

      <div class="card border-0 shadow-sm mb-3">
        <div class="card-header bg-white border-bottom">
          <h6 class="mb-0 fw-semibold">
            <i class="bi bi-pencil me-2 text-warning"></i>Edit Informasi Kegiatan
          </h6>
        </div>
        <div class="card-body">
          <div class="row g-3">

            {{-- Jenis usulan (readonly saat edit) --}}
            <div class="col-md-12">
              <label class="form-label small fw-semibold">Jenis Usulan / Kegiatan</label>
              <input type="text" class="form-control bg-light"
                     value="{{ $periode->jenisUsulan->nama_jenis }}" readonly>
              <div class="form-text">Jenis usulan tidak dapat diubah setelah dibuat.</div>
            </div>

            {{-- Judul --}}
            <div class="col-md-12">
              <label class="form-label small fw-semibold">
                Judul Periode <span class="text-danger">*</span>
              </label>
              <input type="text" name="judul"
                     class="form-control @error('judul') is-invalid @enderror"
                     value="{{ old('judul', $periode->judul) }}"
                     maxlength="200" required>
              @error('judul')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            {{-- Deskripsi --}}
            <div class="col-md-12">
              <label class="form-label small fw-semibold">Deskripsi / Informasi Tambahan</label>
              <textarea name="deskripsi" rows="3"
                        class="form-control @error('deskripsi') is-invalid @enderror"
                        placeholder="Tuliskan catatan atau informasi penting...">{{ old('deskripsi', $periode->deskripsi) }}</textarea>
              @error('deskripsi')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

          </div>
        </div>
      </div>

      <div class="card border-0 shadow-sm mb-3">
        <div class="card-header bg-white border-bottom">
          <h6 class="mb-0 fw-semibold">
            <i class="bi bi-clock me-2 text-warning"></i>Pengaturan Waktu
          </h6>
        </div>
        <div class="card-body">
          <div class="row g-3">

            <div class="col-md-6">
              <label class="form-label small fw-semibold">
                Tanggal & Waktu Buka <span class="text-danger">*</span>
              </label>
              <input type="datetime-local" name="tanggal_buka"
                     class="form-control @error('tanggal_buka') is-invalid @enderror"
                     value="{{ old('tanggal_buka', $periode->tanggal_buka->format('Y-m-d\TH:i')) }}"
                     required>
              @error('tanggal_buka')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="col-md-6">
              <label class="form-label small fw-semibold">
                Tanggal & Waktu Tutup <span class="text-danger">*</span>
              </label>
              <input type="datetime-local" name="tanggal_tutup"
                     class="form-control @error('tanggal_tutup') is-invalid @enderror"
                     value="{{ old('tanggal_tutup', $periode->tanggal_tutup->format('Y-m-d\TH:i')) }}"
                     required>
              @error('tanggal_tutup')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="col-md-12">
              <label class="form-label small fw-semibold">
                Batas Waktu Verifikasi Kantah
                <span class="text-muted fw-normal">(opsional)</span>
              </label>
              <input type="datetime-local" name="batas_kantah"
                     class="form-control @error('batas_kantah') is-invalid @enderror"
                     value="{{ old('batas_kantah', $periode->batas_kantah?->format('Y-m-d\TH:i')) }}">
              @error('batas_kantah')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

          </div>
        </div>
      </div>

      <div class="d-flex gap-2 justify-content-between">
        <a href="{{ route('periode.show', $periode) }}" class="btn btn-secondary">
          <i class="bi bi-arrow-left me-1"></i>Batal
        </a>
        <button type="submit" class="btn btn-warning">
          <i class="bi bi-check-circle me-1"></i>Simpan Perubahan
        </button>
      </div>

    </form>
  </div>
</div>
@endsection
