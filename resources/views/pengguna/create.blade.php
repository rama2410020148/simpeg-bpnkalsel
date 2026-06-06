{{-- resources/views/pengguna/create.blade.php --}}
@extends('layouts.app')
@section('title','Tambah Pengguna')
@section('page-title','Tambah Pengguna Baru')

@section('content')
<div class="row justify-content-center">
  <div class="col-lg-8">

    <form method="POST" action="{{ route('pengguna.store') }}">
      @csrf

      {{-- Informasi Akun --}}
      <div class="card border-0 shadow-sm mb-3">
        <div class="card-header bg-white border-bottom">
          <h6 class="mb-0 fw-semibold">
            <i class="bi bi-person-badge me-2 text-primary"></i>Informasi Akun
          </h6>
        </div>
        <div class="card-body">
          <div class="row g-3">
            {{-- NIP --}}
            <div class="col-md-6">
              <label class="form-label small fw-semibold">
                NIP <span class="text-danger">*</span>
              </label>
              <input type="text" name="nip"
                     class="form-control @error('nip') is-invalid @enderror"
                     placeholder="Contoh: 199001012015011001"
                     value="{{ old('nip') }}" maxlength="30" required>
              @error('nip')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            {{-- Nama Lengkap --}}
            <div class="col-md-6">
              <label class="form-label small fw-semibold">
                Nama Lengkap <span class="text-danger">*</span>
              </label>
              <input type="text" name="nama_lengkap"
                     class="form-control @error('nama_lengkap') is-invalid @enderror"
                     placeholder="Nama lengkap beserta gelar"
                     value="{{ old('nama_lengkap') }}" maxlength="100" required>
              @error('nama_lengkap')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            {{-- Email --}}
            <div class="col-md-6">
              <label class="form-label small fw-semibold">
                Alamat E-mail <span class="text-danger">*</span>
              </label>
              <input type="email" name="email"
                     class="form-control @error('email') is-invalid @enderror"
                     placeholder="nama@kalsel.atrbpn.go.id"
                     value="{{ old('email') }}" maxlength="100" required>
              @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            {{-- Role --}}
            <div class="col-md-6">
              <label class="form-label small fw-semibold">
                Role / Hak Akses <span class="text-danger">*</span>
              </label>
              <select name="role" id="roleSelect"
                      class="form-select @error('role') is-invalid @enderror" required>
                <option value="">-- Pilih Role --</option>
                <option value="pegawai"      {{ old('role')=='pegawai'     ?'selected':'' }}>Pegawai</option>
                <option value="admin_kantah" {{ old('role')=='admin_kantah'?'selected':'' }}>Admin Kantah</option>
                <option value="admin_kanwil" {{ old('role')=='admin_kanwil'?'selected':'' }}>Admin Kanwil</option>
              </select>
              @error('role')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            {{-- Kantah (muncul jika bukan Admin Kanwil) --}}
            <div class="col-md-12" id="kantahGroup">
              <label class="form-label small fw-semibold">
                Kantor Pertanahan <span class="text-danger" id="kantahRequired">*</span>
              </label>
              <select name="id_kantah"
                      class="form-select @error('id_kantah') is-invalid @enderror"
                      id="kantahSelect">
                <option value="">-- Pilih Kantah --</option>
                @foreach($kantahList as $k)
                <option value="{{ $k->id_kantah }}"
                        {{ old('id_kantah')==$k->id_kantah ? 'selected' : '' }}>
                  {{ $k->nama_kantah }}
                </option>
                @endforeach
              </select>
              @error('id_kantah')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
              <div class="form-text">Wajib diisi untuk Pegawai dan Admin Kantah.</div>
            </div>

            {{-- Password --}}
            <div class="col-md-6">
              <label class="form-label small fw-semibold">
                Kata Sandi <span class="text-danger">*</span>
              </label>
              <div class="input-group">
                <input type="password" name="password" id="passInput"
                       class="form-control @error('password') is-invalid @enderror"
                       placeholder="Minimal 8 karakter" minlength="8" required>
                <button type="button" class="btn btn-outline-secondary"
                        onclick="toggleVis('passInput','eyePass')">
                  <i class="bi bi-eye" id="eyePass"></i>
                </button>
              </div>
              @error('password')
                <div class="text-danger small mt-1">{{ $message }}</div>
              @enderror
            </div>

            {{-- Konfirmasi Password --}}
            <div class="col-md-6">
              <label class="form-label small fw-semibold">
                Konfirmasi Kata Sandi <span class="text-danger">*</span>
              </label>
              <div class="input-group">
                <input type="password" name="password_confirmation" id="passConf"
                       class="form-control" placeholder="Ulangi kata sandi"
                       minlength="8" required>
                <button type="button" class="btn btn-outline-secondary"
                        onclick="toggleVis('passConf','eyeConf')">
                  <i class="bi bi-eye" id="eyeConf"></i>
                </button>
              </div>
            </div>

            {{-- Status --}}
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Status Akun</label>
              <select name="status_aktif" class="form-select">
                <option value="1" selected>Aktif</option>
                <option value="0">Nonaktif</option>
              </select>
            </div>
          </div>
        </div>
      </div>

      {{-- Data Kepegawaian --}}
      <div class="card border-0 shadow-sm mb-3">
        <div class="card-header bg-white border-bottom">
          <h6 class="mb-0 fw-semibold">
            <i class="bi bi-award me-2 text-primary"></i>Data Kepegawaian
            <span class="text-muted small fw-normal ms-1">(opsional)</span>
          </h6>
        </div>
        <div class="card-body">
          <div class="row g-3">
            <div class="col-md-12">
              <label class="form-label small fw-semibold">Jabatan</label>
              <input type="text" name="jabatan"
                     class="form-control"
                     placeholder="Contoh: Analis Pertanahan Muda"
                     value="{{ old('jabatan') }}" maxlength="100">
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Pangkat</label>
              <input type="text" name="pangkat"
                     class="form-control"
                     placeholder="Contoh: Penata"
                     value="{{ old('pangkat') }}" maxlength="100">
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Golongan</label>
              <select name="golongan" class="form-select">
                <option value="">-- Pilih Golongan --</option>
                @foreach(['I/a','I/b','I/c','I/d','II/a','II/b','II/c','II/d',
                           'III/a','III/b','III/c','III/d','IV/a','IV/b','IV/c','IV/d','IV/e'] as $g)
                <option value="{{ $g }}" {{ old('golongan')==$g?'selected':'' }}>{{ $g }}</option>
                @endforeach
              </select>
            </div>
          </div>
        </div>
      </div>

      {{-- Tombol --}}
      <div class="d-flex gap-2 justify-content-end">
        <a href="{{ route('pengguna.index') }}" class="btn btn-secondary">
          <i class="bi bi-arrow-left me-1"></i>Batal
        </a>
        <button type="submit" class="btn btn-primary">
          <i class="bi bi-person-plus me-1"></i>Simpan Pengguna
        </button>
      </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script>
// Toggle visibilitas password
function toggleVis(inputId, iconId) {
  const inp = document.getElementById(inputId);
  const ico = document.getElementById(iconId);
  if (inp.type === 'password') {
    inp.type = 'text';
    ico.className = 'bi bi-eye-slash';
  } else {
    inp.type = 'password';
    ico.className = 'bi bi-eye';
  }
}

// Sembunyikan / tampilkan field Kantah berdasarkan role
const roleSelect   = document.getElementById('roleSelect');
const kantahGroup  = document.getElementById('kantahGroup');
const kantahSelect = document.getElementById('kantahSelect');
const kantahReq    = document.getElementById('kantahRequired');

function updateKantahVisibility() {
  const role = roleSelect.value;
  if (role === 'admin_kanwil') {
    kantahGroup.style.display  = 'none';
    kantahSelect.required      = false;
    kantahReq.style.display    = 'none';
  } else {
    kantahGroup.style.display  = '';
    kantahSelect.required      = (role !== '');
    kantahReq.style.display    = '';
  }
}

roleSelect.addEventListener('change', updateKantahVisibility);
updateKantahVisibility(); // jalankan saat load (untuk old() value)
</script>
@endpush
