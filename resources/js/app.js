import * as bootstrap from 'bootstrap';

window.bootstrap = bootstrap;

/**
 * Fungsi esc() anti-XSS untuk merender data API ke DOM (Modul IV & VI).
 */
export function esc(value) {
    if (value === null || value === undefined) {
        return '';
    }

    return String(value)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

/**
 * Toast notifikasi interaktif LokEding [Tambahan di Luar Modul].
 */
export function showToast(message, type = 'success') {
    let stack = document.getElementById('lokToastStack');
    if (!stack) {
        stack = document.createElement('div');
        stack.id = 'lokToastStack';
        stack.className = 'lok-toast-stack';
        stack.setAttribute('aria-live', 'polite');
        document.body.appendChild(stack);
    }

    const item = document.createElement('div');
    item.className = `lok-toast-item ${type === 'error' ? 'is-error' : ''}`;

    const icon = document.createElement('i');
    icon.className = type === 'error' ? 'bi bi-exclamation-octagon text-danger' : 'bi bi-check2-circle';
    if (type !== 'error') {
        icon.style.color = '#D0EBE2';
    }

    const text = document.createElement('span');
    text.textContent = message;

    item.appendChild(icon);
    item.appendChild(text);
    stack.appendChild(item);

    setTimeout(() => {
        item.style.opacity = '0';
        item.style.transform = 'translateY(6px)';
        item.style.transition = 'opacity 180ms ease, transform 180ms ease';
        setTimeout(() => item.remove(), 200);
    }, 3400);
}

window.LokEding = {
    esc,
    showToast,
};

document.addEventListener('DOMContentLoaded', () => {
    const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // 1. Scroll-aware navbar shadow
    const navbar = document.querySelector('.lok-navbar');
    if (navbar) {
        const syncNav = () => navbar.classList.toggle('is-scrolled', window.scrollY > 10);
        syncNav();
        window.addEventListener('scroll', syncNav, { passive: true });
    }

    // 2. Staggered Entrance Reveal via IntersectionObserver [Tambahan di Luar Modul]
    const revealEls = document.querySelectorAll('[data-reveal]');
    if (revealEls.length > 0) {
        if (prefersReduced || !('IntersectionObserver' in window)) {
            revealEls.forEach((el) => el.classList.add('is-visible'));
        } else {
            const observer = new IntersectionObserver(
                (entries) => {
                    entries.forEach((entry) => {
                        if (!entry.isIntersecting) return;
                        const delay = Number(entry.target.getAttribute('data-reveal-delay') || 0);
                        setTimeout(() => entry.target.classList.add('is-visible'), delay);
                        observer.unobserve(entry.target);
                    });
                },
                { threshold: 0.08, rootMargin: '0px 0px -24px 0px' }
            );
            revealEls.forEach((el) => observer.observe(el));
        }
    }

    // 3. Animated Tabular Count-Up Numbers [Tambahan di Luar Modul]
    const countEls = document.querySelectorAll('[data-count-to]');
    countEls.forEach((el) => {
        const target = parseInt(el.getAttribute('data-count-to') || '0', 10);
        if (Number.isNaN(target) || prefersReduced || target === 0) {
            el.textContent = target.toLocaleString('id-ID');
            return;
        }

        const duration = 640;
        const startTime = performance.now();
        const step = (now) => {
            const progress = Math.min((now - startTime) / duration, 1);
            const eased = 1 - Math.pow(1 - progress, 3);
            el.textContent = Math.round(target * eased).toLocaleString('id-ID');
            if (progress < 1) {
                requestAnimationFrame(step);
            }
        };
        requestAnimationFrame(step);
    });

    // 4. Animated Progress Bars & SVG Ring [Tambahan di Luar Modul]
    requestAnimationFrame(() => {
        document.querySelectorAll('[data-bar-width]').forEach((bar) => {
            const pct = Math.max(0, Math.min(100, Number(bar.getAttribute('data-bar-width') || 0)));
            bar.style.width = `${pct}%`;
        });

        document.querySelectorAll('[data-ring-progress]').forEach((circle) => {
            const pct = Math.max(0, Math.min(100, Number(circle.getAttribute('data-ring-progress') || 0)));
            const radius = Number(circle.getAttribute('r') || 42);
            const circumference = 2 * Math.PI * radius;
            circle.style.strokeDasharray = `${circumference}`;
            circle.style.strokeDashoffset = `${circumference * (1 - pct / 100)}`;
        });
    });

    // 5. Copy-to-Clipboard Buttons (Profil Publik, NIM, Nomor Sertifikat)
    document.querySelectorAll('[data-copy-text]').forEach((btn) => {
        btn.addEventListener('click', async () => {
            const text = btn.getAttribute('data-copy-text') || '';
            const label = btn.getAttribute('data-copy-label') || 'Tautan disalin ke clipboard.';
            try {
                await navigator.clipboard.writeText(text);
                showToast(label, 'success');
            } catch {
                const ta = document.createElement('textarea');
                ta.value = text;
                document.body.appendChild(ta);
                ta.select();
                document.execCommand('copy');
                ta.remove();
                showToast(label, 'success');
            }
        });
    });

    // 6. Interactive Drag-and-Drop File Upload Zone [Tambahan di Luar Modul]
    document.querySelectorAll('[data-dropzone]').forEach((zone) => {
        const input = zone.querySelector('input[type="file"]');
        const previewBox = zone.querySelector('[data-dropzone-preview]');
        const maxBytes = Number(zone.getAttribute('data-max-bytes') || 2 * 1024 * 1024);

        if (!input || !previewBox) return;

        const renderFile = (file) => {
            if (!file) return;
            const sizeMb = (file.size / (1024 * 1024)).toFixed(2);
            const tooLarge = file.size > maxBytes;

            previewBox.innerHTML = '';
            const wrapper = document.createElement('div');
            wrapper.className = `mt-2 p-2 rounded border d-flex align-items-center justify-content-between gap-2 text-start ${
                tooLarge ? 'border-danger bg-danger-subtle text-danger' : 'bg-white'
            }`;

            const left = document.createElement('div');
            left.className = 'd-flex align-items-center gap-2 text-truncate';

            if (file.type.startsWith('image/')) {
                const thumb = document.createElement('img');
                thumb.style.width = '40px';
                thumb.style.height = '40px';
                thumb.style.objectFit = 'cover';
                thumb.style.borderRadius = '5px';
                thumb.src = URL.createObjectURL(file);
                left.appendChild(thumb);
            } else {
                const ic = document.createElement('i');
                ic.className = 'bi bi-file-earmark-pdf fs-4';
                ic.style.color = '#2B4963';
                left.appendChild(ic);
            }

            const meta = document.createElement('div');
            meta.className = 'text-truncate';
            const nameEl = document.createElement('div');
            nameEl.className = 'fw-semibold small text-truncate';
            nameEl.textContent = file.name;
            const sizeEl = document.createElement('div');
            sizeEl.className = 'font-mono-tabular';
            sizeEl.style.fontSize = '0.74rem';
            sizeEl.textContent = tooLarge
                ? `${sizeMb} MB — Melebihi batas maksimal 2 MB!`
                : `${sizeMb} MB · Siap diunggah`;
            meta.appendChild(nameEl);
            meta.appendChild(sizeEl);
            left.appendChild(meta);

            wrapper.appendChild(left);
            previewBox.appendChild(wrapper);
        };

        zone.addEventListener('click', (e) => {
            if (e.target !== input) input.click();
        });

        input.addEventListener('change', () => {
            if (input.files && input.files[0]) renderFile(input.files[0]);
        });

        ['dragenter', 'dragover'].forEach((evt) => {
            zone.addEventListener(evt, (e) => {
                e.preventDefault();
                zone.classList.add('is-dragover');
            });
        });

        ['dragleave', 'drop'].forEach((evt) => {
            zone.addEventListener(evt, (e) => {
                e.preventDefault();
                zone.classList.remove('is-dragover');
            });
        });

        zone.addEventListener('drop', (e) => {
            const files = e.dataTransfer?.files;
            if (files && files.length > 0) {
                input.files = files;
                renderFile(files[0]);
            }
        });
    });

    // 7. Submit Loading State (mencegah double submit)
    document.querySelectorAll('form[data-submit-loading]').forEach((form) => {
        form.addEventListener('submit', () => {
            const btn = form.querySelector('button[type="submit"]');
            if (!btn || btn.disabled) return;
            const loadingText = btn.getAttribute('data-loading-text') || 'Memproses...';
            btn.disabled = true;
            btn.innerHTML = `<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>${esc(loadingText)}`;
        });
    });

    // 8. Interactive Certificate Preview Lightbox Modal
    const previewModalEl = document.getElementById('lokCertPreviewModal');
    if (previewModalEl) {
        const modal = new bootstrap.Modal(previewModalEl);
        document.addEventListener('click', (e) => {
            const trigger = e.target.closest('[data-cert-preview]');
            if (!trigger) return;

            const title = trigger.getAttribute('data-cert-title') || 'Pratinjau Sertifikat';
            const issuer = trigger.getAttribute('data-cert-issuer') || '-';
            const number = trigger.getAttribute('data-cert-number') || '-';
            const date = trigger.getAttribute('data-cert-date') || '-';
            const url = trigger.getAttribute('data-cert-url') || '';
            const isPdf = trigger.getAttribute('data-cert-pdf') === '1';
            const credUrl = trigger.getAttribute('data-cert-cred') || '';

            const titleEl = previewModalEl.querySelector('[data-modal-title]');
            const metaEl = previewModalEl.querySelector('[data-modal-meta]');
            const bodyEl = previewModalEl.querySelector('[data-modal-viewer]');
            const dlEl = previewModalEl.querySelector('[data-modal-download]');
            const credEl = previewModalEl.querySelector('[data-modal-cred]');

            if (titleEl) titleEl.textContent = title;
            if (metaEl) metaEl.textContent = `${issuer} · No. ${number} · Terbit ${date}`;

            if (bodyEl) {
                bodyEl.innerHTML = '';
                if (!url) {
                    const empty = document.createElement('div');
                    empty.className = 'p-5 text-center text-secondary';
                    empty.innerHTML = '<i class="bi bi-file-earmark-x fs-1 d-block mb-2"></i>Berkas dokumen belum tersedia.';
                    bodyEl.appendChild(empty);
                } else if (isPdf) {
                    const frame = document.createElement('iframe');
                    frame.src = url;
                    frame.title = title;
                    frame.style.width = '100%';
                    frame.style.height = '480px';
                    frame.style.border = '0';
                    frame.className = 'rounded';
                    bodyEl.appendChild(frame);
                } else {
                    const img = document.createElement('img');
                    img.src = url;
                    img.alt = title;
                    img.className = 'img-fluid rounded border d-block mx-auto';
                    img.style.maxHeight = '480px';
                    bodyEl.appendChild(img);
                }
            }

            if (dlEl) {
                dlEl.href = url || '#';
                dlEl.classList.toggle('d-none', !url);
            }
            if (credEl) {
                credEl.href = credUrl || '#';
                credEl.classList.toggle('d-none', !credUrl);
            }

            modal.show();
        });
    }

    // 9. Quick-fill demo credentials on Login page (local demo mode)
    document.querySelectorAll('[data-demo-fill]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const emailInput = document.getElementById('email');
            const passInput = document.getElementById('password');
            if (emailInput && passInput) {
                emailInput.value = btn.getAttribute('data-demo-email') || '';
                passInput.value = btn.getAttribute('data-demo-password') || 'password';
                emailInput.focus();
                showToast(`Kredensial uji ${btn.getAttribute('data-demo-role') || ''} terisi.`, 'success');
            }
        });
    });

    // 10. Show flash toast if present in data-flash-toast
    const flashMeta = document.getElementById('lokFlashToast');
    if (flashMeta) {
        const msg = flashMeta.getAttribute('data-message');
        const type = flashMeta.getAttribute('data-type') || 'success';
        if (msg) showToast(msg, type);
    }
});
