@extends('layouts.app')
@section('title','Dashboard Admin Kanwil')
@section('page-title','Dashboard Admin Kanwil')
@section('content')
<div class="row g-3 mb-4">
    @php
        $cards = [
            ['total_masuk','Total Masuk','files','primary'],
            ['menunggu','Menunggu','hourglass-split','warning'],
            ['revisi','Revisi','arrow-counterclockwise','danger'],
            ['disetujui','Disetujui','check-circle','success'],
            ['ditolak','Ditolak','x-circle','secondary']
        ];
    @endphp
    @foreach($cards as [$key,$label,$icon,$color])
    <div class="col">
        <div class="card border-0 shadow-sm text-center h-100">
            <div class="card-body py-3">
                <i class="bi bi-{{ $icon }} fs-3 text-{{ $color }} mb-1 d-block"></i>
                <div class="text-muted small">{{ $label }}</div>
                <div class="fs-3 fw-bold {{ $color != 'primary' ? 'text-'.$color : '' }}">
                    {{ $stats->$key ?? 0 }}
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>
<div class="row g-3">
    {{-- Top 5 Kantah --}}
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-semibold">
                    <i class="bi bi-bar-chart me-2"></i>
                    Top 5 Kantah
                </h6>
                <a href="{{ route('laporan.kinerja') }}"
                   class="btn btn-sm btn-outline-primary">
                    Laporan Lengkap
                </a>
            </div>
            <div class="card-body">
                @php
                    $max = $rekapKantah->max('total_usulan') ?: 1;
                @endphp
                @forelse($rekapKantah as $k)
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="small fw-semibold">
                            {{ \Illuminate\Support\Str::limit($k->nama_kantah,35) }}
                        </span>
                        <span class="small text-muted">
                            {{ $k->total_usulan }} usulan
                        </span>
                    </div>
                    <div class="progress"
                         style="height:8px;border-radius:6px;">
                        <div class="progress-bar bg-primary"
                             style="width: {{ min((($k->total_usulan / $max) * 100),100) }}%">
                        </div>
                    </div>
                    <div class="d-flex gap-3 mt-1"
                         style="font-size:11px;">
                        <span class="text-success">
                            ✓ {{ $k->disetujui }}
                        </span>
                        <span class="text-warning">
                            ↩ {{ $k->perlu_perbaikan }}
                        </span>
                        <span class="text-primary">
                            ⏳ {{ $k->dalam_proses }}
                        </span>
                    </div>
                </div>
                @empty
                <div class="text-center text-muted py-4">
                    Belum ada data usulan.
                </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Per Jenis Kegiatan --}}
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-bottom">
                <h6 class="mb-0 fw-semibold">
                    <i class="bi bi-pie-chart me-2"></i>
                    Per Jenis Kegiatan
                </h6>
            </div>
            <div class="card-body p-0">
                @forelse($rekapJenis as $j)
                <div class="d-flex align-items-center justify-content-between p-3 border-bottom">
                    <div>
                        <div class="fw-semibold small">
                            {{ $j->nama_jenis }}
                        </div>
                        <div class="text-muted"
                             style="font-size:11px;">
                            {{ $j->kode_jenis }}
                        </div>
                    </div>
                    <div class="text-end">
                        <div class="fw-bold">
                            {{ $j->total_usulan }}
                        </div>
                        <div class="text-success"
                             style="font-size:11px;">
                            {{ $j->disetujui }} disetujui
                        </div>
                    </div>
                </div>
                @empty
                <div class="text-center py-4 text-muted">
                    Belum ada data kegiatan.
                </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Menunggu Verifikasi Kanwil --}}
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-semibold">
                    <i class="bi bi-inbox me-2 text-warning"></i>
                    Menunggu Verifikasi Kanwil
                    @if($usulanTerbaru->count())
                    <span class="badge bg-warning text-dark ms-1">
                        {{ $usulanTerbaru->count() }}
                    </span>
                    @endif
                </h6>
                <a href="{{ route('usulan.index',['status'=>'menunggu_kanwil']) }}"
                   class="btn btn-sm btn-outline-warning">
                    Lihat Semua
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 small">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">No. Usulan</th>
                                <th>Pegawai</th>
                                <th>Jenis</th>
                                <th>Kantah</th>
                                <th>Tgl Pengajuan</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($usulanTerbaru as $u)
                            <tr>
                                <td class="ps-3 fw-semibold">
                                    {{ $u->no_usulan }}
                                </td>
                                <td>
                                    {{ $u->pengguna?->nama_lengkap ?? '-' }}
                                </td>
                                <td>
                                    {{ $u->jenisUsulan?->nama_jenis ?? '-' }}
                                </td>
                                <td>
                                    {{ \Illuminate\Support\Str::limit($u->kantah?->nama_kantah ?? '-',25) }}
                                </td>
                                <td>
                                    {{ $u->tanggal_pengajuan?->format('d M Y') ?? '-' }}
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('verifikasi.kanwil.show',$u) }}"
                                       class="btn btn-sm btn-success">
                                        <i class="bi bi-check2-circle me-1"></i>
                                        Verifikasi
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6"
                                    class="text-center py-4 text-muted">
                                    <i class="bi bi-check-all d-block fs-3 mb-2"></i>
                                    Tidak ada usulan menunggu verifikasi.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection