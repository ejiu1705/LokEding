import './bootstrap';

document.addEventListener('DOMContentLoaded', () => {
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    initFloatingPillNavbar();
    initScrollProgressAndParallax(prefersReducedMotion);
    initBackToTopOrb();
    initGlobalClickRipples(prefersReducedMotion);
    initInteractiveCardSpotlights(prefersReducedMotion);
    initElegantScrollReveals(prefersReducedMotion);
    initAnimatedCountersAndBars(prefersReducedMotion);
    initNavigationAndFormFeedback();
    initDismissibleToasts();
    initStudentWizard();
});

/**
 * 1. Scroll Progress Ribbon + Navbar Depth + Subtle Ambient Orb Parallax
 */
function initScrollProgressAndParallax(reduced) {
    const progressBar = document.getElementById('wb-scroll-progress');
    const pillShell = document.getElementById('whoibuzz-floating-pill');
    const orbs = Array.from(document.querySelectorAll('.ambient-orb, .ambient-orb-reverse'));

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

        if (!reduced && orbs.length) {
            const offset = Math.min(scrollTop * 0.14, 90);
            orbs.forEach((orb, idx) => {
                const dir = idx % 2 === 0 ? 1 : -1;
                orb.style.marginTop = `${offset * dir * 0.55}px`;
            });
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
 * 2. Floating Back-to-Top Honey Orb
 */
function initBackToTopOrb() {
    const btn = document.getElementById('wb-back-to-top');
    if (!btn) return;

    const sync = () => {
        btn.classList.toggle('is-visible', (window.scrollY || 0) > 260);
    };

    window.addEventListener('scroll', sync, { passive: true });
    btn.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    sync();
}

/**
 * 3. Tactile Honey-Gold Click Ripple on Every Button, Styled Link, Summary & Interactive Card
 */
function initGlobalClickRipples(reduced) {
    if (reduced) return;

    document.addEventListener('pointerdown', (e) => {
        if (e.button !== 0) return;

        const target = e.target.closest('button:not(:disabled), a[class*="rounded-"], summary, a.group');
        if (!target) return;

        // Avoid clipping floating pill shell or tiny inline icons without padding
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
        window.setTimeout(() => ripple.remove(), 600);
    }, { passive: true });
}

/**
 * 4. Cursor-Tracking Warm Spotlight & Gentle Micro-Lift on Cards (Desktop Hover Only)
 */
function initInteractiveCardSpotlights(reduced) {
    if (reduced || !window.matchMedia('(hover: hover)').matches) return;

    const cards = document.querySelectorAll('.honey-card, .honey-card-strong, .espresso-card');
    cards.forEach((card) => {
        // Add subtle lift hover class to compact grid cards (avoid lifting huge full-width heroes)
        if (card.closest('.grid') && card.getBoundingClientRect().height < 420) {
            card.classList.add('wb-interactive-card');
        }

        card.addEventListener('pointermove', (e) => {
            const rect = card.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            card.style.setProperty('--mx', `${x}px`);
            card.style.setProperty('--my', `${y}px`);
            card.style.setProperty('--spot-opacity', '1');
        }, { passive: true });

        card.addEventListener('pointerleave', () => {
            card.style.setProperty('--spot-opacity', '0');
        }, { passive: true });
    });
}

/**
 * 5. Graceful Scroll-Triggered Reveal Choreography (Sections, Cards, Grid Children & Table Rows)
 */
function initElegantScrollReveals(reduced) {
    if (reduced || !('IntersectionObserver' in window)) return;

    const revealSections = document.querySelectorAll('main section, main .honey-card, main .honey-card-strong, main .espresso-card, footer');
    const seen = new WeakSet();

    const observer = new IntersectionObserver((entries) => {
        let batchIndex = 0;
        entries.forEach((entry) => {
            if (entry.isIntersecting && !seen.has(entry.target)) {
                seen.add(entry.target);
                const delay = Math.min(batchIndex * 65, 280);
                entry.target.style.transitionDelay = `${delay}ms`;
                entry.target.classList.add('is-visible');
                batchIndex++;
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.06, rootMargin: '0px 0px -20px 0px' });

    const observedList = [];

    revealSections.forEach((el) => {
        if (el.parentElement && el.parentElement.closest('.reveal-ready')) return;
        const rect = el.getBoundingClientRect();
        el.classList.add('reveal-ready');
        observedList.push(el);

        if (rect.top < window.innerHeight * 0.94) {
            requestAnimationFrame(() => el.classList.add('is-visible'));
        } else {
            observer.observe(el);
        }
    });

    // Subtle staggered reveal for table rows & card grid children
    const childItems = document.querySelectorAll('main tbody tr, main .grid > .honey-card, main .grid > .honey-card-strong, main .space-y-3\\.5 > a');
    const childObserver = new IntersectionObserver((entries) => {
        let idx = 0;
        entries.forEach((entry) => {
            if (entry.isIntersecting && !seen.has(entry.target)) {
                seen.add(entry.target);
                entry.target.style.transitionDelay = `${Math.min(idx * 45, 260)}ms`;
                entry.target.classList.add('is-visible');
                idx++;
                childObserver.unobserve(entry.target);
            }
        });
    }, { threshold: 0.05 });

    childItems.forEach((item) => {
        if (item.classList.contains('reveal-ready')) return;
        const rect = item.getBoundingClientRect();
        item.classList.add('reveal-item');
        observedList.push(item);

        if (rect.top < window.innerHeight * 0.96) {
            requestAnimationFrame(() => item.classList.add('is-visible'));
        } else {
            childObserver.observe(item);
        }
    });

    // Safety net: clear inline transitionDelay after reveal so hover transitions stay instant
    document.addEventListener('transitionend', (e) => {
        if (e.target && (e.target.classList?.contains('is-visible'))) {
            e.target.style.transitionDelay = '';
        }
    });
}

/**
 * 6. Animated KPI Number Count-Up & Smooth Progress Bar Sweeps
 */
function initAnimatedCountersAndBars(reduced) {
    if (reduced || !('IntersectionObserver' in window)) return;

    // Auto-detect clean numeric KPI figures (e.g., "130", "9", "7", "100%")
    const statCandidates = document.querySelectorAll('main p[class*="text-2xl"], main p[class*="text-3xl"], main span[class*="text-3xl"]');
    const counterObserver = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            const el = entry.target;
            counterObserver.unobserve(el);

            const target = Number(el.dataset.wbTarget);
            const suffix = el.dataset.wbSuffix || '';
            const prefix = el.dataset.wbPrefix || '';
            if (Number.isNaN(target) || target === 0) return;

            const duration = 820;
            const start = performance.now();

            const tick = (now) => {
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
    }, { threshold: 0.25 });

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

    // Smooth width sweep for inline progress bars (style="width: XX%")
    const progressBars = document.querySelectorAll('main div[style*="width:"][class*="rounded-full"]');
    const barObserver = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            const bar = entry.target;
            barObserver.unobserve(bar);
            const finalWidth = bar.dataset.wbWidth;
            if (!finalWidth) return;
            requestAnimationFrame(() => {
                bar.style.width = finalWidth;
            });
        });
    }, { threshold: 0.2 });

    progressBars.forEach((bar) => {
        const w = bar.style.width;
        if (!w || w === '0%' || w === '100%') return;
        bar.dataset.wbWidth = w;
        bar.classList.add('wb-progress-fill');
        bar.style.width = '0%';
        barObserver.observe(bar);
    });
}

/**
 * 7. Top Loading Bar on Internal Navigation + Tactile Spinner on Form Submit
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

    // Clear loader when browser restores page from bfcache (Back button)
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
 * 8. Smooth Dismissible Flash Toasts
 */
function initDismissibleToasts() {
    document.querySelectorAll('[data-wb-dismiss]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const toast = btn.closest('.wb-toast');
            if (!toast) return;
            toast.classList.add('is-dismissing');
            window.setTimeout(() => toast.remove(), 300);
        });
    });
}

/**
 * 9. Expandable Floating Pill Navbar (Icon Orb -> Dynamic Horizontal Expansion)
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
 * 10. Progressive 3-Step Certificate Wizard + AI Smart Certificate Parser (with step transitions)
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
            el.classList.toggle('scale-105', idx === stepNum);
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
                            <span class="px-2.5 py-1 rounded-full bg-[#4C2500] text-[#F9E7A9] font-bold">Keyakinan ${p.confidence}%</span>
                            <span class="px-2.5 py-1 rounded-full bg-[#F2AA00] text-[#4C2500] font-bold">Rekomendasi Tier ${p.trust_tier}</span>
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
