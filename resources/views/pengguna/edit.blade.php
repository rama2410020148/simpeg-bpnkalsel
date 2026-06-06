{{-- resources/views/pengguna/edit.blade.php --}}
@extends('layouts.app')
@section('title','Edit Pengguna')
@section('page-title','Edit Data Pengguna')

@section('content')
<div class="row justify-content-center">
  <div class="col-lg-8">

    <form method="POST" action="{{ route('pengguna.update', $pengguna) }}">
      @csrf @method('PUT')

      {{-- Informasi Akun --}}
      <div class="card border-0 shadow-sm mb-3">
        <div class="card-header bg-white border-bottom">
          <h6 class="mb-0 fw-semibold">
            <i class="bi bi-person-badge me-2 text-warning"></i>Edit Informasi Akun
          </h6>
        </div>
        <div class="card-body">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label small fw-semibold">NIP <span class="text-danger">*</span></label>
              <input type="text" name="nip"
                     class="form-control @error('nip') is-invalid @enderror"
                     value="{{ old('nip', $pengguna->nip) }}" maxlength="30" required>
              @error('nip')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
              <input type="text" name="nama_lengkap"
                     class="form-control @error('nama_lengkap') is-invalid @enderror"
                     value="{{ old('nama_lengkap', $pengguna->nama_lengkap) }}" maxlength="100" required>
              @error('nama_lengkap')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Alamat E-mail <span class="text-danger">*</span></label>
              <input type="email" name="email"
                     class="form-control @error('email') is-invalid @enderror"
                     value="{{ old('email', $pengguna->email) }}" maxlength="100" required>
              @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Role <span class="text-danger">*</span></label>
              <select name="role" id="roleSelect"
                      class="form-select @error('role') is-invalid @enderror" required>
                <option value="pegawai"      {{ old('role',$pengguna->role)=='pegawai'     ?'selected':'' }}>Pegawai</option>
                <option value="admin_kantah" {{ old('role',$pengguna->role)=='admin_kantah'?'selected':'' }}>Admin Kantah</option>
                <option value="admin_kanwil" {{ old('role',$pengguna->role)=='admin_kanwil'?'selected':'' }}>Admin Kanwil</option>
              </select>
              @error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-12" id="kantahGroup">
              <label class="form-label small fw-semibold">Kantor Pertanahan</label>
              <select name="id_kantah" class="form-select @error('id_kantah') is-invalid @enderror" id="kantahSelect">
                <option value="">-- Pilih Kantah --</option>
                @foreach($kantahList as $k)
                <option value="{{ $k->id_kantah }}"
                        {{ old('id_kantah',$pengguna->id_kantah)==$k->id_kantah?'selected':'' }}>
                  {{ $k->nama_kantah }}
                </option>
                @endforeach
              </select>
              @error('id_kantah')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Status Akun</label>
              <select name="status_aktif" class="form-select">
                <option value="1" {{ old('status_aktif',$pengguna->status_aktif)==1?'selected':'' }}>Aktif</option>
                <option value="0" {{ old('status_aktif',$pengguna->status_aktif)==0?'selected':'' }}>Nonaktif</option>
              </select>
            </div>
          </div>
        </div>
      </div>

      {{-- Data Kepegawaian --}}
      <div class="card border-0 shadow-sm mb-3">
        <div class="card-header bg-white border-bottom">
          <h6 class="mb-0 fw-semibold"><i class="bi bi-award me-2 text-warning"></i>Data Kepegawaian</h6>
        </div>
        <div class="card-body">
          <div class="row g-3">
            <div class="col-md-12">
              <label class="form-label small fw-semibold">Jabatan</label>
              <input type="text" name="jabatan" class="form-control"
                     value="{{ old('jabatan', $pengguna->jabatan) }}" maxlength="100">
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Pangkat</label>
              <input type="text" name="pangkat" class="form-control"
                     value="{{ old('pangkat', $pengguna->pangkat) }}" maxlength="100">
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Golongan</label>
              <select name="golongan" class="form-select">
                <option value="">-- Pilih Golongan --</option>
                @foreach(['I/a','I/b','I/c','I/d','II/a','II/b','II/c','II/d',
                           'III/a','III/b','III/c','III/d','IV/a','IV/b','IV/c','IV/d','IV/e'] as $g)
                <option value="{{ $g }}"
                        {{ old('golongan',$pengguna->golongan)==$g?'selected':'' }}>{{ $g }}</option>
                @endforeach
              </select>
            </div>
          </div>
        </div>
      </div>

      <div class="d-flex gap-2 justify-content-between">
        <a href="{{ route('pengguna.show', $pengguna) }}" class="btn btn-secondary">
          <i class="bi bi-arrow-left me-1"></i>Kembali
        </a>
        <button type="submit" class="btn btn-warning">
          <i class="bi bi-check-circle me-1"></i>Simpan Perubahan
        </button>
      </div>
    </form>

    {{-- Reset Password Card (terpisah dari form edit) --}}
    <div class="card border-0 shadow-sm mt-4 border-warning">
      <div class="card-header bg-warning bg-opacity-10 border-bottom border-warning">
        <h6 class="mb-0 fw-semibold text-warning">
          <i class="bi bi-shield-lock me-2"></i>Reset Kata Sandi
        </h6>
      </div>
      <div class="card-body">
        <p class="text-muted small mb-3">
          Isi form di bawah hanya jika ingin mengganti kata sandi pengguna ini.
          Biarkan kosong jika tidak ingin mengubah kata sandi.
        </p>
        <form method="POST" action="{{ route('pengguna.reset-password', $pengguna) }}">
          @csrf
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Kata Sandi Baru <span class="text-danger">*</span></label>
              <div class="input-group">
                <input type="password" name="password" id="newPass"
                       class="form-control @error('password') is-invalid @enderror"
                       placeholder="Minimal 8 karakter" minlength="8">
                <button type="button" class="btn btn-outline-secondary"
                        onclick="toggleVis('newPass','eyeNew')">
                  <i class="bi bi-eye" id="eyeNew"></i>
                </button>
              </div>
              @error('password')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Konfirmasi Kata Sandi <span class="text-danger">*</span></label>
              <div class="input-group">
                <input type="password" name="password_confirmation" id="confPass"
                       class="form-control" placeholder="Ulangi kata sandi baru">
                <button type="button" class="btn btn-outline-secondary"
                        onclick="toggleVis('confPass','eyeConf')">
                  <i class="bi bi-eye" id="eyeConf"></i>
                </button>
              </div>
            </div>
          </div>
          <div class="mt-3">
            <button type="submit" class="btn btn-warning"
                    onclick="return confirm('Reset kata sandi {{ $pengguna->nama_lengkap }}?')">
              <i class="bi bi-shield-check me-1"></i>Reset Kata Sandi
            </button>
          </div>
        </form>
      </div>
    </div>

  </div>
</div>
@endsection

@push('scripts')
<script>
function toggleVis(inputId, iconId) {
  const inp = document.getElementById(inputId);
  const ico = document.getElementById(iconId);
  inp.type = inp.type === 'password' ? 'text' : 'password';
  ico.className = inp.type === 'text' ? 'bi bi-eye-slash' : 'bi bi-eye';
}
const roleSelect  = document.getElementById('roleSelect');
const kantahGroup = document.getElementById('kantahGroup');
const kantahSel   = document.getElementById('kantahSelect');
function updateKantah() {
  const hide = roleSelect.value === 'admin_kanwil';
  kantahGroup.style.display = hide ? 'none' : '';
  kantahSel.required = !hide && roleSelect.value !== '';
}
roleSelect.addEventListener('change', updateKantah);
updateKantah();
</script>
@endpush
