@extends('layouts.app')

@section('title', 'Menulis — Literasi Ceria')

@section('content')
  <div class="lc-topbar">
    <div style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
      <a href="{{ route('home') }}" class="lc-back-btn">‹ Kembali</a>
      <div>
        <h1 style="font-size: 1.9rem;">✏️ Menulis</h1>
        <p style="color: var(--ink-muted); font-size: 0.92rem;">Tulis huruf ini ya! Ikuti garis bayangan di kotak.</p>
      </div>
    </div>
    <span class="lc-star-pill" id="live-star-pill">★ {{ $progress['total_stars'] }}</span>
  </div>

  <!-- Umpan Balik Otomatis -->
  <div id="feedback-toast" class="feedback-toast" role="status">
    <div>
      <strong id="fb-headline" style="font-family: var(--font-display); font-size: 1.3rem;">Hebat!</strong>
      <div id="fb-message" style="font-size: 0.92rem;"></div>
    </div>
    <span id="fb-stars" class="lc-star-pill" style="padding: 6px 14px; font-size: 0.95rem;">+1 ★</span>
  </div>

  <section class="lc-card" style="text-align: center;">
    <div style="display: flex; align-items: center; justify-content: center; gap: 10px; flex-wrap: wrap;">
      <span style="font-family: var(--font-display); font-size: 1.35rem;">
        Huruf {{ $currentMaterial?->huruf ?? 'B' }} ({{ strtolower($currentMaterial?->huruf ?? 'b') }}) — {{ $currentMaterial?->teks_materi ?? 'Buku' }}
      </span>
      <button type="button" id="speak-letter-btn" class="lc-btn lc-btn-yellow lc-btn-sm">🔊 Dengar</button>
    </div>

    <!-- Kanvas Layar Sentuh / Mouse (Exact 3-Menulis) -->
    <div class="canvas-stage">
      <div class="canvas-guide-overlay" aria-hidden="true">{{ $currentMaterial?->huruf ?? 'B' }}</div>
      <canvas id="writing-canvas" width="440" height="290"></canvas>
    </div>

    <div class="menulis-btn-bar">
      <button type="button" id="clear-canvas-btn" class="lc-btn lc-btn-outline">↺ Ulangi</button>
      <button type="button" id="check-canvas-btn" class="lc-btn lc-btn-navy">Cek ✓</button>
    </div>

    <div style="margin-top: 12px;">
      <span class="lc-badge-note">🤖 Layanan AI (Python FastAPI + OpenCV + ViT): {{ $aiStatus['status_label'] }}</span>
    </div>

    <!-- Pemilih Huruf A–Z Dinamis dari MySQL -->
    <div class="az-strip" aria-label="Pilih huruf A sampai Z">
      @foreach ($letters as $item)
        <a
          href="{{ route('aktivitas.menulis', ['huruf' => $item->huruf]) }}"
          class="az-btn {{ $currentMaterial && $currentMaterial->huruf === $item->huruf ? 'is-active' : '' }}"
        >
          {{ $item->huruf }}
        </a>
      @endforeach
    </div>
  </section>
@endsection

@push('scripts')
<script>
  const canvas = document.getElementById('writing-canvas');
  const ctx = canvas.getContext('2d');
  const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
  const materialId = @json($currentMaterial?->id);
  const gradeLevel = @json($currentMaterial?->tingkat_kelas ?? 1);
  const targetLetter = @json($currentMaterial?->huruf ?? 'B');
  const targetWord = @json($currentMaterial?->teks_materi ?? 'Buku');
  const assignmentId = @json($activeAssignment?->id);

  let drawing = false;
  let strokePoints = 0;

  ctx.lineWidth = 11;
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

  document.getElementById('clear-canvas-btn').addEventListener('click', () => {
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    strokePoints = 0;
  });

  document.getElementById('speak-letter-btn').addEventListener('click', () => {
    if (window.lcSpeak) {
      window.lcSpeak('Tulis huruf ' + targetLetter + ', seperti pada kata ' + targetWord);
    }
  });

  const toast = document.getElementById('feedback-toast');
  const fbHead = document.getElementById('fb-headline');
  const fbMsg = document.getElementById('fb-message');
  const fbStars = document.getElementById('fb-stars');
  const starPill = document.getElementById('live-star-pill');

  document.getElementById('check-canvas-btn').addEventListener('click', async () => {
    const hasEnoughStroke = strokePoints >= 8;
    const res = await fetch('/api/latihan', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
      body: JSON.stringify({
        materi_belajar_id: materialId,
        tugas_kelas_id: assignmentId,
        mode_belajar: 'kelas',
        tingkat_kelas: gradeLevel,
        jenis_modul: 'menulis',
        nilai_target: targetLetter,
        jawaban_siswa: hasEnoughStroke ? targetLetter : 'kosong',
        apakah_benar: hasEnoughStroke
      })
    });
    const data = await res.json();
    toast.classList.add('is-show');
    toast.classList.toggle('is-retry', !data.apakah_benar);
    fbHead.textContent = (data.apakah_benar ? '🌟 ' : '💛 ') + data.headline;
    fbMsg.textContent = data.apakah_benar
      ? `Latihan menulis huruf "${targetLetter}" tercatat! (Penilaian AI ViT akan aktif saat layanan Python FastAPI dihubungkan.)`
      : 'Coba goreskan huruf di dalam kotak putus-putus dulu ya!';
    fbStars.textContent = data.apakah_benar ? '+' + data.bintang_didapat + ' ★' : 'Coba lagi';
    if (starPill && data.progress) starPill.textContent = '★ ' + data.progress.total_stars;
  });
</script>
@endpush
