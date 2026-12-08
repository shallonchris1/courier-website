(function() {
  'use strict';

  if (
    !('IntersectionObserver' in window) ||
    !window.matchMedia ||
    window.matchMedia('(prefers-reduced-motion: reduce)').matches
  ) {
    return;
  }

  const groupSelector = [
    '.hero-stat-item',
    '.feature-card',
    '.how-step',
    '.cta-band',
    'footer .col-lg-4',
    '.shipment-heading',
    '.tracker-card',
    '.tracking-wrap > header',
    '.tracking-card',
    '.form-section',
    '.trust-item',
    '.help-card',
    '.login-card',
    '.page-heading',
    '.overview-shell',
    '.metric',
    '.panel',
    '.hero-panel'
  ].join(', ');
  const textSelector = 'h1, h2, h3, h4, h5, h6, p, .section-label, .hero-badge, .step-num, .trust-strip-label';
  const groups = Array.from(document.querySelectorAll(groupSelector));
  const groupSet = new Set(groups);
  const textItems = Array.from(document.querySelectorAll(textSelector)).filter(function(item) {
    return !item.closest(groupSelector);
  });
  const revealItems = groups.concat(textItems);
  const delayStep = window.matchMedia('(max-width: 575px)').matches ? 60 : 90;

  if (!revealItems.length) {
    return;
  }

  const observer = new IntersectionObserver(function(entries) {
    entries.forEach(function(entry) {
      if (entry.isIntersecting) {
        entry.target.classList.add('is-visible');
      } else {
        entry.target.classList.remove('is-visible');
      }
    });
  }, {
    threshold: 0.01,
    rootMargin: '0px 0px -2% 0px'
  });

  revealItems.forEach(function(item) {
    if (item.closest('[hidden], .d-none')) {
      return;
    }

    const parent = item.parentElement;
    if (parent) {
      const siblings = Array.from(parent.children).filter(function(sibling) {
        return groupSet.has(sibling) || textItems.includes(sibling);
      });
      let itemIndex = siblings.indexOf(item);
      if (siblings.length < 2 && parent.parentElement && parent.parentElement.children.length > 1) {
        itemIndex = Array.from(parent.parentElement.children).indexOf(parent);
      }
      item.style.setProperty('--wf-reveal-delay', Math.min(Math.max(itemIndex, 0), 5) * delayStep + 'ms');
    }

    item.classList.add('wf-reveal');
    observer.observe(item);
  });
})();
