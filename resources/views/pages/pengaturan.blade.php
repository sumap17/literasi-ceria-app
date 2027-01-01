@extends('layouts.app')

@section('title', 'Pengaturan — Literasi Ceria')

@section('mobile_header')
  <header class="lc-mobile-bar">
    <a href="{{ route('home') }}" class="lc-mobile-back" aria-label="Kembali">‹</a>
    <span class="lc-mobile-bar-title">Pengaturan</span>
    <span class="lc-mobile-star">★ {{ $progress['total_stars'] }}</span>
  </header>
@endsection

@section('content')
  <div class="lc-topbar lc-desktop-only">
    <div style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
      <a href="{{ route('home') }}" class="lc-back-btn">‹ Kembali</a>
      <div>
        <h1 style="font-size: 1.9rem;">⚙️ Pengaturan</h1>
        <p style="color: var(--ink-muted); font-size: 0.92rem;">Atur suara bacaan, ukuran huruf ramah anak, dan tautan Orang Tua.</p>
      </div>
    </div>
  </div>

  <section class="crud-grid">
    <div class="lc-card lc-card--warm">
      <h2 style="font-size: 1.35rem; margin-bottom: 14px;">🔊 Suara &amp; Tampilan Belajar</h2>

      <div class="settings-row">
        <div>
          <div style="font-weight: 800;">🔊 Suara Bacaan Otomatis (TTS)</div>
          <div style="font-size: 0.84rem; color: var(--ink-muted);">Aktifkan audio pengucapan huruf &amp; kata bahasa Indonesia.</div>
        </div>
        <button type="button" id="toggle-audio-btn" class="lc-switch is-on" role="switch" aria-checked="true" aria-label="Suara Bacaan Otomatis">
          <span class="lc-switch-knob"></span>
        </button>
      </div>

      <div class="settings-row">
        <div>
          <div style="font-weight: 800;">🗣️ Kecepatan Suara Bacaan</div>
          <div style="font-size: 0.84rem; color: var(--ink-muted);">Pilih pelan untuk Kelas 1–2 atau normal untuk Kelas 3–6.</div>
        </div>
        <div style="display: flex; gap: 6px;">
          <button type="button" class="lc-btn lc-btn-outline lc-btn-sm speed-btn" data-rate="0.72">Pelan</button>
          <button type="button" class="lc-btn lc-btn-outline lc-btn-sm speed-btn" data-rate="0.88">Normal</button>
        </div>
      </div>

      <div class="settings-row">
        <div>
          <div style="font-weight: 800;">🔤 Ukuran Huruf Besar</div>
          <div style="font-size: 0.84rem; color: var(--ink-muted);">Memperbesar tulisan agar lebih mudah dibaca siswa SD.</div>
        </div>
        <button type="button" id="toggle-text-btn" class="lc-switch" role="switch" aria-checked="false" aria-label="Ukuran Huruf Besar">
          <span class="lc-switch-knob"></span>
        </button>
      </div>

      <div class="settings-row">
        <div>
          <div style="font-weight: 800;">🌐 Bahasa</div>
          <div style="font-size: 0.84rem; color: var(--ink-muted);">Bahasa pengantar materi &amp; audio.</div>
        </div>
        <span style="font-weight: 800; color: var(--teal-deep);">Indonesia</span>
      </div>

      <div class="settings-row" style="border-bottom: none; padding-bottom: 0;">
        <div>
          <div style="font-weight: 800;">🔔 Uji Suara Bacaan</div>
          <div style="font-size: 0.84rem; color: var(--ink-muted);">Cek apakah suara perangkat sudah terdengar jelas.</div>
        </div>
        <button type="button" id="test-voice-btn" class="lc-btn lc-btn-yellow lc-btn-sm">🔊 Tes Suara</button>
      </div>
    </div>

    <div class="lc-card lc-card--warm">
      <h2 style="font-size: 1.35rem; margin-bottom: 14px;">🏫 Informasi Sekolah &amp; Sistem</h2>
      <div style="display: flex; flex-direction: column; gap: 10px; font-size: 0.92rem;">
        <div><strong>Sekolah:</strong> {{ $sekolah?->nama_sekolah ?? 'SDN 1 Harapan Bangsa' }}</div>
        <div><strong>NPSN:</strong> {{ $sekolah?->npsn ?? '-' }}</div>
        <div><strong>Alamat:</strong> {{ $sekolah?->alamat ?? '-' }}</div>
        <div><strong>Akses Siswa:</strong> Langsung belajar tanpa login / kata sandi (aman untuk anak SD).</div>
        <div>
          <strong>Layanan AI Tulisan Tangan:</strong>
          <div class="lc-badge-note" style="display: inline-block; margin-top: 4px;">
            🤖 {{ implode(' → ', (array) $aiStatus['arsitektur']) }} — {{ $aiStatus['status_label'] }}
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="lc-card lc-card--warm">
    <h2 style="font-size: 1.35rem; margin-bottom: 8px;">👨‍👩‍👧 Tautan Akses Orang Tua (View-Only)</h2>
    <p style="color: var(--ink-muted); font-size: 0.9rem; margin-bottom: 14px;">
      Bagikan tautan berikut ke orang tua agar dapat memantau bintang, hari beruntun, huruf dikuasai, dan tugas anak tanpa hak ubah data.
    </p>
    <div style="overflow-x: auto;">
      <table class="simple-table">
        <thead>
          <tr>
            <th>Kelas</th>
            <th>Token Akses</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($kelasList as $kelas)
            @php($parentUrl = route('orangtua.laporan', $kelas->token_orang_tua))
            <tr>
              <td>{{ $kelas->nama_kelas }}</td>
              <td><code>{{ $kelas->token_orang_tua }}</code></td>
              <td style="display: flex; gap: 8px; flex-wrap: wrap;">
                <a href="{{ $parentUrl }}" class="lc-btn lc-btn-teal lc-btn-sm">👁️ Buka</a>
                <button type="button" class="lc-btn lc-btn-outline lc-btn-sm" data-copy-text="{{ $parentUrl }}">📋 Salin Tautan</button>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </section>
@endsection

@push('scripts')
<script>
  const audioBtn = document.getElementById('toggle-audio-btn');
  const textBtn = document.getElementById('toggle-text-btn');
  const speedBtns = document.querySelectorAll('.speed-btn');

  function renderSettingsUi() {
    const p = window.lcPrefs ? window.lcPrefs.get() : { audioEnabled: true, speechRate: 0.88, largeText: false };
    audioBtn.classList.toggle('is-on', Boolean(p.audioEnabled));
    audioBtn.setAttribute('aria-checked', p.audioEnabled ? 'true' : 'false');

    textBtn.classList.toggle('is-on', Boolean(p.largeText));
    textBtn.setAttribute('aria-checked', p.largeText ? 'true' : 'false');

    speedBtns.forEach((b) => {
      const active = Math.abs(Number(b.dataset.rate) - Number(p.speechRate)) < 0.05;
      b.className = 'lc-btn lc-btn-sm speed-btn ' + (active ? 'lc-btn-navy' : 'lc-btn-outline');
    });
  }

  audioBtn.addEventListener('click', () => {
    const p = window.lcPrefs.get();
    window.lcPrefs.save({ audioEnabled: !p.audioEnabled });
    renderSettingsUi();
  });

  textBtn.addEventListener('click', () => {
    const p = window.lcPrefs.get();
    window.lcPrefs.save({ largeText: !p.largeText });
    renderSettingsUi();
  });

  speedBtns.forEach((b) => {
    b.addEventListener('click', () => {
      window.lcPrefs.save({ speechRate: Number(b.dataset.rate) });
      renderSettingsUi();
    });
  });

  document.getElementById('test-voice-btn').addEventListener('click', () => {
    if (window.lcSpeak) {
      window.lcSpeak('Halo! Selamat belajar di Literasi Ceria!');
    }
  });

  renderSettingsUi();
</script>
@endpush
