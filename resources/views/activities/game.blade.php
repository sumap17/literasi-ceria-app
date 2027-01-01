@extends('layouts.app')

@section('title', 'Main Game — Literasi Ceria')

@section('mobile_header')
  <header class="lc-mobile-bar">
    <a href="{{ route('home') }}" class="lc-mobile-back" aria-label="Kembali">‹</a>
    <span class="lc-mobile-bar-title" id="mobile-game-title">Main Game</span>
    <a href="{{ route('prestasi') }}" class="lc-mobile-star" id="mobile-star-pill">★ {{ $progress['total_stars'] }}</a>
  </header>
@endsection

@section('content')
  <div class="lc-topbar lc-desktop-only">
    <div style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
      <a href="{{ route('home') }}" class="lc-back-btn">‹ Kembali</a>
      <div>
        <h1 style="font-size: 1.9rem;">🎮 Main Game</h1>
        <p style="color: var(--ink-muted); font-size: 0.92rem;">Belajar sambil bermain, kumpulkan bintang!</p>
      </div>
    </div>
    <span class="lc-star-pill" id="live-star-pill">★ {{ $progress['total_stars'] }}</span>
  </div>

  <div id="feedback-toast" class="feedback-toast" role="status">
    <div>
      <strong id="fb-headline" style="font-family: var(--font-display); font-size: 1.3rem;">Hebat!</strong>
      <div id="fb-message" style="font-size: 0.92rem;"></div>
    </div>
    <span id="fb-stars" class="lc-star-pill" style="padding: 6px 14px; font-size: 0.95rem;">+1 ★</span>
  </div>

  <div class="game-tabs" role="tablist">
    <button type="button" class="game-tab-btn is-active" data-game="tangkap_huruf">🎯 Tangkap Huruf</button>
    <button type="button" class="game-tab-btn" data-game="susun_kata">🧩 Susun Kata</button>
    <button type="button" class="game-tab-btn" data-game="pasangkan">🃏 Pasangkan</button>
    <button type="button" class="game-tab-btn" data-game="tebak_awal">🔤 Tebak Huruf Awal</button>
  </div>

  <section class="game-arena">
    <div class="game-hud">
      <div id="game-hearts" class="game-hearts" aria-label="Nyawa">❤️❤️❤️</div>
      <div id="game-score" class="game-score">Skor: 0</div>
    </div>

    <div id="game-prompt" style="font-family: var(--font-display); font-size: 1.5rem; margin-bottom: 6px;"></div>
    <p id="game-sub" style="color: var(--ink-muted); margin-bottom: 14px; font-size: 0.94rem;"></p>

    <div style="margin-bottom: 18px;">
      <button type="button" id="game-speak-btn" class="lc-btn lc-btn-yellow lc-btn-sm">🔊 Dengar</button>
    </div>

    <div id="game-slots" class="game-slots-row" style="display: none;"></div>
    <div id="game-options" class="game-options"></div>

    <div style="margin-top: 18px;">
      <button type="button" id="game-next-btn" class="lc-btn lc-btn-outline lc-btn-sm">Soal Berikutnya ↻</button>
    </div>
  </section>
@endsection

@push('scripts')
<script>
  const materials = @json($materials->values());
  const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
  const assignmentId = @json($activeAssignment?->id);

  let currentGame = 'tangkap_huruf';
  let currentItem = null;
  let currentSpeakText = '';
  let assembledWord = '';
  let sessionScore = 0;
  let hearts = 3;
  let firstCard = null;
  let lockBoard = false;
  let matchedPairs = 0;

  const promptEl = document.getElementById('game-prompt');
  const subEl = document.getElementById('game-sub');
  const slotsEl = document.getElementById('game-slots');
  const optsEl = document.getElementById('game-options');
  const heartsEl = document.getElementById('game-hearts');
  const scoreEl = document.getElementById('game-score');
  const speakBtn = document.getElementById('game-speak-btn');
  const toast = document.getElementById('feedback-toast');
  const fbHead = document.getElementById('fb-headline');
  const fbMsg = document.getElementById('fb-message');
  const fbStars = document.getElementById('fb-stars');
  const starPill = document.getElementById('live-star-pill');
  const mobileStarPill = document.getElementById('mobile-star-pill');

  function shuffle(arr) {
    return [...arr].sort(() => Math.random() - 0.5);
  }

  function speak(text) {
    if (window.lcSpeak) window.lcSpeak(text);
  }

  function updateHud() {
    heartsEl.textContent = '❤️'.repeat(Math.max(0, hearts)) + '🤍'.repeat(Math.max(0, 3 - hearts));
    scoreEl.textContent = 'Skor: ' + sessionScore;
  }

  async function saveResult(targetValue, submittedValue, isCorrect, customFeedback = '', onRetryCb = null) {
    if (isCorrect) {
      sessionScore++;
    } else {
      hearts = Math.max(0, hearts - 1);
      if (hearts === 0) hearts = 3;
    }
    updateHud();

    const fallbackHeadline = isCorrect ? 'Hebat!' : 'Sedikit lagi!';
    const fallbackMessage = customFeedback || (
      isCorrect
        ? `Jawaban untuk "${targetValue}" sudah tepat!`
        : `Jawaban "${submittedValue}" belum tepat. Coba dengarkan contohnya dan ulangi ya, kamu pasti bisa!`
    );

    let headline = fallbackHeadline;
    let feedback = fallbackMessage;
    let starsEarned = isCorrect ? 1 : 0;

    try {
      const res = await fetch('/api/latihan', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
        body: JSON.stringify({
          materi_belajar_id: currentItem?.id || null,
          tugas_kelas_id: assignmentId,
          mode_belajar: 'bebas',
          tingkat_kelas: currentItem?.tingkat_kelas || 1,
          jenis_modul: 'game',
          jenis_game: currentGame,
          nilai_target: String(targetValue),
          jawaban_siswa: String(submittedValue),
          apakah_benar: Boolean(isCorrect)
        })
      });
      if (res.ok) {
        const data = await res.json();
        headline = data.headline || fallbackHeadline;
        feedback = customFeedback || data.feedback || fallbackMessage;
        starsEarned = data.bintang_didapat ?? starsEarned;
        if (data.progress) {
          if (starPill) starPill.textContent = '★ ' + data.progress.total_stars;
          if (mobileStarPill) mobileStarPill.textContent = '★ ' + data.progress.total_stars;
        }
      }
    } catch {
    }

    toast.classList.add('is-show');
    toast.classList.toggle('is-retry', !isCorrect);
    fbHead.textContent = (isCorrect ? '🌟 ' : '💛 ') + headline;
    fbMsg.textContent = feedback;
    fbStars.textContent = isCorrect ? '+' + starsEarned + ' ★' : 'Coba lagi';

    if (window.lcShowFeedbackModal) {
      window.lcShowFeedbackModal({
        ok: Boolean(isCorrect),
        title: headline,
        message: feedback,
        stars: starsEarned,
        exampleText: currentSpeakText,
        onContinue: () => loadRound(),
        onRetry: () => {
          if (typeof onRetryCb === 'function') {
            onRetryCb();
          } else if (currentGame === 'susun_kata') {
            loadRound();
          }
        }
      });
    }
  }

  function renderSlots(targetLength, isWrong = false) {
    slotsEl.innerHTML = '';
    slotsEl.style.display = 'flex';
    for (let i = 0; i < targetLength; i++) {
      const box = document.createElement('div');
      box.className = 'game-slot-box' + (assembledWord[i] ? ' is-filled' : '') + (isWrong ? ' is-wrong' : '');
      box.textContent = assembledWord[i] || '';
      slotsEl.appendChild(box);
    }
  }

  function loadRound() {
    optsEl.innerHTML = '';
    optsEl.className = 'game-options';
    slotsEl.style.display = 'none';
    slotsEl.innerHTML = '';
    assembledWord = '';
    firstCard = null;
    lockBoard = false;
    matchedPairs = 0;
    updateHud();

    const pool = shuffle(materials);
    currentItem = pool[0];
    if (!currentItem) return;

    if (currentGame === 'tangkap_huruf') {
      promptEl.textContent = 'Dengar lalu Tangkap Huruf:';
      subEl.textContent = `Huruf "${currentItem.huruf}" seperti pada kata "${currentItem.teks_materi}"`;
      speakBtn.textContent = '🔊 Dengar';
      currentSpeakText = `Tangkap huruf ${currentItem.huruf}, seperti ${currentItem.teks_materi}`;
      optsEl.className = 'game-bubbles-2x2';
      const choices = shuffle([currentItem, ...pool.slice(1, 4)]);
      choices.forEach((c) => {
        const b = document.createElement('button');
        b.type = 'button';
        b.className = 'game-bubble-tile';
        b.textContent = c.huruf;
        b.onclick = async () => {
          const ok = c.huruf === currentItem.huruf;
          b.classList.add(ok ? 'is-ok' : 'is-wrong');
          const msg = ok
            ? `Tepat sekali! Itu huruf "${currentItem.huruf}" seperti pada kata "${currentItem.teks_materi}".`
            : `Jawaban salah! Kamu memilih huruf "${c.huruf}", padahal yang dicari huruf "${currentItem.huruf}". Coba lagi ya!`;
          await saveResult(currentItem.huruf, c.huruf, ok, msg, () => b.classList.remove('is-wrong'));
        };
        optsEl.appendChild(b);
      });
    } else if (currentGame === 'susun_kata') {
      const target = currentItem.teks_materi.toUpperCase();
      promptEl.textContent = 'Susun huruf jadi kata yang kamu dengar!';
      subEl.textContent = `Petunjuk suku kata: ${currentItem.cara_baca || currentItem.teks_materi}`;
      speakBtn.textContent = '🔊 Dengar kata';
      currentSpeakText = `Susun kata ${currentItem.teks_materi}`;
      renderSlots(target.length);

      const chars = shuffle(target.split(''));
      chars.forEach((ch) => {
        const b = document.createElement('button');
        b.type = 'button';
        b.className = 'game-opt-btn';
        b.textContent = ch;
        b.onclick = async () => {
          assembledWord += ch;
          renderSlots(target.length);
          b.disabled = true;
          b.style.opacity = '0.4';
          if (assembledWord.length === target.length) {
            const ok = assembledWord === target;
            if (!ok) renderSlots(target.length, true);
            const msg = ok
              ? `Hebat! Kamu berhasil menyusun kata "${target}"!`
              : `Susunan "${assembledWord}" belum tepat! Kata yang benar dimulai huruf "${target[0]}". Yuk susun ulang!`;
            await saveResult(target, assembledWord, ok, msg, () => {
              assembledWord = '';
              renderSlots(target.length);
              optsEl.querySelectorAll('button').forEach((btn) => {
                btn.disabled = false;
                btn.style.opacity = '1';
              });
            });
          }
        };
        optsEl.appendChild(b);
      });
    } else if (currentGame === 'pasangkan') {
      const items = pool.slice(0, 3);
      promptEl.textContent = 'Pasangkan Kartu Huruf & Kata!';
      subEl.textContent = 'Buka dua kartu yang cocok untuk mendapatkan bintang.';
      speakBtn.textContent = '🔊 Dengar Petunjuk';
      currentSpeakText = 'Buka kartu lalu pasangkan huruf dengan kata yang cocok';
      optsEl.className = 'game-flip-grid';

      const deck = shuffle([
        ...items.map((x) => ({ pair: x.huruf, display: x.huruf, kind: 'letter' })),
        ...items.map((x) => ({ pair: x.huruf, display: x.teks_materi, kind: 'word' })),
      ]);

      deck.forEach((cardData) => {
        const card = document.createElement('button');
        card.type = 'button';
        card.className = 'game-flip-card';
        card.textContent = '?';
        card.dataset.pair = cardData.pair;
        card.dataset.display = cardData.display;
        card.dataset.kind = cardData.kind;

        card.onclick = async () => {
          if (lockBoard || card.classList.contains('is-matched') || card === firstCard) return;

          card.classList.add('is-open');
          card.textContent = cardData.display;

          if (!firstCard) {
            firstCard = card;
            return;
          }

          const prev = firstCard;
          firstCard = null;
          const isMatch = prev.dataset.pair === card.dataset.pair && prev.dataset.kind !== card.dataset.kind;
          if (isMatch) {
            prev.classList.add('is-matched');
            card.classList.add('is-matched');
            matchedPairs++;
            if (matchedPairs === items.length) {
              await saveResult(
                items.map((x) => x.huruf).join(','),
                'cocok',
                true,
                'Hebat! Semua pasangan huruf dan kata sudah cocok!'
              );
            }
          } else {
            lockBoard = true;
            prev.classList.add('is-wrong');
            card.classList.add('is-wrong');
            const flipBack = () => {
              prev.classList.remove('is-open', 'is-wrong');
              prev.textContent = '?';
              card.classList.remove('is-open', 'is-wrong');
              card.textContent = '?';
              lockBoard = false;
            };
            await saveResult(
              prev.dataset.display,
              card.dataset.display,
              false,
              `Belum cocok! "${prev.dataset.display}" dan "${card.dataset.display}" bukan pasangan yang sama. Coba kartu lain ya!`,
              flipBack
            );
          }
        };
        optsEl.appendChild(card);
      });
    } else {
      const masked = '_' + currentItem.teks_materi.slice(1);
      promptEl.textContent = `Tebak huruf awal: “${masked}”`;
      subEl.textContent = currentItem.contoh_kalimat || 'Pilih huruf pertamanya!';
      speakBtn.textContent = '🔊 Dengar Soal';
      currentSpeakText = `Huruf awal dari kata ${currentItem.teks_materi}`;
      optsEl.className = 'game-bubbles-2x2';
      const choices = shuffle([currentItem, ...pool.slice(1, 4)]);
      choices.forEach((c) => {
        const b = document.createElement('button');
        b.type = 'button';
        b.className = 'game-bubble-tile';
        b.textContent = c.huruf;
        b.onclick = async () => {
          const ok = c.huruf === currentItem.huruf;
          b.classList.add(ok ? 'is-ok' : 'is-wrong');
          const msg = ok
            ? `Benar! Kata "${currentItem.teks_materi}" diawali huruf "${currentItem.huruf}".`
            : `Belum tepat! Kamu memilih "${c.huruf}", padahal "${currentItem.teks_materi}" diawali huruf lain. Dengarkan lagi ya!`;
          await saveResult(currentItem.teks_materi, c.huruf, ok, msg, () => b.classList.remove('is-wrong'));
        };
        optsEl.appendChild(b);
      });
    }
  }

  document.querySelectorAll('.game-tab-btn').forEach((btn) => {
    btn.addEventListener('click', () => {
      currentGame = btn.dataset.game;
      document.querySelectorAll('.game-tab-btn').forEach((b) => b.classList.toggle('is-active', b === btn));
      loadRound();
    });
  });

  speakBtn.addEventListener('click', () => speak(currentSpeakText));
  document.getElementById('game-next-btn').addEventListener('click', loadRound);

  loadRound();
</script>
@endpush
