    (function() {
      'use strict';

      // ─── Sticky Header ───────────────────────────
      const header = document.getElementById('header');
      let lastScroll = 0;

      function handleScroll() {
        const scrollY = window.scrollY;
        if (scrollY > 80) {
          header.classList.add('scrolled');
        } else {
          header.classList.remove('scrolled');
        }
        lastScroll = scrollY;
      }

      window.addEventListener('scroll', handleScroll, { passive: true });

      // ─── Mobile Menu ─────────────────────────────
      const hamburger = document.getElementById('hamburger');
      const mobileNav = document.getElementById('mobileNav');
      const mobileLinks = mobileNav.querySelectorAll('a');

      hamburger.addEventListener('click', function() {
        hamburger.classList.toggle('active');
        mobileNav.classList.toggle('open');
        document.body.style.overflow = mobileNav.classList.contains('open') ? 'hidden' : '';
      });

      mobileLinks.forEach(function(link) {
        link.addEventListener('click', function() {
          hamburger.classList.remove('active');
          mobileNav.classList.remove('open');
          document.body.style.overflow = '';
        });
      });

      // ─── Smooth Scroll ───────────────────────────
      document.querySelectorAll('a[href^="#"]').forEach(function(anchor) {
        anchor.addEventListener('click', function(e) {
          e.preventDefault();
          const targetId = this.getAttribute('href');
          const target = document.querySelector(targetId);
          if (target) {
            const headerHeight = header.offsetHeight;
            const targetPosition = target.getBoundingClientRect().top + window.scrollY - headerHeight;
            window.scrollTo({
              top: targetPosition,
              behavior: 'smooth'
            });
          }
        });
      });

      // ─── Scroll Reveal ───────────────────────────
      const revealElements = document.querySelectorAll('.reveal');
      const revealObserverOptions = {
        root: null,
        rootMargin: '0px 0px -60px 0px',
        threshold: 0.1
      };

      const revealObserver = new IntersectionObserver(function(entries) {
        entries.forEach(function(entry) {
          if (entry.isIntersecting) {
            entry.target.classList.add('revealed');
            revealObserver.unobserve(entry.target);
          }
        });
      }, revealObserverOptions);

      revealElements.forEach(function(el) {
        revealObserver.observe(el);
      });

      // ─── Counter Animation ───────────────────────
      const statNumbers = document.querySelectorAll('.stat-number[data-target]');
      let countersAnimated = false;

      const counterObserver = new IntersectionObserver(function(entries) {
        entries.forEach(function(entry) {
          if (entry.isIntersecting && !countersAnimated) {
            countersAnimated = true;
            animateCounters();
            counterObserver.unobserve(entry.target);
          }
        });
      }, { threshold: 0.3 });

      if (statNumbers.length > 0) {
        counterObserver.observe(statNumbers[0].closest('.stats-grid'));
      }

      function animateCounters() {
        statNumbers.forEach(function(counter) {
          const target = parseInt(counter.getAttribute('data-target'));
          const duration = 2000;
          const startTime = performance.now();

          function updateCounter(currentTime) {
            const elapsed = currentTime - startTime;
            const progress = Math.min(elapsed / duration, 1);
            // Ease out cubic
            const easeProgress = 1 - Math.pow(1 - progress, 3);
            const current = Math.floor(easeProgress * target);

            // Format the display
            if (target >= 100) {
              counter.textContent = current + (target === 100 ? '%' : '+');
            } else {
              counter.textContent = current + '+';
            }

            if (progress < 1) {
              requestAnimationFrame(updateCounter);
            } else {
              if (target === 100) {
                counter.textContent = '100%';
              } else if (target === 24) {
                counter.textContent = '24h';
              } else {
                counter.textContent = target + '+';
              }
            }
          }

          requestAnimationFrame(updateCounter);
        });
      }

      // ─── Gallery Filters ─────────────────────────
      const filterBtns = document.querySelectorAll('.filter-btn');
      const galleryItems = document.querySelectorAll('.gallery-item');

      filterBtns.forEach(function(btn) {
        btn.addEventListener('click', function() {
          filterBtns.forEach(function(b) { b.classList.remove('active'); });
          btn.classList.add('active');

          var filter = btn.getAttribute('data-filter');

          galleryItems.forEach(function(item, i) {
            var match = filter === 'vse' || item.getAttribute('data-category') === filter;
            if (match) {
              item.style.display = '';
              requestAnimationFrame(function() {
                requestAnimationFrame(function() {
                  item.style.opacity = '1';
                  item.style.transform = 'scale(1)';
                  item.style.pointerEvents = 'auto';
                });
              });
            } else {
              item.style.opacity = '0';
              item.style.transform = 'scale(0.95)';
              item.style.pointerEvents = 'none';
              setTimeout(function() {
                if (item.style.opacity === '0') {
                  item.style.display = 'none';
                }
              }, 400);
            }
          });
        });
      });

      // ─── Contact Form (AJAX — no page reload) ────
      var contactForm = document.getElementById('contactForm');
      if (contactForm) {
        contactForm.addEventListener('submit', function (e) {
          e.preventDefault();
          var btn = contactForm.querySelector('button[type="submit"]');
          var original = btn ? btn.innerHTML : '';
          if (btn) { btn.disabled = true; btn.innerHTML = 'Pošiljanje…'; }

          var data = new FormData(contactForm);
          data.append('ajax', '1');

          // NB: use getAttribute — the hidden field name="action" clobbers form.action
          fetch(contactForm.getAttribute('action'), {
            method: 'POST',
            body: data,
            credentials: 'same-origin',
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
          })
            .then(function (r) { return r.json().catch(function () { return { success: false }; }); })
            .then(function (res) {
              var ok = !!(res && res.success);
              var msg = (res && res.data && res.data.message) ? res.data.message : '';
              showContactNotice(ok, msg);
              if (ok) { contactForm.reset(); }
            })
            .catch(function () { showContactNotice(false, ''); })
            .then(function () { if (btn) { btn.disabled = false; btn.innerHTML = original; } });
        });
      }

      function showContactNotice(ok, msg) {
        var card = document.querySelector('.contact-form-card');
        if (!card) return;
        var note = card.querySelector('.contact-notice');
        if (!note) {
          note = document.createElement('p');
          note.className = 'contact-notice';
          card.insertBefore(note, card.firstChild);
        }
        note.textContent = msg || (ok
          ? 'Hvala! Vaše sporočilo je bilo poslano. Odgovorili vam bomo v najkrajšem možnem času.'
          : 'Pri pošiljanju je prišlo do napake. Preverite polja in poskusite znova.');
        note.style.cssText = ok
          ? 'background:rgba(64,201,176,0.15);border:1px solid var(--accent);color:#0F2440;padding:14px 18px;border-radius:var(--radius);margin-bottom:20px;'
          : 'background:rgba(237,60,13,0.1);border:1px solid #ed3c0d;color:#ed3c0d;padding:14px 18px;border-radius:var(--radius);margin-bottom:20px;';
        note.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
      }

      // ─── Hero video pause/play toggle ────────────
      const heroVideo = document.querySelector('.hero-video');
      const heroToggle = document.getElementById('heroVideoToggle');
      if (heroVideo && heroToggle) {
        heroToggle.addEventListener('click', function () {
          if (heroVideo.paused) {
            heroVideo.play();
            heroToggle.classList.remove('is-paused');
            heroToggle.setAttribute('aria-label', 'Zaustavi video');
          } else {
            heroVideo.pause();
            heroToggle.classList.add('is-paused');
            heroToggle.setAttribute('aria-label', 'Predvajaj video');
          }
        });
      }

      // ─── Gallery lightbox ────────────────────────
      const lightbox = document.getElementById('lightbox');
      if (lightbox) {
        const lbImg = document.getElementById('lbImg');
        const lbCaption = document.getElementById('lbCaption');
        const lbCounter = document.getElementById('lbCounter');
        const allItems = Array.prototype.slice.call(galleryItems);
        let lbList = [];
        let lbIndex = 0;

        function lbRender() {
          const item = lbList[lbIndex];
          if (!item) return;
          const img = item.querySelector('img');
          const cap = item.querySelector('.gallery-overlay-content p');
          lbImg.setAttribute('src', img.getAttribute('src'));
          lbImg.setAttribute('alt', img.getAttribute('alt') || '');
          lbCaption.textContent = cap ? cap.textContent : '';
          lbCounter.textContent = (lbIndex + 1) + ' / ' + lbList.length;
        }

        function lbOpen(item) {
          // Navigate only within currently-visible (filtered) items
          lbList = allItems.filter(function (el) { return el.style.display !== 'none'; });
          lbIndex = lbList.indexOf(item);
          if (lbIndex < 0) { lbList = allItems; lbIndex = allItems.indexOf(item); }
          lbRender();
          lightbox.classList.add('is-open');
          lightbox.setAttribute('aria-hidden', 'false');
          document.body.style.overflow = 'hidden';
        }

        function lbClose() {
          if (document.activeElement && lightbox.contains(document.activeElement)) {
            document.activeElement.blur();
          }
          lightbox.classList.remove('is-open');
          lightbox.setAttribute('aria-hidden', 'true');
          document.body.style.overflow = '';
        }

        function lbStep(dir) {
          if (!lbList.length) return;
          lbIndex = (lbIndex + dir + lbList.length) % lbList.length;
          lbRender();
        }

        allItems.forEach(function (item) {
          item.addEventListener('click', function () { lbOpen(item); });
        });
        document.getElementById('lbClose').addEventListener('click', lbClose);
        document.getElementById('lbPrev').addEventListener('click', function () { lbStep(-1); });
        document.getElementById('lbNext').addEventListener('click', function () { lbStep(1); });
        lightbox.addEventListener('click', function (e) { if (e.target === lightbox) lbClose(); });
        document.addEventListener('keydown', function (e) {
          if (!lightbox.classList.contains('is-open')) return;
          if (e.key === 'Escape') lbClose();
          else if (e.key === 'ArrowLeft') lbStep(-1);
          else if (e.key === 'ArrowRight') lbStep(1);
        });
      }

    })();
