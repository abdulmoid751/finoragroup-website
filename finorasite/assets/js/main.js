/* Finoragroup — Main JS */

(function () {
  'use strict';

  /* ---- Sticky nav scroll class ---- */
  const header = document.getElementById('site-header');
  if (header) {
    const onScroll = () => header.classList.toggle('scrolled', window.scrollY > 60);
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
  }

  /* ---- Hero carousel content animation ---- */
  const carousel = document.getElementById('heroCarousel');
  if (carousel) {
    const activateContent = () => {
      const el = carousel.querySelector('.carousel-item.active .slide-content');
      if (el) el.classList.add('animate-in');
    };
    carousel.addEventListener('slid.bs.carousel', activateContent);
    activateContent();
  }

  /* ---- Counter animation (stats bar) ---- */
  const counters = document.querySelectorAll('.stat-number[data-count]');
  if (counters.length) {
    const animateCounter = (el) => {
      const target = parseInt(el.dataset.count, 10);
      const duration = 1800;
      const step = target / (duration / 16);
      let current = 0;
      const timer = setInterval(() => {
        current += step;
        if (current >= target) {
          el.textContent = target.toLocaleString();
          clearInterval(timer);
        } else {
          el.textContent = Math.floor(current).toLocaleString();
        }
      }, 16);
    };

    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          animateCounter(entry.target);
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.5 });

    counters.forEach(el => observer.observe(el));
  }

  /* ---- WhatsApp widget ---- */
  const waWidget  = document.getElementById('wa-widget');
  const waTooltip = document.getElementById('wa-tooltip');
  const waBtn     = document.getElementById('wa-btn');
  if (waWidget && waTooltip && waBtn) {
    waTooltip.classList.add('show');
    setTimeout(() => waTooltip.classList.remove('show'), 3000);
    const stopPulse = () => waWidget.classList.add('no-pulse');
    waBtn.addEventListener('mouseenter', stopPulse, { once: true });
    waBtn.addEventListener('click',      stopPulse, { once: true });
  }

  /* ---- Smooth anchor scroll ---- */
  document.querySelectorAll('a[href^="#"]').forEach(link => {
    link.addEventListener('click', function (e) {
      const target = document.querySelector(this.getAttribute('href'));
      if (target) {
        e.preventDefault();
        const offset = (header ? header.offsetHeight : 0) + 16;
        window.scrollTo({ top: target.getBoundingClientRect().top + window.scrollY - offset, behavior: 'smooth' });
      }
    });
  });

})();
