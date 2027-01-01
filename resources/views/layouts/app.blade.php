<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <title>@yield('title', 'Literasi Ceria')</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@500;700;800&family=Nunito:wght@700;800;900&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="/css/literasi-ceria.css?v={{ filemtime(public_path('css/literasi-ceria.css')) }}" />
</head>
<body class="@yield('body_class')">
  @hasSection('fullscreen_layout')
    <div class="lc-focus-shell">
      @yield('fullscreen_layout')
    </div>
  @else
    <div class="lc-shell">
      <aside class="lc-sidebar" aria-label="Menu samping">
        <a href="{{ route('home') }}" class="lc-brand" aria-label="Beranda Literasi Ceria">
          <img
            src="/images/logo-book-only.png"
            alt="Logo buku Literasi Ceria"
            width="46"
            height="32"
            class="lc-brand-icon"
          />
          <span class="lc-brand-text">
            <span class="lc-brand-main">literasi</span>
            <span class="lc-brand-sub">CERIA</span>
          </span>
        </a>

        <nav class="lc-side-nav" aria-label="Navigasi utama">
          <a href="{{ route('home') }}" class="lc-side-link {{ request()->routeIs('home', 'mode.*', 'aktivitas.membaca', 'aktivitas.menulis') ? 'is-active' : '' }}">Beranda</a>
          <a href="{{ route('aktivitas.game') }}" class="lc-side-link {{ request()->routeIs('aktivitas.game') ? 'is-active' : '' }}">Game</a>
          <a href="{{ route('prestasi') }}" class="lc-side-link {{ request()->routeIs('prestasi') ? 'is-active' : '' }}">Prestasi</a>
          <a href="{{ route('laporan') }}" class="lc-side-link {{ request()->routeIs('laporan', 'orangtua.laporan') ? 'is-active' : '' }}">Laporan</a>
          <a href="{{ route('pengaturan') }}" class="lc-side-link {{ request()->routeIs('pengaturan') ? 'is-active' : '' }}">Pengaturan</a>
        </nav>

        <div class="lc-side-bottom">
          @auth
            <a href="{{ route('guru.dashboard') }}" class="lc-side-guru">👩‍🏫 Dashboard Guru</a>
          @else
            <a href="{{ route('guru.login') }}" class="lc-side-guru">👩‍🏫 Login Guru</a>
          @endauth
        </div>
      </aside>

      <div class="lc-main-wrap">
        @yield('mobile_header')

        <main class="lc-content">
          @if (session('success'))
            <div class="lc-alert-success" role="status">{{ session('success') }}</div>
          @endif

          @yield('content')
        </main>
      </div>

      <nav class="lc-bottom-nav" aria-label="Navigasi bawah">
        <a href="{{ route('home') }}" class="lc-bottom-item {{ request()->routeIs('home', 'mode.*') ? 'is-active' : '' }}">
          <span class="lc-bottom-icon">🏠</span>
          <span>Beranda</span>
        </a>
        <a href="{{ route('aktivitas.game') }}" class="lc-bottom-item {{ request()->routeIs('aktivitas.game') ? 'is-active' : '' }}">
          <span class="lc-bottom-icon">🎮</span>
          <span>Game</span>
        </a>
        <a href="{{ route('prestasi') }}" class="lc-bottom-item {{ request()->routeIs('prestasi') ? 'is-active' : '' }}">
          <span class="lc-bottom-icon">★</span>
          <span>Prestasi</span>
        </a>
        <a href="{{ route('laporan') }}" class="lc-bottom-item {{ request()->routeIs('laporan', 'orangtua.laporan') ? 'is-active' : '' }}">
          <span class="lc-bottom-icon">📊</span>
          <span>Laporan</span>
        </a>
        <a href="{{ route('pengaturan') }}" class="lc-bottom-item {{ request()->routeIs('pengaturan', 'guru.*') ? 'is-active' : '' }}">
          <span class="lc-bottom-icon">⚙️</span>
          <span>Lainnya</span>
        </a>
      </nav>
    </div>
  @endif

  <div id="lc-feedback-modal" class="lc-fm-backdrop" aria-hidden="true" role="dialog" aria-modal="true">
    <div class="lc-fm-card">
      <div id="lc-fm-icon" class="lc-fm-icon">🌟</div>
      <h2 id="lc-fm-title" class="lc-fm-title">Hebat!</h2>
      <div class="lc-fm-hint">
        <p id="lc-fm-msg"></p>
        <p id="lc-fm-sub" class="lc-fm-sub"></p>
      </div>
      <div id="lc-fm-stars" class="lc-fm-stars"></div>
      <div class="lc-fm-actions">
        <button type="button" id="lc-fm-primary" class="lc-fm-btn lc-fm-btn--green">Lanjut</button>
        <button type="button" id="lc-fm-secondary" class="lc-fm-btn lc-fm-btn--outline">🔊 Dengar contoh</button>
      </div>
    </div>
  </div>

  <script src="/js/literasi-ceria.js?v={{ filemtime(public_path('js/literasi-ceria.js')) }}"></script>
  @stack('scripts')
</body>
</html>
