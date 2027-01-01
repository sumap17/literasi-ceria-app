@extends('layouts.app')

@section('title', 'Beranda — Literasi Ceria')

@section('mobile_header')
  <header class="lc-mobile-bar lc-mobile-bar--home">
    <div class="lc-mobile-home-left">
      <div class="lc-mobile-avatar" aria-hidden="true">🦁</div>
      <div class="lc-mobile-greet">
        <div class="lc-mobile-greet-title">Halo, Ayo Belajar!</div>
        <div class="lc-mobile-greet-sub">
          {{ $selectedGrade ? 'Kelas ' . $selectedGrade : 'Kelas 1–6' }} · 🔥 {{ $progress['streak_days'] }} hari
        </div>
      </div>
    </div>
    <div class="lc-mobile-home-right">
      <a href="{{ route('notifikasi.index') }}" class="lc-mobile-bell" aria-label="Pemberitahuan">
        🔔
        @if ($progress['unread_notifications'] > 0)
          <span class="lc-mobile-bell-dot">{{ $progress['unread_notifications'] }}</span>
        @endif
      </a>
      <a href="{{ route('prestasi') }}" class="lc-mobile-star" id="mobile-star-pill">★ {{ $progress['total_stars'] }}</a>
    </div>
  </header>
@endsection

@section('content')
  <div class="lc-topbar lc-desktop-only">
    <div class="lc-greeting">
      <h1>Halo, Ayo Belajar!</h1>
      <p>
        {{ $selectedGrade ? 'Kelas ' . $selectedGrade : 'SD Kelas 1–6' }}
        · 🔥 {{ $progress['streak_days'] }} hari
        · {{ $sekolah?->nama_sekolah ?? 'SDN 1 Harapan Bangsa' }}
      </p>
    </div>
    <div class="lc-top-status">
      <a href="{{ route('notifikasi.index') }}" class="lc-bell-btn" aria-label="Pemberitahuan">
        🔔
        @if ($progress['unread_notifications'] > 0)
          <span class="lc-bell-count">{{ $progress['unread_notifications'] }}</span>
        @endif
      </a>
      <a href="{{ route('prestasi') }}" class="lc-star-pill" id="live-star-pill">★ {{ $progress['total_stars'] }}</a>
    </div>
  </div>

  <p class="lc-school-caption">{{ $sekolah?->nama_sekolah ?? 'SDN 1 Harapan Bangsa' }}</p>

  <div class="lc-mode-row" role="tablist" aria-label="Pilih mode belajar">
    <a href="{{ route('mode.kelas', $selectedGrade ? ['grade' => $selectedGrade] : []) }}" class="lc-mode-pill {{ ($activeMode ?? 'kelas') === 'kelas' ? 'is-active' : '' }}">
      Mode Kelas
    </a>
    <a href="{{ route('mode.bebas', $selectedGrade ? ['grade' => $selectedGrade] : []) }}" class="lc-mode-pill {{ ($activeMode ?? 'kelas') === 'bebas' ? 'is-active' : '' }}">
      Mode Bebas
    </a>
  </div>

  <div class="lc-two-col">
    <div class="lc-col-left">
      @if (($activeMode ?? 'kelas') === 'kelas')
        <section class="lc-card lc-card--warm">
          <div class="grade-pills" style="margin-top: 0; margin-bottom: 12px;" aria-label="Filter kelas">
            <a href="{{ route('mode.kelas') }}" class="grade-pill {{ $selectedGrade === null ? 'is-active' : '' }}">Semua</a>
            @for ($g = 1; $g <= 6; $g++)
              <a href="{{ route('mode.kelas', ['grade' => $g]) }}" class="grade-pill {{ $selectedGrade === $g ? 'is-active' : '' }}">Kls {{ $g }}</a>
            @endfor
          </div>

          @if ($activeAssignment)
            <div class="lc-card-meta">
              Tugas dari {{ $activeAssignment->teacher?->nama ?? 'guru' }}
              · Kelas {{ $activeAssignment->tingkat_kelas }}
              @if ($activeAssignment->batas_waktu)
                · batas {{ $activeAssignment->batas_waktu->translatedFormat('d M') }}
              @endif
              · <span class="lc-status-pill is-{{ $activeAssignment->status }}">{{ $activeAssignment->statusLabel() }}</span>
            </div>
            <div class="lc-card-head">
              <span class="lc-card-title">{{ $activeAssignment->judul }}</span>
              <span class="lc-card-right">{{ $activeAssignment->jumlah_selesai }} dari {{ $activeAssignment->jumlah_target }}</span>
            </div>
            <div class="lc-progress-bar">
              <div class="lc-progress-fill" style="width: {{ max(4, $activeAssignment->progressPercent()) }}%;"></div>
            </div>
            <div class="lc-card-meta" style="margin-bottom: 0;">
              Membaca &amp; Mendengar · Menulis · Game
            </div>
          @else
            <div class="lc-card-meta">Mode Kelas{{ $selectedGrade ? ' · Kelas ' . $selectedGrade : '' }}</div>
            <div class="lc-card-title" style="font-size: 1.3rem;">Belum ada tugas aktif</div>
            <div class="lc-card-meta" style="margin-top: 4px; margin-bottom: 0;">Yuk pilih kartu di bawah untuk mulai belajar!</div>
          @endif
        </section>

        @if ($activeAssignment && $activeAssignment->status !== 'selesai')
          <section class="lc-alert-warn" role="status">
            <div style="font-family: var(--font-display); font-size: 1.15rem; font-weight: 800;">
              {{ $activeAssignment->status === 'terlambat' || $activeAssignment->isOverdue() ? 'Tugas melewati batas waktu' : 'Tugas belum selesai' }}
            </div>
            <p style="font-size: 0.9rem; font-weight: 700;">
              Ayo kerjakan “{{ $activeAssignment->judul }}” ({{ $activeAssignment->jumlah_selesai }} dari {{ $activeAssignment->jumlah_target }}). Orang tuamu juga mendapat pemberitahuan.
            </p>
          </section>
        @endif
      @endif

      <div class="lc-misi-mobile-slot">
        <div class="lc-card lc-card--warm">
          <div class="lc-misi-head">
            <h2>Misi hari ini</h2>
            <span>★ {{ $progress['today_stars'] }}/{{ $progress['daily_mission_target'] }}</span>
          </div>
          <div class="lc-progress-bar" style="margin-bottom: 0;">
            <div class="lc-progress-fill" style="width: {{ max(4, $progress['daily_mission_percent']) }}%;"></div>
          </div>
        </div>
      </div>

      <section class="lc-modules-grid" aria-label="Modul belajar utama">
        <a href="{{ route('aktivitas.membaca', $selectedGrade ? ['grade' => $selectedGrade] : []) }}" class="lc-mod-card lc-mod-card--read">
          <span class="lc-mod-icon" aria-hidden="true">📖</span>
          <div class="lc-mod-text">
            <h2>Membaca &amp; Mendengar</h2>
            <p>Baca kata, dengar lalu jawab</p>
          </div>
        </a>

        <a href="{{ route('aktivitas.menulis') }}" class="lc-mod-card lc-mod-card--write">
          <span class="lc-mod-icon" aria-hidden="true">✏️</span>
          <div class="lc-mod-text">
            <h2>Menulis</h2>
            <p>Tulis huruf dan kata</p>
          </div>
        </a>

        <a href="{{ route('aktivitas.game', $selectedGrade ? ['grade' => $selectedGrade] : []) }}" class="lc-mod-card lc-mod-card--game">
          <span class="lc-mod-icon" aria-hidden="true">🎮</span>
          <div class="lc-mod-text">
            <h2>Main Game</h2>
            <p>Belajar sambil bermain, kumpulkan bintang</p>
          </div>
        </a>
      </section>

      <div class="lc-mobile-guru-row">
        @auth
          <a href="{{ route('guru.dashboard') }}" class="lc-btn lc-btn-outline lc-btn-sm" style="width: 100%;">👩‍🏫 Buka Dashboard Guru</a>
        @else
          <a href="{{ route('guru.login') }}" class="lc-btn lc-btn-outline lc-btn-sm" style="width: 100%;">👩‍🏫 Masuk / Daftar Guru</a>
        @endauth
      </div>
    </div>

    <aside class="lc-col-right lc-desktop-only">
      <div class="lc-card lc-card--warm">
        <div class="lc-misi-head">
          <h2>🎯 Misi hari ini</h2>
          <span>★ {{ $progress['today_stars'] }}/{{ $progress['daily_mission_target'] }}</span>
        </div>
        <div class="lc-progress-bar">
          <div class="lc-progress-fill" style="width: {{ max(4, $progress['daily_mission_percent']) }}%;"></div>
        </div>
        <p class="lc-misi-sub">
          @if ($progress['today_stars'] >= $progress['daily_mission_target'])
            🎉 Misi hari ini selesai! Hebat!
          @else
            Kumpulkan {{ $progress['daily_mission_target'] - $progress['today_stars'] }} bintang lagi hari ini!
          @endif
        </p>
      </div>
    </aside>
  </div>
@endsection
