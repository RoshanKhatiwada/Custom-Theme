(() => {
  'use strict';
  document.documentElement.classList.add('js');
  const toggle = document.querySelector('.nav-toggle');
  const nav = document.querySelector('#primary-navigation');
  if (toggle && nav) {
    const setOpen = (open) => { nav.classList.toggle('is-open', open); toggle.setAttribute('aria-expanded', String(open)); };
    toggle.addEventListener('click', () => setOpen(toggle.getAttribute('aria-expanded') !== 'true'));
    nav.addEventListener('keydown', (event) => { if (event.key === 'Escape') { setOpen(false); toggle.focus(); } });
  }
  document.querySelectorAll('[data-countdown]').forEach((banner) => {
    const end = Number(banner.dataset.countdown);
    if (!Number.isFinite(end) || end <= 0) { banner.hidden = true; return; }
    let interval;
    const tick = () => {
      const remaining = Math.max(0, Math.ceil((end - Date.now()) / 1000));
      const values = {days: Math.floor(remaining / 86400), hours: Math.floor(remaining % 86400 / 3600), minutes: Math.floor(remaining % 3600 / 60), seconds: remaining % 60};
      Object.entries(values).forEach(([unit, value]) => { const el = banner.querySelector(`[data-unit="${unit}"]`); if (el) el.textContent = String(value).padStart(2, '0'); });
      banner.classList.toggle('is-ended', remaining === 0);
      if (remaining === 0 && interval) clearInterval(interval);
      return remaining;
    };
    if (tick() > 0) interval = setInterval(tick, 1000);
    const button = banner.querySelector('[data-copy]');
    if (button) button.addEventListener('click', async () => {
      const status = banner.querySelector('[data-copy-status]');
      const original = button.textContent;
      try { await navigator.clipboard.writeText(button.dataset.copy); button.textContent = 'Copied!'; if (status) status.textContent = 'Coupon copied.'; setTimeout(() => {button.textContent = original;}, 1400); }
      catch (_) { if (status) status.textContent = 'Copy unavailable. Select the coupon text manually.'; button.textContent = 'Copy manually: ' + button.dataset.copy; }
    });
  });
})();
