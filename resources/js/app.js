import * as bootstrap from 'bootstrap';
import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import Lenis from 'lenis';
import { animate as motionAnimate, hover as motionHover, press as motionPress } from 'motion';
import pdfWorkerUrl from 'pdfjs-dist/build/pdf.worker.min.mjs?url';

window.bootstrap = bootstrap;
gsap.registerPlugin(ScrollTrigger);

let pdfJsPromise = null;

function withQueryParam(rawUrl, key, value) {
    try {
        const parsed = new URL(rawUrl, window.location.origin);
        parsed.searchParams.set(key, value);
        return parsed.toString();
    } catch {
        const sep = rawUrl.includes('?') ? '&' : '?';
        return `${rawUrl}${sep}${encodeURIComponent(key)}=${encodeURIComponent(value)}`;
    }
}

async function getPdfJs() {
    if (!pdfJsPromise) {
        pdfJsPromise = import('pdfjs-dist').then((mod) => {
            mod.GlobalWorkerOptions.workerSrc = pdfWorkerUrl;
            return mod;
        });
    }
    return pdfJsPromise;
}

async function renderPdfIntoContainer(container, url, title = 'Pratinjau Dokumen PDF') {
    const token = String(Number(container.dataset.pdfRenderToken || '0') + 1);
    container.dataset.pdfRenderToken = token;

    const previewUrl = withQueryParam(url, 'preview', '1');
    const downloadUrl = withQueryParam(url, 'download', '1');

    container.innerHTML = `
        <div class="lok-pdf-viewer">
            <div class="lok-pdf-toolbar">
                <span class="font-mono-tabular text-secondary fw-semibold" data-pdf-status>
                    <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>Memuat pratinjau PDF...
                </span>
                <div class="d-inline-flex align-items-center gap-1">
                    <button type="button" class="btn btn-outline-slate btn-sm py-0 px-2" data-pdf-zoom-out title="Perkecil" disabled>
                        <i class="bi bi-dash"></i>
                    </button>
                    <span class="font-mono-tabular px-1 text-secondary" data-pdf-zoom-label style="min-width: 44px; text-align: center;">100%</span>
                    <button type="button" class="btn btn-outline-slate btn-sm py-0 px-2" data-pdf-zoom-in title="Perbesar" disabled>
                        <i class="bi bi-plus"></i>
                    </button>
                </div>
            </div>
            <div class="lok-pdf-stage" data-pdf-stage data-lenis-prevent>
                <div class="py-5 text-center text-secondary small">Menyiapkan halaman dokumen...</div>
            </div>
        </div>
    `;

    const statusEl = container.querySelector('[data-pdf-status]');
    const stageEl = container.querySelector('[data-pdf-stage]');
    const zoomOutBtn = container.querySelector('[data-pdf-zoom-out]');
    const zoomInBtn = container.querySelector('[data-pdf-zoom-in]');
    const zoomLabel = container.querySelector('[data-pdf-zoom-label]');

    try {
        const [pdfjsLib, response] = await Promise.all([
            getPdfJs(),
            fetch(previewUrl, {
                credentials: 'same-origin',
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
            }),
        ]);

        if (container.dataset.pdfRenderToken !== token) return;

        if (!response.ok) {
            throw new Error('Dokumen tidak dapat dimuat saat ini.');
        }

        const bytes = new Uint8Array(await response.arrayBuffer());
        if (container.dataset.pdfRenderToken !== token) return;

        const pdfDoc = await pdfjsLib.getDocument({ data: bytes }).promise;
        if (container.dataset.pdfRenderToken !== token) return;

        let zoom = 1.0;
        const totalPages = pdfDoc.numPages;

        const renderPages = async () => {
            if (container.dataset.pdfRenderToken !== token) return;
            stageEl.innerHTML = '';

            const availWidth = stageEl.clientWidth > 160 ? stageEl.clientWidth - 28 : 660;
            const dpr = Math.min(window.devicePixelRatio || 1, 2);

            for (let pageNum = 1; pageNum <= totalPages; pageNum++) {
                if (container.dataset.pdfRenderToken !== token) return;

                const page = await pdfDoc.getPage(pageNum);
                const baseVp = page.getViewport({ scale: 1 });
                const fitScale = Math.min(1.8, Math.max(0.55, availWidth / baseVp.width));
                const cssScale = fitScale * zoom;
                const renderViewport = page.getViewport({ scale: cssScale * dpr });
                const cssViewport = page.getViewport({ scale: cssScale });

                const canvas = document.createElement('canvas');
                canvas.className = 'lok-pdf-canvas';
                canvas.width = Math.floor(renderViewport.width);
                canvas.height = Math.floor(renderViewport.height);
                canvas.style.width = `${Math.floor(cssViewport.width)}px`;
                canvas.style.maxWidth = zoom > 1 ? 'none' : '100%';
                canvas.setAttribute('aria-label', `${title} — Halaman ${pageNum}`);
                stageEl.appendChild(canvas);

                const ctx = canvas.getContext('2d');
                if (ctx) {
                    await page.render({ canvasContext: ctx, viewport: renderViewport }).promise;
                }
            }

            if (container.dataset.pdfRenderToken !== token) return;
            if (statusEl) {
                statusEl.textContent = `${totalPages} halaman · Pratinjau Langsung`;
            }
            if (zoomLabel) {
                zoomLabel.textContent = `${Math.round(zoom * 100)}%`;
            }
            if (zoomOutBtn) zoomOutBtn.disabled = zoom <= 0.75;
            if (zoomInBtn) zoomInBtn.disabled = zoom >= 2.0;
        };

        if (zoomOutBtn) {
            zoomOutBtn.addEventListener('click', () => {
                if (zoom > 0.75) {
                    zoom = Math.max(0.75, Number((zoom - 0.25).toFixed(2)));
                    renderPages();
                }
            });
        }
        if (zoomInBtn) {
            zoomInBtn.addEventListener('click', () => {
                if (zoom < 2.0) {
                    zoom = Math.min(2.0, Number((zoom + 0.25).toFixed(2)));
                    renderPages();
                }
            });
        }

        await renderPages();
    } catch (err) {
        if (container.dataset.pdfRenderToken !== token) return;
        if (statusEl) statusEl.textContent = 'Pratinjau tidak tersedia';
        if (stageEl) {
            stageEl.innerHTML = `
                <div class="p-4 text-center text-secondary small">
                    <i class="bi bi-file-earmark-pdf fs-2 d-block mb-2" style="color: var(--itb-slate);"></i>
                    <div class="mb-3">${esc(err?.message || 'Pratinjau dokumen tidak dapat ditampilkan di browser ini.')}</div>
                    <a href="${esc(downloadUrl)}" class="btn btn-primary btn-sm" download>
                        <i class="bi bi-download me-1"></i>Unduh Dokumen PDF
                    </a>
                </div>
            `;
        }
    }
}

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

function initLenisSmoothScroll(prefersReduced) {
    if (prefersReduced) return null;

    const lenis = new Lenis({
        duration: 1.05,
        easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
        smoothWheel: true,
        wheelMultiplier: 0.95,
        touchMultiplier: 1.35,
    });

    lenis.on('scroll', ScrollTrigger.update);

    gsap.ticker.add((time) => {
        lenis.raf(time * 1000);
    });
    gsap.ticker.lagSmoothing(0);

    document.addEventListener('show.bs.modal', () => lenis.stop());
    document.addEventListener('hidden.bs.modal', () => lenis.start());
    document.addEventListener('show.bs.offcanvas', () => lenis.stop());
    document.addEventListener('hidden.bs.offcanvas', () => lenis.start());

    if (window.location.hash) {
        const target = document.querySelector(window.location.hash);
        if (target) {
            setTimeout(() => lenis.scrollTo(target, { offset: -86 }), 260);
        }
    }

    return lenis;
}

function initGsapChoreography(prefersReduced) {
    const revealEls = document.querySelectorAll('[data-reveal]');

    if (prefersReduced) {
        revealEls.forEach((el) => {
            el.style.opacity = '1';
            el.classList.add('is-visible');
        });
        document.querySelectorAll('[data-count-to]').forEach((el) => {
            const target = parseInt(el.getAttribute('data-count-to') || '0', 10);
            el.textContent = (Number.isNaN(target) ? 0 : target).toLocaleString('id-ID');
        });
        document.querySelectorAll('[data-bar-width]').forEach((bar) => {
            bar.style.width = `${Math.max(0, Math.min(100, Number(bar.getAttribute('data-bar-width') || 0)))}%`;
        });
        document.querySelectorAll('[data-ring-progress]').forEach((circle) => {
            const pct = Math.max(0, Math.min(100, Number(circle.getAttribute('data-ring-progress') || 0)));
            const radius = Number(circle.getAttribute('r') || 40);
            const circumference = 2 * Math.PI * radius;
            circle.style.strokeDasharray = `${circumference}`;
            circle.style.strokeDashoffset = `${circumference * (1 - pct / 100)}`;
        });
        return;
    }

    revealEls.forEach((el) => {
        const delaySec = Math.min(0.45, Number(el.getAttribute('data-reveal-delay') || 0) / 1000);
        gsap.fromTo(
            el,
            { autoAlpha: 0, y: 20 },
            {
                autoAlpha: 1,
                y: 0,
                duration: 0.62,
                delay: delaySec,
                ease: 'power3.out',
                clearProps: 'transform,opacity,visibility',
                onComplete: () => el.classList.add('is-visible'),
                scrollTrigger: {
                    trigger: el,
                    start: 'top 93%',
                    once: true,
                },
            }
        );
    });

    document.querySelectorAll('[data-count-to]').forEach((el) => {
        const target = parseInt(el.getAttribute('data-count-to') || '0', 10);
        if (Number.isNaN(target) || target === 0) {
            el.textContent = '0';
            return;
        }
        const counter = { val: 0 };
        gsap.to(counter, {
            val: target,
            duration: 0.95,
            ease: 'power2.out',
            scrollTrigger: {
                trigger: el,
                start: 'top 95%',
                once: true,
            },
            onUpdate: () => {
                el.textContent = Math.round(counter.val).toLocaleString('id-ID');
            },
        });
    });

    document.querySelectorAll('[data-bar-width]').forEach((bar) => {
        const pct = Math.max(0, Math.min(100, Number(bar.getAttribute('data-bar-width') || 0)));
        gsap.fromTo(
            bar,
            { width: '0%' },
            {
                width: `${pct}%`,
                duration: 0.85,
                ease: 'power3.out',
                scrollTrigger: {
                    trigger: bar,
                    start: 'top 95%',
                    once: true,
                },
            }
        );
    });

    document.querySelectorAll('[data-ring-progress]').forEach((circle) => {
        const pct = Math.max(0, Math.min(100, Number(circle.getAttribute('data-ring-progress') || 0)));
        const radius = Number(circle.getAttribute('r') || 40);
        const circumference = 2 * Math.PI * radius;
        circle.style.strokeDasharray = `${circumference}`;
        gsap.fromTo(
            circle,
            { strokeDashoffset: circumference },
            {
                strokeDashoffset: circumference * (1 - pct / 100),
                duration: 1.05,
                ease: 'power3.out',
                scrollTrigger: {
                    trigger: circle,
                    start: 'top 95%',
                    once: true,
                },
            }
        );
    });
}

function initMotionMicroInteractions(prefersReduced) {
    if (prefersReduced) return;

    const badges = document.querySelectorAll('.lok-nav-badge, .lok-topbar-notif-dot');
    if (badges.length > 0) {
        badges.forEach((badge, idx) => {
            motionAnimate(
                badge,
                { scale: [0.55, 1.12, 1], opacity: [0, 1] },
                { duration: 0.45, delay: Math.min(idx * 0.05, 0.3), ease: [0.22, 1, 0.36, 1] }
            );
        });
    }

    motionPress('.btn-primary, .btn-mint, .lok-filter-pill', (el) => {
        motionAnimate(el, { scale: 0.965 }, { duration: 0.12 });
        return () => motionAnimate(el, { scale: 1 }, { type: 'spring', stiffness: 420, damping: 24 });
    });

    motionHover('.lok-stat-card', (el) => {
        motionAnimate(el, { y: -3 }, { type: 'spring', stiffness: 360, damping: 26 });
        return () => motionAnimate(el, { y: 0 }, { type: 'spring', stiffness: 340, damping: 28 });
    });

    motionHover('.lok-brand-svg', (el) => {
        motionAnimate(el, { scale: 1.06, rotate: -2 }, { type: 'spring', stiffness: 400, damping: 20 });
        return () => motionAnimate(el, { scale: 1, rotate: 0 }, { type: 'spring', stiffness: 360, damping: 22 });
    });
}

function initInteractiveBackground(prefersReduced) {
    const canvas = document.getElementById('lokBgCanvas');
    if (!canvas || prefersReduced) return;

    const ctx = canvas.getContext('2d');
    if (!ctx) return;

    let width = 0;
    let height = 0;
    let nodes = [];
    const mouse = { x: -9999, y: -9999, active: false };
    let rafId = null;

    const resize = () => {
        const dpr = Math.min(window.devicePixelRatio || 1, 2);
        width = window.innerWidth;
        height = window.innerHeight;
        canvas.width = Math.floor(width * dpr);
        canvas.height = Math.floor(height * dpr);
        canvas.style.width = `${width}px`;
        canvas.style.height = `${height}px`;
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);

        const targetCount = Math.max(24, Math.min(54, Math.floor((width * height) / 28000)));
        nodes = Array.from({ length: targetCount }, () => ({
            x: Math.random() * width,
            y: Math.random() * height,
            vx: (Math.random() - 0.5) * 0.36,
            vy: (Math.random() - 0.5) * 0.36,
            r: 1.6 + Math.random() * 1.8,
        }));
    };

    const draw = () => {
        if (document.hidden) {
            rafId = requestAnimationFrame(draw);
            return;
        }

        ctx.clearRect(0, 0, width, height);

        const linkDist = 148;
        const mouseDist = 185;

        for (let i = 0; i < nodes.length; i++) {
            const n = nodes[i];
            n.x += n.vx;
            n.y += n.vy;

            if (n.x < -10) n.x = width + 10;
            if (n.x > width + 10) n.x = -10;
            if (n.y < -10) n.y = height + 10;
            if (n.y > height + 10) n.y = -10;

            if (mouse.active) {
                const dxm = mouse.x - n.x;
                const dym = mouse.y - n.y;
                const dm = Math.hypot(dxm, dym);
                if (dm < mouseDist && dm > 1) {
                    const alpha = (1 - dm / mouseDist) * 0.34;
                    ctx.beginPath();
                    ctx.moveTo(n.x, n.y);
                    ctx.lineTo(mouse.x, mouse.y);
                    ctx.strokeStyle = `rgba(43, 73, 99, ${alpha.toFixed(3)})`;
                    ctx.lineWidth = 1;
                    ctx.stroke();
                }
            }

            for (let j = i + 1; j < nodes.length; j++) {
                const m = nodes[j];
                const dist = Math.hypot(n.x - m.x, n.y - m.y);
                if (dist < linkDist) {
                    const alpha = (1 - dist / linkDist) * 0.2;
                    ctx.beginPath();
                    ctx.moveTo(n.x, n.y);
                    ctx.lineTo(m.x, m.y);
                    ctx.strokeStyle = `rgba(91, 147, 164, ${alpha.toFixed(3)})`;
                    ctx.lineWidth = 0.9;
                    ctx.stroke();
                }
            }

            ctx.beginPath();
            ctx.arc(n.x, n.y, n.r, 0, Math.PI * 2);
            ctx.fillStyle = 'rgba(43, 73, 99, 0.30)';
            ctx.fill();
        }

        if (mouse.active) {
            const grad = ctx.createRadialGradient(mouse.x, mouse.y, 4, mouse.x, mouse.y, 130);
            grad.addColorStop(0, 'rgba(91, 147, 164, 0.14)');
            grad.addColorStop(0.55, 'rgba(208, 235, 226, 0.10)');
            grad.addColorStop(1, 'rgba(208, 235, 226, 0)');
            ctx.fillStyle = grad;
            ctx.beginPath();
            ctx.arc(mouse.x, mouse.y, 130, 0, Math.PI * 2);
            ctx.fill();
        }

        rafId = requestAnimationFrame(draw);
    };

    window.addEventListener('resize', resize, { passive: true });
    window.addEventListener('mousemove', (e) => {
        mouse.x = e.clientX;
        mouse.y = e.clientY;
        mouse.active = true;
    }, { passive: true });
    window.addEventListener('mouseleave', () => {
        mouse.active = false;
    });

    resize();
    rafId = requestAnimationFrame(draw);
    window.addEventListener('beforeunload', () => {
        if (rafId) cancelAnimationFrame(rafId);
    });
}

function initCursorSpotlight(prefersReduced) {
    if (prefersReduced) return;

    const selector = '.lok-card-interactive, .lok-stat-card, .lok-blueprint-surface';
    document.addEventListener('mousemove', (e) => {
        const target = e.target.closest(selector);
        if (!target) return;
        const rect = target.getBoundingClientRect();
        target.style.setProperty('--mx', `${e.clientX - rect.left}px`);
        target.style.setProperty('--my', `${e.clientY - rect.top}px`);
    }, { passive: true });
}

function initSidebarMarquee(prefersReduced) {
    const syncMarquees = () => {
        document.querySelectorAll('[data-marquee]').forEach((wrap) => {
            const track = wrap.querySelector('.lok-marquee-track');
            if (!track) return;

            wrap.classList.remove('is-overflowing');
            track.style.removeProperty('--lok-marquee-dist');
            track.style.removeProperty('--lok-marquee-duration');

            const overflow = Math.ceil(track.scrollWidth - wrap.clientWidth);
            if (!prefersReduced && wrap.clientWidth > 0 && overflow > 2) {
                const dist = -(overflow + 10);
                const duration = Math.min(14, Math.max(6.5, overflow / 16 + 4.5));
                track.style.setProperty('--lok-marquee-dist', `${dist}px`);
                track.style.setProperty('--lok-marquee-duration', `${duration.toFixed(1)}s`);
                wrap.classList.add('is-overflowing');
            }
        });
    };

    syncMarquees();
    if (document.fonts && document.fonts.ready) {
        document.fonts.ready.then(syncMarquees);
    }

    let resizeTimer = null;
    window.addEventListener('resize', () => {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(syncMarquees, 150);
    }, { passive: true });

    document.addEventListener('shown.bs.offcanvas', syncMarquees);

    return syncMarquees;
}

const masonryGridObservers = new WeakMap();

function layoutMasonryGrid(grid) {
    if (!grid || !grid.isConnected) return;

    const items = Array.from(grid.children).filter((el) => el.classList.contains('lok-masonry-item'));
    const isMultiCol = window.matchMedia('(min-width: 768px)').matches && items.length > 1;

    if (!isMultiCol) {
        grid.classList.remove('is-masonry-active');
        items.forEach((item) => {
            item.style.gridRowEnd = '';
        });
        return;
    }

    if (grid.offsetParent === null || grid.clientWidth === 0) {
        return;
    }

    grid.classList.add('is-masonry-active');
    const gapPx = Math.ceil(parseFloat(getComputedStyle(grid).columnGap) || 20);

    items.forEach((item) => {
        const card = item.firstElementChild;
        if (!card) return;
        const rectHeight = Math.ceil(card.getBoundingClientRect().height);
        const cardHeight = Math.max(card.offsetHeight, rectHeight);
        const nextSpan = `span ${Math.max(1, cardHeight + gapPx)}`;
        if (item.style.gridRowEnd !== nextSpan) {
            item.style.gridRowEnd = nextSpan;
        }
    });
}

function observeMasonryGrid(grid) {
    if (!grid || masonryGridObservers.has(grid)) return;

    let rafId = 0;
    const schedule = () => {
        if (rafId) cancelAnimationFrame(rafId);
        rafId = requestAnimationFrame(() => {
            rafId = 0;
            layoutMasonryGrid(grid);
        });
    };

    if (typeof ResizeObserver !== 'undefined') {
        const ro = new ResizeObserver(schedule);
        ro.observe(grid);
        grid.querySelectorAll(':scope > .lok-masonry-item > *').forEach((card) => ro.observe(card));
        masonryGridObservers.set(grid, ro);
    } else {
        masonryGridObservers.set(grid, true);
    }

    grid.querySelectorAll('img').forEach((img) => {
        if (!img.complete) {
            img.addEventListener('load', schedule, { once: true });
            img.addEventListener('error', schedule, { once: true });
        }
    });

    layoutMasonryGrid(grid);
}

function syncMasonryGrids() {
    document.querySelectorAll('.lok-masonry-grid').forEach((grid) => {
        observeMasonryGrid(grid);
        layoutMasonryGrid(grid);
    });
}

window.LokEding = {
    esc,
    showToast,
    gsap,
    motionAnimate,
    lenis: null,
    refreshLayout() {
        syncMasonryGrids();
    },
    refreshAnimations() {
        document.querySelectorAll('[data-reveal]:not(.d-none)').forEach((el) => {
            if (!el.classList.contains('is-visible')) {
                gsap.killTweensOf(el);
                gsap.fromTo(
                    el,
                    { autoAlpha: 0, y: 12 },
                    {
                        autoAlpha: 1,
                        y: 0,
                        duration: 0.36,
                        ease: 'power2.out',
                        clearProps: 'transform,opacity,visibility',
                        onComplete: () => el.classList.add('is-visible'),
                    }
                );
            }
        });
        syncMasonryGrids();
        ScrollTrigger.refresh();
    },
};

document.addEventListener('DOMContentLoaded', () => {
    const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    window.LokEding.lenis = initLenisSmoothScroll(prefersReduced);
    initGsapChoreography(prefersReduced);
    initMotionMicroInteractions(prefersReduced);
    initInteractiveBackground(prefersReduced);
    initCursorSpotlight(prefersReduced);
    const syncMarquees = initSidebarMarquee(prefersReduced);
    syncMasonryGrids();

    let masonryResizeRaf = 0;
    window.addEventListener('resize', () => {
        if (masonryResizeRaf) cancelAnimationFrame(masonryResizeRaf);
        masonryResizeRaf = requestAnimationFrame(() => {
            masonryResizeRaf = 0;
            syncMasonryGrids();
        });
    }, { passive: true });

    if (document.fonts?.ready) {
        document.fonts.ready.then(() => syncMasonryGrids());
    }

    const sidebarToggle = document.getElementById('lokSidebarToggle');
    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', () => {
            const collapsed = document.documentElement.classList.toggle('lok-sidebar-is-collapsed');
            localStorage.setItem('lokSidebarCollapsed', collapsed ? '1' : '0');
            setTimeout(() => {
                syncMarquees();
                syncMasonryGrids();
                ScrollTrigger.refresh();
            }, 280);
        });
    }

    const topbar = document.querySelector('.lok-topbar');
    if (topbar) {
        const syncTopbar = () => topbar.classList.toggle('is-scrolled', window.scrollY > 8);
        syncTopbar();
        window.addEventListener('scroll', syncTopbar, { passive: true });
    }

    document.addEventListener('click', async (e) => {
        const btn = e.target.closest('[data-copy-text]');
        if (!btn) return;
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

    document.querySelectorAll('[data-dropzone]').forEach((zone) => {
        const input = zone.querySelector('input[type="file"]');
        const previewBox = zone.querySelector('[data-dropzone-preview]');
        const maxBytes = Number(zone.getAttribute('data-max-bytes') || 4 * 1024 * 1024);

        if (!input || !previewBox) return;

        const renderFile = (file) => {
            if (!file) return;
            const sizeMb = (file.size / (1024 * 1024)).toFixed(2);
            const maxMb = (maxBytes / (1024 * 1024)).toFixed(0);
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
                ? `${sizeMb} MB — Melebihi batas maksimal ${maxMb} MB!`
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

    document.querySelectorAll('form[data-submit-loading]').forEach((form) => {
        form.addEventListener('submit', (e) => {
            if (e.defaultPrevented) return;
            const zones = form.querySelectorAll('[data-dropzone]');
            for (const zone of zones) {
                const input = zone.querySelector('input[type="file"]');
                if (!input) continue;
                const maxBytes = Number(zone.getAttribute('data-max-bytes') || 4 * 1024 * 1024);
                const isRequired = input.getAttribute('data-required-file') === '1';
                const file = input.files && input.files[0];

                if (isRequired && !file) {
                    e.preventDefault();
                    zone.style.borderColor = '#B91C1C';
                    showToast('Berkas sertifikat wajib dipilih sebelum menyimpan.', 'error');
                    zone.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    return;
                }

                if (file && file.size > maxBytes) {
                    e.preventDefault();
                    zone.style.borderColor = '#B91C1C';
                    const maxMb = (maxBytes / (1024 * 1024)).toFixed(0);
                    showToast(`Ukuran berkas melebihi batas maksimal ${maxMb} MB.`, 'error');
                    zone.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    return;
                }
            }

            const btn = form.querySelector('button[type="submit"]');
            if (!btn || btn.disabled) return;
            const loadingText = btn.getAttribute('data-loading-text') || 'Memproses...';
            btn.disabled = true;
            btn.innerHTML = `<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>${esc(loadingText)}`;
        });
    });

    document.addEventListener('click', (e) => {
        const toggle = e.target.closest('[data-toggle-password]');
        if (!toggle) return;
        const targetId = toggle.getAttribute('data-toggle-password');
        const input = targetId ? document.getElementById(targetId) : null;
        if (!input) return;
        const showing = input.type === 'text';
        input.type = showing ? 'password' : 'text';
        const icon = toggle.querySelector('i');
        if (icon) {
            icon.className = showing ? 'bi bi-eye' : 'bi bi-eye-slash';
        }
    });

    document.querySelectorAll('[data-pdf-viewer]').forEach((viewerEl) => {
        const pdfUrl = viewerEl.getAttribute('data-pdf-url') || '';
        const pdfTitle = viewerEl.getAttribute('data-pdf-title') || 'Pratinjau Sertifikat';
        if (pdfUrl) {
            renderPdfIntoContainer(viewerEl, pdfUrl, pdfTitle);
        }
    });

    const previewModalEl = document.getElementById('lokCertPreviewModal');
    if (previewModalEl) {
        const modal = new bootstrap.Modal(previewModalEl);
        previewModalEl.addEventListener('hidden.bs.modal', () => {
            const bodyEl = previewModalEl.querySelector('[data-modal-viewer]');
            if (bodyEl) {
                bodyEl.dataset.pdfRenderToken = String(Number(bodyEl.dataset.pdfRenderToken || '0') + 1);
                bodyEl.innerHTML = '<div class="p-4 text-center text-secondary small">Memuat pratinjau dokumen...</div>';
            }
        });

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

            if (dlEl) {
                dlEl.href = url ? withQueryParam(url, 'download', '1') : '#';
                dlEl.setAttribute('download', '');
                dlEl.classList.toggle('d-none', !url);
            }
            if (credEl) {
                credEl.href = credUrl || '#';
                credEl.classList.toggle('d-none', !credUrl);
            }

            modal.show();

            if (bodyEl) {
                bodyEl.innerHTML = '';
                if (!url) {
                    const empty = document.createElement('div');
                    empty.className = 'p-5 text-center text-secondary';
                    empty.innerHTML = '<i class="bi bi-file-earmark-x fs-1 d-block mb-2"></i>Berkas dokumen belum tersedia.';
                    bodyEl.appendChild(empty);
                } else if (isPdf) {
                    renderPdfIntoContainer(bodyEl, url, title);
                } else {
                    const img = document.createElement('img');
                    img.src = url;
                    img.alt = title;
                    img.className = 'img-fluid rounded border d-block mx-auto';
                    img.style.maxHeight = '480px';
                    bodyEl.appendChild(img);
                }
            }
        });
    }

    const popupTrigger = document.getElementById('lokPopupTrigger');
    const popupModalEl = document.getElementById('lokFeedbackPopupModal');
    if (popupTrigger && popupModalEl) {
        const titleEl = popupModalEl.querySelector('[data-popup-title]');
        const msgEl = popupModalEl.querySelector('[data-popup-message]');
        if (titleEl) titleEl.textContent = popupTrigger.getAttribute('data-title') || 'Berhasil';
        if (msgEl) msgEl.textContent = popupTrigger.getAttribute('data-message') || '';
        const popupModal = new bootstrap.Modal(popupModalEl);

        if (!prefersReduced) {
            popupModalEl.addEventListener('shown.bs.modal', () => {
                const dialog = popupModalEl.querySelector('.modal-content');
                if (dialog) {
                    motionAnimate(dialog, { scale: [0.92, 1], opacity: [0.6, 1] }, { type: 'spring', stiffness: 380, damping: 24 });
                }
            }, { once: true });
        }
        popupModal.show();
    } else {
        const flashMeta = document.getElementById('lokFlashToast');
        if (flashMeta) {
            const msg = flashMeta.getAttribute('data-message');
            const type = flashMeta.getAttribute('data-type') || 'success';
            if (msg) showToast(msg, type);
        }
    }

    const deleteModalEl = document.getElementById('lokConfirmDeleteModal');
    const deleteConfirmBtn = document.getElementById('lokConfirmDeleteBtn');
    if (deleteModalEl && deleteConfirmBtn) {
        const deleteModal = new bootstrap.Modal(deleteModalEl);
        let pendingDeleteForm = null;

        document.addEventListener('submit', (e) => {
            const form = e.target.closest('form[data-confirm-delete]');
            if (!form || form.dataset.deleteConfirmed === '1') return;
            e.preventDefault();
            pendingDeleteForm = form;
            const msgEl = deleteModalEl.querySelector('[data-delete-message]');
            if (msgEl) {
                msgEl.textContent = form.getAttribute('data-confirm-delete') || 'Hapus data ini secara permanen?';
            }
            deleteModal.show();
        });

        deleteConfirmBtn.addEventListener('click', () => {
            if (!pendingDeleteForm) return;
            pendingDeleteForm.dataset.deleteConfirmed = '1';
            deleteModal.hide();
            pendingDeleteForm.submit();
        });
    }
});

