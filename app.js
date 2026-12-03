document.addEventListener('DOMContentLoaded', () => {
  // Sticky header shadow on scroll
  const header = document.getElementById('main-header');
  if (header) {
    const updateHeader = () => header.classList.toggle('scrolled', window.scrollY > 24);
    window.addEventListener('scroll', updateHeader, { passive: true });
    updateHeader();
  }

  // Accessible mobile navigation
  const mobileToggle = document.getElementById('mobile-toggle');
  const navLinks = document.getElementById('nav-links');
  if (mobileToggle && navLinks) {
    const closeNav = () => {
      navLinks.classList.remove('is-open');
      mobileToggle.classList.remove('is-open');
      mobileToggle.setAttribute('aria-expanded', 'false');
    };

    mobileToggle.addEventListener('click', () => {
      const isOpen = navLinks.classList.toggle('is-open');
      mobileToggle.classList.toggle('is-open', isOpen);
      mobileToggle.setAttribute('aria-expanded', String(isOpen));
    });

    navLinks.querySelectorAll('a').forEach(link => link.addEventListener('click', closeNav));
    document.addEventListener('keydown', event => {
      if (event.key === 'Escape' && navLinks.classList.contains('is-open')) {
        closeNav();
        mobileToggle.focus();
      }
    });
    document.addEventListener('click', event => {
      if (
        navLinks.classList.contains('is-open') &&
        header &&
        !header.contains(event.target)
      ) {
        closeNav();
      }
    });
    window.matchMedia('(min-width: 961px)').addEventListener('change', event => {
      if (event.matches) closeNav();
    });
  }

  // Hero slider controls
  const heroSlider = document.querySelector('.hero-slider');
  const slides = Array.from(document.querySelectorAll('.hero-slide'));
  const dots = Array.from(document.querySelectorAll('.hero-dot'));
  const prevSlideBtn = document.getElementById('hero-prev');
  const nextSlideBtn = document.getElementById('hero-next');
  const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  if (slides.length > 1) {
    let activeSlide = 0;
    let slideTimer = null;

    const showSlide = index => {
      activeSlide = (index + slides.length) % slides.length;
      slides.forEach((slide, i) => slide.classList.toggle('is-active', i === activeSlide));
      dots.forEach((dot, i) => dot.classList.toggle('is-active', i === activeSlide));
    };

    const startAutoplay = () => {
      if (prefersReducedMotion) return;
      clearInterval(slideTimer);
      slideTimer = setInterval(() => showSlide(activeSlide + 1), 6500);
    };

    prevSlideBtn?.addEventListener('click', () => {
      showSlide(activeSlide - 1);
      startAutoplay();
    });
    nextSlideBtn?.addEventListener('click', () => {
      showSlide(activeSlide + 1);
      startAutoplay();
    });
    dots.forEach((dot, idx) => {
      dot.addEventListener('click', () => {
        showSlide(idx);
        startAutoplay();
      });
    });

    if (heroSlider) {
      let touchStartX = 0;
      let touchStartY = 0;
      heroSlider.addEventListener('touchstart', event => {
        if (event.touches.length !== 1) return;
        touchStartX = event.touches[0].clientX;
        touchStartY = event.touches[0].clientY;
      }, { passive: true });

      heroSlider.addEventListener('touchend', event => {
        if (event.changedTouches.length !== 1) return;
        const dx = event.changedTouches[0].clientX - touchStartX;
        const dy = event.changedTouches[0].clientY - touchStartY;
        if (Math.abs(dx) > 48 && Math.abs(dx) > Math.abs(dy) * 1.4) {
          showSlide(dx < 0 ? activeSlide + 1 : activeSlide - 1);
          startAutoplay();
        }
      }, { passive: true });
    }

    startAutoplay();
  }

  // FAQ accordion
  document.querySelectorAll('.faq-question').forEach(button => {
    button.addEventListener('click', () => {
      const item = button.closest('.faq-item');
      if (!item) return;
      const willOpen = !item.classList.contains('active');

      document.querySelectorAll('.faq-item').forEach(other => {
        other.classList.remove('active');
        const otherBtn = other.querySelector('.faq-question');
        const otherIcon = other.querySelector('.faq-icon');
        if (otherBtn) otherBtn.setAttribute('aria-expanded', 'false');
        if (otherIcon) otherIcon.textContent = '+';
      });

      if (willOpen) {
        item.classList.add('active');
        button.setAttribute('aria-expanded', 'true');
        const icon = button.querySelector('.faq-icon');
        if (icon) icon.textContent = '-';
      }
    });
  });

  // MOQ estimator -> RFQ form sync
  const calcCategory = document.getElementById('calc-category');
  const calcQuantity = document.getElementById('calc-quantity');
  const customPrint = document.getElementById('custom-print');
  const customEmbroid = document.getElementById('custom-embroid');
  const customLabel = document.getElementById('custom-label');
  const estMoq = document.getElementById('est-moq');
  const btnApplyEstimate = document.getElementById('btn-apply-estimate');
  const rfqDetails = document.getElementById('rfq-details');
  const rfqCategory = document.getElementById('rfq-category');
  const rfqQuantity = document.getElementById('rfq-quantity');

  const syncEstimate = () => {
    if (!calcCategory || !calcQuantity) return;
    const quantity = Math.max(10, parseInt(calcQuantity.value, 10) || 10);
    if (estMoq) estMoq.textContent = `${quantity} pcs`;
    if (rfqCategory) rfqCategory.value = calcCategory.value;
    if (rfqQuantity) rfqQuantity.value = String(quantity);
  };

  if (calcCategory && calcQuantity) {
    [calcCategory, calcQuantity, customPrint, customEmbroid, customLabel]
      .filter(Boolean)
      .forEach(el => {
        el.addEventListener('input', syncEstimate);
        el.addEventListener('change', syncEstimate);
      });
    syncEstimate();
  }

  if (btnApplyEstimate && rfqDetails && calcCategory && calcQuantity) {
    btnApplyEstimate.addEventListener('click', () => {
      syncEstimate();
      const qty = Math.max(10, parseInt(calcQuantity.value, 10) || 10);
      const catName = calcCategory.options[calcCategory.selectedIndex].text;
      const lines = [
        'Estimate Details:',
        `- Category: ${catName}`,
        `- Quantity: ${qty} pcs`,
        `- Custom Print: ${customPrint?.checked ? 'Yes' : 'No'}`,
        `- Custom Embroidery: ${customEmbroid?.checked ? 'Yes' : 'No'}`,
        `- Custom Labels: ${customLabel?.checked ? 'Yes' : 'No'}`,
        '',
        'Please share pricing and sample timeline.'
      ];
      rfqDetails.value = lines.join('\n');
      document.getElementById('rfq-form-container')?.scrollIntoView({ behavior: 'smooth' });
    });
  }

  // Category page horizontal product scroller
  const scroller = document.getElementById('productScroller');
  const sliderPrev = document.getElementById('sliderPrev');
  const sliderNext = document.getElementById('sliderNext');
  if (scroller && sliderPrev && sliderNext) {
    const getStep = () => Math.max(200, Math.round(scroller.clientWidth * 0.75));
    sliderPrev.addEventListener('click', () => scroller.scrollBy({ left: -getStep(), behavior: 'smooth' }));
    sliderNext.addEventListener('click', () => scroller.scrollBy({ left: getStep(), behavior: 'smooth' }));
  }

  // Scroll-spy for home page anchor links
  const anchorLinks = Array.from(document.querySelectorAll('.nav-link[href^="#"]'));
  if (anchorLinks.length > 0) {
    const sections = anchorLinks
      .map(link => ({ link, target: document.querySelector(link.getAttribute('href')) }))
      .filter(item => item.target);

    const updateActiveNav = () => {
      const offset = header ? header.offsetHeight + 44 : 120;
      let current = sections[0];
      for (const item of sections) {
        if (item.target.getBoundingClientRect().top <= offset) {
          current = item;
        }
      }
      anchorLinks.forEach(link => link.classList.remove('active'));
      current?.link.classList.add('active');
    };

    window.addEventListener('scroll', updateActiveNav, { passive: true });
    updateActiveNav();
  }
});
