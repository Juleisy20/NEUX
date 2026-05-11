/*------------ ADAPTACION: audio feedback al enfocar o tocar elementos interactivos --------------*/

(function () {
  if (!('speechSynthesis' in window)) return;

  const STORAGE_KEY = 'neux_audio_on';
  let audioOn = localStorage.getItem(STORAGE_KEY);
  if (audioOn === null) audioOn = 'false'; // ADAPTACION: por defecto desactivado
  audioOn = audioOn === 'true';

  const audioLabels = {
    es: { on: 'Audio encendido', off: 'Audio apagado' },
    en: { on: 'Audio on', off: 'Audio off' },
    pt: { on: 'Áudio ligado', off: 'Áudio desligado' }
  };

  function currentLang() {
    return document.documentElement.lang || 'es';
  }

  // Mapear el idioma del sitio a un locale reconocido por SpeechSynthesis
  function voiceLang() {
    const map = { es: 'es-ES', en: 'en-US', pt: 'pt-PT' };
    return map[currentLang()] || 'es-ES';
  }

  let voices = [];
  function loadVoices() {
    voices = speechSynthesis.getVoices();
  }
  loadVoices();
  if (typeof speechSynthesis !== 'undefined') {
    speechSynthesis.onvoiceschanged = loadVoices;
  }

  function pickVoice() {
    const lang = voiceLang().toLowerCase();
    const exact = voices.find((v) => v.lang.toLowerCase() === lang);
    if (exact) return exact;
    const base = lang.split('-')[0];
    return voices.find((v) => v.lang.toLowerCase().startsWith(base)) || null;
  }

  function labelText(on) {
    const lang = currentLang();
    const set = audioLabels[lang] || audioLabels.es;
    return on ? set.on : set.off;
  }

  const interactiveTags = ['A', 'BUTTON', 'INPUT', 'SELECT', 'TEXTAREA', 'OPTION', 'SUMMARY', 'LABEL'];

  function limpiarTexto(texto) {
    return (texto || '').replace(/\s+/g, ' ').trim();
  }

  function obtenerTexto(el) {
    if (!el) return '';
    if (el.classList?.contains('alergenos-link')) {
      const tooltip = el.parentElement?.querySelector('.alergenos-tooltip');
      return limpiarTexto(`${el.textContent}. ${tooltip?.textContent || ''}`);
    }
    if (el.dataset.announce) return el.dataset.announce.trim();
    if (el.getAttribute('aria-label')) return el.getAttribute('aria-label').trim();
    if (el.alt) return el.alt.trim();
    if (el.placeholder) return el.placeholder.trim();

    /*=========== ADAPTACION: si es input/textarea, tomar label asociada =================*/
    if (el.id) {
      const label = document.querySelector(`label[for=\"${el.id}\"]`);
      if (label && label.textContent) return label.textContent.trim();
    }
    if (el.closest('.campo')) {
      const label = el.closest('.campo').querySelector('label');
      if (label && label.textContent) return label.textContent.trim();
    }
    const text = (el.textContent || '').trim();
    if (text) return text;
    if (el.value && typeof el.value === 'string') return el.value.trim();
    return '';
  }

  function esInteractivo(el) {
    if (!el || !el.tagName) return false;
    if (el.classList?.contains('alergenos-link')) return true;
    if (interactiveTags.includes(el.tagName)) return true;
    const role = el.getAttribute('role');
    return ['button', 'link', 'tab', 'checkbox', 'radio', 'switch', 'menuitem'].includes(role);
  }

  function anunciar(el) {
    if (!audioOn) return;
    if (!esInteractivo(el)) return;
    const texto = obtenerTexto(el);
    if (!texto) return;
    window.speechSynthesis.cancel();
    const utter = new SpeechSynthesisUtterance(texto);
    utter.lang = voiceLang();
    const v = pickVoice();
    if (v) utter.voice = v;
    utter.rate = 1;
    speechSynthesis.speak(utter);
  }

  document.addEventListener(
    'focusin',
    (e) => {
      anunciar(e.target);
    },
    true
  );

  document.addEventListener(
    'pointerdown',
    (e) => {
      anunciar(e.target);
    },
    true
  );

  document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.alergenos-link').forEach((el) => {
      el.setAttribute('role', 'button');
      el.setAttribute('tabindex', '0');
      el.setAttribute('aria-label', obtenerTexto(el));
    });

    const toggle = document.getElementById('audio-toggle');
    if (!toggle) return;
    const sync = () => {
      const text = labelText(audioOn);
      toggle.setAttribute('aria-pressed', audioOn ? 'true' : 'false');
      toggle.setAttribute('aria-label', text);
      toggle.textContent = text;
    };
    sync();
    toggle.addEventListener('click', (e) => {
      e.preventDefault();
      audioOn = !audioOn;
      localStorage.setItem(STORAGE_KEY, audioOn ? 'true' : 'false');
      window.speechSynthesis.cancel(); // cortar locución anterior
      sync();
      // anunciar estado actual
      const utter = new SpeechSynthesisUtterance(labelText(audioOn));
      utter.lang = voiceLang();
      const v = pickVoice();
      if (v) utter.voice = v;
      utter.rate = 1;
      speechSynthesis.speak(utter);
    });
    window.addEventListener('neux:lang-change', sync);
  });
})();
