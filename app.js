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

  // MOQ estimator <-> Quote Selection Box <-> Direct WhatsApp
  const WHATSAPP_NUMBER = '923480074374';
  const calcCategory = document.getElementById('calc-category');
  const calcQuantity = document.getElementById('calc-quantity');
  const customCheckboxes = Array.from(document.querySelectorAll('[data-custom-label]'));
  const moqChips = Array.from(document.querySelectorAll('.moq-chip[data-qty]'));
  const estMoq = document.getElementById('est-moq');
  const btnApplyEstimate = document.getElementById('btn-apply-estimate');
  const btnEstimatorWhatsapp = document.getElementById('btn-estimator-whatsapp');
  const rfqForm = document.getElementById('rfq-form');
  const rfqDetails = document.getElementById('rfq-details');
  const rfqCategory = document.getElementById('rfq-category');
  const rfqQuantity = document.getElementById('rfq-quantity');
  const rfqName = document.getElementById('rfq-name');
  const rfqEmail = document.getElementById('rfq-email');
  const rfqPhone = document.getElementById('rfq-phone');
  const quoteSelectionBadge = document.getElementById('quote-selection-badge');
  const quoteSelectionTags = document.getElementById('quote-selection-tags');
  const rfqWhatsappStatus = document.getElementById('rfq-whatsapp-status');

  const getSelectedCustomizations = () =>
    customCheckboxes.filter(cb => cb.checked).map(cb => cb.dataset.customLabel);

  const getCategoryLabel = () => {
    const select = rfqCategory || calcCategory;
    if (!select) return 'Custom Apparel';
    return select.options[select.selectedIndex]?.text || select.value;
  };

  const getQuantity = () => {
    const raw = rfqQuantity?.value || calcQuantity?.value || '30';
    return Math.max(10, parseInt(raw, 10) || 10);
  };

  const buildWhatsAppUrl = includeContact => {
    const qty = getQuantity();
    const categoryLabel = getCategoryLabel();
    const customs = getSelectedCustomizations();
    const lines = [
      'Hello Hassh Wears, I would like to request a quote:',
      '',
      '*Quote Selection*',
      `- Category: ${categoryLabel}`,
      `- Quantity: ${qty} pcs`,
      `- Customizations: ${customs.length ? customs.join(', ') : 'None specified'}`,
    ];

    if (includeContact) {
      const name = rfqName?.value.trim() || '';
      const email = rfqEmail?.value.trim() || '';
      const phone = rfqPhone?.value.trim() || '';
      const details = rfqDetails?.value.trim() || '';
      lines.push(
        '',
        '*Contact & Project Specs*',
        `- Name: ${name}`,
        `- Email: ${email}`,
        `- Phone / WhatsApp: ${phone || 'Not provided'}`,
        `- Details: ${details}`
      );
    }

    return `https://wa.me/${WHATSAPP_NUMBER}?text=${encodeURIComponent(lines.join('\n'))}`;
  };

  const renderQuoteState = source => {
    const rawVal = source === 'rfq' ? rfqQuantity?.value : calcQuantity?.value;
    const qty = Math.max(10, parseInt(rawVal || '30', 10) || 10);
    const catVal = (source === 'rfq' ? rfqCategory?.value : calcCategory?.value) || 'streetwear';

    if (calcCategory && calcCategory.value !== catVal) calcCategory.value = catVal;
    if (rfqCategory && rfqCategory.value !== catVal) rfqCategory.value = catVal;
    if (calcQuantity && source !== 'calc') calcQuantity.value = String(qty);
    if (rfqQuantity && source !== 'rfq') rfqQuantity.value = String(qty);

    if (estMoq) estMoq.textContent = `${qty} pcs`;
    if (quoteSelectionBadge) quoteSelectionBadge.textContent = `${qty} pcs`;

    moqChips.forEach(chip => {
      chip.classList.toggle('is-active', Number(chip.dataset.qty) === qty);
    });

    if (quoteSelectionTags) {
      const customs = getSelectedCustomizations();
      quoteSelectionTags.innerHTML = '';
      if (customs.length === 0) {
        const emptyTag = document.createElement('span');
        emptyTag.className = 'quote-tag quote-tag--muted';
        emptyTag.textContent = 'No customizations selected';
        quoteSelectionTags.appendChild(emptyTag);
      } else {
        customs.forEach(label => {
          const tag = document.createElement('span');
          tag.className = 'quote-tag';
          tag.textContent = label;
          quoteSelectionTags.appendChild(tag);
        });
      }
    }

    if (btnEstimatorWhatsapp) {
      btnEstimatorWhatsapp.href = buildWhatsAppUrl(false);
    }
  };

  if (calcCategory || rfqCategory) {
    calcCategory?.addEventListener('change', () => renderQuoteState('calc'));
    calcQuantity?.addEventListener('input', () => renderQuoteState('calc'));
    calcQuantity?.addEventListener('change', () => renderQuoteState('calc'));

    rfqCategory?.addEventListener('change', () => renderQuoteState('rfq'));
    rfqQuantity?.addEventListener('input', () => renderQuoteState('rfq'));
    rfqQuantity?.addEventListener('change', () => renderQuoteState('rfq'));

    customCheckboxes.forEach(cb => cb.addEventListener('change', () => renderQuoteState('calc')));

    moqChips.forEach(chip => {
      chip.addEventListener('click', () => {
        if (calcQuantity) calcQuantity.value = chip.dataset.qty || '30';
        if (rfqQuantity) rfqQuantity.value = chip.dataset.qty || '30';
        renderQuoteState('calc');
      });
    });

    // Pre-select category from URL query (?category=fightwear)
    const params = new URLSearchParams(window.location.search);
    const urlCat = params.get('category');
    if (urlCat && rfqCategory && Array.from(rfqCategory.options).some(opt => opt.value === urlCat)) {
      rfqCategory.value = urlCat;
      if (calcCategory) calcCategory.value = urlCat;
    }

    renderQuoteState('calc');
  }

  if (btnApplyEstimate && rfqDetails) {
    btnApplyEstimate.addEventListener('click', () => {
      renderQuoteState('calc');
      const qty = getQuantity();
      const catName = getCategoryLabel();
      const customs = getSelectedCustomizations();
      const lines = [
        'Estimate Details:',
        `- Category: ${catName}`,
        `- Quantity: ${qty} pcs`,
        `- Customizations: ${customs.length ? customs.join(', ') : 'None specified'}`,
        '',
        'Please share pricing and sample timeline.'
      ];
      rfqDetails.value = lines.join('\n');
      document.getElementById('rfq-form-container')?.scrollIntoView({ behavior: 'smooth' });
      rfqName?.focus();
    });
  }

  // Pre-fill Quote Selection Box from hero / service inquiry links
  const serviceCheckboxMap = {
    print: document.getElementById('custom-print'),
    embroidery: document.getElementById('custom-embroid'),
    sublimation: document.getElementById('custom-sublimation'),
    label: document.getElementById('custom-label'),
    patterns: document.getElementById('custom-patterns'),
    packaging: document.getElementById('custom-packaging'),
  };

  document.querySelectorAll('[data-quote-category], [data-quote-service]').forEach(trigger => {
    trigger.addEventListener('click', () => {
      const cat = trigger.getAttribute('data-quote-category');
      const qty = trigger.getAttribute('data-quote-qty');
      const service = trigger.getAttribute('data-quote-service');

      if (cat && rfqCategory && Array.from(rfqCategory.options).some(opt => opt.value === cat)) {
        rfqCategory.value = cat;
      }
      if (qty && rfqQuantity) {
        rfqQuantity.value = qty;
      }
      if (service && serviceCheckboxMap[service]) {
        serviceCheckboxMap[service].checked = true;
      }
      renderQuoteState('rfq');
    });
  });

  // Route every filled quote form submission directly to WhatsApp
  if (rfqForm) {
    rfqForm.addEventListener('submit', event => {
      event.preventDefault();
      if (!rfqForm.reportValidity()) return;

      renderQuoteState('rfq');
      const waUrl = buildWhatsAppUrl(true);

      // Keep server-side RFQ log in background without blocking WhatsApp redirect
      fetch(rfqForm.action || 'rfq', {
        method: 'POST',
        body: new FormData(rfqForm),
        keepalive: true,
      }).catch(() => { });

      const opened = window.open(waUrl, '_blank', 'noopener,noreferrer');
      if (!opened) {
        window.location.href = waUrl;
      }

      if (rfqWhatsappStatus) {
        rfqWhatsappStatus.hidden = false;
        rfqWhatsappStatus.innerHTML = '';
        const text = document.createTextNode('Your quote details are ready on WhatsApp. ');
        const link = document.createElement('a');
        link.href = waUrl;
        link.target = '_blank';
        link.rel = 'noopener noreferrer';
        link.textContent = 'Open WhatsApp chat now →';
        rfqWhatsappStatus.append(text, link);
      }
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

  // Full-site Google Translate language switcher
  const langSelect = document.getElementById('site-lang-select');
  if (langSelect) {
    const pageLang = (document.documentElement.lang || 'en').split('-')[0].toLowerCase();

    const getCookieLang = () => {
      const m = document.cookie.match(/(?:^|;\s*)googtrans=([^;]+)/);
      if (!m) return pageLang;
      const parts = decodeURIComponent(m[1]).split('/');
      return parts[2] || pageLang;
    };

    const setGoogTransCookie = targetLang => {
      const val = targetLang === pageLang ? '' : `/${pageLang}/${targetLang}`;
      const expires = targetLang === pageLang ? 'Expires=Thu, 01 Jan 1970 00:00:00 GMT;' : '';
      document.cookie = `googtrans=${val}; ${expires} path=/; SameSite=Lax`;
      const host = window.location.hostname;
      if (host && host.includes('.')) {
        document.cookie = `googtrans=${val}; ${expires} path=/; domain=.${host.replace(/^www\./, '')}; SameSite=Lax`;
      }
    };

    const applyTranslation = targetLang => {
      const combo = document.querySelector('#google_translate_element select.goog-te-combo');
      if (combo) {
        combo.value = targetLang === pageLang ? '' : targetLang;
        combo.dispatchEvent(new Event('change'));
        return true;
      }
      return false;
    };

    const savedLang = getCookieLang();
    if (Array.from(langSelect.options).some(opt => opt.value === savedLang)) {
      langSelect.value = savedLang;
    }

    window.googleTranslateElementInit = () => {
      if (window.google?.translate?.TranslateElement) {
        new window.google.translate.TranslateElement(
          { pageLanguage: pageLang, autoDisplay: false },
          'google_translate_element'
        );
        const currentTarget = langSelect.value;
        if (currentTarget && currentTarget !== pageLang) {
          setTimeout(() => applyTranslation(currentTarget), 250);
        }
      }
    };

    const gtScript = document.createElement('script');
    gtScript.src = 'https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit';
    gtScript.async = true;
    document.body.appendChild(gtScript);

    langSelect.addEventListener('change', () => {
      const targetLang = langSelect.value;
      setGoogTransCookie(targetLang);
      if (targetLang === pageLang) {
        window.location.reload();
        return;
      }
      if (!applyTranslation(targetLang)) {
        window.location.reload();
      }
    });
  }
});
