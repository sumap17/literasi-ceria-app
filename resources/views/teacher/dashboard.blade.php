@extends('layouts.app')

@section('title', 'Dashboard Guru — Literasi Ceria')

@section('mobile_header')
  <header class="lc-mobile-bar">
    <a href="{{ route('home') }}" class="lc-mobile-back" aria-label="Kembali">‹</a>
    <span class="lc-mobile-bar-title">Dashboard Guru</span>
    <form method="POST" action="{{ route('guru.logout') }}" style="margin: 0;">
      @csrf
      <button type="submit" class="lc-mobile-star" style="border: none; cursor: pointer;">Keluar</button>
    </form>
  </header>
@endsection

@section('content')
  <div class="lc-topbar lc-desktop-only">
    <div>
      <h1 style="font-size: 1.9rem;">👩‍🏫 Dashboard Guru</h1>
      <p style="color: var(--ink-muted); font-size: 0.94rem;">
        {{ auth()->user()->nama }} · {{ auth()->user()->nama_sekolah ?? 'Sekolah Dasar' }} ({{ auth()->user()->email }})
      </p>
    </div>
    <div style="display: flex; gap: 10px; align-items: center;">
      <a href="{{ route('laporan') }}" class="lc-btn lc-btn-outline lc-btn-sm">📊 Laporan</a>
      <form method="POST" action="{{ route('guru.logout') }}">
        @csrf
        <button type="submit" class="lc-btn lc-btn-red lc-btn-sm">Keluar</button>
      </form>
    </div>
  </div>

  <section class="sys-grid" style="margin: 0;">
    <div class="sys-card">
      <div class="lc-card-meta" style="margin-bottom: 2px;">Framework &amp; PHP</div>
      <div>Laravel {{ app()->version() }} · PHP {{ PHP_VERSION }}</div>
    </div>
    <div class="sys-card">
      <div class="lc-card-meta" style="margin-bottom: 2px;">Database MySQL</div>
      <div style="color: var(--green);">{{ $dbConnected ? 'Terhubung (' . $dbName . ')' : 'Belum terhubung' }}</div>
    </div>
    <div class="sys-card">
      <div class="lc-card-meta" style="margin-bottom: 2px;">Total Bintang / Latihan</div>
      <div>★ {{ $progress['total_stars'] }} ({{ $progress['total_correct'] }} benar)</div>
    </div>
    <div class="sys-card">
      <div class="lc-card-meta" style="margin-bottom: 2px;">Layanan AI (OpenCV + ViT)</div>
      <div style="color: {{ $aiStatus['terhubung'] ? 'var(--green)' : 'var(--navy)' }};">
        {{ $aiStatus['terhubung'] ? 'Aktif (' . ($aiStatus['val_accuracy_percent'] ?? '-') . '% val)' : 'Belum Aktif (FastAPI)' }}
      </div>
    </div>
  </section>

  @if ($errors->any())
    <div class="lc-alert-error">{{ $errors->first() }}</div>
  @endif

  <section class="crud-grid">
    <div class="lc-card">
      <h2 style="font-size: 1.35rem; margin-bottom: 12px;">📌 Buat Tugas Kelas Baru</h2>
      <form method="POST" action="{{ route('guru.tugas.store') }}" style="display: flex; flex-direction: column; gap: 10px;">
        @csrf
        <div class="lc-field">
          <label for="t-title">Judul Tugas</label>
          <input id="t-title" type="text" name="title" placeholder="Contoh: Latihan Huruf b dan d" required />
        </div>
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
          <div class="lc-field">
            <label for="t-grade">Kelas</label>
            <select id="t-grade" name="grade_level" class="filter-select">
              @for ($g = 1; $g <= 6; $g++)
                <option value="{{ $g }}">Kelas {{ $g }}</option>
              @endfor
            </select>
          </div>
          <div class="lc-field">
            <label for="t-mod">Modul</label>
            <select id="t-mod" name="module_type" class="filter-select">
              <option value="semua">Semua Modul</option>
              <option value="membaca">Membaca &amp; Mendengar</option>
              <option value="menulis">Menulis</option>
              <option value="game">Main Game</option>
            </select>
          </div>
        </div>
        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 10px;">
          <div class="lc-field">
            <label for="t-letters">Huruf Target</label>
            <input id="t-letters" type="text" name="target_letters" placeholder="B,D" />
          </div>
          <div class="lc-field">
            <label for="t-count">Jumlah Latihan</label>
            <input id="t-count" type="number" name="target_count" value="3" min="1" max="20" required />
          </div>
          <div class="lc-field">
            <label for="t-due">Batas Waktu</label>
            <input id="t-due" type="date" name="due_date" />
          </div>
        </div>
        <button type="submit" class="lc-btn lc-btn-navy">Simpan Tugas &amp; Kirim Notifikasi</button>
      </form>
    </div>

    <div class="lc-card">
      <h2 style="font-size: 1.35rem; margin-bottom: 12px;">📚 Tambah Materi Fonik</h2>
      <form method="POST" action="{{ route('guru.materi.store') }}" style="display: flex; flex-direction: column; gap: 10px;">
        @csrf
        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 10px;">
          <div class="lc-field">
            <label for="m-grade">Kelas</label>
            <select id="m-grade" name="grade_level" class="filter-select">
              @for ($g = 1; $g <= 6; $g++)
                <option value="{{ $g }}">Kelas {{ $g }}</option>
              @endfor
            </select>
          </div>
          <div class="lc-field">
            <label for="m-cat">Kategori</label>
            <select id="m-cat" name="category" class="filter-select">
              <option value="huruf">Huruf</option>
              <option value="suku_kata">Suku Kata</option>
              <option value="kata">Kata</option>
              <option value="kalimat">Kalimat</option>
            </select>
          </div>
          <div class="lc-field">
            <label for="m-letter">Huruf</label>
            <input id="m-letter" type="text" name="letter" maxlength="4" placeholder="B" required />
          </div>
        </div>
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
          <div class="lc-field">
            <label for="m-word">Kata / Materi</label>
            <input id="m-word" type="text" name="content_text" placeholder="Bola" required />
          </div>
          <div class="lc-field">
            <label for="m-hint">Suku Kata</label>
            <input id="m-hint" type="text" name="phonetic_hint" placeholder="Bo - la" />
          </div>
        </div>
        <div class="lc-field">
          <label for="m-sent">Contoh Kalimat</label>
          <input id="m-sent" type="text" name="example_sentence" placeholder="Budi menendang bola baru." />
        </div>
        <button type="submit" class="lc-btn lc-btn-teal">Simpan Materi</button>
      </form>
    </div>
  </section>

  <section class="lc-card">
    <div class="lc-card-head">
      <h2 style="font-size: 1.35rem;">Daftar Tugas Kelas ({{ $assignments->count() }})</h2>
      <div class="grade-pills" style="margin: 0;">
        <a href="{{ route('guru.dashboard') }}" class="grade-pill {{ $gradeFilter === null ? 'is-active' : '' }}">Semua</a>
        @for ($g = 1; $g <= 6; $g++)
          <a href="{{ route('guru.dashboard', ['grade' => $g]) }}" class="grade-pill {{ $gradeFilter === $g ? 'is-active' : '' }}">Kls {{ $g }}</a>
        @endfor
      </div>
    </div>

    <div style="overflow-x: auto;">
      <table class="simple-table">
        <thead>
          <tr>
            <th>Judul Tugas</th>
            <th>Kelas</th>
            <th>Progres</th>
            <th>Batas</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($assignments as $a)
            <tr>
              <td>{{ $a->judul }}</td>
              <td>Kelas {{ $a->tingkat_kelas }}</td>
              <td>{{ $a->jumlah_selesai }}/{{ $a->jumlah_target }}</td>
              <td>{{ $a->batas_waktu?->format('d M Y') ?? '-' }}</td>
              <td><span class="lc-status-pill is-{{ $a->status }}">{{ $a->statusLabel() }}</span></td>
              <td style="display: flex; gap: 6px;">
                <form method="POST" action="{{ route('guru.tugas.remind', $a) }}">
                  @csrf
                  <button type="submit" class="lc-btn lc-btn-yellow lc-btn-sm">🔔 Ingatkan</button>
                </form>
                <form method="POST" action="{{ route('guru.tugas.destroy', $a) }}">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="lc-btn lc-btn-red lc-btn-sm">Hapus</button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="6" style="color: var(--ink-muted);">Belum ada tugas untuk filter ini.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </section>

  @if ($kelasList->isNotEmpty())
    <section class="lc-card">
      <h2 style="font-size: 1.3rem; margin-bottom: 10px;">👨‍👩‍👧 Bagikan Tautan Laporan ke Orang Tua (View-Only)</h2>
      <div style="display: flex; flex-wrap: wrap; gap: 8px;">
        @foreach ($kelasList as $k)
          <button
            type="button"
            class="lc-btn lc-btn-outline lc-btn-sm"
            data-copy-text="{{ route('orangtua.laporan', $k->token_orang_tua) }}"
          >
            📋 Salin {{ $k->nama_kelas }}
          </button>
        @endforeach
      </div>
    </section>
  @endif
@endsection
