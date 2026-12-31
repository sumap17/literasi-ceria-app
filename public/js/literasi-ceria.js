// Helper global Literasi Ceria: preferensi ramah anak (audio, kecepatan baca, teks besar) & salin tautan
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
      // Abaikan jika penyimpanan browser dinonaktifkan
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

  window.lcPrefs = { get: getPrefs, save: savePrefs, apply: applyPrefs };
  window.lcSpeak = lcSpeak;

  document.addEventListener('DOMContentLoaded', () => {
    applyPrefs(getPrefs());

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
