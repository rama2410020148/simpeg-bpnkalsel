{{-- resources/views/periode_kegiatan/usulan_per_periode.blade.php --}}
@extends('layouts.app')
@section('title','Usulan per Periode')
@section('page-title','Rekap Usulan — {{ $periode->judul }}')

@section('content')

{{-- Info periode --}}
<div class="card border-0 shadow-sm mb-3
            {{ $periode->status === 'aktif' ? 'border-success border-opacity-50' : '' }}">
  <div class="card-body py-3">
    <div class="row align-items-center g-3">
      <div class="col-md-6">
        <div class="d-flex align-items-center gap-3">
          <div class="bg-primary bg-opacity-10 rounded-3 p-3">
            <i class="bi bi-calendar-event text-primary fs-4"></i>
          </div>
          <div>
            <div class="fw-semibold">{{ $periode->judul }}</div>
            <div class="text-muted small">
              {{ $periode->jenisUsulan->nama_jenis }} ·
              {{ $periode->tanggal_buka->format('d M Y') }} s.d.
              {{ $periode->tanggal_tutup->format('d M Y') }}
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-6">
        <div class="row g-2 text-center">
          <div class="col-3">
            <div class="fw-bold fs-5">{{ $statistik['total'] }}</div>
            <div class="text-muted" style="font-size:11px;">Total</div>
          </div>
          <div class="col-3">
            <div class="fw-bold fs-5 text-warning">{{ $statistik['menunggu'] }}</div>
            <div class="text-muted" style="font-size:11px;">Menunggu</div>
          </div>
          <div class="col-3">
            <div class="fw-bold fs-5 text-success">{{ $statistik['disetujui'] }}</div>
            <div class="text-muted" style="font-size:11px;">Disetujui</div>
          </div>
          <div class="col-3">
            <div class="fw-bold fs-5 text-danger">{{ $statistik['ditolak'] }}</div>
            <div class="text-muted" style="font-size:11px;">Ditolak</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

{{-- Filter --}}
<div class="card border-0 shadow-sm mb-3">
  <div class="card-body py-2">
    <form method="GET" class="row g-2 align-items-end">
      <div class="col-md-3">
        <select name="status" class="form-select form-select-sm">
          <option value="">Semua Status</option>
          <option value="menunggu_kantah"  {{ request('status')=='menunggu_kantah'  ?'selected':'' }}>Menunggu Kantah</option>
          <option value="menunggu_kanwil"  {{ request('status')=='menunggu_kanwil'  ?'selected':'' }}>Menunggu Kanwil</option>
          <option value="disetujui_kanwil" {{ request('status')=='disetujui_kanwil' ?'selected':'' }}>Disetujui</option>
          <option value="ditolak"          {{ request('status')=='ditolak'          ?'selected':'' }}>Ditolak</option>
        </select>
      </div>
      <div class="col-md-3">
        <select name="kantah" class="form-select form-select-sm">
          <option value="">Semua Kantah</option>
          @foreach($kantahList as $k)
          <option value="{{ $k->id_kantah }}"
                  {{ request('kantah')==$k->id_kantah?'selected':'' }}>
            {{ $k->nama_kantah }}
          </option>
          @endforeach
        </select>
      </div>
      <div class="col-md-2">
        <button type="submit" class="btn btn-sm btn-primary w-100">
          <i class="bi bi-search me-1"></i>Filter
        </button>
      </div>
      <div class="col-md-4 text-end">
        <a href="{{ route('periode.show', $periode) }}"
           class="btn btn-sm btn-outline-secondary me-2">
          <i class="bi bi-arrow-left me-1"></i>Detail Periode
        </a>
      </div>
    </form>
  </div>
</div>

{{-- Tabel usulan --}}
<div class="card border-0 shadow-sm">
  <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
    <h6 class="mb-0 fw-semibold">
      <i class="bi bi-files me-2 text-primary"></i>
      Daftar Usulan dalam Periode ini
      <span class="badge bg-primary ms-2">{{ $usulanList->total() }}</span>
    </h6>
  </div>
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0 small">
        <thead class="table-light">
          <tr>
            <th class="ps-3">No. Usulan</th>
            <th>Pegawai</th>
            <th>Kantah</th>
            <th>Tgl Pengajuan</th>
            <th>Tgl Verif Kantah</th>
            <th>Status</th>
            <th class="text-center">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($usulanList as $u)
          <tr>
            <td class="ps-3 fw-semibold">{{ $u->no_usulan }}</td>
            <td>
              <div class="fw-semibold">{{ $u->pengguna->nama_lengkap }}</div>
              <div class="text-muted" style="font-size:11px;">{{ $u->pengguna->nip }}</div>
            </td>
            <td>{{ Str::limit($u->kantah->nama_kantah, 25) }}</td>
            <td>{{ $u->tanggal_pengajuan->format('d M Y') }}</td>
            <td>
              @if($u->tanggal_verif_kantah)
                {{ $u->tanggal_verif_kantah->format('d M Y') }}
                @if($periode->batas_kantah && $u->tanggal_verif_kantah > $periode->batas_kantah)
                  <br><span class="badge bg-danger" style="font-size:9px;">Terlambat</span>
                @endif
              @else
                <span class="text-muted">—</span>
                @if($periode->batas_kantah && now() > $periode->batas_kantah)
                  <br><span class="badge bg-warning text-dark" style="font-size:9px;">Lewat batas</span>
                @endif
              @endif
            </td>
            <td>
              @php $cls = match($u->kelompok_status) {
                'Pending'  => 'warning text-dark',
                'Revisi'   => 'danger',
                'Diterima' => 'success',
                'Ditolak'  => 'secondary',
                default    => 'light text-dark',
              }; @endphp
              <span class="badge bg-{{ $cls }} status-badge">{{ $u->label_status }}</span>
            </td>
            <td class="text-center">
              <a href="{{ route('usulan.show', $u) }}"
                 class="btn btn-sm btn-outline-primary">
                <i class="bi bi-eye"></i>
              </a>
              @if(auth()->user()->isAdminKanwil() && $u->status === 'menunggu_kanwil')
              <a href="{{ route('verifikasi.kanwil.show', $u) }}"
                 class="btn btn-sm btn-success ms-1">
                <i class="bi bi-check2-circle"></i>
              </a>
              @endif
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="7" class="text-center py-5 text-muted">
              <i class="bi bi-inbox d-block fs-2 mb-2"></i>
              Tidak ada usulan dalam periode ini.
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
  @if($usulanList->hasPages())
  <div class="card-footer bg-white">
    {{ $usulanList->withQueryString()->links() }}
  </div>
  @endif
</div>
@endsection
