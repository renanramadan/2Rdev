(() => {
    'use strict';

    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const isFinePointer = window.matchMedia('(pointer: fine)').matches;

    // 1) Constelação de partículas leve em Canvas 2D puro
    const canvas = document.getElementById('particles-canvas');
    if (canvas && !prefersReducedMotion) {
        const ctx = canvas.getContext('2d');
        if (ctx) {
            let width = 0;
            let height = 0;
            let nodes = [];
            const mouse = { x: -9999, y: -9999 };
            const isMobile = window.innerWidth < 768;
            const count = isMobile ? 24 : 52;
            const maxDist = isMobile ? 110 : 145;

            const resize = () => {
                width = canvas.width = window.innerWidth;
                height = canvas.height = window.innerHeight;
            };

            const initNodes = () => {
                nodes = Array.from({ length: count }, () => ({
                    x: Math.random() * width,
                    y: Math.random() * height,
                    vx: (Math.random() - 0.5) * 0.35,
                    vy: (Math.random() - 0.5) * 0.35,
                    r: Math.random() * 1.6 + 0.9,
                    gold: Math.random() > 0.72,
                }));
            };

            const step = () => {
                ctx.clearRect(0, 0, width, height);
                for (let i = 0; i < nodes.length; i++) {
                    const a = nodes[i];
                    a.x += a.vx;
                    a.y += a.vy;
                    if (a.x < 0 || a.x > width) a.vx *= -1;
                    if (a.y < 0 || a.y > height) a.vy *= -1;

                    ctx.beginPath();
                    ctx.arc(a.x, a.y, a.r, 0, Math.PI * 2);
                    ctx.fillStyle = a.gold ? 'rgba(255, 222, 89, 0.34)' : 'rgba(56, 189, 248, 0.32)';
                    ctx.fill();

                    for (let j = i + 1; j < nodes.length; j++) {
                        const b = nodes[j];
                        const d = Math.hypot(a.x - b.x, a.y - b.y);
                        if (d < maxDist) {
                            const alpha = (1 - d / maxDist) * 0.14;
                            ctx.strokeStyle = `rgba(0, 180, 216, ${alpha.toFixed(3)})`;
                            ctx.lineWidth = 0.8;
                            ctx.beginPath();
                            ctx.moveTo(a.x, a.y);
                            ctx.lineTo(b.x, b.y);
                            ctx.stroke();
                        }
                    }

                    if (isFinePointer) {
                        const md = Math.hypot(a.x - mouse.x, a.y - mouse.y);
                        if (md < 160) {
                            const alpha = (1 - md / 160) * 0.24;
                            ctx.strokeStyle = `rgba(255, 222, 89, ${alpha.toFixed(3)})`;
                            ctx.lineWidth = 0.9;
                            ctx.beginPath();
                            ctx.moveTo(a.x, a.y);
                            ctx.lineTo(mouse.x, mouse.y);
                            ctx.stroke();
                        }
                    }
                }
                requestAnimationFrame(step);
            };

            resize();
            initNodes();
            window.addEventListener('resize', resize, { passive: true });
            if (isFinePointer) {
                window.addEventListener('mousemove', (e) => {
                    mouse.x = e.clientX;
                    mouse.y = e.clientY;
                }, { passive: true });
            }
            requestAnimationFrame(step);
        }
    }

    // 2) Spotlight radial seguindo o mouse nos cards
    if (isFinePointer && !prefersReducedMotion) {
        document.querySelectorAll('[data-spotlight]').forEach((card) => {
            card.addEventListener('mousemove', (e) => {
                const rect = card.getBoundingClientRect();
                card.style.setProperty('--mx', `${e.clientX - rect.left}px`);
                card.style.setProperty('--my', `${e.clientY - rect.top}px`);
            }, { passive: true });
        });
    }

    // 2b) Efeito espacial 3D + paralaxe na foto orbital do Hero
    const heroOrbit = document.getElementById('hero-orbit');
    if (heroOrbit && isFinePointer && !prefersReducedMotion) {
        heroOrbit.addEventListener('mouseenter', () => {
            heroOrbit.classList.add('is-tracking');
        });
        heroOrbit.addEventListener('mousemove', (e) => {
            const rect = heroOrbit.getBoundingClientRect();
            const nx = Math.max(-1, Math.min(1, ((e.clientX - rect.left) / rect.width) * 2 - 1));
            const ny = Math.max(-1, Math.min(1, ((e.clientY - rect.top) / rect.height) * 2 - 1));
            heroOrbit.style.transform = `rotateX(${(-ny * 10).toFixed(2)}deg) rotateY(${(nx * 10).toFixed(2)}deg) translateY(-4px)`;
            heroOrbit.style.setProperty('--px', `${(-nx * 7).toFixed(2)}px`);
            heroOrbit.style.setProperty('--py', `${(-ny * 7).toFixed(2)}px`);
        }, { passive: true });
        heroOrbit.addEventListener('mouseleave', () => {
            heroOrbit.classList.remove('is-tracking');
            heroOrbit.style.transform = '';
            heroOrbit.style.setProperty('--px', '0px');
            heroOrbit.style.setProperty('--py', '0px');
        });
    }

    // 3) Breadcrumb de terminal dinâmico + link ativo no header
    const pathEl = document.getElementById('terminal-path');
    const navLinks = Array.from(document.querySelectorAll('.header-nav .nav-link[href^="#"]'));
    const sections = navLinks
        .map((link) => document.querySelector(link.getAttribute('href')))
        .filter(Boolean);

    if ('IntersectionObserver' in window && sections.length > 0) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                const id = '#' + entry.target.id;
                navLinks.forEach((l) => {
                    const active = l.getAttribute('href') === id;
                    l.classList.toggle('is-active', active);
                    if (active && pathEl) {
                        pathEl.textContent = l.getAttribute('data-path') || '~';
                    }
                });
            });
        }, { rootMargin: '-38% 0px -54% 0px', threshold: 0 });
        sections.forEach((sec) => observer.observe(sec));
    }

    // 4) Efeito Typewriter no Hero
    const typeEl = document.getElementById('hero-typewriter');
    if (typeEl) {
        let phrases = [];
        try {
            phrases = JSON.parse(typeEl.getAttribute('data-phrases') || '[]');
        } catch (err) {
            phrases = [];
        }
        if (phrases.length > 0 && !prefersReducedMotion) {
            let pIdx = 0;
            let cIdx = phrases[0].length;
            let deleting = false;
            const tick = () => {
                const current = phrases[pIdx];
                if (!deleting) {
                    typeEl.textContent = current.slice(0, cIdx);
                    if (cIdx < current.length) {
                        cIdx++;
                        setTimeout(tick, 55);
                    } else {
                        deleting = true;
                        setTimeout(tick, 1800);
                    }
                } else {
                    typeEl.textContent = current.slice(0, cIdx);
                    if (cIdx > 0) {
                        cIdx--;
                        setTimeout(tick, 32);
                    } else {
                        deleting = false;
                        pIdx = (pIdx + 1) % phrases.length;
                        setTimeout(tick, 320);
                    }
                }
            };
            setTimeout(() => { deleting = true; tick(); }, 1800);
        }
    }

    // 5) Mobile menu drawer
    const menuToggle = document.getElementById('menu-toggle');
    const mobileDrawer = document.getElementById('mobile-drawer');
    const setDrawerOpen = (open) => {
        if (!menuToggle || !mobileDrawer) return;
        mobileDrawer.classList.toggle('is-open', open);
        menuToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        const label = open ? menuToggle.getAttribute('data-label-close') : menuToggle.getAttribute('data-label-open');
        if (label) menuToggle.setAttribute('aria-label', label);
        document.body.style.overflow = open ? 'hidden' : '';
    };
    if (menuToggle && mobileDrawer) {
        menuToggle.addEventListener('click', () => setDrawerOpen(!mobileDrawer.classList.contains('is-open')));
        mobileDrawer.querySelectorAll('a').forEach((a) => a.addEventListener('click', () => setDrawerOpen(false)));
    }

    // 6) Toggle Mostrar Mais / Menos na Carreira
    const careerBtn = document.getElementById('career-toggle');
    if (careerBtn) {
        const extraCards = Array.from(document.querySelectorAll('.career-card[data-extra="1"]'));
        const labelEl = careerBtn.querySelector('.toggle-label');
        const metaEl = careerBtn.querySelector('.toggle-meta');
        let expanded = false;
        careerBtn.addEventListener('click', () => {
            expanded = !expanded;
            extraCards.forEach((c) => c.classList.toggle('is-hidden', !expanded));
            careerBtn.setAttribute('aria-expanded', expanded ? 'true' : 'false');
            if (labelEl) {
                labelEl.textContent = expanded
                    ? careerBtn.getAttribute('data-less')
                    : careerBtn.getAttribute('data-more');
            }
            if (metaEl) metaEl.style.display = expanded ? 'none' : 'inline';
        });
    }

    // 7) Filtro do Portfólio (padrão: todos os 11 projetos)
    const filterButtons = Array.from(document.querySelectorAll('.filter-btn[data-filter]'));
    const projectCards = Array.from(document.querySelectorAll('#portfolio-grid .project-card'));
    filterButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            const filter = btn.getAttribute('data-filter');
            filterButtons.forEach((b) => {
                const active = b === btn;
                b.classList.toggle('active', active);
                b.setAttribute('aria-pressed', active ? 'true' : 'false');
            });
            projectCards.forEach((card) => {
                const show = filter === 'all' || card.getAttribute('data-category') === filter;
                card.classList.toggle('is-hidden', !show);
                if (show) card.classList.add('is-visible');
            });
        });
    });

    // 8) Modal de Projeto com Thumbnail Real Grande
    const dataEl = document.getElementById('portfolio-data');
    const modalBackdrop = document.getElementById('project-modal');
    let lastFocused = null;

    if (dataEl && modalBackdrop) {
        let payload = { projects: {}, labels: {}, whatsapp: '' };
        try { payload = JSON.parse(dataEl.textContent || '{}'); } catch (e) {}

        const elThumbWrap = document.getElementById('modal-thumb-wrap');
        const elTag = document.getElementById('modal-tag');
        const elTitle = document.getElementById('modal-title');
        const elDomain = document.getElementById('modal-domain');
        const elSummary = document.getElementById('modal-summary');
        const elRole = document.getElementById('modal-role');
        const elYear = document.getElementById('modal-year');
        const elHighlights = document.getElementById('modal-highlights');
        const elTech = document.getElementById('modal-tech');
        const elVisit = document.getElementById('modal-visit');
        const elQuote = document.getElementById('modal-quote');
        const elClose = document.getElementById('modal-close');

        const makeCheck = () => {
            const svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
            svg.setAttribute('width', '17');
            svg.setAttribute('height', '17');
            svg.setAttribute('viewBox', '0 0 24 24');
            svg.setAttribute('aria-hidden', 'true');
            const p = document.createElementNS('http://www.w3.org/2000/svg', 'path');
            p.setAttribute('fill', 'none');
            p.setAttribute('stroke', 'currentColor');
            p.setAttribute('stroke-width', '2.2');
            p.setAttribute('stroke-linecap', 'round');
            p.setAttribute('stroke-linejoin', 'round');
            p.setAttribute('d', 'm5 12 4.5 4.5L19 7');
            svg.appendChild(p);
            return svg;
        };

        const closeModal = () => {
            modalBackdrop.classList.remove('is-open');
            modalBackdrop.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = '';
            if (lastFocused && typeof lastFocused.focus === 'function') lastFocused.focus();
        };

        const openModal = (id, trigger) => {
            const p = payload.projects[id];
            if (!p) return;
            lastFocused = trigger || document.activeElement;

            if (elThumbWrap) {
                let img = elThumbWrap.querySelector('img');
                if (!img) {
                    img = document.createElement('img');
                    img.width = 800;
                    img.height = 500;
                    img.decoding = 'async';
                    elThumbWrap.appendChild(img);
                }
                img.src = p.thumbUrl;
                img.alt = p.name + ' — ' + p.domain;
            }
            elTag.textContent = p.index + ' · ' + p.badge;
            elTitle.textContent = p.name;
            elDomain.textContent = p.domain;
            elDomain.href = p.url;
            elSummary.textContent = p.summary;
            elRole.textContent = p.role;
            elYear.textContent = p.year;
            elVisit.href = p.url;

            const quoteText = (payload.labels.quoteMsg || '').replace('{name}', p.name);
            elQuote.href = `https://wa.me/${payload.whatsapp}?text=${encodeURIComponent(quoteText)}`;

            elHighlights.replaceChildren();
            p.highlights.forEach((h) => {
                const li = document.createElement('li');
                li.appendChild(makeCheck());
                const span = document.createElement('span');
                span.textContent = h;
                li.appendChild(span);
                elHighlights.appendChild(li);
            });

            elTech.replaceChildren();
            p.tech.forEach((tagText) => {
                const span = document.createElement('span');
                span.className = 'tag';
                span.textContent = tagText;
                elTech.appendChild(span);
            });

            modalBackdrop.classList.add('is-open');
            modalBackdrop.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
            elClose?.focus();
        };

        document.querySelectorAll('[data-open-project]').forEach((btn) => {
            btn.addEventListener('click', () => openModal(btn.getAttribute('data-open-project'), btn));
        });

        elClose?.addEventListener('click', closeModal);
        modalBackdrop.addEventListener('click', (e) => {
            if (e.target === modalBackdrop) closeModal();
        });
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                if (modalBackdrop.classList.contains('is-open')) closeModal();
                else if (mobileDrawer?.classList.contains('is-open')) setDrawerOpen(false);
            }
        });
    }

    // 9) Copiar e-mail inline
    const copyBtn = document.getElementById('copy-email-btn');
    if (copyBtn) {
        const textSpan = copyBtn.querySelector('.email-text');
        const originalText = copyBtn.getAttribute('data-email') || '';
        const copiedText = copyBtn.getAttribute('data-copied') || 'Copied!';
        copyBtn.addEventListener('click', async () => {
            try {
                await navigator.clipboard.writeText(originalText);
            } catch (err) {
                const inp = document.createElement('input');
                inp.value = originalText;
                document.body.appendChild(inp);
                inp.select();
                document.execCommand('copy');
                inp.remove();
            }
            copyBtn.classList.add('is-copied');
            if (textSpan) textSpan.textContent = copiedText;
            setTimeout(() => {
                copyBtn.classList.remove('is-copied');
                if (textSpan) textSpan.textContent = originalText;
            }, 2200);
        });
    }

    // 10) Reveal ao rolar
    const revealEls = Array.from(document.querySelectorAll('[data-reveal]'));
    if (!prefersReducedMotion && 'IntersectionObserver' in window && revealEls.length > 0) {
        const revObs = new IntersectionObserver((entries, obs) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    obs.unobserve(entry.target);
                }
            });
        }, { rootMargin: '0px 0px -50px 0px', threshold: 0.06 });
        revealEls.forEach((el) => revObs.observe(el));
    } else {
        revealEls.forEach((el) => el.classList.add('is-visible'));
    }
})();
