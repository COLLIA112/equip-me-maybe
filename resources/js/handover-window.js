for (const hint of document.querySelectorAll('[data-handover-window]')) {
    const button = hint.closest('form').querySelector('button[type="submit"]');
    const start = Number(hint.dataset.start);
    const end = Number(hint.dataset.end);
    // Keep the counter on server time even when the device clock is set differently.
    const offset = Number(hint.dataset.now) - Date.now();
    let timer;
    const update = () => {
        clearTimeout(timer);
        const now = Date.now() + offset;
        const message = now < start ? hint.dataset.opens : now >= end ? 'The handover window has ended.' : '';
        if (hint.textContent.trim() !== message) hint.textContent = message;
        button.disabled = hint.dataset.compliant !== '1' || now < start || now >= end;
        const next = now < start ? start : end;
        if (next > now) timer = setTimeout(update, Math.min(next - now, 2_147_483_647));
    };
    update();
    window.addEventListener('pageshow', update);
    document.addEventListener('visibilitychange', update);
}
