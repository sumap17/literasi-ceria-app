<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <title>@yield('title', 'Literasi Ceria')</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@700;800&family=Nunito:wght@700;800;900&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="{{ asset('css/literasi-ceria.css') }}" />
</head>
<body>
  <div class="lc-shell">
    <!-- Sidebar Kiri (#2F7F7F) — Exact Mockup Figma LC 11 & LC 12 -->
    <aside class="lc-sidebar" aria-label="Menu samping">
      <a href="{{ route('home') }}" class="lc-brand" aria-label="Beranda Literasi Ceria">
        <img
          src="{{ asset('images/logo-book-only.png') }}"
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

    <!-- Konten Utama (#FFF4E0) -->
    <main class="lc-content">
      @if (session('success'))
        <div class="lc-alert-success" role="status">{{ session('success') }}</div>
      @endif

      @yield('content')
    </main>
  </div>

  <script src="{{ asset('js/literasi-ceria.js') }}"></script>
  @stack('scripts')
</body>
</html>
