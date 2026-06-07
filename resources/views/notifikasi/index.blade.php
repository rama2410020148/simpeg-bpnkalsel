@extends('layouts.app')
@section('title','Notifikasi')
@section('page-title','Notifikasi')
@section('content')
<div class="card border-0 shadow-sm">
  <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
    <h6 class="mb-0 fw-semibold">Semua Notifikasi</h6>
    <form method="POST" action="{{ route('notifikasi.baca.semua') }}">@csrf
      <button type="submit" class="btn btn-sm btn-outline-primary">
    <i class="bi bi-check-all me-1"></i>
    Tandai Semua Dibaca
</button>
    </form>
  </div>
  <div class="card-body p-0">
    @forelse($notifikasi as $n)
    <div class="d-flex gap-3 p-3 border-bottom align-items-start {{ $n->status_baca ? '' : 'bg-primary bg-opacity-10' }}">
      <div class="rounded-circle d-flex align-items-center justify-content-center {{ $n->status_baca ? 'bg-secondary' : 'bg-primary-subtle' }}"
          style="width:38px;height:38px;flex-shrink:0;">
          <i class="bi bi-bell {{ $n->status_baca ? 'text-white' : 'text-primary' }}"></i>
      </div>
      <div class="flex-grow-1">
        <div class="fw-semibold small">{{ $n->judul }}</div>
        <div class="text-muted small mt-1">{{ $n->pesan }}</div>
        <div class="mt-2 d-flex align-items-center gap-2 flex-wrap">
          <span class="text-muted" style="font-size:11px;"><i class="bi bi-clock me-1"></i>{{ \Carbon\Carbon::parse($n->created_at)->diffForHumans() }}</span>
          @if($n->id_usulan)<a href="{{ route('usulan.show',$n->id_usulan) }}" class="btn btn-sm btn-outline-primary py-0 px-2" style="font-size:11px;">Lihat Usulan</a>@endif
          @if(!$n->status_baca)
          <form method="POST" action="{{ route('notifikasi.baca',$n) }}" class="d-inline">
              @csrf
              <button type="submit" class="btn btn-sm btn-light fw-semibold">
                  <i class="bi bi-check-circle me-1"></i>Tandai Dibaca
              </button>
          </form>
          @endif
        </div>
      </div>
      @if(!$n->status_baca)
      <span class="badge bg-danger-subtle text-danger border border-danger rounded-pill px-3 py-2">
    Baru
</span>
      @endif
    </div>
    @empty
    <div class="text-center py-5 text-muted"><i class="bi bi-bell-slash d-block fs-1 mb-3"></i><p>Tidak ada notifikasi.</p></div>
    @endforelse
  </div>
  @if($notifikasi->hasPages())<div class="card-footer bg-white">{{ $notifikasi->links() }}</div>@endif
</div>
@endsection
