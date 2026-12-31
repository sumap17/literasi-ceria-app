@extends('layouts.app')

@section('title', 'Laporan — Literasi Ceria')

@section('content')
  <div class="lc-topbar">
    <div style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
      <a href="{{ route('home') }}" class="lc-back-btn">‹ Kembali</a>
      <div>
        <h1 style="font-size: 1.9rem;">📊 Laporan Perkembangan</h1>
        <p style="color: var(--ink-muted); font-size: 0.92rem;">Data nyata dari latihan yang tersimpan di database MySQL.</p>
      </div>
    </div>
    <span class="lc-badge-note" style="margin-top: 0;">🔒 Untuk Guru &amp; Orang Tua</span>
  </div>

  <!-- Filter Laporan -->
  <form method="GET" action="{{ route('laporan') }}" class="filter-bar">
    <select name="module" class="filter-select" aria-label="Filter modul">
      <option value="">Semua Modul</option>
      <option value="membaca" {{ $selectedModule === 'membaca' ? 'selected' : '' }}>Membaca &amp; Mendengar</option>
      <option value="menulis" {{ $selectedModule === 'menulis' ? 'selected' : '' }}>Menulis</option>
      <option value="game" {{ $selectedModule === 'game' ? 'selected' : '' }}>Main Game</option>
    </select>

    <select name="grade" class="filter-select" aria-label="Filter kelas">
      <option value="">Semua Kelas (1–6)</option>
      @for ($g = 1; $g <= 6; $g++)
        <option value="{{ $g }}" {{ $selectedGrade === $g ? 'selected' : '' }}>Kelas {{ $g }}</option>
      @endfor
    </select>

    <button type="submit" class="lc-btn lc-btn-navy lc-btn-sm">Terapkan Filter</button>
    @if ($selectedModule || $selectedGrade)
      <a href="{{ route('laporan') }}" class="lc-btn lc-btn-outline lc-btn-sm">Reset</a>
    @endif
  </form>

  <!-- 4 KPI Utama (Exact LC 45 & PRD FR-12) -->
  <section class="report-kpi-row">
    <div class="report-kpi-box">
      <div class="report-kpi-num">★ {{ $progress['total_stars'] }}</div>
      <div class="lc-card-meta" style="margin: 4px 0 0;">Total Bintang</div>
    </div>
    <div class="report-kpi-box">
      <div class="report-kpi-num">🔥 {{ $progress['streak_days'] }}</div>
      <div class="lc-card-meta" style="margin: 4px 0 0;">Hari Beruntun</div>
    </div>
    <div class="report-kpi-box">
      <div class="report-kpi-num">{{ $progress['mastered_letters_count'] }}/{{ $progress['total_letters'] }}</div>
      <div class="lc-card-meta" style="margin: 4px 0 0;">Huruf Dikuasai</div>
    </div>
    <div class="report-kpi-box">
      <div class="report-kpi-num">{{ $progress['total_correct'] }}</div>
      <div class="lc-card-meta" style="margin: 4px 0 0;">Latihan Benar</div>
    </div>
  </section>

  <!-- Grafik Bintang 7 Hari Terakhir + Daftar Huruf Dikuasai -->
  <section class="lc-two-col">
    <div class="lc-card">
      <div class="lc-card-head">
        <span class="lc-card-title" style="font-size: 1.35rem;">Bintang Minggu Ini</span>
        <span class="lc-card-meta" style="margin-bottom: 0;">7 hari terakhir</span>
      </div>
      <div class="weekly-chart" role="img" aria-label="Grafik bintang 7 hari terakhir">
        @foreach ($progress['weekly_stars'] as $day)
          <div class="weekly-col">
            <span style="font-size: 0.8rem; color: var(--ink-muted);">{{ $day['stars'] }}</span>
            <div class="weekly-bar {{ $day['is_peak'] ? 'is-peak' : '' }}" style="height: {{ $day['height_percent'] }}%;"></div>
          </div>
        @endforeach
      </div>
      <div class="weekly-days">
        @foreach ($progress['weekly_stars'] as $day)
          <span>{{ $day['label'] }}</span>
        @endforeach
      </div>
    </div>

    <div class="lc-card">
      <h3 style="font-size: 1.25rem; margin-bottom: 10px;">Huruf Dikuasai</h3>
      @if (count($progress['mastered_letters']) > 0)
        <div class="az-strip" style="justify-content: flex-start; margin-top: 0;">
          @foreach ($progress['mastered_letters'] as $letter)
            <span class="az-btn is-active">{{ $letter }}</span>
          @endforeach
        </div>
      @else
        <p style="font-size: 0.9rem; color: var(--ink-muted);">Belum ada latihan selesai. Yuk coba Membaca, Menulis, atau Main Game!</p>
      @endif
    </div>
  </section>

  <!-- Progres Tugas Kelas (Status PRD: belum_dikerjakan, selesai, terlambat) -->
  <section class="lc-card">
    <h3 style="font-size: 1.3rem; margin-bottom: 12px;">📌 Progres Penyelesaian Tugas Kelas</h3>
    @if ($assignments->isEmpty())
      <p style="color: var(--ink-muted); font-size: 0.92rem;">Belum ada tugas untuk filter kelas ini.</p>
    @else
      <div style="overflow-x: auto;">
        <table class="simple-table">
          <thead>
            <tr>
              <th>Judul Tugas</th>
              <th>Kelas</th>
              <th>Progres</th>
              <th>Batas Waktu</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($assignments as $tugas)
              <tr>
                <td>{{ $tugas->judul }}</td>
                <td>Kelas {{ $tugas->tingkat_kelas }}</td>
                <td>{{ $tugas->jumlah_selesai }}/{{ $tugas->jumlah_target }} ({{ $tugas->progressPercent() }}%)</td>
                <td>{{ $tugas->batas_waktu?->format('d M Y') ?? '-' }}</td>
                <td><span class="lc-status-pill is-{{ $tugas->status }}">{{ $tugas->statusLabel() }}</span></td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @endif
  </section>

  <!-- Akses View-Only Orang Tua (PRD FR-03) -->
  @if ($kelasList->isNotEmpty())
    <section class="lc-card">
      <h3 style="font-size: 1.25rem; margin-bottom: 6px;">👨‍👩‍👧 Tautan Akses Orang Tua (Lihat Saja / View-Only)</h3>
      <p style="color: var(--ink-muted); font-size: 0.88rem; margin-bottom: 12px;">
        Orang tua dapat memantau bintang, hari beruntun, huruf dikuasai, dan tugas anak tanpa hak ubah data.
      </p>
      <div style="display: flex; flex-wrap: wrap; gap: 10px;">
        @foreach ($kelasList as $kelas)
          <a href="{{ route('orangtua.laporan', $kelas->token_orang_tua) }}" class="lc-btn lc-btn-outline lc-btn-sm">
            👁️ {{ $kelas->nama_kelas }}
          </a>
        @endforeach
      </div>
    </section>
  @endif

  <!-- Riwayat Latihan Terbaru dari MySQL -->
  <section class="lc-card">
    <h3 style="font-size: 1.3rem; margin-bottom: 12px;">Riwayat Latihan Terbaru</h3>
    @if ($recentLogs->isEmpty())
      <p style="color: var(--ink-muted); font-size: 0.92rem;">Belum ada riwayat latihan tercatat di database.</p>
    @else
      <div style="overflow-x: auto;">
        <table class="simple-table">
          <thead>
            <tr>
              <th>Waktu</th>
              <th>Modul</th>
              <th>Kelas</th>
              <th>Materi / Target</th>
              <th>Hasil</th>
              <th>Bintang</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($recentLogs as $log)
              <tr>
                <td>{{ $log->waktu_latihan?->format('d M H:i') }}</td>
                <td style="text-transform: capitalize;">{{ $log->jenis_modul }}</td>
                <td>Kelas {{ $log->tingkat_kelas }}</td>
                <td>{{ $log->nilai_target }}</td>
                <td>{{ $log->apakah_benar ? '✓ Hebat!' : '↺ Sedikit lagi' }}</td>
                <td>★ {{ $log->bintang_didapat }}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @endif
  </section>
@endsection
