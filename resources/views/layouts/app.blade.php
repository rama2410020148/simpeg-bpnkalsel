<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title','SIMPEG BPN Kalsel')</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
body{background:#f4f6f9;font-family:'Segoe UI',sans-serif;}
.sidebar{width:260px;height:100vh;background:#1a3a5c;position:fixed;top:0;left:0;z-index:100;overflow-y:auto;}
.sidebar .nav-link{color:rgba(255,255,255,.75);border-radius:8px;margin:2px 8px;font-size:13.5px;}
.sidebar .nav-link:hover,.sidebar .nav-link.active{background:rgba(255,255,255,.15);color:#fff;}
.sidebar .nav-section{color:rgba(255,255,255,.4);font-size:10px;letter-spacing:1px;padding:8px 16px 4px;text-transform:uppercase;}
.main-content{margin-left:260px;}
.topbar{background:#fff;border-bottom:1px solid #dee2e6;padding:10px 24px;}
.status-badge{font-size:11px;padding:4px 10px;border-radius:20px;font-weight:500;}
.badge-notif{position:absolute;top:2px;right:2px;font-size:9px;min-width:15px;height:15px;display:flex;align-items:center;justify-content:center;border-radius:50%;background:#dc3545;color:#fff;}
@media(max-width:768px){.sidebar{width:100%;height:auto;position:relative;}.main-content{margin-left:0;}}
</style>
@stack('styles')
</head>
<body>
<!-- Sidebar -->
<div class="sidebar d-flex flex-column">
  <div class="p-3 border-bottom" style="border-color:rgba(255,255,255,.1)!important;">
    <div class="d-flex align-items-center gap-2">
      <div class="bg-warning rounded-circle d-flex align-items-center justify-content-center" style="width:38px;height:38px;flex-shrink:0;">
        <i class="bi bi-building text-dark fs-5"></i>
      </div>
      <div>
        <div class="text-white fw-semibold" style="font-size:13px;line-height:1.2;">SIMPEG BPN</div>
        <div class="text-white-50" style="font-size:10px;">Kanwil Kalimantan Selatan</div>
      </div>
    </div>
  </div>

  <nav class="flex-grow-1 py-2 px-1">
    <div class="nav-section">Menu Utama</div>
    <a href="{{ route('dashboard') }}" class="nav-link d-flex align-items-center gap-2 py-2 px-3 mb-1 {{ request()->routeIs('dashboard')?'active':'' }}">
      <i class="bi bi-speedometer2" style="width:18px;"></i> Dashboard
    </a>
    <a href="{{ route('usulan.index') }}" class="nav-link d-flex align-items-center gap-2 py-2 px-3 mb-1 {{ request()->routeIs('usulan.index')?'active':'' }}">
      <i class="bi bi-file-earmark-text" style="width:18px;"></i> Daftar Usulan
    </a>
    @if(auth()->user()->isPegawai())
    <a href="{{ route('usulan.create') }}" class="nav-link d-flex align-items-center gap-2 py-2 px-3 mb-1 {{ request()->routeIs('usulan.create')?'active':'' }}">
      <i class="bi bi-plus-circle" style="width:18px;"></i> Ajukan Usulan
    </a>
    @endif
    <a href="{{ route('notifikasi.index') }}" class="nav-link d-flex align-items-center gap-2 py-2 px-3 mb-1 {{ request()->routeIs('notifikasi.*')?'active':'' }}">
      <i class="bi bi-bell" style="width:18px;"></i> Notifikasi
      @php $unread = \App\Models\Notifikasi::where('id_pengguna',auth()->user()->id_pengguna)->where('status_baca',0)->count(); @endphp
      @if($unread)<span class="badge bg-danger ms-auto">{{ $unread }}</span>@endif
    </a>

    @if(!auth()->user()->isPegawai())
    <div class="nav-section mt-2">Laporan</div>
    <a href="{{ route('laporan.pegawai') }}" class="nav-link d-flex align-items-center gap-2 py-2 px-3 mb-1 {{ request()->routeIs('laporan.pegawai')?'active':'' }}">
      <i class="bi bi-people" style="width:18px;"></i> Daftar Pegawai
    </a>
    <a href="{{ route('laporan.status') }}" class="nav-link d-flex align-items-center gap-2 py-2 px-3 mb-1 {{ request()->routeIs('laporan.status')?'active':'' }}">
      <i class="bi bi-clipboard-check" style="width:18px;"></i> Status Pengajuan
    </a>
    <a href="{{ route('laporan.periode') }}" class="nav-link d-flex align-items-center gap-2 py-2 px-3 mb-1 {{ request()->routeIs('laporan.periode')?'active':'' }}">
      <i class="bi bi-calendar3" style="width:18px;"></i> Berkas per Periode
    </a>
    <a href="{{ route('laporan.disetujui') }}" class="nav-link d-flex align-items-center gap-2 py-2 px-3 mb-1 {{ request()->routeIs('laporan.disetujui')?'active':'' }}">
      <i class="bi bi-check-circle" style="width:18px;"></i> Usulan Disetujui
    </a>
    @if(auth()->user()->isAdminKanwil())
    <a href="{{ route('laporan.kinerja') }}" class="nav-link d-flex align-items-center gap-2 py-2 px-3 mb-1 {{ request()->routeIs('laporan.kinerja')?'active':'' }}">
      <i class="bi bi-bar-chart" style="width:18px;"></i> Kinerja Kantah
    </a>
    <a href="{{ route('laporan.durasi') }}" class="nav-link d-flex align-items-center gap-2 py-2 px-3 mb-1 {{ request()->routeIs('laporan.durasi')?'active':'' }}">
      <i class="bi bi-clock-history" style="width:18px;"></i> Durasi Penyelesaian
    </a>
    <div class="nav-section mt-2">Administrasi</div>
    <a href="{{ route('pengguna.index') }}"
    class="nav-link d-flex align-items-center gap-2 py-2 px-3 mb-1
          {{ request()->routeIs('pengguna.*') ? 'active' : '' }}">
    <i class="bi bi-people" style="width:18px;"></i> Manajemen Pengguna
    </a>
    <a href="{{ route('periode.index') }}"
      class="nav-link d-flex align-items-center gap-2 py-2 px-3 mb-1
              {{ request()->routeIs('periode.*') ? 'active' : '' }}">
      <i class="bi bi-calendar-event" style="width:18px;"></i> Periode Kegiatan
    </a>

    @endif
    @endif
  </nav>

  <div class="p-3" style="border-top:1px solid rgba(255,255,255,.1);">
    <div class="d-flex align-items-center gap-2 mb-2">
      <div class="bg-secondary rounded-circle d-flex align-items-center justify-content-center text-white fw-bold" style="width:32px;height:32px;font-size:12px;flex-shrink:0;">
        {{ strtoupper(substr(auth()->user()->nama_lengkap,0,2)) }}
      </div>
      <div style="overflow:hidden;">
        <div class="text-white small fw-semibold text-truncate">{{ auth()->user()->nama_lengkap }}</div>
        <div class="text-white-50" style="font-size:10px;">{{ auth()->user()->kantah?->nama_kantah ?? 'Kantor Wilayah' }}</div>
      </div>
    </div>
    <form method="POST" action="{{ route('logout') }}">@csrf
      <button class="btn btn-sm btn-outline-light w-100"><i class="bi bi-box-arrow-left me-1"></i>Keluar</button>
    </form>
  </div>
</div>

<!-- Main -->
<div class="main-content">
  <div class="topbar d-flex align-items-center justify-content-between">
    <div>
      <h6 class="mb-0 fw-semibold">@yield('page-title','Dashboard')</h6>
      <nav aria-label="breadcrumb" class="d-none d-md-block">
        <ol class="breadcrumb mb-0" style="font-size:11px;">
          <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none">Home</a></li>
          <li class="breadcrumb-item active">@yield('page-title','Dashboard')</li>
        </ol>
      </nav>
    </div>
    <div class="d-flex align-items-center gap-3">
      <a href="{{ route('notifikasi.index') }}" class="position-relative text-secondary text-decoration-none">
        <i class="bi bi-bell fs-5"></i>
        <span id="notif-badge" class="badge-notif" style="display:none;"></span>
      </a>
      <div class="text-end d-none d-md-block">
        <div class="fw-semibold small">{{ auth()->user()->nama_lengkap }}</div>
        <div class="text-muted" style="font-size:11px;">
          @php $roleLabel = match(auth()->user()->role){'pegawai'=>'Pegawai','admin_kantah'=>'Admin Kantah','admin_kanwil'=>'Admin Kanwil',default=>''}; @endphp
          {{ $roleLabel }}
        </div>
      </div>
    </div>
  </div>

  <div class="p-4">
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
      <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif
    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
      <i class="bi bi-exclamation-circle-fill me-2"></i>{{ session('error') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif
    @if($errors->any())
    <div class="alert alert-warning alert-dismissible fade show shadow-sm" role="alert">
      <i class="bi bi-exclamation-triangle-fill me-2"></i>
      <strong>Mohon periksa kembali:</strong>
      <ul class="mb-0 mt-1">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @yield('content')
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function cekNotifikasi(){
  fetch('{{ route("notifikasi.count") }}',{headers:{'X-Requested-With':'XMLHttpRequest'}})
    .then(r=>r.json()).then(d=>{
      const el=document.getElementById('notif-badge');
      if(d.count>0){el.textContent=d.count>9?'9+':d.count;el.style.display='flex';}
      else el.style.display='none';
    }).catch(()=>{});
}
cekNotifikasi();
setInterval(cekNotifikasi,30000);
</script>
@stack('scripts')
</body>
</html>
