@extends('layouts.app')

@section('title', 'Membaca & Mendengar — Literasi Ceria')

@section('content')
  <div class="lc-topbar">
    <div style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
      <a href="{{ route('home') }}" class="lc-back-btn">‹ Kembali</a>
      <div>
        <h1 style="font-size: 1.9rem;">📖 Membaca &amp; Mendengar</h1>
        <p style="color: var(--ink-muted); font-size: 0.92rem;">Tekan 🔊 untuk dengar, lalu klik ✓ jika sudah baca!</p>
      </div>
    </div>
    <span class="lc-star-pill" id="live-star-pill">★ {{ $progress['total_stars'] }}</span>
  </div>

  <!-- Feedback Toast Otomatis (Hebat! / Sedikit lagi!) -->
  <div id="feedback-toast" class="feedback-toast" role="status">
    <div>
      <strong id="fb-headline" style="font-family: var(--font-display); font-size: 1.3rem;">Hebat!</strong>
      <div id="fb-message" style="font-size: 0.92rem;"></div>
    </div>
    <span id="fb-stars" class="lc-star-pill" style="padding: 6px 14px; font-size: 0.95rem;">+1 ★</span>
  </div>

  <!-- Filter Materi (Sesi 12: Kelas 1-6, Kategori, Pencarian) -->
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
            <div class="phonics-letter-box">{{ $item->letter }}{{ strtolower($item->letter) }}</div>
            <div>
              <div class="phonics-word">{{ $item->content_text }}</div>
              <div class="phonics-hint">{{ $item->phonetic_hint }} · Kelas {{ $item->grade_level }}</div>
            </div>
          </div>

          @if ($item->example_sentence)
            <div class="phonics-sentence">“{{ $item->example_sentence }}”</div>
          @endif

          <div class="phonics-actions">
            <button
              type="button"
              class="lc-btn lc-btn-outline lc-btn-sm speak-btn"
              data-text="Huruf {{ $item->letter }}. {{ $item->content_text }}. {{ $item->example_sentence }}"
            >
              🔊 Dengar
            </button>
            <button
              type="button"
              class="lc-btn lc-btn-teal lc-btn-sm practice-btn"
              data-id="{{ $item->id }}"
              data-grade="{{ $item->grade_level }}"
              data-target="{{ $item->letter }} — {{ $item->content_text }}"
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

  function speakText(text) {
    if (!('speechSynthesis' in window)) return;
    window.speechSynthesis.cancel();
    const utter = new SpeechSynthesisUtterance(text);
    utter.lang = 'id-ID';
    utter.rate = 0.88;
    window.speechSynthesis.speak(utter);
  }

  document.querySelectorAll('.speak-btn').forEach((btn) => {
    btn.addEventListener('click', () => speakText(btn.dataset.text));
  });

  document.querySelectorAll('.practice-btn').forEach((btn) => {
    btn.addEventListener('click', async () => {
      btn.disabled = true;
      try {
        const res = await fetch('/api/latihan', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
          body: JSON.stringify({
            learning_material_id: Number(btn.dataset.id),
            assignment_id: assignmentId,
            mode: 'kelas',
            grade_level: Number(btn.dataset.grade),
            module_type: 'membaca',
            target_value: btn.dataset.target,
            submitted_value: btn.dataset.target,
            is_correct: true
          })
        });
        const data = await res.json();
        if (res.ok) {
          toast.classList.remove('is-retry');
          toast.classList.add('is-show');
          fbHead.textContent = '🌟 ' + data.headline;
          fbMsg.textContent = data.feedback;
          fbStars.textContent = '+' + data.stars_earned + ' ★';
          if (starPill && data.progress) starPill.textContent = '★ ' + data.progress.total_stars;
          btn.textContent = '★ Selesai!';
        }
      } finally {
        btn.disabled = false;
      }
    });
  });
</script>
@endpush
