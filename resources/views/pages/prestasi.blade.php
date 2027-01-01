@extends('layouts.app')

@section('title', 'Prestasi — Literasi Ceria')

@section('mobile_header')
  <header class="lc-mobile-bar">
    <a href="{{ route('home') }}" class="lc-mobile-back" aria-label="Kembali">‹</a>
    <span class="lc-mobile-bar-title">Prestasi</span>
    <span class="lc-mobile-star">★ {{ $progress['total_stars'] }}</span>
  </header>
@endsection

@section('content')
  <div class="lc-topbar lc-desktop-only">
    <div style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
      <a href="{{ route('home') }}" class="lc-back-btn">‹ Kembali</a>
      <div>
        <h1 style="font-size: 1.9rem;">🏆 Prestasi &amp; Peringkat</h1>
        <p style="color: var(--ink-muted); font-size: 0.92rem;">Kumpulkan bintang, buka 5 lencana, dan lihat peringkat kelas!</p>
      </div>
    </div>
    <span class="lc-star-pill">★ {{ $progress['total_stars'] }}</span>
  </div>

  <section class="lc-card">
    <div class="lc-card-head">
      <span class="lc-card-title">★ {{ $progress['total_stars'] }} Bintang Terkumpul</span>
      <span class="lc-card-right">🔥 {{ $progress['streak_days'] }} Hari</span>
    </div>
    <div class="lc-progress-bar">
      <div class="lc-progress-fill" style="width: {{ max(4, min(100, $progress['total_stars'] * 10)) }}%;"></div>
    </div>
    <div class="lc-card-meta" style="margin-bottom: 0;">
      Misi hari ini: ★ {{ $progress['today_stars'] }}/{{ $progress['daily_mission_target'] }}
      · Huruf dikuasai: {{ $progress['mastered_letters_count'] }}/26
    </div>
  </section>

  <section class="lc-sub-tiles" style="grid-template-columns: repeat(auto-fit, minmax(175px, 1fr)); margin-top: 0;">
    @foreach ($progress['badges'] as $badge)
      <article class="lc-card" style="text-align: center; border-color: {{ $badge['earned'] ? 'var(--teal)' : 'var(--teal-border)' }};">
        <div style="width: 60px; height: 60px; margin: 0 auto 10px; border-radius: 50%; display: grid; place-items: center; font-size: 1.7rem; background: {{ $badge['earned'] ? 'var(--yellow)' : 'var(--bg-cream)' }}; border: 2px solid {{ $badge['earned'] ? 'var(--yellow)' : 'var(--teal-border)' }};">
          {{ $badge['icon'] }}
        </div>
        <h3 style="font-size: 1.12rem; margin-bottom: 4px;">{{ $badge['name'] }}</h3>
        <p style="font-size: 0.82rem; color: var(--ink-muted); margin-bottom: 10px;">{{ $badge['description'] }}</p>
        <span class="lc-badge-note" style="margin-top: 0; font-size: 0.78rem; background: {{ $badge['earned'] ? 'var(--teal-soft)' : 'var(--bg-cream)' }};">
          {{ $badge['earned'] ? '✓ ' : '' }}{{ $badge['status_text'] }}
        </span>
      </article>
    @endforeach
  </section>

  <section class="lc-card">
    <div class="lc-card-head">
      <h2 style="font-size: 1.4rem;">🏅 Papan Peringkat Kelas (SD Kelas 1–6)</h2>
      <span class="lc-card-meta" style="margin-bottom: 0;">Akumulasi bintang nyata</span>
    </div>
    <div class="leaderboard-list">
      @foreach ($leaderboard as $row)
        <div class="leaderboard-row {{ $row['peringkat'] === 1 && $row['total_bintang'] > 0 ? 'is-top' : '' }}">
          <div style="display: flex; align-items: center; gap: 12px;">
            <span class="leaderboard-rank">
              @if ($row['peringkat'] === 1) 🥇
              @elseif ($row['peringkat'] === 2) 🥈
              @elseif ($row['peringkat'] === 3) 🥉
              @else #{{ $row['peringkat'] }}
              @endif
            </span>
            <div>
              <div style="font-family: var(--font-display); font-size: 1.1rem;">{{ $row['nama_kelas'] }}</div>
              <div style="font-size: 0.82rem; color: var(--ink-muted);">{{ $row['total_benar'] }} latihan benar</div>
            </div>
          </div>
          <span class="lc-star-pill" style="padding: 6px 14px; font-size: 0.92rem;">★ {{ $row['total_bintang'] }}</span>
        </div>
      @endforeach
    </div>
  </section>
@endsection
