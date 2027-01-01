@extends('layouts.app')

@section('title', 'Notifikasi — Literasi Ceria')

@section('mobile_header')
  <header class="lc-mobile-bar">
    <a href="{{ route('home') }}" class="lc-mobile-back" aria-label="Kembali">‹</a>
    <span class="lc-mobile-bar-title">Pemberitahuan</span>
    <span class="lc-mobile-star">🔔 {{ $progress['unread_notifications'] }}</span>
  </header>
@endsection

@section('content')
  <div class="lc-topbar lc-desktop-only">
    <div style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
      <a href="{{ route('home') }}" class="lc-back-btn">‹ Kembali</a>
      <div>
        <h1 style="font-size: 1.9rem;">🔔 Pemberitahuan</h1>
        <p style="color: var(--ink-muted); font-size: 0.92rem;">Tugas baru, pengingat guru, tugas melewati tenggat, dan pencapaian belajar.</p>
      </div>
    </div>

    @if ($progress['unread_notifications'] > 0)
      <form method="POST" action="{{ route('notifikasi.read_all') }}">
        @csrf
        <button type="submit" class="lc-btn lc-btn-outline lc-btn-sm">✓ Tandai Semua Dibaca</button>
      </form>
    @endif
  </div>

  @if ($notifications->isEmpty())
    <div class="lc-card" style="text-align: center; padding: 36px;">
      <h3>Belum ada pemberitahuan</h3>
      <p style="color: var(--ink-muted); margin-top: 6px;">Semua tugas dan pengingat dari guru akan muncul di sini.</p>
    </div>
  @else
    <div style="display: flex; flex-direction: column; gap: 12px;">
      @foreach ($notifications as $notif)
        <article class="notif-item {{ $notif->sudah_dibaca ? '' : 'is-unread' }}">
          <div>
            <div style="font-family: var(--font-display); font-size: 1.15rem;">{{ $notif->judul }}</div>
            <p style="font-size: 0.92rem; color: var(--ink-muted); margin-top: 2px;">{{ $notif->pesan }}</p>
            <div style="font-size: 0.78rem; color: var(--ink-muted); margin-top: 4px;">
              {{ $notif->created_at?->diffForHumans() }} · {{ $notif->sudah_dibaca ? 'Sudah dibaca' : 'Baru' }} · In-App
            </div>
          </div>

          @if (! $notif->sudah_dibaca)
            <form method="POST" action="{{ route('notifikasi.read', $notif) }}">
              @csrf
              <button type="submit" class="lc-btn lc-btn-teal lc-btn-sm">Tandai Dibaca</button>
            </form>
          @endif
        </article>
      @endforeach
    </div>
  @endif
@endsection
