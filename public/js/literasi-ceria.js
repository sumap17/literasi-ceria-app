(function () {
  const DEFAULT_PREFS = {
    audioEnabled: true,
    speechRate: 0.88,
    largeText: false,
  };

  function getPrefs() {
    try {
      const saved = JSON.parse(localStorage.getItem('lc_prefs') || '{}');
      return Object.assign({}, DEFAULT_PREFS, saved);
    } catch {
      return Object.assign({}, DEFAULT_PREFS);
    }
  }

  function savePrefs(partial) {
    const next = Object.assign(getPrefs(), partial);
    try {
      localStorage.setItem('lc_prefs', JSON.stringify(next));
    } catch {
    }
    applyPrefs(next);
    return next;
  }

  function applyPrefs(prefs) {
    document.documentElement.classList.toggle('lc-large-text', Boolean(prefs.largeText));
  }

  function lcSpeak(text) {
    const prefs = getPrefs();
    if (!prefs.audioEnabled || !('speechSynthesis' in window) || !text) {
      return false;
    }
    window.speechSynthesis.cancel();
    const utter = new SpeechSynthesisUtterance(text);
    utter.lang = 'id-ID';
    utter.rate = Number(prefs.speechRate) || 0.88;
    window.speechSynthesis.speak(utter);
    return true;
  }

  function lcShowFeedbackModal({ ok, title, message, subtext, stars, exampleText, onContinue, onRetry }) {
    const modal = document.getElementById('lc-feedback-modal');
    if (!modal) return;

    const iconEl = document.getElementById('lc-fm-icon');
    const titleEl = document.getElementById('lc-fm-title');
    const msgEl = document.getElementById('lc-fm-msg');
    const subEl = document.getElementById('lc-fm-sub');
    const starsEl = document.getElementById('lc-fm-stars');
    const primaryBtn = document.getElementById('lc-fm-primary');
    const secondaryBtn = document.getElementById('lc-fm-secondary');

    modal.classList.remove('is-ok', 'is-retry');
    modal.classList.add('is-open', ok ? 'is-ok' : 'is-retry');
    modal.setAttribute('aria-hidden', 'false');

    iconEl.textContent = ok ? '🌟' : '🤔';
    titleEl.textContent = title || (ok ? 'Hebat!' : 'Sedikit lagi!');
    msgEl.textContent = message || (ok ? 'Jawaban kamu tepat sekali!' : 'Jawaban belum tepat. Yuk coba lagi, kamu pasti bisa!');
    subEl.textContent = subtext || '';
    subEl.style.display = subtext ? 'block' : 'none';

    if (ok) {
      starsEl.innerHTML = '<div class="lc-fm-stars-row">★★★</div><div class="lc-fm-stars-cap">+' + (stars ?? 1) + ' bintang</div>';
      starsEl.style.display = 'block';
      primaryBtn.textContent = 'Lanjut';
      primaryBtn.className = 'lc-fm-btn lc-fm-btn--green';
      secondaryBtn.style.display = 'none';
    } else {
      starsEl.style.display = 'none';
      primaryBtn.textContent = 'Coba lagi';
      primaryBtn.className = 'lc-fm-btn lc-fm-btn--navy';
      if (exampleText) {
        secondaryBtn.style.display = 'inline-flex';
        secondaryBtn.onclick = () => lcSpeak(exampleText);
      } else {
        secondaryBtn.style.display = 'none';
      }
    }

    const closeModal = () => {
      modal.classList.remove('is-open');
      modal.setAttribute('aria-hidden', 'true');
    };

    primaryBtn.onclick = () => {
      closeModal();
      if (ok && typeof onContinue === 'function') onContinue();
      if (!ok && typeof onRetry === 'function') onRetry();
    };

    modal.onclick = (e) => {
      if (e.target === modal) {
        closeModal();
        if (!ok && typeof onRetry === 'function') onRetry();
      }
    };
  }

  window.lcPrefs = { get: getPrefs, save: savePrefs, apply: applyPrefs };
  window.lcSpeak = lcSpeak;
  window.lcShowFeedbackModal = lcShowFeedbackModal;

  document.addEventListener('DOMContentLoaded', () => {
    applyPrefs(getPrefs());

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') {
        const modal = document.getElementById('lc-feedback-modal');
        if (modal && modal.classList.contains('is-open')) {
          modal.classList.remove('is-open');
          modal.setAttribute('aria-hidden', 'true');
        }
      }
    });

    document.querySelectorAll('[data-copy-text]').forEach((btn) => {
      btn.addEventListener('click', async () => {
        const text = btn.getAttribute('data-copy-text') || '';
        const original = btn.textContent;
        try {
          if (navigator.clipboard) {
            await navigator.clipboard.writeText(text);
          }
          btn.textContent = '✓ Tersalin!';
          setTimeout(() => { btn.textContent = original; }, 1600);
        } catch {
          window.prompt('Salin tautan berikut:', text);
        }
      });
    });
  });
})();
