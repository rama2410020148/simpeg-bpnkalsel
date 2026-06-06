{{-- resources/views/periode_kegiatan/index.blade.php --}}
@extends('layouts.app')
@section('title','Periode Kegiatan')
@section('page-title','Manajemen Periode Kegiatan')

@section('content')

{{-- Filter --}}
<div class="card border-0 shadow-sm mb-3">
  <div class="card-body py-2">
    <form method="GET" class="row g-2 align-items-end">
      <div class="col-md-3">
        <select name="status" class="form-select form-select-sm">
          <option value="">Semua Status</option>
          <option value="draft"   {{ request('status')=='draft'   ?'selected':'' }}>Draft</option>
          <option value="aktif"   {{ request('status')=='aktif'   ?'selected':'' }}>Aktif</option>
          <option value="ditutup" {{ request('status')=='ditutup' ?'selected':'' }}>Ditutup</option>
        </select>
      </div>
      <div class="col-md-3">
        <select name="jenis" class="form-select form-select-sm">
          <option value="">Semua Jenis Usulan</option>
          @foreach($jenisOptions as $j)
          <option value="{{ $j->id_jenis_usulan }}"
                  {{ request('jenis')==$j->id_jenis_usulan?'selected':'' }}>
            {{ $j->nama_jenis }}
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
        <a href="{{ route('periode.create') }}" class="btn btn-sm btn-primary">
          <i class="bi bi-calendar-plus me-1"></i>Buat Periode Baru
        </a>
      </div>
    </form>
  </div>
</div>

{{-- Info kotak --}}
<div class="alert alert-info border-0 shadow-sm small mb-3">
  <i class="bi bi-info-circle-fill me-2"></i>
  <strong>Cara kerja:</strong> Buat periode → Aktifkan → Notifikasi otomatis terkirim ke semua
  Pegawai dan Kantah → Pegawai dapat mengajukan usulan selama periode berlangsung →
  Periode ditutup otomatis saat tanggal tutup tercapai, atau dapat ditutup manual.
</div>

<div class="card border-0 shadow-sm">
  <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
    <h6 class="mb-0 fw-semibold">
      <i class="bi bi-calendar-event me-2 text-primary"></i>Daftar Periode Kegiatan
      <span class="badge bg-primary ms-2">{{ $periodeList->total() }}</span>
    </h6>
  </div>

  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0 small">
        <thead class="table-light">
          <tr>
            <th class="ps-3">Judul Kegiatan</th>
            <th>Jenis Usulan</th>
            <th>Tanggal Buka</th>
            <th>Tanggal Tutup</th>
            <th>Batas Kantah</th>
            <th class="text-center">Status</th>
            <th class="text-center">Notif</th>
            <th class="text-center">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($periodeList as $p)
          <tr>
            <td class="ps-3">
              <div class="fw-semibold">{{ $p->judul }}</div>
              <div class="text-muted" style="font-size:11px;">
                Dibuat oleh {{ $p->pembuat->nama_lengkap ?? '—' }}
              </div>
            </td>
            <td>
              <span class="badge bg-primary bg-opacity-75">
                {{ $p->jenisUsulan->nama_jenis }}
              </span>
            </td>
            <td>{{ $p->tanggal_buka->format('d M Y') }}<br>
              <span class="text-muted" style="font-size:11px;">
                {{ $p->tanggal_buka->format('H:i') }} WIB
              </span>
            </td>
            <td>{{ $p->tanggal_tutup->format('d M Y') }}<br>
              <span class="text-muted" style="font-size:11px;">
                {{ $p->tanggal_tutup->format('H:i') }} WIB
              </span>
            </td>
            <td>
              @if($p->batas_kantah)
                {{ $p->batas_kantah->format('d M Y H:i') }}
              @else
                <span class="text-muted">—</span>
              @endif
            </td>
            <td class="text-center">
              @php
                $bc = match($p->status) {
                  'aktif'   => 'success',
                  'ditutup' => 'secondary',
                  default   => 'warning text-dark',
                };
              @endphp
              <span class="badge bg-{{ $bc }}">{{ $p->label_status }}</span>
              @if($p->sedang_aktif)
                <br>
                <span class="text-success" style="font-size:10px;">
                  ⏳ Sisa {{ $p->sisa_hari }} hari
                </span>
              @endif
            </td>
            <td class="text-center">
              @if($p->notif_terkirim)
                <span class="badge bg-success bg-opacity-75">
                  <i class="bi bi-check-all"></i> Terkirim
                </span>
              @else
                <span class="badge bg-secondary bg-opacity-75">Belum</span>
              @endif
            </td>
            <td class="text-center">
              <div class="d-flex gap-1 justify-content-center flex-wrap">
                <a href="{{ route('periode.show', $p) }}"
                   class="btn btn-sm btn-outline-primary" title="Detail">
                  <i class="bi bi-eye"></i>
                </a>
                @if($p->status === 'draft')
                  <a href="{{ route('periode.edit', $p) }}"
                     class="btn btn-sm btn-outline-warning" title="Edit">
                    <i class="bi bi-pencil"></i>
                  </a>
                  <form method="POST" action="{{ route('periode.aktifkan', $p) }}">
                    @csrf @method('PATCH')
                    <button type="submit" class="btn btn-sm btn-success"
                            title="Aktifkan & Kirim Notifikasi"
                            onclick="return confirm('Aktifkan periode ini dan kirim notifikasi ke semua pengguna?')">
                      <i class="bi bi-send-check"></i>
                    </button>
                  </form>
                  <form method="POST" action="{{ route('periode.destroy', $p) }}">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-outline-danger"
                            title="Hapus"
                            onclick="return confirm('Hapus periode ini?')">
                      <i class="bi bi-trash"></i>
                    </button>
                  </form>
                @elseif($p->status === 'aktif')
                  <form method="POST" action="{{ route('periode.tutup', $p) }}">
                    @csrf @method('PATCH')
                    <button type="submit" class="btn btn-sm btn-danger"
                            title="Tutup Periode"
                            onclick="return confirm('Tutup periode ini sekarang?')">
                      <i class="bi bi-x-circle"></i> Tutup
                    </button>
                  </form>
                @endif
              </div>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="8" class="text-center py-5 text-muted">
              <i class="bi bi-calendar-x d-block fs-2 mb-2"></i>
              Belum ada periode kegiatan. Klik "Buat Periode Baru" untuk memulai.
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
  @if($periodeList->hasPages())
  <div class="card-footer bg-white">
    {{ $periodeList->links() }}
  </div>
  @endif
</div>
@endsection
