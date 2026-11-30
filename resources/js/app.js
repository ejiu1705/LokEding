import './bootstrap';

document.documentElement.classList.add('js');

document.addEventListener('DOMContentLoaded', () => {
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    initFloatingPillNavbar();
    initArchitecturalHoneycombCanvas(prefersReducedMotion);
    initScrollProgressBar();
    initBackToTopOrb();
    initGlobalClickRipples(prefersReducedMotion);
    initInteractiveCardsAndMagnetism(prefersReducedMotion);
    initBidirectionalScrollReveals(prefersReducedMotion);
    initAnimatedCounters(prefersReducedMotion);
    initNavigationAndFormFeedback();
    initDismissibleToasts();
    initStudentWizard();
});

/**
 * 1. Architectural Honeycomb & Constellation Canvas (Clean editorial drafting style + click burst)
 */
function initArchitecturalHoneycombCanvas(reduced) {
    const canvas = document.getElementById('wb-ambient-canvas');
    if (!canvas || reduced) return;

    const ctx = canvas.getContext('2d');
    if (!ctx) return;

    let width = (canvas.width = window.innerWidth);
    let height = (canvas.height = window.innerHeight);

    const palette = [
        'rgba(205, 112, 0, ',   // Amber Honey
        'rgba(242, 170, 0, ',   // Buzz Gold
        'rgba(76, 37, 0, ',     // Espresso Ink
    ];

    const pointer = { x: width * 0.5, y: height * 0.35, active: false };
    let scrollDelta = 0;
    let lastScrollY = window.scrollY || 0;

    window.addEventListener('resize', () => {
        width = canvas.width = window.innerWidth;
        height = canvas.height = window.innerHeight;
    }, { passive: true });

    window.addEventListener('pointermove', (e) => {
        pointer.x = e.clientX;
        pointer.y = e.clientY;
        pointer.active = true;
    }, { passive: true });

    window.addEventListener('scroll', () => {
        const cur = window.scrollY || 0;
        scrollDelta = Math.max(-24, Math.min(24, cur - lastScrollY));
        lastScrollY = cur;
    }, { passive: true });

    const hexCount = Math.min(14, Math.max(8, Math.floor(width / 120)));
    const hexagons = Array.from({ length: hexCount }, (_, i) => ({
        x: Math.random() * width,
        y: Math.random() * height,
        radius: 18 + Math.random() * 24,
        angle: Math.random() * Math.PI * 2,
        spin: (Math.random() - 0.5) * 0.005,
        vx: (Math.random() - 0.5) * 0.25,
        vy: -0.12 - Math.random() * 0.22,
        colorPrefix: palette[i % palette.length],
        alpha: 0.08 + Math.random() * 0.09,
        depth: 0.4 + Math.random() * 0.7,
    }));

    const nodeCount = Math.min(26, Math.max(12, Math.floor(width / 60)));
    const nodes = Array.from({ length: nodeCount }, (_, i) => ({
        x: Math.random() * width,
        y: Math.random() * height,
        r: 1.5 + Math.random() * 1.8,
        vx: (Math.random() - 0.5) * 0.4,
        vy: (Math.random() - 0.5) * 0.4,
        colorPrefix: palette[i % palette.length],
        alpha: 0.2 + Math.random() * 0.22,
        phase: Math.random() * Math.PI * 2,
    }));

    const bursts = [];
    const rings = [];

    window.addEventListener('pointerdown', (e) => {
        if (e.button !== 0) return;

        rings.push({
            x: e.clientX,
            y: e.clientY,
            radius: 6,
            maxRadius: 56,
            angle: Math.random() * Math.PI,
            alpha: 0.5,
            colorPrefix: palette[0],
        });

        for (let i = 0; i < 10; i++) {
            const angle = (Math.PI * 2 * i) / 10 + (Math.random() - 0.5) * 0.2;
            const speed = 1.5 + Math.random() * 3.2;
            bursts.push({
                x: e.clientX,
                y: e.clientY,
                vx: Math.cos(angle) * speed,
                vy: Math.sin(angle) * speed - 0.4,
                size: 2 + Math.random() * 2.5,
                alpha: 0.75,
                rot: Math.random() * Math.PI,
                vRot: (Math.random() - 0.5) * 0.1,
                isHex: i % 2 === 0,
                colorPrefix: palette[i % palette.length],
            });
        }
    }, { passive: true });

    const drawHexPath = (x, y, r, rot) => {
        ctx.beginPath();
        for (let s = 0; s < 6; s++) {
            const a = rot + (s * Math.PI) / 3;
            const px = x + r * Math.cos(a);
            const py = y + r * Math.sin(a);
            if (s === 0) ctx.moveTo(px, py);
            else ctx.lineTo(px, py);
        }
        ctx.closePath();
    };

    const render = () => {
        ctx.clearRect(0, 0, width, height);
        scrollDelta *= 0.9;

        for (const h of hexagons) {
            h.x += h.vx;
            h.y += h.vy - scrollDelta * 0.16 * h.depth;
            h.angle += h.spin + scrollDelta * 0.001;

            if (pointer.active) {
                const dx = h.x - pointer.x;
                const dy = h.y - pointer.y;
                const dist = Math.hypot(dx, dy);
                if (dist < 150 && dist > 1) {
                    const push = (1 - dist / 150) * 0.7;
                    h.x += (dx / dist) * push;
                    h.y += (dy / dist) * push;
                }
            }

            if (h.y < -h.radius * 2) h.y = height + h.radius;
            if (h.y > height + h.radius * 2) h.y = -h.radius;
            if (h.x < -h.radius * 2) h.x = width + h.radius;
            if (h.x > width + h.radius * 2) h.x = -h.radius;

            drawHexPath(h.x, h.y, h.radius, h.angle);
            ctx.strokeStyle = `${h.colorPrefix}${h.alpha})`;
            ctx.lineWidth = 1.1;
            ctx.stroke();
        }

        for (let i = 0; i < nodes.length; i++) {
            const n = nodes[i];
            n.phase += 0.025;
            n.x += n.vx + Math.sin(n.phase) * 0.12;
            n.y += n.vy - scrollDelta * 0.07;

            if (n.x < 0) n.x = width;
            if (n.x > width) n.x = 0;
            if (n.y < 0) n.y = height;
            if (n.y > height) n.y = 0;

            ctx.beginPath();
            ctx.arc(n.x, n.y, n.r, 0, Math.PI * 2);
            ctx.fillStyle = `${n.colorPrefix}${n.alpha})`;
            ctx.fill();

            for (let j = i + 1; j < nodes.length; j++) {
                const m = nodes[j];
                const d = Math.hypot(n.x - m.x, n.y - m.y);
                if (d < 105) {
                    const lineAlpha = (1 - d / 105) * 0.09;
                    ctx.beginPath();
                    ctx.moveTo(n.x, n.y);
                    ctx.lineTo(m.x, m.y);
                    ctx.strokeStyle = `rgba(76, 37, 0, ${lineAlpha})`;
                    ctx.lineWidth = 0.7;
                    ctx.stroke();
                }
            }

            if (pointer.active) {
                const cd = Math.hypot(n.x - pointer.x, n.y - pointer.y);
                if (cd < 145) {
                    const cAlpha = (1 - cd / 145) * 0.18;
                    ctx.beginPath();
                    ctx.moveTo(n.x, n.y);
                    ctx.lineTo(pointer.x, pointer.y);
                    ctx.strokeStyle = `rgba(205, 112, 0, ${cAlpha})`;
                    ctx.lineWidth = 0.85;
                    ctx.stroke();
                }
            }
        }

        for (let i = rings.length - 1; i >= 0; i--) {
            const rg = rings[i];
            rg.radius += (rg.maxRadius - rg.radius) * 0.15;
            rg.angle += 0.02;
            rg.alpha *= 0.9;

            drawHexPath(rg.x, rg.y, rg.radius, rg.angle);
            ctx.strokeStyle = `${rg.colorPrefix}${rg.alpha})`;
            ctx.lineWidth = 1.6;
            ctx.stroke();

            if (rg.alpha < 0.03) rings.splice(i, 1);
        }

        for (let i = bursts.length - 1; i >= 0; i--) {
            const b = bursts[i];
            b.x += b.vx;
            b.y += b.vy;
            b.vy += 0.08;
            b.vx *= 0.97;
            b.rot += b.vRot;
            b.alpha *= 0.92;

            if (b.isHex) {
                drawHexPath(b.x, b.y, b.size * 1.35, b.rot);
                ctx.fillStyle = `${b.colorPrefix}${b.alpha})`;
                ctx.fill();
            } else {
                ctx.beginPath();
                ctx.arc(b.x, b.y, b.size, 0, Math.PI * 2);
                ctx.fillStyle = `${b.colorPrefix}${b.alpha})`;
                ctx.fill();
            }

            if (b.alpha < 0.04) bursts.splice(i, 1);
        }

        window.requestAnimationFrame(render);
    };

    window.requestAnimationFrame(render);
}

/**
 * 2. Scroll Progress Ribbon + Navbar Scroll Shadow
 */
function initScrollProgressBar() {
    const progressBar = document.getElementById('wb-scroll-progress');
    const pillShell = document.getElementById('whoibuzz-floating-pill');

    let ticking = false;

    const update = () => {
        const scrollTop = window.scrollY || document.documentElement.scrollTop || 0;
        const docHeight = document.documentElement.scrollHeight - window.innerHeight;
        const ratio = docHeight > 0 ? Math.min(1, Math.max(0, scrollTop / docHeight)) : 0;

        if (progressBar) {
            progressBar.style.transform = `scaleX(${ratio})`;
        }

        if (pillShell) {
            pillShell.classList.toggle('is-scrolled', scrollTop > 24);
        }

        ticking = false;
    };

    window.addEventListener('scroll', () => {
        if (!ticking) {
            window.requestAnimationFrame(update);
            ticking = true;
        }
    }, { passive: true });

    update();
}

/**
 * 3. Floating Back-to-Top Button
 */
function initBackToTopOrb() {
    const btn = document.getElementById('wb-back-to-top');
    if (!btn) return;

    const sync = () => {
        btn.classList.toggle('is-visible', (window.scrollY || 0) > 240);
    };

    window.addEventListener('scroll', sync, { passive: true });
    btn.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    sync();
}

/**
 * 4. Tactile Click Ripple on Interactive Controls
 */
function initGlobalClickRipples(reduced) {
    if (reduced) return;

    document.addEventListener('pointerdown', (e) => {
        if (e.button !== 0) return;

        const target = e.target.closest('button:not(:disabled), a[class*="rounded-"], summary, a.group');
        if (!target) return;

        if (target.id === 'pill-orb-trigger' || target.closest('.floating-pill-shell.is-shrunk')) return;

        const rect = target.getBoundingClientRect();
        if (rect.width < 20 || rect.height < 18) return;

        target.classList.add('wb-ripple-host');

        const ripple = document.createElement('span');
        ripple.className = 'wb-ripple';
        const size = Math.max(rect.width, rect.height) * 0.9;
        ripple.style.width = `${size}px`;
        ripple.style.height = `${size}px`;
        ripple.style.left = `${e.clientX - rect.left}px`;
        ripple.style.top = `${e.clientY - rect.top}px`;

        target.appendChild(ripple);
        window.setTimeout(() => ripple.remove(), 550);
    }, { passive: true });
}

/**
 * 5. Subtle 3D Tilt on Cards & Magnetic Pull on Primary Controls
 */
function initInteractiveCardsAndMagnetism(reduced) {
    if (reduced || !window.matchMedia('(hover: hover)').matches) return;

    const cards = document.querySelectorAll('.honey-card, .honey-card-strong, .espresso-card');
    cards.forEach((card) => {
        card.addEventListener('pointermove', (e) => {
            const rect = card.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;

            const maxDeg = rect.height < 360 ? 2.2 : 0.8;
            const normX = (x / rect.width) - 0.5;
            const normY = (y / rect.height) - 0.5;
            const rx = (-normY * maxDeg).toFixed(2);
            const ry = (normX * maxDeg).toFixed(2);
            const lift = rect.height < 420 ? '-2.5px' : '-1px';

            card.style.setProperty('--rx', `${rx}deg`);
            card.style.setProperty('--ry', `${ry}deg`);
            card.style.setProperty('--lift', lift);
        }, { passive: true });

        card.addEventListener('pointerleave', () => {
            card.style.setProperty('--rx', '0deg');
            card.style.setProperty('--ry', '0deg');
            card.style.setProperty('--lift', '0px');
        }, { passive: true });
    });

    const magnetics = document.querySelectorAll('.btn-shimmer, button[type="submit"], #whoibuzz-floating-pill a');
    magnetics.forEach((el) => {
        el.addEventListener('pointermove', (e) => {
            const rect = el.getBoundingClientRect();
            const dx = (e.clientX - (rect.left + rect.width / 2)) * 0.18;
            const dy = (e.clientY - (rect.top + rect.height / 2)) * 0.18;
            el.style.setProperty('--tx', `${dx.toFixed(1)}px`);
            el.style.setProperty('--ty', `${dy.toFixed(1)}px`);
        }, { passive: true });

        el.addEventListener('pointerleave', () => {
            el.style.setProperty('--tx', '0px');
            el.style.setProperty('--ty', '0px');
        }, { passive: true });
    });
}

/**
 * 6. Bidirectional Repeating Scroll Reveal (Replays smoothly on scroll down & scroll up)
 */
function initBidirectionalScrollReveals(reduced) {
    if (reduced || !('IntersectionObserver' in window)) return;

    const revealSections = document.querySelectorAll('main section, main .honey-card, main .honey-card-strong, main .espresso-card, footer');

    const handleEntries = (entries, staggerStep = 55, maxDelay = 220) => {
        let batchIndex = 0;
        entries.forEach((entry) => {
            const el = entry.target;
            if (entry.isIntersecting) {
                const delay = Math.min(batchIndex * staggerStep, maxDelay);
                el.style.transitionDelay = `${delay}ms`;
                el.classList.add('is-visible');
                batchIndex++;
            } else {
                el.style.transitionDelay = '0ms';
                el.classList.remove('is-visible');
                if (entry.boundingClientRect.top < 0) {
                    el.classList.add('from-above');
                } else {
                    el.classList.remove('from-above');
                }
            }
        });
    };

    const observer = new IntersectionObserver(
        (entries) => handleEntries(entries, 55, 220),
        { threshold: 0.08, rootMargin: '15px 0px -15px 0px' }
    );

    revealSections.forEach((el) => {
        if (el.parentElement && el.parentElement.closest('.reveal-ready')) return;
        el.classList.add('reveal-ready');
        observer.observe(el);
    });

    const childItems = document.querySelectorAll('main tbody tr, main .wb-ledger-row, main .grid > .honey-card, main .grid > .honey-card-strong');
    const childObserver = new IntersectionObserver(
        (entries) => handleEntries(entries, 40, 200),
        { threshold: 0.06, rootMargin: '10px 0px -10px 0px' }
    );

    childItems.forEach((item) => {
        if (item.classList.contains('reveal-ready')) return;
        item.classList.add('reveal-item');
        childObserver.observe(item);
    });

    document.addEventListener('transitionend', (e) => {
        if (e.target && e.target.classList?.contains('is-visible')) {
            e.target.style.transitionDelay = '';
        }
    });
}

/**
 * 7. Repeating KPI Number Count-Up on Scroll Up/Down
 */
function initAnimatedCounters(reduced) {
    if (reduced || !('IntersectionObserver' in window)) return;

    const statCandidates = document.querySelectorAll('main dd[class*="text-2xl"], main p[class*="text-2xl"], main p[class*="text-3xl"], main span[class*="text-3xl"]');
    const counterObserver = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            const el = entry.target;
            const target = Number(el.dataset.wbTarget);
            const suffix = el.dataset.wbSuffix || '';
            const prefix = el.dataset.wbPrefix || '';
            if (Number.isNaN(target) || target === 0) return;

            if (!entry.isIntersecting) {
                el.dataset.wbAnimating = '0';
                return;
            }

            if (el.dataset.wbAnimating === '1') return;
            el.dataset.wbAnimating = '1';

            const duration = 700;
            const start = performance.now();

            const tick = (now) => {
                if (el.dataset.wbAnimating !== '1') return;
                const progress = Math.min(1, (now - start) / duration);
                const eased = 1 - Math.pow(1 - progress, 3);
                const val = Math.round(target * eased);
                el.textContent = `${prefix}${val}${suffix}`;
                if (progress < 1) {
                    requestAnimationFrame(tick);
                } else {
                    el.textContent = `${prefix}${target}${suffix}`;
                }
            };

            requestAnimationFrame(tick);
        });
    }, { threshold: 0.2 });

    statCandidates.forEach((el) => {
        if (el.children.length > 0) return;
        const raw = el.textContent.trim();
        const match = raw.match(/^([+]?)(\d{1,6})(%?)$/);
        if (!match) return;
        el.dataset.wbPrefix = match[1];
        el.dataset.wbTarget = match[2];
        el.dataset.wbSuffix = match[3];
        counterObserver.observe(el);
    });
}

/**
 * 8. Top Navigation Loader + Form Submit Feedback
 */
function initNavigationAndFormFeedback() {
    const loader = document.getElementById('wb-nav-loader');

    document.addEventListener('click', (e) => {
        const link = e.target.closest('a[href]');
        if (!link || !loader) return;
        if (e.defaultPrevented || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey || e.button !== 0) return;

        const href = link.getAttribute('href') || '';
        if (
            link.target === '_blank' ||
            link.hasAttribute('download') ||
            href.startsWith('#') ||
            href.startsWith('javascript:') ||
            href.startsWith('mailto:') ||
            href.startsWith('tel:')
        ) {
            return;
        }

        try {
            const url = new URL(link.href, window.location.origin);
            if (url.origin === window.location.origin && url.href !== window.location.href) {
                loader.classList.add('is-loading');
            }
        } catch (_) {
            // Ignore malformed URLs
        }
    });

    window.addEventListener('pageshow', () => {
        if (loader) loader.classList.remove('is-loading');
        document.querySelectorAll('.wb-btn-loading').forEach((btn) => {
            btn.classList.remove('wb-btn-loading');
            btn.disabled = false;
        });
    });

    document.addEventListener('submit', (e) => {
        if (e.defaultPrevented) return;
        const form = e.target;
        if (!(form instanceof HTMLFormElement)) return;
        if (form.target === '_blank') return;

        if (loader) loader.classList.add('is-loading');

        const submitBtn = e.submitter || form.querySelector('button[type="submit"]');
        if (submitBtn instanceof HTMLButtonElement && !submitBtn.disabled && !submitBtn.dataset.noSpinner) {
            submitBtn.classList.add('wb-btn-loading');
            if (!submitBtn.querySelector('.wb-spinner')) {
                const spinner = document.createElement('span');
                spinner.className = 'wb-spinner mr-1.5';
                spinner.setAttribute('aria-hidden', 'true');
                submitBtn.prepend(spinner);
            }
        }
    });
}

/**
 * 9. Dismissible Flash Toasts
 */
function initDismissibleToasts() {
    document.querySelectorAll('[data-wb-dismiss]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const toast = btn.closest('.wb-toast');
            if (!toast) return;
            toast.classList.add('is-dismissing');
            window.setTimeout(() => toast.remove(), 260);
        });
    });
}

/**
 * 10. Expandable Floating Pill Navbar
 */
function initFloatingPillNavbar() {
    const shell = document.getElementById('whoibuzz-floating-pill');
    const orbTrigger = document.getElementById('pill-orb-trigger');
    const mobileToggle = document.getElementById('pill-mobile-toggle');
    const mobileMenu = document.getElementById('pill-mobile-menu');

    if (!shell || !orbTrigger) return;

    let isHovered = false;
    let isPinnedOpen = false;
    let leaveTimer = null;

    const updatePillState = () => {
        const shouldExpand = isHovered || isPinnedOpen;
        shell.classList.toggle('is-shrunk', !shouldExpand);
        orbTrigger.setAttribute('aria-expanded', shouldExpand ? 'true' : 'false');

        if (!shouldExpand && mobileMenu) {
            mobileMenu.classList.remove('is-open');
            if (mobileToggle) mobileToggle.setAttribute('aria-expanded', 'false');
        }
    };

    shell.addEventListener('mouseenter', () => {
        if (window.matchMedia('(hover: hover)').matches) {
            if (leaveTimer) clearTimeout(leaveTimer);
            isHovered = true;
            updatePillState();
        }
    });

    shell.addEventListener('mouseleave', () => {
        if (window.matchMedia('(hover: hover)').matches) {
            leaveTimer = setTimeout(() => {
                isHovered = false;
                updatePillState();
            }, 240);
        }
    });

    orbTrigger.addEventListener('click', (e) => {
        e.stopPropagation();
        if (shell.classList.contains('is-shrunk') || !isPinnedOpen) {
            isPinnedOpen = true;
        } else {
            isPinnedOpen = false;
            isHovered = false;
        }
        updatePillState();
    });

    if (mobileToggle && mobileMenu) {
        mobileToggle.addEventListener('click', (e) => {
            e.stopPropagation();
            const open = mobileMenu.classList.toggle('is-open');
            mobileToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            isPinnedOpen = open;
            updatePillState();
        });
    }

    document.addEventListener('click', (e) => {
        if (!shell.contains(e.target) && (!mobileMenu || !mobileMenu.contains(e.target))) {
            isPinnedOpen = false;
            isHovered = false;
            updatePillState();
        }
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            isPinnedOpen = false;
            isHovered = false;
            updatePillState();
        }
    });

    updatePillState();
}

/**
 * 11. Progressive 3-Step Certificate Wizard + AI Smart Certificate Parser
 */
function initStudentWizard() {
    const form = document.getElementById('certificate-wizard-form');
    if (!form) return;

    const steps = Array.from(form.querySelectorAll('[data-wizard-step]'));
    const indicators = Array.from(document.querySelectorAll('[data-step-indicator]'));
    const fileInput = document.getElementById('wizard-file-input');
    const parseBtn = document.getElementById('ai-parse-trigger');
    const parseStatus = document.getElementById('ai-parse-status');
    const hintInput = document.getElementById('wizard-hint-text');

    const showStep = (stepNum, animate = true) => {
        steps.forEach((el) => {
            const isTarget = Number(el.dataset.wizardStep) === stepNum;
            el.classList.toggle('hidden', !isTarget);
            el.classList.remove('wb-step-enter');
            if (isTarget && animate) {
                void el.offsetWidth;
                el.classList.add('wb-step-enter');
            }
        });
        indicators.forEach((el) => {
            const idx = Number(el.dataset.stepIndicator);
            el.classList.toggle('bg-[#F2AA00]', idx === stepNum);
            el.classList.toggle('text-[#4C2500]', idx === stepNum);
            el.classList.toggle('bg-[#4C2500]/10', idx !== stepNum);
            el.classList.toggle('text-[#4C2500]/70', idx !== stepNum);
        });
    };

    form.querySelectorAll('[data-next-step]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const next = Number(btn.dataset.nextStep);
            if (next === 2 && fileInput && (!fileInput.files || fileInput.files.length === 0)) {
                alert('Unggah file sertifikat (PDF/JPG/PNG, maks 2 MB) terlebih dahulu di Langkah 1.');
                return;
            }
            showStep(next, true);
        });
    });

    form.querySelectorAll('[data-prev-step]').forEach((btn) => {
        btn.addEventListener('click', () => showStep(Number(btn.dataset.prevStep), true));
    });

    if (parseBtn && fileInput) {
        parseBtn.addEventListener('click', async () => {
            if (!fileInput.files || fileInput.files.length === 0) {
                alert('Pilih file sertifikat (PDF/JPG/PNG) terlebih dahulu agar sistem dapat memindainya.');
                return;
            }

            const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
            const fd = new FormData();
            fd.append('certificate_file', fileInput.files[0]);
            if (hintInput && hintInput.value) fd.append('hint_text', hintInput.value);

            parseBtn.disabled = true;
            parseBtn.innerHTML = '<span class="wb-spinner mr-1.5"></span>Memindai sertifikat...';
            if (parseStatus) {
                parseStatus.classList.remove('hidden');
                parseStatus.innerHTML = '<span class="text-[#CD7000] font-semibold">Mengekstrak judul, penyelenggara, &amp; terjemahan SKPI dwibahasa...</span>';
            }

            try {
                const res = await fetch(parseBtn.dataset.parseUrl, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
                    body: fd,
                });
                const json = await res.json();
                if (!res.ok || !json.ok) {
                    throw new Error(json.message || 'Gagal mengekstrak sertifikat.');
                }

                const p = json.parsed;
                const setVal = (id, val) => {
                    const el = document.getElementById(id);
                    if (el && val !== null && val !== undefined) el.value = val;
                };

                setVal('field-title-id', p.title_id);
                setVal('field-title-en', p.title_en);
                setVal('field-organizer', p.organizer);
                setVal('field-role', p.role_in_activity);
                setVal('field-date', p.activity_date);
                setVal('field-verify-url', p.external_verify_url || '');
                setVal('field-category-id', p.category_id);
                setVal('field-ai-confidence', p.confidence);

                if (parseStatus) {
                    parseStatus.innerHTML = `
                        <div class="flex flex-wrap items-center gap-2 text-xs wb-toast">
                            <span class="px-2.5 py-1 rounded-lg bg-[#4C2500] text-[#F9E7A9] font-bold">Keyakinan ${p.confidence}%</span>
                            <span class="px-2.5 py-1 rounded-lg bg-[#F2AA00] text-[#4C2500] font-bold">Rekomendasi Tier ${p.trust_tier}</span>
                            <span class="text-[#4C2500] font-medium">${p.provider}</span>
                        </div>`;
                }

                showStep(2, true);
            } catch (err) {
                if (parseStatus) {
                    parseStatus.innerHTML = `<span class="text-red-700 font-semibold">${err.message}</span>`;
                }
            } finally {
                parseBtn.disabled = false;
                parseBtn.textContent = 'Ekstrak Otomatis & Lanjut';
            }
        });
    }

    showStep(1, false);
}
