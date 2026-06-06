{{-- resources/views/pengguna/index.blade.php --}}
@extends('layouts.app')
@section('title','Manajemen Pengguna')
@section('page-title','Manajemen Pengguna')

@section('content')

{{-- Filter --}}
<div class="card border-0 shadow-sm mb-3">
  <div class="card-body py-2">
    <form method="GET" class="row g-2 align-items-end">
      <div class="col-md-3">
        <input type="text" name="q" class="form-control form-control-sm"
               placeholder="Cari NIP, nama, atau e-mail..."
               value="{{ request('q') }}">
      </div>
      <div class="col-md-2">
        <select name="role" class="form-select form-select-sm">
          <option value="">Semua Role</option>
          <option value="pegawai"      {{ request('role')=='pegawai'     ?'selected':'' }}>Pegawai</option>
          <option value="admin_kantah" {{ request('role')=='admin_kantah'?'selected':'' }}>Admin Kantah</option>
          <option value="admin_kanwil" {{ request('role')=='admin_kanwil'?'selected':'' }}>Admin Kanwil</option>
        </select>
      </div>
      <div class="col-md-3">
        <select name="kantah" class="form-select form-select-sm">
          <option value="">Semua Kantah</option>
          @foreach($kantahList as $k)
          <option value="{{ $k->id_kantah }}" {{ request('kantah')==$k->id_kantah?'selected':'' }}>
            {{ $k->nama_kantah }}
          </option>
          @endforeach
        </select>
      </div>
      <div class="col-md-2">
        <select name="status" class="form-select form-select-sm">
          <option value="">Semua Status</option>
          <option value="1" {{ request('status')=='1'?'selected':'' }}>Aktif</option>
          <option value="0" {{ request('status')=='0'?'selected':'' }}>Nonaktif</option>
        </select>
      </div>
      <div class="col-md-1">
        <button type="submit" class="btn btn-sm btn-primary w-100">
          <i class="bi bi-search"></i>
        </button>
      </div>
      <div class="col-md-1">
        <a href="{{ route('pengguna.index') }}" class="btn btn-sm btn-secondary w-100">
          <i class="bi bi-arrow-counterclockwise"></i>
        </a>
      </div>
    </form>
  </div>
</div>

<div class="card border-0 shadow-sm">
  <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
    <h6 class="mb-0 fw-semibold">
      <i class="bi bi-people me-2 text-primary"></i>
      Daftar Pengguna
      <span class="badge bg-primary ms-2">{{ $pengguna->total() }}</span>
    </h6>
    <a href="{{ route('pengguna.create') }}" class="btn btn-sm btn-primary">
      <i class="bi bi-person-plus me-1"></i>Tambah Pengguna
    </a>
  </div>

  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0 small">
        <thead class="table-light">
          <tr>
            <th class="ps-3">#</th>
            <th>NIP</th>
            <th>Nama Lengkap</th>
            <th>Jabatan / Pangkat</th>
            <th>Satuan Kerja</th>
            <th>Role</th>
            <th class="text-center">Status</th>
            <th class="text-center">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($pengguna as $p)
          <tr class="{{ !$p->status_aktif ? 'table-secondary' : '' }}">
            <td class="ps-3 text-muted">{{ $pengguna->firstItem() + $loop->index }}</td>
            <td class="fw-semibold">{{ $p->nip }}</td>
            <td>
              <div class="fw-semibold">{{ $p->nama_lengkap }}</div>
              <div class="text-muted" style="font-size:11px;">{{ $p->email }}</div>
            </td>
            <td>
              <div class="small">{{ $p->jabatan ?? '—' }}</div>
              <div class="text-muted" style="font-size:11px;">{{ $p->pangkat }} {{ $p->golongan ? '/ '.$p->golongan : '' }}</div>
            </td>
            <td class="small">
              {{ $p->kantah?->nama_kantah ?? 'Kantor Wilayah' }}
            </td>
            <td>
              @php $rc = match($p->role) {
                'pegawai'      => 'primary',
                'admin_kantah' => 'info',
                'admin_kanwil' => 'dark',
                default        => 'secondary',
              }; @endphp
              <span class="badge bg-{{ $rc }}">
                {{ match($p->role) {
                  'pegawai'      => 'Pegawai',
                  'admin_kantah' => 'Admin Kantah',
                  'admin_kanwil' => 'Admin Kanwil',
                  default        => $p->role,
                } }}
              </span>
            </td>
            <td class="text-center">
              <span class="badge bg-{{ $p->status_aktif ? 'success' : 'secondary' }}">
                {{ $p->status_aktif ? 'Aktif' : 'Nonaktif' }}
              </span>
            </td>
            <td class="text-center">
              <div class="d-flex gap-1 justify-content-center">
                {{-- Detail --}}
                <a href="{{ route('pengguna.show', $p) }}"
                   class="btn btn-sm btn-outline-primary" title="Detail">
                  <i class="bi bi-eye"></i>
                </a>
                {{-- Edit --}}
                <a href="{{ route('pengguna.edit', $p) }}"
                   class="btn btn-sm btn-outline-warning" title="Edit">
                  <i class="bi bi-pencil"></i>
                </a>
                {{-- Toggle Aktif/Nonaktif --}}
                @if($p->id_pengguna !== auth()->user()->id_pengguna)
                <form method="POST"
                      action="{{ route('pengguna.toggle-status', $p) }}">
                  @csrf @method('PATCH')
                  <button type="submit"
                          class="btn btn-sm btn-outline-{{ $p->status_aktif ? 'secondary' : 'success' }}"
                          title="{{ $p->status_aktif ? 'Nonaktifkan' : 'Aktifkan' }}"
                          onclick="return confirm('{{ $p->status_aktif ? 'Nonaktifkan' : 'Aktifkan' }} akun ini?')">
                    <i class="bi bi-{{ $p->status_aktif ? 'person-slash' : 'person-check' }}"></i>
                  </button>
                </form>
                {{-- Hapus (hanya jika belum punya usulan) --}}
                <form method="POST"
                      action="{{ route('pengguna.destroy', $p) }}">
                  @csrf @method('DELETE')
                  <button type="submit"
                          class="btn btn-sm btn-outline-danger" title="Hapus"
                          onclick="return confirm('Hapus akun {{ $p->nama_lengkap }} secara permanen?')">
                    <i class="bi bi-trash"></i>
                  </button>
                </form>
                @endif
              </div>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="8" class="text-center py-5 text-muted">
              <i class="bi bi-people d-block fs-2 mb-2"></i>
              Tidak ada pengguna ditemukan.
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  @if($pengguna->hasPages())
  <div class="card-footer bg-white">
    {{ $pengguna->links() }}
  </div>
  @endif
</div>
@endsection
