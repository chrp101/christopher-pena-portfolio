/* ==========================================================================
   Christopher Pena — Dynamic Scroll Telemetry, Neural Canvas & UI Interactions
   Shared by Standalone Preview & WordPress Theme
   ========================================================================== */

(function () {
  'use strict';

  const root = document.documentElement;
  const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* ------------------------------------------------------------------------
     1. Theme Mode Switcher (Explicit Dark / Light Menu Switch)
     ------------------------------------------------------------------------ */
  const themeBtn = document.getElementById('theme-toggle');
  const themeSwitchBtns = Array.from(document.querySelectorAll('[data-set-theme]'));

  function applyThemeMode(mode, persist) {
    const cleanMode = mode === 'light' ? 'light' : 'dark';
    root.setAttribute('data-theme', cleanMode);
    themeSwitchBtns.forEach(function (btn) {
      const active = btn.getAttribute('data-set-theme') === cleanMode;
      btn.classList.toggle('is-active', active);
      btn.setAttribute('aria-pressed', String(active));
    });
    if (themeBtn) {
      const other = cleanMode === 'light' ? 'dark' : 'light';
      themeBtn.setAttribute('aria-label', 'Switch to ' + other + ' theme');
    }
    if (persist) {
      try {
        localStorage.setItem('cp_theme', cleanMode);
      } catch (e) {
        // Ignore storage restrictions in private/file contexts
      }
    }
  }

  let savedTheme = null;
  try {
    savedTheme = localStorage.getItem('cp_theme');
  } catch (e) {
    savedTheme = null;
  }
  applyThemeMode(savedTheme === 'light' ? 'light' : 'dark', false);

  themeSwitchBtns.forEach(function (btn) {
    btn.addEventListener('click', function () {
      const targetMode = btn.getAttribute('data-set-theme');
      applyThemeMode(targetMode, true);
    });
  });

  if (themeBtn) {
    themeBtn.addEventListener('click', function () {
      const current = root.getAttribute('data-theme') === 'light' ? 'light' : 'dark';
      applyThemeMode(current === 'light' ? 'dark' : 'light', true);
    });
  }

  /* ------------------------------------------------------------------------
     2. Mobile & Tablet Navigation Drawer (<= 1140px)
     ------------------------------------------------------------------------ */
  const mobileToggle = document.getElementById('mobile-nav-toggle');
  const navMenu = document.getElementById('primary-nav');

  function closeMobileMenu() {
    if (!navMenu || !mobileToggle) return;
    navMenu.classList.remove('is-open');
    mobileToggle.setAttribute('aria-expanded', 'false');
  }

  if (mobileToggle && navMenu) {
    mobileToggle.addEventListener('click', function () {
      const isOpen = navMenu.classList.toggle('is-open');
      mobileToggle.setAttribute('aria-expanded', String(isOpen));
    });

    navMenu.querySelectorAll('a').forEach(function (link) {
      link.addEventListener('click', closeMobileMenu);
    });

    document.addEventListener('click', function (e) {
      if (!navMenu.classList.contains('is-open')) return;
      if (!navMenu.contains(e.target) && !mobileToggle.contains(e.target)) {
        closeMobileMenu();
      }
    });

    window.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && navMenu.classList.contains('is-open')) {
        closeMobileMenu();
      }
    });

    window.addEventListener('resize', function () {
      if (window.innerWidth > 1140 && navMenu.classList.contains('is-open')) {
        closeMobileMenu();
      }
    }, { passive: true });
  }

  /* ------------------------------------------------------------------------
     3. Scroll-Driven Telemetry, 3D Portfolio Perspective & Timeline Beam
     ------------------------------------------------------------------------ */
  const header = document.querySelector('.site-header');
  const depthReadout = document.getElementById('scroll-depth-readout');
  const portfolioStages = Array.from(document.querySelectorAll('.portfolio-stage'));
  const timelineEl = document.querySelector('.timeline');
  const sections = Array.from(document.querySelectorAll('section[id]'));
  const navAnchors = Array.from(document.querySelectorAll('.nav-links a[href*="#"]'));

  let ticking = false;

  function updateScrollDynamics() {
    const scrollY = window.scrollY || window.pageYOffset;
    const maxScroll = Math.max(1, document.documentElement.scrollHeight - window.innerHeight);
    const progress = Math.min(1, Math.max(0, scrollY / maxScroll));

    root.style.setProperty('--scroll-progress', progress.toFixed(4));

    if (depthReadout) {
      const pct = String(Math.round(progress * 100)).padStart(2, '0');
      depthReadout.textContent = 'DEPTH // ' + pct + '%';
    }

    if (header) {
      header.classList.toggle('is-scrolled', scrollY > 36);
    }

    // 3D Scroll-linked Portfolio Stage perspective leveling (independent per flagship stage)
    if (portfolioStages.length && !prefersReducedMotion && window.innerWidth > 768) {
      const viewportH = window.innerHeight;
      portfolioStages.forEach(function (stage) {
        const rect = stage.getBoundingClientRect();
        // Progress reaches 1 when top of stage reaches ~28% from top of viewport
        const raw = (viewportH - rect.top) / (viewportH * 0.72);
        const clamped = Math.min(1, Math.max(0, raw));
        const tilt = ((1 - clamped) * 14).toFixed(2) + 'deg';
        const scale = (0.93 + clamped * 0.07).toFixed(3);
        stage.style.setProperty('--portfolio-tilt', tilt);
        stage.style.setProperty('--portfolio-scale', scale);
      });
    }

    // Scroll-linked Fiber-Optic Timeline Beam
    if (timelineEl) {
      const tRect = timelineEl.getBoundingClientRect();
      const viewMid = window.innerHeight * 0.68;
      const fillRatio = Math.min(1, Math.max(0, (viewMid - tRect.top) / Math.max(1, tRect.height)));
      root.style.setProperty('--timeline-fill', (fillRatio * 100).toFixed(1) + '%');
    }

    // Active Section Scroll-Spy
    let activeId = '';
    const spyOffset = scrollY + window.innerHeight * 0.34;
    for (let i = 0; i < sections.length; i++) {
      if (sections[i].offsetTop <= spyOffset) {
        activeId = sections[i].id;
      }
    }
    if (activeId) {
      navAnchors.forEach(function (a) {
        const href = a.getAttribute('href') || '';
        const hash = href.includes('#') ? href.split('#')[1] : '';
        a.classList.toggle('is-active', hash === activeId);
      });
    }

    ticking = false;
  }

  window.addEventListener('scroll', function () {
    if (!ticking) {
      window.requestAnimationFrame(updateScrollDynamics);
      ticking = true;
    }
  }, { passive: true });

  window.addEventListener('resize', updateScrollDynamics, { passive: true });
  updateScrollDynamics();

  /* ------------------------------------------------------------------------
     4. IntersectionObserver Staggered Reveals & Metric Counters
     ------------------------------------------------------------------------ */
  const revealEls = document.querySelectorAll('[data-reveal]');
  const counterEls = document.querySelectorAll('[data-count-to]');

  function animateCounter(el) {
    if (el.dataset.counted === 'true') return;
    el.dataset.counted = 'true';

    const target = parseFloat(el.getAttribute('data-count-to') || '0');
    const prefix = el.getAttribute('data-prefix') || '';
    const suffix = el.getAttribute('data-suffix') || '';

    if (prefersReducedMotion) {
      el.textContent = prefix + target + suffix;
      return;
    }

    const duration = 1300;
    const start = performance.now();

    function step(now) {
      const elapsed = Math.min(1, (now - start) / duration);
      const eased = 1 - Math.pow(1 - elapsed, 3);
      const val = Math.round(target * eased);
      el.textContent = prefix + val + suffix;
      if (elapsed < 1) {
        requestAnimationFrame(step);
      } else {
        el.textContent = prefix + target + suffix;
      }
    }
    requestAnimationFrame(step);
  }

  if ('IntersectionObserver' in window) {
    const revealObserver = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          const delay = entry.target.getAttribute('data-delay');
          if (delay) {
            entry.target.style.transitionDelay = delay + 'ms';
          }
          entry.target.classList.add('is-visible');
          revealObserver.unobserve(entry.target);
        }
      });
    }, { threshold: 0.14, rootMargin: '0px 0px -40px 0px' });

    revealEls.forEach(function (el) {
      revealObserver.observe(el);
    });

    const counterObserver = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          animateCounter(entry.target);
          counterObserver.unobserve(entry.target);
        }
      });
    }, { threshold: 0.4 });

    counterEls.forEach(function (el) {
      counterObserver.observe(el);
    });
  } else {
    revealEls.forEach(function (el) { el.classList.add('is-visible'); });
    counterEls.forEach(animateCounter);
  }

  /* ------------------------------------------------------------------------
     5. Cursor Spotlight & Subtle 3D HUD Tilt
     ------------------------------------------------------------------------ */
  const spotlightCards = document.querySelectorAll('.spotlight-card');
  spotlightCards.forEach(function (card) {
    card.addEventListener('mousemove', function (e) {
      const rect = card.getBoundingClientRect();
      card.style.setProperty('--mouse-x', (e.clientX - rect.left) + 'px');
      card.style.setProperty('--mouse-y', (e.clientY - rect.top) + 'px');
    });
  });

  const hudCard = document.getElementById('hero-hud-card');
  if (hudCard && !prefersReducedMotion) {
    hudCard.addEventListener('mousemove', function (e) {
      const rect = hudCard.getBoundingClientRect();
      const relX = (e.clientX - rect.left) / rect.width - 0.5;
      const relY = (e.clientY - rect.top) / rect.height - 0.5;
      hudCard.style.transform =
        'perspective(900px) rotateY(' + (relX * 8).toFixed(2) + 'deg) rotateX(' + (-relY * 8).toFixed(2) + 'deg)';
    });
    hudCard.addEventListener('mouseleave', function () {
      hudCard.style.transform = 'perspective(900px) rotateY(0deg) rotateX(0deg)';
    });
  }

  /* ------------------------------------------------------------------------
     6. Hero Role Typewriter Cycling
     ------------------------------------------------------------------------ */
  const roleTarget = document.getElementById('typewriter-role');
  const roles = (window.CP_CONFIG && Array.isArray(window.CP_CONFIG.roles) && window.CP_CONFIG.roles.length)
    ? window.CP_CONFIG.roles
    : [
        'Senior Software QA & Automation Engineer',
        'Python · Selenium · Pytest · API Testing · SQL',
        'Regulated Healthcare & Gaming Software QA',
        'IT Operations & Custom WordPress Developer'
      ];

  if (roleTarget && !prefersReducedMotion) {
    let roleIdx = 0;
    let charIdx = roles[0].length;
    let deleting = false;

    function tickRole() {
      const currentWord = roles[roleIdx];
      if (!deleting) {
        charIdx++;
        roleTarget.textContent = currentWord.slice(0, charIdx);
        if (charIdx >= currentWord.length) {
          deleting = true;
          setTimeout(tickRole, 2200);
          return;
        }
        setTimeout(tickRole, 48);
      } else {
        charIdx--;
        roleTarget.textContent = currentWord.slice(0, charIdx);
        if (charIdx <= 0) {
          deleting = false;
          roleIdx = (roleIdx + 1) % roles.length;
          setTimeout(tickRole, 260);
          return;
        }
        setTimeout(tickRole, 26);
      }
    }
    setTimeout(function () {
      deleting = true;
      tickRole();
    }, 2400);
  }

  /* ------------------------------------------------------------------------
     7. Interactive Bio Terminal Tabs
     ------------------------------------------------------------------------ */
  const termTabs = document.querySelectorAll('.terminal-tab');
  const termCmd = document.getElementById('terminal-cmd-text');
  const termOut = document.getElementById('terminal-output-text');

  const terminalPayloads = {
    whoami: {
      cmd: 'whoami --profile --json',
      out:
        '{\n' +
        '  "name": "Christopher Peña",\n' +
        '  "title": "Senior QA Engineer | IT & Web Consultant",\n' +
        '  "location": "Las Vegas, NV (Remote US / Hybrid / On-Site)",\n' +
        '  "experience": "10+ yrs QA (6+ yrs Medical-Device, 2 yrs Gaming, HIPAA IT)",\n' +
        '  "leadership": "Led & mentored team of 6 QA engineers",\n' +
        '  "work_auth": "US Citizen — No sponsorship required"\n' +
        '}'
    },
    stack: {
      cmd: 'stack --inspect --verified',
      out:
        '▸ Automation:    Python, Selenium (70%+ suites automated), Pytest, Cypress, Playwright\n' +
        '▸ API & Data:    Postman REST APIs, JSON, SQL (Oracle, MySQL), OAuth / SAML / SSO\n' +
        '▸ CI/CD & Ops:   GitHub Actions, Jenkins, Jira, Linux, VM Parallel Test Labs, VPN/NMS\n' +
        '▸ Web & CMS:     Custom WordPress Themes, PHP, HTML/CSS/JS, Technical SEO & Audits\n' +
        '▸ Regulated QA:  FDA Medical Hearing-Device, Casino/Gaming, HIPAA Healthcare IT'
    },
    certs: {
      cmd: 'certs --list --verify --id COMP001023023608',
      out:
        '✓ CompTIA IT Operations Specialist (CIOS) [Issued Oct 16, 2026]\n' +
        '✓ CompTIA Network+ Certified (N10-009)    [Valid thru Oct 16, 2029]\n' +
        '✓ CompTIA A+ Certified (220-1201 / 1202)  [Valid thru Oct 16, 2029]\n' +
        '⟳ In Progress (Asher College): AWS CCP, AWS SAA, CCNA, Security+, Linux+\n' +
        '🎓 B.S. in Computer Science — Computer Systems Specialist Inc.'
    },
    links: {
      cmd: 'network --verify-endpoints',
      out:
        '[EMAIL]   pena.christopher@gmail.com | [TEL] 630-825-5043\n' +
        '[200 OK]  Portfolio 1 → https://qualityoflifehospicenv.com/\n' +
        '[200 OK]  Portfolio 2 → https://neptunesdomain.com/ (Client: Afhor Blake)\n' +
        '[200 OK]  Portfolio 3 → https://christopherpena.ink/FortuneRoyale/ (Three.js 3D)\n' +
        '[200 OK]  Portfolio 4 → https://christopherpena.ink/DivineToastt/ (Culinary & REST Booking)\n' +
        '[PROFILE] LinkedIn    → https://www.linkedin.com/in/pena-christopher/\n' +
        '[CODE]    GitHub      → https://github.com/chrp101'
    }
  };

  termTabs.forEach(function (tab) {
    tab.addEventListener('click', function () {
      const key = tab.getAttribute('data-term-tab');
      const payload = terminalPayloads[key];
      if (!payload || !termCmd || !termOut) return;

      termTabs.forEach(function (t) { t.classList.remove('is-active'); });
      tab.classList.add('is-active');
      termCmd.textContent = payload.cmd;
      termOut.textContent = payload.out;
    });
  });

  /* ------------------------------------------------------------------------
     8. Portfolio Case Study Tabs & Category Filter
     ------------------------------------------------------------------------ */
  const caseTabs = document.querySelectorAll('.case-tab');

  caseTabs.forEach(function (btn) {
    btn.addEventListener('click', function () {
      const targetId = btn.getAttribute('data-case-target');
      const scope = btn.closest('.showcase-info') || document;
      scope.querySelectorAll('.case-tab').forEach(function (b) {
        b.classList.remove('is-active');
      });
      scope.querySelectorAll('.case-panel').forEach(function (p) {
        p.classList.toggle('is-active', p.id === targetId);
      });
      btn.classList.add('is-active');
    });
  });

  const filterPills = document.querySelectorAll('.filter-pill');
  const projectCards = document.querySelectorAll('.project-card[data-category]');

  filterPills.forEach(function (pill) {
    pill.addEventListener('click', function () {
      const filter = pill.getAttribute('data-filter');
      filterPills.forEach(function (p) { p.classList.remove('is-active'); });
      pill.classList.add('is-active');

      projectCards.forEach(function (card) {
        const cat = card.getAttribute('data-category');
        const match = filter === 'all' || cat === filter;
        card.classList.toggle('is-hidden', !match);
      });
    });
  });

  /* ------------------------------------------------------------------------
     9. Contact Form Handler (WordPress AJAX + Static Preview Fallback)
     ------------------------------------------------------------------------ */
  const contactForm = document.getElementById('cp-contact-form');
  const formStatus = document.getElementById('cp-form-status');

  if (contactForm && formStatus) {
    contactForm.addEventListener('submit', function (e) {
      e.preventDefault();
      const formData = new FormData(contactForm);
      const name = String(formData.get('name') || '').trim();
      const email = String(formData.get('email') || '').trim();
      const message = String(formData.get('message') || '').trim();

      if (!name || !email || !message) {
        formStatus.textContent = '⚠ Please complete all required transmission fields.';
        return;
      }

      if (window.CP_WP && window.CP_WP.ajaxUrl) {
        formStatus.textContent = '⟳ Transmitting message securely via WordPress...';
        formData.append('action', 'cp_send_message');
        formData.append('nonce', window.CP_WP.nonce || '');

        fetch(window.CP_WP.ajaxUrl, {
          method: 'POST',
          body: formData
        })
          .then(function (res) { return res.json(); })
          .then(function (res) {
            if (res && res.success) {
              formStatus.textContent = '✓ Message transmitted. Thank you, ' + name + '!';
              contactForm.reset();
            } else {
              formStatus.textContent = '⚠ Could not send via server mail — please connect directly via LinkedIn.';
            }
          })
          .catch(function () {
            formStatus.textContent = '⚠ Network error — please connect directly on LinkedIn.';
          });
      } else {
        const targetEmail = contactForm.getAttribute('data-recipient') || '';
        if (targetEmail) {
          const subject = encodeURIComponent('Portfolio Inquiry from ' + name);
          const body = encodeURIComponent('Name: ' + name + '\nEmail: ' + email + '\n\n' + message);
          window.location.href = 'mailto:' + targetEmail + '?subject=' + subject + '&body=' + body;
        }
        formStatus.textContent =
          '✓ Transmission queued for ' + name + '. Connect directly on LinkedIn for fastest response!';
        contactForm.reset();
      }
    });
  }

  /* ------------------------------------------------------------------------
     10. Interactive Neural Mesh Canvas (Hero Backdrop)
     ------------------------------------------------------------------------ */
  const canvas = document.getElementById('neural-canvas');
  if (canvas && canvas.getContext && !prefersReducedMotion) {
    const ctx = canvas.getContext('2d');
    let width = 0;
    let height = 0;
    let particles = [];
    const mouse = { x: -1000, y: -1000 };

    function resizeCanvas() {
      const parent = canvas.parentElement;
      width = canvas.width = parent ? parent.clientWidth : window.innerWidth;
      height = canvas.height = parent ? parent.clientHeight : window.innerHeight;
      const count = Math.min(58, Math.max(24, Math.floor((width * height) / 26000)));
      particles = [];
      for (let i = 0; i < count; i++) {
        particles.push({
          x: Math.random() * width,
          y: Math.random() * height,
          vx: (Math.random() - 0.5) * 0.45,
          vy: (Math.random() - 0.5) * 0.45,
          r: Math.random() * 1.8 + 0.9
        });
      }
    }

    window.addEventListener('mousemove', function (e) {
      const rect = canvas.getBoundingClientRect();
      mouse.x = e.clientX - rect.left;
      mouse.y = e.clientY - rect.top;
    }, { passive: true });

    window.addEventListener('resize', resizeCanvas, { passive: true });
    resizeCanvas();

    function renderCanvas() {
      ctx.clearRect(0, 0, width, height);
      const isLight = root.getAttribute('data-theme') === 'light';
      const dotColor = isLight ? 'rgba(2, 132, 199, 0.45)' : 'rgba(0, 240, 255, 0.55)';
      const lineBase = isLight ? '2, 132, 199' : '56, 189, 248';

      for (let i = 0; i < particles.length; i++) {
        const p = particles[i];
        p.x += p.vx;
        p.y += p.vy;

        if (p.x < 0 || p.x > width) p.vx *= -1;
        if (p.y < 0 || p.y > height) p.vy *= -1;

        ctx.beginPath();
        ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
        ctx.fillStyle = dotColor;
        ctx.fill();

        for (let j = i + 1; j < particles.length; j++) {
          const q = particles[j];
          const dx = p.x - q.x;
          const dy = p.y - q.y;
          const dist = Math.sqrt(dx * dx + dy * dy);
          if (dist < 145) {
            const alpha = ((1 - dist / 145) * 0.22).toFixed(3);
            ctx.beginPath();
            ctx.moveTo(p.x, p.y);
            ctx.lineTo(q.x, q.y);
            ctx.strokeStyle = 'rgba(' + lineBase + ', ' + alpha + ')';
            ctx.lineWidth = 1;
            ctx.stroke();
          }
        }

        const mdx = p.x - mouse.x;
        const mdy = p.y - mouse.y;
        const mDist = Math.sqrt(mdx * mdx + mdy * mdy);
        if (mDist < 170) {
          const mAlpha = ((1 - mDist / 170) * 0.35).toFixed(3);
          ctx.beginPath();
          ctx.moveTo(p.x, p.y);
          ctx.lineTo(mouse.x, mouse.y);
          ctx.strokeStyle = 'rgba(' + lineBase + ', ' + mAlpha + ')';
          ctx.lineWidth = 1;
          ctx.stroke();
        }
      }
      requestAnimationFrame(renderCanvas);
    }
    requestAnimationFrame(renderCanvas);
  }

  /* ------------------------------------------------------------------------
     11. Fullscreen Certificate & Resume Document Lightbox Modal
     ------------------------------------------------------------------------ */
  const lightbox = document.getElementById('cp-lightbox');
  const lightboxImg = document.getElementById('cp-lightbox-img');
  const lightboxTitle = document.getElementById('cp-lightbox-title');
  const lightboxPdf = document.getElementById('cp-lightbox-pdf');
  const lightboxClose = document.getElementById('cp-lightbox-close');

  function openLightbox(imgSrc, titleText, pdfHref) {
    if (!lightbox || !lightboxImg) return;
    lightboxImg.src = imgSrc;
    lightboxImg.alt = titleText || 'Credential Document Preview';
    if (lightboxTitle) {
      lightboxTitle.textContent = titleText || 'Official Document Preview';
    }
    if (lightboxPdf) {
      if (pdfHref) {
        lightboxPdf.href = pdfHref;
        lightboxPdf.style.display = 'inline-flex';
      } else {
        lightboxPdf.style.display = 'none';
      }
    }
    lightbox.classList.add('is-open');
    lightbox.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';
  }

  function closeLightbox() {
    if (!lightbox) return;
    lightbox.classList.remove('is-open');
    lightbox.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';
  }

  document.querySelectorAll('[data-lightbox-src]').forEach(function (trigger) {
    trigger.addEventListener('click', function (e) {
      e.preventDefault();
      const src = trigger.getAttribute('data-lightbox-src');
      const title = trigger.getAttribute('data-lightbox-title') || '';
      const pdf = trigger.getAttribute('data-lightbox-pdf') || '';
      if (src) {
        openLightbox(src, title, pdf);
      }
    });
  });

  if (lightboxClose) {
    lightboxClose.addEventListener('click', closeLightbox);
  }

  if (lightbox) {
    lightbox.addEventListener('click', function (e) {
      if (e.target === lightbox) {
        closeLightbox();
      }
    });
  }

  window.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && lightbox && lightbox.classList.contains('is-open')) {
      closeLightbox();
    }
  });
})();
