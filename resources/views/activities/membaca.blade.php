@extends('layouts.app')

@section('title', 'Membaca & Mendengar — Literasi Ceria')

@section('content')
  <div class="lc-topbar">
    <div style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
      <a href="{{ route('home') }}" class="lc-back-btn">‹ Kembali</a>
      <div>
        <h1 style="font-size: 1.9rem;">📖 Membaca &amp; Mendengar</h1>
        <p style="color: var(--ink-muted); font-size: 0.92rem;">Tekan 🔊 untuk dengar, tekan 🎙️ untuk ucapkan dengan suara, atau klik ✓!</p>
      </div>
    </div>
    <span class="lc-star-pill" id="live-star-pill">★ {{ $progress['total_stars'] }}</span>
  </div>

  <!-- Feedback Toast Otomatis (Hebat! / Sedikit lagi! + tombol dengar contoh) -->
  <div id="feedback-toast" class="feedback-toast" role="status">
    <div>
      <strong id="fb-headline" style="font-family: var(--font-display); font-size: 1.3rem;">Hebat!</strong>
      <div id="fb-message" style="font-size: 0.92rem;"></div>
    </div>
    <div style="display: flex; align-items: center; gap: 8px;">
      <button type="button" id="fb-replay-btn" class="lc-btn lc-btn-outline lc-btn-sm" style="display: none;">🔊 Dengar Contoh</button>
      <span id="fb-stars" class="lc-star-pill" style="padding: 6px 14px; font-size: 0.95rem;">+1 ★</span>
    </div>
  </div>

  <!-- Filter Materi (Kelas 1–6, Kategori, Pencarian) -->
  <form method="GET" action="{{ route('aktivitas.membaca') }}" class="filter-bar">
    <select name="grade" class="filter-select" aria-label="Filter kelas">
      <option value="">Semua Kelas (1–6)</option>
      @for ($g = 1; $g <= 6; $g++)
        <option value="{{ $g }}" {{ $selectedGrade === $g ? 'selected' : '' }}>Kelas {{ $g }}</option>
      @endfor
    </select>

    <select name="category" class="filter-select" aria-label="Filter kategori">
      <option value="">Semua Materi</option>
      <option value="huruf" {{ $selectedCategory === 'huruf' ? 'selected' : '' }}>Huruf</option>
      <option value="suku_kata" {{ $selectedCategory === 'suku_kata' ? 'selected' : '' }}>Suku Kata</option>
      <option value="kata" {{ $selectedCategory === 'kata' ? 'selected' : '' }}>Kata</option>
      <option value="kalimat" {{ $selectedCategory === 'kalimat' ? 'selected' : '' }}>Kalimat</option>
    </select>

    <input
      type="text"
      name="search"
      value="{{ $search }}"
      placeholder="Cari huruf atau kata..."
      class="filter-input"
      style="flex: 1; min-width: 160px;"
    />

    <button type="submit" class="lc-btn lc-btn-navy lc-btn-sm">Cari</button>
    @if ($selectedGrade || $selectedCategory || $search)
      <a href="{{ route('aktivitas.membaca') }}" class="lc-btn lc-btn-outline lc-btn-sm">Reset</a>
    @endif
  </form>

  <!-- Daftar Kartu Materi Dinamis dari MySQL -->
  @if ($materials->isEmpty())
    <div class="lc-card" style="text-align: center; padding: 36px;">
      <h3>Materi belum ditemukan</h3>
      <p style="color: var(--ink-muted); margin-top: 6px;">Coba pilih kelas atau kata kunci lain ya!</p>
    </div>
  @else
    <section class="phonics-grid" aria-label="Daftar materi membaca dan mendengar">
      @foreach ($materials as $item)
        <article class="phonics-card">
          <div class="phonics-head">
            <div class="phonics-letter-box">{{ $item->huruf }}{{ strtolower($item->huruf) }}</div>
            <div>
              <div class="phonics-word">{{ $item->teks_materi }}</div>
              <div class="phonics-hint">{{ $item->cara_baca }} · Kelas {{ $item->tingkat_kelas }}</div>
            </div>
          </div>

          @if ($item->contoh_kalimat)
            <div class="phonics-sentence">“{{ $item->contoh_kalimat }}”</div>
          @endif

          <div class="phonics-actions" style="flex-wrap: wrap;">
            <button
              type="button"
              class="lc-btn lc-btn-outline lc-btn-sm speak-btn"
              data-text="Huruf {{ $item->huruf }}. {{ $item->teks_materi }}. {{ $item->contoh_kalimat }}"
            >
              🔊 Dengar
            </button>
            <button
              type="button"
              class="lc-btn lc-btn-yellow lc-btn-sm mic-btn"
              data-id="{{ $item->id }}"
              data-grade="{{ $item->tingkat_kelas }}"
              data-letter="{{ $item->huruf }}"
              data-word="{{ $item->teks_materi }}"
              data-speak="Huruf {{ $item->huruf }}. {{ $item->teks_materi }}"
              data-target="{{ $item->huruf }} — {{ $item->teks_materi }}"
            >
              🎙️ Ucapkan
            </button>
            <button
              type="button"
              class="lc-btn lc-btn-teal lc-btn-sm practice-btn"
              data-id="{{ $item->id }}"
              data-grade="{{ $item->tingkat_kelas }}"
              data-target="{{ $item->huruf }} — {{ $item->teks_materi }}"
            >
              ✓ Bisa Baca!
            </button>
          </div>
        </article>
      @endforeach
    </section>
  @endif
@endsection

@push('scripts')
<script>
  const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
  const assignmentId = @json($activeAssignment?->id);
  const starPill = document.getElementById('live-star-pill');
  const toast = document.getElementById('feedback-toast');
  const fbHead = document.getElementById('fb-headline');
  const fbMsg = document.getElementById('fb-message');
  const fbStars = document.getElementById('fb-stars');
  const fbReplayBtn = document.getElementById('fb-replay-btn');
  let lastSpeakExample = '';

  function speakText(text) {
    if (window.lcSpeak) {
      window.lcSpeak(text);
    }
  }

  fbReplayBtn?.addEventListener('click', () => speakText(lastSpeakExample));

  async function submitReadingResult({ materialId, gradeLevel, target, submitted, isCorrect, confidence, speakExample, triggerBtn }) {
    const res = await fetch('/api/latihan', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
      body: JSON.stringify({
        materi_belajar_id: Number(materialId),
        tugas_kelas_id: assignmentId,
        mode_belajar: 'kelas',
        tingkat_kelas: Number(gradeLevel),
        jenis_modul: 'membaca',
        nilai_target: target,
        jawaban_siswa: submitted,
        skor_kepercayaan: confidence ?? null,
        apakah_benar: Boolean(isCorrect)
      })
    });
    const data = await res.json();
    if (res.ok) {
      toast.classList.add('is-show');
      toast.classList.toggle('is-retry', !data.apakah_benar);
      fbHead.textContent = (data.apakah_benar ? '🌟 ' : '💛 ') + data.headline;
      fbMsg.textContent = data.feedback + (submitted && submitted !== target ? ` (Terdengar: "${submitted}")` : '');
      fbStars.textContent = data.apakah_benar ? '+' + data.bintang_didapat + ' ★' : 'Coba lagi';
      lastSpeakExample = speakExample || target;
      fbReplayBtn.style.display = data.apakah_benar ? 'none' : 'inline-flex';
      if (starPill && data.progress) starPill.textContent = '★ ' + data.progress.total_stars;
      if (data.apakah_benar && triggerBtn) triggerBtn.textContent = '★ Selesai!';
    }
  }

  document.querySelectorAll('.speak-btn').forEach((btn) => {
    btn.addEventListener('click', () => speakText(btn.dataset.text));
  });

  document.querySelectorAll('.practice-btn').forEach((btn) => {
    btn.addEventListener('click', async () => {
      btn.disabled = true;
      try {
        await submitReadingResult({
          materialId: btn.dataset.id,
          gradeLevel: btn.dataset.grade,
          target: btn.dataset.target,
          submitted: btn.dataset.target,
          isCorrect: true,
          triggerBtn: btn
        });
      } finally {
        btn.disabled = false;
      }
    });
  });

  // Penilaian Bacaan Otomatis dengan Web Speech API (STT id-ID — PRD FR-05)
  const SpeechRecognitionAPI = window.SpeechRecognition || window.webkitSpeechRecognition;

  document.querySelectorAll('.mic-btn').forEach((btn) => {
    btn.addEventListener('click', () => {
      if (!SpeechRecognitionAPI) {
        toast.classList.add('is-show', 'is-retry');
        fbHead.textContent = '🎙️ Mikrofon Browser Belum Tersedia';
        fbMsg.textContent = 'Browser ini belum mendukung pengenalan suara Web Speech API. Gunakan Chrome/Edge atau klik tombol "✓ Bisa Baca!".';
        fbStars.textContent = 'Info';
        fbReplayBtn.style.display = 'none';
        return;
      }

      const recognition = new SpeechRecognitionAPI();
      recognition.lang = 'id-ID';
      recognition.interimResults = false;
      recognition.maxAlternatives = 3;

      const originalLabel = btn.textContent;
      btn.textContent = '🎙️ Mendengar...';
      btn.classList.add('is-listening');
      btn.disabled = true;

      recognition.onresult = async (event) => {
        const result = event.results[0][0];
        const spokenRaw = (result.transcript || '').trim();
        const spoken = spokenRaw.toLowerCase();
        const word = (btn.dataset.word || '').toLowerCase();
        const letter = (btn.dataset.letter || '').toLowerCase();
        const confidence = Math.round((result.confidence || 0.85) * 100);

        const isCorrect = spoken.includes(word) || spoken === letter || spoken.includes('huruf ' + letter);

        await submitReadingResult({
          materialId: btn.dataset.id,
          gradeLevel: btn.dataset.grade,
          target: btn.dataset.target,
          submitted: spokenRaw || '(tidak terdengar)',
          isCorrect,
          confidence,
          speakExample: btn.dataset.speak,
          triggerBtn: isCorrect ? btn : null
        });
      };

      recognition.onerror = () => {
        toast.classList.add('is-show', 'is-retry');
        fbHead.textContent = '💛 Suara Belum Terdengar';
        fbMsg.textContent = 'Pastikan izin mikrofon aktif lalu ucapkan kata dengan jelas, atau klik "🔊 Dengar Contoh".';
        fbStars.textContent = 'Coba lagi';
        lastSpeakExample = btn.dataset.speak;
        fbReplayBtn.style.display = 'inline-flex';
      };

      recognition.onend = () => {
        btn.classList.remove('is-listening');
        btn.disabled = false;
        if (btn.textContent === '🎙️ Mendengar...') {
          btn.textContent = originalLabel;
        }
      };

      recognition.start();
    });
  });
</script>
@endpush
