@extends('layouts.app')

@section('title', 'Membaca & Mendengar — Literasi Ceria')

@section('fullscreen_layout')
  <header class="lc-focus-header">
    <a href="{{ route('home') }}" class="lc-focus-back" aria-label="Kembali ke Beranda">‹</a>
    <h1 class="lc-focus-title">Membaca &amp; Mendengar</h1>
    <a href="{{ route('prestasi') }}" class="lc-focus-star" id="live-star-pill">★ {{ $progress['total_stars'] }}</a>
  </header>

  <div class="lc-focus-body">
    <div class="membaca-desktop-grid">
      <div class="membaca-left-col">
        <div class="membaca-tab-row" role="tablist" aria-label="Pilih latihan membaca atau mendengar">
          <a
            href="{{ route('aktivitas.membaca', array_filter(['tab' => 'membaca', 'huruf' => $currentMaterial?->huruf, 'grade' => $selectedGrade, 'category' => $selectedCategory, 'search' => $search])) }}"
            class="membaca-tab-pill {{ $activeTab === 'membaca' ? 'is-active' : '' }}"
          >
            📖 Membaca
          </a>
          <a
            href="{{ route('aktivitas.membaca', array_filter(['tab' => 'mendengar', 'huruf' => $currentMaterial?->huruf, 'grade' => $selectedGrade, 'category' => $selectedCategory, 'search' => $search])) }}"
            class="membaca-tab-pill {{ $activeTab === 'mendengar' ? 'is-active' : '' }}"
          >
            🎧 Mendengar
          </a>
        </div>

        @if (! $currentMaterial)
          <div class="lc-card" style="text-align: center; padding: 36px;">
            <h3>Materi belum ditemukan</h3>
            <p style="color: var(--ink-muted); margin-top: 6px;">Coba pilih kelas atau kata kunci lain ya!</p>
          </div>
        @else
          @php
            $syllables = array_values(array_filter(array_map('trim', explode('-', (string) ($currentMaterial->cara_baca ?: $currentMaterial->teks_materi)))));
            $syllableColors = ['is-pink', 'is-yellow', 'is-teal'];
            $listenChoices = $allMaterials->where('id', '!=', $currentMaterial->id)->shuffle()->take(2)->push($currentMaterial)->shuffle();
          @endphp

          <p class="membaca-subtitle">
            {{ $activeTab === 'mendengar' ? 'Tekan Dengar lalu pilih kata yang kamu dengar:' : 'Dengar lalu ucapkan kata ini:' }}
          </p>

          <section class="membaca-focus-card" aria-label="Kartu fonik utama">
            @if ($activeTab === 'membaca')
              <div class="syllable-row">
                @foreach ($syllables as $i => $syl)
                  <span class="syllable-pill {{ $syllableColors[$i % count($syllableColors)] }}">{{ $syl }}</span>
                @endforeach
              </div>

              <h2 class="membaca-big-word">“{{ $currentMaterial->teks_materi }}”</h2>

              @if ($currentMaterial->contoh_kalimat)
                <p class="membaca-example">Contoh kalimat: {{ $currentMaterial->contoh_kalimat }}</p>
              @endif

              <div class="membaca-cta-pair">
                <button
                  type="button"
                  id="btn-dengar"
                  class="membaca-btn-listen"
                  data-text="Huruf {{ $currentMaterial->huruf }}. {{ $currentMaterial->teks_materi }}. {{ $currentMaterial->contoh_kalimat }}"
                >
                  📢 Dengar
                </button>
                <button
                  type="button"
                  id="btn-baca-kata"
                  class="membaca-btn-speak"
                  data-id="{{ $currentMaterial->id }}"
                  data-grade="{{ $currentMaterial->tingkat_kelas }}"
                  data-letter="{{ $currentMaterial->huruf }}"
                  data-word="{{ $currentMaterial->teks_materi }}"
                  data-speak="Huruf {{ $currentMaterial->huruf }}. {{ $currentMaterial->teks_materi }}"
                  data-target="{{ $currentMaterial->huruf }} — {{ $currentMaterial->teks_materi }}"
                >
                  🎤 Ucapkan / Baca Kata
                </button>
              </div>

              <button
                type="button"
                id="btn-bisa-baca"
                class="membaca-manual-link"
                data-id="{{ $currentMaterial->id }}"
                data-grade="{{ $currentMaterial->tingkat_kelas }}"
                data-target="{{ $currentMaterial->huruf }} — {{ $currentMaterial->teks_materi }}"
                data-speak="Huruf {{ $currentMaterial->huruf }}. {{ $currentMaterial->teks_materi }}"
              >
                ✓ Bisa Baca! (Tandai selesai tanpa mikrofon)
              </button>
            @else
              <div style="font-size: 3rem; margin-bottom: 6px;">🎧</div>
              <h2 class="membaca-big-word" style="font-size: 1.75rem;">Dengarkan Suara Ini</h2>
              <p class="membaca-example">Tekan tombol Dengar lalu pilih kata yang tepat di bawah.</p>

              <button
                type="button"
                id="btn-dengar"
                class="membaca-btn-speak"
                style="max-width: 240px; margin: 0 auto 18px; width: 100%;"
                data-text="{{ $currentMaterial->teks_materi }}. {{ $currentMaterial->contoh_kalimat }}"
              >
                🔊 Dengar Audio
              </button>

              <div class="listen-quiz-grid">
                @foreach ($listenChoices as $choice)
                  <button
                    type="button"
                    class="listen-opt-btn"
                    data-correct="{{ $choice->id === $currentMaterial->id ? '1' : '0' }}"
                    data-word="{{ $choice->teks_materi }}"
                    data-id="{{ $currentMaterial->id }}"
                    data-grade="{{ $currentMaterial->tingkat_kelas }}"
                    data-target="{{ $currentMaterial->huruf }} — {{ $currentMaterial->teks_materi }}"
                    data-speak="{{ $currentMaterial->teks_materi }}"
                  >
                    {{ $choice->teks_materi }}
                  </button>
                @endforeach
              </div>
            @endif
          </section>

          <div id="membaca-status-line" class="membaca-status-line" role="status"></div>
        @endif
      </div>

      <aside class="membaca-right-col">
        <details class="membaca-filter-wrap" {{ ($selectedGrade || $selectedCategory || $search) ? 'open' : '' }}>
          <summary class="membaca-filter-toggle">
            🔍 Filter Kelas &amp; Cari Kata{{ ($selectedGrade || $selectedCategory || $search) ? ' (Aktif)' : '' }}
          </summary>
          <form method="GET" action="{{ route('aktivitas.membaca') }}" class="filter-bar" style="margin-top: 8px;">
            <input type="hidden" name="tab" value="{{ $activeTab }}" />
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
              style="flex: 1; min-width: 140px;"
            />

            <button type="submit" class="lc-btn lc-btn-navy lc-btn-sm">Cari</button>
            @if ($selectedGrade || $selectedCategory || $search)
              <a href="{{ route('aktivitas.membaca', ['tab' => $activeTab]) }}" class="lc-btn lc-btn-outline lc-btn-sm">Reset</a>
            @endif
          </form>
        </details>

        @if ($currentMaterial)
          <div class="membaca-kb-card">
            <div class="membaca-kb-head">
              <span>Pilih huruf (A–Z):</span>
              <span class="membaca-kb-counter">Huruf {{ $currentIndex }} dari {{ $materials->count() }}</span>
            </div>

            <div class="membaca-kb-grid" aria-label="Papan huruf A sampai Z">
              @foreach ($materials as $item)
                @php
                  $isActive = $item->id === $currentMaterial->id;
                  $isMastered = in_array($item->huruf, $progress['mastered_letters'] ?? [], true);
                @endphp
                <a
                  href="{{ route('aktivitas.membaca', array_filter(['tab' => $activeTab, 'huruf' => $item->huruf, 'grade' => $selectedGrade, 'category' => $selectedCategory, 'search' => $search])) }}"
                  class="membaca-kb-key {{ $isActive ? 'is-active' : ($isMastered ? 'is-mastered' : '') }}"
                >
                  {{ $item->huruf }}
                </a>
              @endforeach
            </div>

            @if ($nextMaterial)
              <a
                href="{{ route('aktivitas.membaca', array_filter(['tab' => $activeTab, 'huruf' => $nextMaterial->huruf, 'grade' => $selectedGrade, 'category' => $selectedCategory, 'search' => $search])) }}"
                class="membaca-next-btn"
                id="btn-next-word"
              >
                Kata Selanjutnya ({{ $nextMaterial->huruf }}) ›
              </a>
            @endif

            <p class="membaca-footnote">Latihan fonik membaca kata bahasa Indonesia</p>
          </div>
        @endif
      </aside>
    </div>
  </div>
@endsection

@push('scripts')
<script>
  const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
  const assignmentId = @json($activeAssignment?->id);
  const starPill = document.getElementById('live-star-pill');
  const statusLine = document.getElementById('membaca-status-line');
  const nextWordLink = document.getElementById('btn-next-word');

  function speakText(text) {
    if (window.lcSpeak) window.lcSpeak(text);
  }

  function showStatus(ok, text) {
    if (!statusLine) return;
    statusLine.textContent = (ok ? '✓ ' : '💛 ') + text;
    statusLine.className = 'membaca-status-line is-show ' + (ok ? 'is-ok' : 'is-retry');
  }

  async function submitReadingResult({ materialId, gradeLevel, target, submitted, isCorrect, confidence, speakExample, customWrongMsg }) {
    const ok = Boolean(isCorrect);
    const defaultMsg = ok
      ? `Kata "${target}" dibaca dengan tepat!`
      : (customWrongMsg || `Jawaban "${submitted}" belum tepat! Coba dengarkan contohnya lalu ulangi ya, kamu pasti bisa!`);
    let starsEarned = ok ? 1 : 0;

    try {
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
          apakah_benar: ok
        })
      });
      if (res.ok) {
        const data = await res.json();
        starsEarned = data.bintang_didapat ?? starsEarned;
        if (starPill && data.progress) starPill.textContent = '★ ' + data.progress.total_stars;
      }
    } catch {
    }

    showStatus(
      ok,
      ok
        ? `Hebat! (+${starsEarned} ★) Suara kamu jelas! Coba kata berikutnya.`
        : defaultMsg
    );

    if (window.lcShowFeedbackModal) {
      window.lcShowFeedbackModal({
        ok,
        title: ok ? 'Hebat!' : 'Sedikit lagi!',
        message: defaultMsg,
        stars: starsEarned,
        exampleText: speakExample || target,
        onContinue: () => {
          if (nextWordLink) window.location.href = nextWordLink.href;
        }
      });
    }
  }

  document.getElementById('btn-dengar')?.addEventListener('click', (e) => {
    speakText(e.currentTarget.dataset.text);
  });

  const manualBtn = document.getElementById('btn-bisa-baca');
  manualBtn?.addEventListener('click', async () => {
    manualBtn.disabled = true;
    try {
      await submitReadingResult({
        materialId: manualBtn.dataset.id,
        gradeLevel: manualBtn.dataset.grade,
        target: manualBtn.dataset.target,
        submitted: manualBtn.dataset.target,
        isCorrect: true,
        speakExample: manualBtn.dataset.speak
      });
      manualBtn.textContent = '★ Selesai! Lanjut ke kata berikutnya ›';
    } finally {
      manualBtn.disabled = false;
    }
  });

  const SpeechRecognitionAPI = window.SpeechRecognition || window.webkitSpeechRecognition;
  const micBtn = document.getElementById('btn-baca-kata');
  micBtn?.addEventListener('click', () => {
    if (!SpeechRecognitionAPI) {
      showStatus(false, 'Mikrofon Web Speech belum tersedia di browser ini. Gunakan tombol "✓ Bisa Baca!" di bawah.');
      return;
    }

    const recognition = new SpeechRecognitionAPI();
    recognition.lang = 'id-ID';
    recognition.interimResults = false;
    recognition.maxAlternatives = 3;

    const orig = micBtn.textContent;
    micBtn.textContent = '🎙️ Mendengar...';
    micBtn.disabled = true;

    recognition.onresult = async (event) => {
      const result = event.results[0][0];
      const spokenRaw = (result.transcript || '').trim();
      const spoken = spokenRaw.toLowerCase();
      const word = (micBtn.dataset.word || '').toLowerCase();
      const letter = (micBtn.dataset.letter || '').toLowerCase();
      const confidence = Math.round((result.confidence || 0.85) * 100);
      const isCorrect = spoken.includes(word) || spoken === letter || spoken.includes('huruf ' + letter);

      await submitReadingResult({
        materialId: micBtn.dataset.id,
        gradeLevel: micBtn.dataset.grade,
        target: micBtn.dataset.target,
        submitted: spokenRaw || '(tidak terdengar)',
        isCorrect,
        confidence,
        speakExample: micBtn.dataset.speak,
        customWrongMsg: `Terdengar "${spokenRaw || '-'}", belum cocok dengan kata "${micBtn.dataset.word}". Coba dengarkan contoh lalu ucapkan lagi ya!`
      });
    };

    recognition.onerror = () => {
      const msg = 'Suara belum terdengar jelas. Pastikan izin mikrofon aktif lalu coba lagi!';
      showStatus(false, msg);
      if (window.lcShowFeedbackModal) {
        window.lcShowFeedbackModal({
          ok: false,
          title: 'Sedikit lagi!',
          message: msg,
          exampleText: micBtn.dataset.speak
        });
      }
    };

    recognition.onnomatch = () => {
      const msg = `Suara belum cocok dengan kata "${micBtn.dataset.word}". Yuk dengarkan contoh lalu ucapkan pelan-pelan!`;
      showStatus(false, msg);
      if (window.lcShowFeedbackModal) {
        window.lcShowFeedbackModal({
          ok: false,
          title: 'Sedikit lagi!',
          message: msg,
          exampleText: micBtn.dataset.speak
        });
      }
    };

    recognition.onend = () => {
      micBtn.disabled = false;
      micBtn.textContent = orig;
    };

    recognition.start();
  });

  document.querySelectorAll('.listen-opt-btn').forEach((btn) => {
    btn.addEventListener('click', async () => {
      const ok = btn.dataset.correct === '1';
      btn.classList.add(ok ? 'is-ok' : 'is-wrong');
      await submitReadingResult({
        materialId: btn.dataset.id,
        gradeLevel: btn.dataset.grade,
        target: btn.dataset.target,
        submitted: btn.dataset.word,
        isCorrect: ok,
        speakExample: btn.dataset.speak,
        customWrongMsg: `Jawaban salah! Kamu memilih "${btn.dataset.word}", belum sesuai dengan suara yang diputar. Dengarkan lagi ya!`
      });
    });
  });
</script>
@endpush
