@extends('layouts.app')

@section('title', 'Menulis — Literasi Ceria')

@section('fullscreen_layout')
  <header class="lc-focus-header">
    <a href="{{ route('home') }}" class="lc-focus-back" aria-label="Kembali ke Beranda">‹</a>
    <h1 class="lc-focus-title">Menulis</h1>
    <a href="{{ route('prestasi') }}" class="lc-focus-star" id="live-star-pill">★ {{ $progress['total_stars'] }}</a>
  </header>

  <div class="lc-focus-body">
    <div id="feedback-toast" class="feedback-toast" role="status" style="margin-bottom: 18px;">
      <div>
        <strong id="fb-headline" style="font-family: var(--font-display); font-size: 1.3rem;">Hebat!</strong>
        <div id="fb-message" style="font-size: 0.92rem;"></div>
        <div id="fb-candidates" style="font-size: 0.8rem; color: var(--ink-muted); margin-top: 4px;"></div>
      </div>
      <span id="fb-stars" class="lc-star-pill" style="padding: 6px 14px; font-size: 0.95rem;">+1 ★</span>
    </div>

    <div class="menulis-figma-grid">
      <section class="menulis-left-col">
        <div class="menulis-prompt-row">
          <h2>Tulis huruf ini ya!</h2>
          <button type="button" id="speak-letter-btn" class="menulis-sound-circle" aria-label="Dengar huruf">🔊</button>
          <span class="menulis-letter-caption">Huruf {{ $currentMaterial?->huruf ?? 'A' }} — {{ $currentMaterial?->teks_materi ?? 'Apel' }}</span>
        </div>

        <div class="menulis-canvas-box">
          <div class="menulis-guide-outline" aria-hidden="true">{{ $currentMaterial?->huruf ?? 'A' }}</div>
          <canvas id="writing-canvas" width="520" height="460"></canvas>
        </div>

        <div class="menulis-hint-banner">
          Ikuti garis putus-putus, ya!
        </div>
      </section>

      <aside class="menulis-right-col">
        <div class="menulis-action-pair">
          <button type="button" id="clear-canvas-btn" class="menulis-btn-reset">↺ Ulangi</button>
          <button type="button" id="check-canvas-btn" class="menulis-btn-check">Cek ✓</button>
        </div>

        <div class="menulis-progress-block">
          <div class="menulis-progress-label">Huruf {{ $currentIndex }} dari {{ max(26, $letters->count()) }}</div>
          <div class="lc-progress-bar" style="margin-bottom: 0;">
            <div class="lc-progress-fill" style="width: {{ max(4, round(($currentIndex / max(1, $letters->count())) * 100)) }}%;"></div>
          </div>
        </div>

        <div class="menulis-az-grid" aria-label="Pilih huruf A sampai Z">
          @foreach ($letters as $item)
            @php
              $isCurrent = $currentMaterial && $currentMaterial->huruf === $item->huruf;
              $isDone = in_array($item->huruf, $masteredWritingLetters, true);
            @endphp
            <a
              href="{{ route('aktivitas.menulis', ['huruf' => $item->huruf]) }}"
              class="menulis-az-tile {{ $isCurrent ? 'is-current' : ($isDone ? 'is-done' : '') }}"
            >
              {{ $item->huruf }}
            </a>
          @endforeach
        </div>

        <div class="lc-badge-note" id="ai-status-badge" style="margin-top: 0; text-align: center;">
          🤖 AI OpenCV + Vision Transformer (ViT): {{ $aiStatus['status_label'] }}
        </div>
      </aside>
    </div>
  </div>
@endsection

@push('scripts')
<script>
  const canvas = document.getElementById('writing-canvas');
  const ctx = canvas.getContext('2d');
  const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
  const materialId = @json($currentMaterial?->id);
  const gradeLevel = @json($currentMaterial?->tingkat_kelas ?? 1);
  const targetLetter = @json($currentMaterial?->huruf ?? 'A');
  const targetWord = @json($currentMaterial?->teks_materi ?? 'Apel');
  const assignmentId = @json($activeAssignment?->id);

  let drawing = false;
  let strokePoints = 0;

  ctx.lineWidth = 18;
  ctx.lineCap = 'round';
  ctx.lineJoin = 'round';
  ctx.strokeStyle = '#2F7F7F';

  function getPos(e) {
    const rect = canvas.getBoundingClientRect();
    const scaleX = canvas.width / rect.width;
    const scaleY = canvas.height / rect.height;
    const pt = e.touches ? e.touches[0] : e;
    return { x: (pt.clientX - rect.left) * scaleX, y: (pt.clientY - rect.top) * scaleY };
  }

  function startDraw(e) {
    drawing = true;
    const p = getPos(e);
    ctx.beginPath();
    ctx.moveTo(p.x, p.y);
  }

  function moveDraw(e) {
    if (!drawing) return;
    e.preventDefault();
    const p = getPos(e);
    ctx.lineTo(p.x, p.y);
    ctx.stroke();
    strokePoints++;
  }

  function endDraw() { drawing = false; }

  canvas.addEventListener('mousedown', startDraw);
  canvas.addEventListener('mousemove', moveDraw);
  window.addEventListener('mouseup', endDraw);
  canvas.addEventListener('touchstart', startDraw, { passive: true });
  canvas.addEventListener('touchmove', moveDraw, { passive: false });
  window.addEventListener('touchend', endDraw);

  const toast = document.getElementById('feedback-toast');
  const fbHead = document.getElementById('fb-headline');
  const fbMsg = document.getElementById('fb-message');
  const fbCandidates = document.getElementById('fb-candidates');
  const fbStars = document.getElementById('fb-stars');
  const starPill = document.getElementById('live-star-pill');
  const checkBtn = document.getElementById('check-canvas-btn');

  document.getElementById('clear-canvas-btn').addEventListener('click', () => {
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    strokePoints = 0;
    toast.classList.remove('is-show');
  });

  document.getElementById('speak-letter-btn').addEventListener('click', () => {
    if (window.lcSpeak) {
      window.lcSpeak('Tulis huruf ' + targetLetter + ', seperti pada kata ' + targetWord);
    }
  });

  checkBtn.addEventListener('click', async () => {
    const imageBase64 = canvas.toDataURL('image/png');
    checkBtn.disabled = true;
    const origText = checkBtn.textContent;
    checkBtn.textContent = '⏳ Memeriksa ViT...';

    try {
      const res = await fetch('/api/menulis/prediksi', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
        body: JSON.stringify({
          image_base64: imageBase64,
          target_huruf: targetLetter,
          materi_belajar_id: materialId,
          tugas_kelas_id: assignmentId,
          mode_belajar: 'kelas',
          tingkat_kelas: gradeLevel
        })
      });
      const data = await res.json();

      toast.classList.add('is-show');
      if (!res.ok) {
        toast.classList.add('is-retry');
        fbHead.textContent = '🤖 ' + (data.headline || 'Layanan AI Belum Aktif');
        fbMsg.textContent = data.feedback || 'Jalankan server Python FastAPI terlebih dahulu.';
        fbCandidates.textContent = '';
        fbStars.textContent = 'Offline';
        if (window.lcShowFeedbackModal) {
          window.lcShowFeedbackModal({
            ok: false,
            title: data.headline || 'Layanan AI Belum Aktif',
            message: fbMsg.textContent,
            exampleText: 'Tulis huruf ' + targetLetter + ', seperti pada kata ' + targetWord
          });
        }
        return;
      }

      toast.classList.toggle('is-retry', !data.apakah_benar);
      fbHead.textContent = (data.apakah_benar ? '🌟 ' : '💛 ') + data.headline;
      fbMsg.textContent = data.feedback;

      if (Array.isArray(data.top_predictions) && data.top_predictions.length > 0) {
        fbCandidates.textContent = 'Prediksi OpenCV + ViT: ' + data.top_predictions
          .map((p) => `${p.huruf} (${p.confidence_percent}%)`)
          .join(' · ');
      } else {
        fbCandidates.textContent = '';
      }

      fbStars.textContent = data.apakah_benar ? '+' + data.bintang_didapat + ' ★' : 'Coba lagi';
      if (starPill && data.progress) starPill.textContent = '★ ' + data.progress.total_stars;

      if (window.lcShowFeedbackModal) {
        window.lcShowFeedbackModal({
          ok: Boolean(data.apakah_benar),
          title: data.apakah_benar ? 'Hebat!' : 'Sedikit lagi!',
          message: data.feedback,
          subtext: fbCandidates.textContent,
          stars: data.bintang_didapat,
          exampleText: 'Tulis huruf ' + targetLetter + ', seperti pada kata ' + targetWord,
          onRetry: () => {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            strokePoints = 0;
          }
        });
      }
    } catch {
      toast.classList.add('is-show', 'is-retry');
      fbHead.textContent = '⚠️ Gangguan Koneksi';
      fbMsg.textContent = 'Tidak dapat terhubung ke server pemeriksaan huruf. Coba lagi sebentar ya!';
      fbCandidates.textContent = '';
      fbStars.textContent = 'Ulangi';
    } finally {
      checkBtn.disabled = false;
      checkBtn.textContent = origText;
    }
  });
</script>
@endpush
