@extends('layouts.app')

@section('title', 'Laporan Orang Tua (Lihat Saja) — Literasi Ceria')

@section('mobile_header')
  <header class="lc-mobile-bar">
    <a href="{{ route('home') }}" class="lc-mobile-back" aria-label="Kembali">‹</a>
    <span class="lc-mobile-bar-title">Perkembangan Anak</span>
    <span class="lc-mobile-star">★ {{ $progress['total_stars'] }}</span>
  </header>
@endsection

@section('content')
  <div class="lc-topbar lc-desktop-only">
    <div>
      <h1 style="font-size: 1.9rem;">👨‍👩‍👧 Laporan Orang Tua — {{ $kelas->nama_kelas }}</h1>
      <p style="color: var(--ink-muted); font-size: 0.92rem;">
        {{ $kelas->sekolah?->nama_sekolah ?? 'SDN 1 Harapan Bangsa' }}
        · Wali Kelas: {{ $kelas->guru?->nama ?? 'Guru' }}
      </p>
    </div>
    <span class="lc-badge-note" style="margin-top: 0;">🔒 Mode Lihat Saja (View-Only)</span>
  </div>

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

  <section class="lc-two-col">
    <div class="lc-card">
      <div class="lc-card-head">
        <span class="lc-card-title" style="font-size: 1.35rem;">Grafik Bintang 7 Hari Terakhir</span>
        <span class="lc-card-meta" style="margin-bottom: 0;">{{ $kelas->nama_kelas }}</span>
      </div>
      <div class="weekly-chart" role="img" aria-label="Grafik bintang mingguan orang tua">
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
      <h3 style="font-size: 1.25rem; margin-bottom: 10px;">Huruf Dikuasai Anak</h3>
      @if (count($progress['mastered_letters']) > 0)
        <div class="az-strip" style="justify-content: flex-start; margin-top: 0;">
          @foreach ($progress['mastered_letters'] as $letter)
            <span class="az-btn is-active">{{ $letter }}</span>
          @endforeach
        </div>
      @else
        <p style="font-size: 0.9rem; color: var(--ink-muted);">Belum ada huruf yang tuntas di {{ $kelas->nama_kelas }}.</p>
      @endif
    </div>
  </section>

  <section class="lc-card">
    <h3 style="font-size: 1.3rem; margin-bottom: 12px;">📌 Status Tugas {{ $kelas->nama_kelas }}</h3>
    @if ($assignments->isEmpty())
      <p style="color: var(--ink-muted); font-size: 0.92rem;">Belum ada tugas untuk {{ $kelas->nama_kelas }}.</p>
    @else
      <div style="overflow-x: auto;">
        <table class="simple-table">
          <thead>
            <tr>
              <th>Judul Tugas</th>
              <th>Progres</th>
              <th>Batas Waktu</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($assignments as $tugas)
              <tr>
                <td>{{ $tugas->judul }}</td>
                <td>{{ $tugas->jumlah_selesai }} dari {{ $tugas->jumlah_target }}</td>
                <td>{{ $tugas->batas_waktu?->format('d M Y') ?? '-' }}</td>
                <td><span class="lc-status-pill is-{{ $tugas->status }}">{{ $tugas->statusLabel() }}</span></td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @endif
  </section>

  <section class="lc-card">
    <h3 style="font-size: 1.25rem; margin-bottom: 12px;">🔔 Pemberitahuan Terbaru</h3>
    @if ($notifications->isEmpty())
      <p style="color: var(--ink-muted); font-size: 0.9rem;">Belum ada pemberitahuan.</p>
    @else
      <div style="display: flex; flex-direction: column; gap: 10px;">
        @foreach ($notifications as $notif)
          <div style="padding: 12px 14px; border-radius: 14px; background: var(--bg-cream); border: 1.5px solid var(--teal-border);">
            <div style="font-family: var(--font-display); font-size: 1.05rem;">{{ $notif->judul }}</div>
            <div style="font-size: 0.88rem; color: var(--ink-muted);">{{ $notif->pesan }}</div>
          </div>
        @endforeach
      </div>
    @endif
  </section>
@endsection
