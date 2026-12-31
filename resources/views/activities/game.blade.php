@extends('layouts.app')

@section('title', 'Main Game — Literasi Ceria')

@section('content')
  <div class="lc-topbar">
    <div style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
      <a href="{{ route('home') }}" class="lc-back-btn">‹ Kembali</a>
      <div>
        <h1 style="font-size: 1.9rem;">🎮 Main Game</h1>
        <p style="color: var(--ink-muted); font-size: 0.92rem;">Belajar sambil bermain, kumpulkan bintang!</p>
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

  <!-- Pilih 4 Mini-Games Resmi -->
  <div class="game-tabs" role="tablist">
    <button type="button" class="game-tab-btn is-active" data-game="tangkap_huruf">🎯 Tangkap Huruf</button>
    <button type="button" class="game-tab-btn" data-game="susun_kata">🧩 Susun Kata</button>
    <button type="button" class="game-tab-btn" data-game="pasangkan">🃏 Pasangkan</button>
    <button type="button" class="game-tab-btn" data-game="tebak_awal">🔤 Tebak Huruf Awal</button>
  </div>

  <section class="game-arena">
    <div id="game-prompt" style="font-family: var(--font-display); font-size: 1.6rem; margin-bottom: 6px;"></div>
    <p id="game-sub" style="color: var(--ink-muted); margin-bottom: 14px;"></p>
    <div style="margin-bottom: 12px;">
      <button type="button" id="game-speak-btn" class="lc-btn lc-btn-yellow lc-btn-sm">🔊 Dengar Soal</button>
    </div>
    <div id="game-answer-preview" style="font-family: var(--font-display); font-size: 1.9rem; letter-spacing: 0.14em; color: var(--teal-deep); min-height: 40px;"></div>
    <div id="game-options" class="game-options"></div>
    <button type="button" id="game-next-btn" class="lc-btn lc-btn-outline lc-btn-sm">Soal Berikutnya ↻</button>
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
  let selectedPairLetter = null;
  let matchedPairs = 0;

  const promptEl = document.getElementById('game-prompt');
  const subEl = document.getElementById('game-sub');
  const previewEl = document.getElementById('game-answer-preview');
  const optsEl = document.getElementById('game-options');
  const toast = document.getElementById('feedback-toast');
  const fbHead = document.getElementById('fb-headline');
  const fbMsg = document.getElementById('fb-message');
  const fbStars = document.getElementById('fb-stars');
  const starPill = document.getElementById('live-star-pill');

  function shuffle(arr) {
    return [...arr].sort(() => Math.random() - 0.5);
  }

  function speak(text) {
    if (!('speechSynthesis' in window) || !text) return;
    window.speechSynthesis.cancel();
    const u = new SpeechSynthesisUtterance(text);
    u.lang = 'id-ID';
    u.rate = 0.9;
    window.speechSynthesis.speak(u);
  }

  async function saveResult(targetValue, submittedValue, isCorrect) {
    const res = await fetch('/api/latihan', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
      body: JSON.stringify({
        learning_material_id: currentItem?.id || null,
        assignment_id: assignmentId,
        mode: 'bebas',
        grade_level: currentItem?.grade_level || 1,
        module_type: 'game',
        game_type: currentGame,
        target_value: targetValue,
        submitted_value: submittedValue,
        is_correct: isCorrect
      })
    });
    const data = await res.json();
    toast.classList.add('is-show');
    toast.classList.toggle('is-retry', !data.is_correct);
    fbHead.textContent = (data.is_correct ? '🌟 ' : '💛 ') + data.headline;
    fbMsg.textContent = data.feedback;
    fbStars.textContent = data.is_correct ? '+' + data.stars_earned + ' ★' : 'Coba lagi';
    if (starPill && data.progress) starPill.textContent = '★ ' + data.progress.total_stars;
  }

  function loadRound() {
    optsEl.innerHTML = '';
    previewEl.textContent = '';
    assembledWord = '';
    selectedPairLetter = null;
    matchedPairs = 0;

    const pool = shuffle(materials);
    currentItem = pool[0];
    if (!currentItem) return;

    if (currentGame === 'tangkap_huruf') {
      promptEl.textContent = `🎯 Tangkap huruf "${currentItem.letter}"!`;
      subEl.textContent = `Seperti kata "${currentItem.content_text}"`;
      currentSpeakText = `Tangkap huruf ${currentItem.letter}, seperti ${currentItem.content_text}`;
      const choices = shuffle([currentItem, ...pool.slice(1, 5)]);
      choices.forEach((c) => {
        const b = document.createElement('button');
        b.type = 'button';
        b.className = 'game-opt-btn';
        b.textContent = c.letter;
        b.onclick = async () => {
          const ok = c.letter === currentItem.letter;
          await saveResult(currentItem.letter, c.letter, ok);
          if (ok) setTimeout(loadRound, 700);
        };
        optsEl.appendChild(b);
      });
    } else if (currentGame === 'susun_kata') {
      const target = currentItem.content_text.toUpperCase();
      promptEl.textContent = `🧩 Susun kata: "${currentItem.phonetic_hint || currentItem.content_text}"`;
      subEl.textContent = currentItem.example_sentence || 'Ketuk huruf berurutan!';
      currentSpeakText = `Susun kata ${currentItem.content_text}`;
      const chars = shuffle(target.split(''));
      chars.forEach((ch) => {
        const b = document.createElement('button');
        b.type = 'button';
        b.className = 'game-opt-btn';
        b.textContent = ch;
        b.onclick = async () => {
          assembledWord += ch;
          previewEl.textContent = assembledWord;
          b.disabled = true;
          b.style.opacity = '0.45';
          if (assembledWord.length === target.length) {
            const ok = assembledWord === target;
            await saveResult(target, assembledWord, ok);
            setTimeout(loadRound, 900);
          }
        };
        optsEl.appendChild(b);
      });
    } else if (currentGame === 'pasangkan') {
      const items = pool.slice(0, 3);
      promptEl.textContent = '🃏 Pasangkan Huruf dengan Katanya!';
      subEl.textContent = 'Pilih huruf dulu, lalu pilih kata yang cocok.';
      currentSpeakText = 'Pasangkan huruf dengan kata yang cocok';
      const letters = shuffle(items);
      const words = shuffle(items);
      letters.forEach((item) => {
        const b = document.createElement('button');
        b.type = 'button';
        b.className = 'game-opt-btn';
        b.textContent = item.letter;
        b.dataset.pair = item.letter;
        b.onclick = () => {
          document.querySelectorAll('.game-opt-btn.is-selected').forEach((x) => x.classList.remove('is-selected'));
          b.classList.add('is-selected');
          selectedPairLetter = b;
        };
        optsEl.appendChild(b);
      });
      words.forEach((item) => {
        const b = document.createElement('button');
        b.type = 'button';
        b.className = 'game-opt-btn';
        b.style.fontSize = '1.15rem';
        b.textContent = item.content_text;
        b.onclick = async () => {
          if (!selectedPairLetter) return;
          const ok = selectedPairLetter.dataset.pair === item.letter;
          if (ok) {
            selectedPairLetter.classList.remove('is-selected');
            selectedPairLetter.classList.add('is-matched');
            b.classList.add('is-matched');
            selectedPairLetter = null;
            matchedPairs++;
            if (matchedPairs === items.length) {
              await saveResult(items.map((x) => x.letter).join(','), 'cocok', true);
              setTimeout(loadRound, 800);
            }
          } else {
            await saveResult(item.letter, selectedPairLetter.dataset.pair, false);
          }
        };
        optsEl.appendChild(b);
      });
    } else {
      const masked = '_' + currentItem.content_text.slice(1);
      promptEl.textContent = `🔤 Tebak huruf awal: "${masked}"`;
      subEl.textContent = currentItem.example_sentence || 'Pilih huruf pertamanya!';
      currentSpeakText = `Huruf awal dari kata ${currentItem.content_text}`;
      const choices = shuffle([currentItem, ...pool.slice(1, 4)]);
      choices.forEach((c) => {
        const b = document.createElement('button');
        b.type = 'button';
        b.className = 'game-opt-btn';
        b.textContent = c.letter;
        b.onclick = async () => {
          const ok = c.letter === currentItem.letter;
          await saveResult(currentItem.content_text, c.letter, ok);
          if (ok) setTimeout(loadRound, 700);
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

  document.getElementById('game-speak-btn').addEventListener('click', () => speak(currentSpeakText));
  document.getElementById('game-next-btn').addEventListener('click', loadRound);

  loadRound();
</script>
@endpush
