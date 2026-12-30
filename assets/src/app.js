/**
 * Vela storefront interactions — progressive enhancement only.
 * Every feature works without JavaScript; this layer adds drawers, AJAX cart
 * updates, accessible tabs/slider, and live announcements.
 */
(function () {
  'use strict';

  var data = window.velaData || {};
  var i18n = data.i18n || {};
  var $ = window.jQuery;
  var doc = document;

  /* ----------------------------------------------------------------------- *
   * Utilities
   * ----------------------------------------------------------------------- */
  function qs(sel, ctx) { return (ctx || doc).querySelector(sel); }
  function qsa(sel, ctx) { return Array.prototype.slice.call((ctx || doc).querySelectorAll(sel)); }
  function on(el, ev, sel, fn) {
    el.addEventListener(ev, function (e) {
      var t = e.target.closest ? e.target.closest(sel) : null;
      if (t && el.contains(t)) { fn.call(t, e, t); }
    });
  }
  function announce(msg) {
    var live = qs('#vela-live');
    if (!live || !msg) { return; }
    live.textContent = '';
    window.setTimeout(function () { live.textContent = msg; }, 60);
  }
  function wcAjax(endpoint) {
    return (data.wcAjaxUrl || '/?wc-ajax=%%endpoint%%').replace('%%endpoint%%', endpoint);
  }
  function post(url, body) {
    return fetch(url, {
      method: 'POST',
      credentials: 'same-origin',
      headers: { 'X-Requested-With': 'XMLHttpRequest' },
      body: body
    }).then(function (r) {
      return r.json().catch(function () { return { success: false }; }).then(function (json) {
        if (!r.ok && json && json.success !== false) { json.success = false; }
        return json;
      });
    });
  }
  function formatPrice(amount) {
    var c = data.currency;
    if (!c) { return String(amount); }
    var fixed = Number(amount).toFixed(c.decimals);
    var parts = fixed.split('.');
    parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, c.thousand);
    var num = parts.join(c.decimal);
    return c.format.replace('%1$s', c.symbol).replace('%2$s', num);
  }
  /** Hand fragments to WooCommerce so badges, drawer and session storage stay in sync. */
  function applyFragments(res, eventName, $button) {
    if (!res || !res.fragments) { return; }
    if ($) {
      $(doc.body).trigger(eventName || 'removed_from_cart', [res.fragments, res.cart_hash, $button || $()]);
    } else {
      Object.keys(res.fragments).forEach(function (sel) {
        qsa(sel).forEach(function (el) { el.outerHTML = res.fragments[sel]; });
      });
    }
  }

  /* ----------------------------------------------------------------------- *
   * Drawers (cart + mobile nav): dialog semantics, focus trap, Esc, inert page
   * ----------------------------------------------------------------------- */
  var activeDrawer = null;
  var lastTrigger = null;
  var FOCUSABLE = 'a[href],button:not([disabled]),input:not([disabled]):not([type="hidden"]),select:not([disabled]),textarea:not([disabled]),[tabindex]:not([tabindex="-1"])';

  function setInert(state) {
    qsa('body > .min-h-screen').forEach(function (el) {
      if (state) { el.setAttribute('inert', ''); el.setAttribute('aria-hidden', 'true'); }
      else { el.removeAttribute('inert'); el.removeAttribute('aria-hidden'); }
    });
  }
  function openDrawer(id, trigger) {
    var el = doc.getElementById(id);
    if (!el) { return false; }
    if (activeDrawer && activeDrawer !== el) { closeDrawer(true); }
    lastTrigger = trigger || doc.activeElement;
    el.hidden = false;
    // Force layout so the transition runs.
    void el.offsetWidth;
    el.classList.add('is-open');
    doc.documentElement.classList.add('vela-locked');
    setInert(true);
    activeDrawer = el;
    qsa('[aria-controls="' + id + '"][aria-expanded]').forEach(function (b) { b.setAttribute('aria-expanded', 'true'); });
    var focusTarget = qs('[data-vela-close]:not(.v-drawer__scrim)', el) || qs(FOCUSABLE, el);
    window.setTimeout(function () { if (focusTarget) { focusTarget.focus(); } }, 50);
    return true;
  }
  function closeDrawer(immediate) {
    var el = activeDrawer;
    if (!el) { return; }
    activeDrawer = null;
    el.classList.remove('is-open');
    el.classList.add('is-closing');
    qsa('[aria-controls="' + el.id + '"][aria-expanded]').forEach(function (b) { b.setAttribute('aria-expanded', 'false'); });
    setInert(false);
    doc.documentElement.classList.remove('vela-locked');
    window.setTimeout(function () { el.hidden = true; el.classList.remove('is-closing'); }, immediate ? 0 : 160);
    if (lastTrigger && lastTrigger.focus && !immediate) { lastTrigger.focus(); }
  }
  on(doc, 'click', '[data-vela-open]', function (e, el) {
    var id = el.getAttribute('data-vela-open');
    if (id === 'vela-cart-drawer' && (data.isCheckout || data.isCart)) { return; } // Follow the link.
    if (openDrawer(id, el)) { e.preventDefault(); }
  });
  on(doc, 'click', '[data-vela-close]', function (e) { e.preventDefault(); closeDrawer(); });
  doc.addEventListener('keydown', function (e) {
    if (!activeDrawer) { return; }
    if (e.key === 'Escape') { e.preventDefault(); closeDrawer(); return; }
    if (e.key !== 'Tab') { return; }
    var items = qsa(FOCUSABLE, activeDrawer).filter(function (n) { return n.offsetParent !== null; });
    if (!items.length) { return; }
    var first = items[0];
    var last = items[items.length - 1];
    if (e.shiftKey && doc.activeElement === first) { e.preventDefault(); last.focus(); }
    else if (!e.shiftKey && doc.activeElement === last) { e.preventDefault(); first.focus(); }
  });

  /* ----------------------------------------------------------------------- *
   * Cart: open drawer after AJAX add; line quantity steppers; remove buttons
   * ----------------------------------------------------------------------- */
  if ($) {
    $(doc.body).on('added_to_cart', function (e, fragments, hash, $button) {
      announce(i18n.added);
      if (!data.isCheckout && !data.isCart) { openDrawer('vela-cart-drawer', $button && $button[0]); }
      if (data.isCheckout) { $(doc.body).trigger('update_checkout'); }
    });
    $(doc.body).on('removed_from_cart', function () {
      if (data.isCheckout) { $(doc.body).trigger('update_checkout'); }
    });
  }

  function updateLine(key, qty, wrap) {
    if (wrap) { wrap.classList.add('is-busy'); }
    announce(i18n.updating);
    var body = new FormData();
    body.append('security', data.nonce);
    body.append('key', key);
    body.append('qty', String(qty));
    return post(wcAjax('vela_update_qty'), body).then(function (res) {
      if (wrap) { wrap.classList.remove('is-busy'); }
      if (!res || res.success === false || !res.fragments) {
        announce((res && res.data && res.data.message) || i18n.error);
        return;
      }
      applyFragments(res, 'removed_from_cart');
      if (data.isCart && qty === 0) { window.location.reload(); }
    }).catch(function () {
      if (wrap) { wrap.classList.remove('is-busy'); }
      announce(i18n.error);
    });
  }
  on(doc, 'click', '[data-vela-qty] [data-step]', function (e, btn) {
    e.preventDefault();
    var wrap = btn.closest('[data-vela-qty]');
    var valueEl = qs('.v-stepper__value', wrap);
    var current = parseInt(valueEl ? valueEl.textContent : '1', 10) || 1;
    var max = parseInt(wrap.getAttribute('data-max'), 10);
    var next = Math.max(0, current + parseInt(btn.getAttribute('data-step'), 10));
    if (max > 0 && next > max) { return; }
    if (valueEl) { valueEl.textContent = String(next); }
    updateLine(wrap.getAttribute('data-vela-qty'), next, wrap);
  });
  on(doc, 'click', '[data-vela-remove]', function (e, btn) {
    e.preventDefault();
    updateLine(btn.getAttribute('data-vela-remove'), 0, btn.closest('li'));
  });

  /* ----------------------------------------------------------------------- *
   * Product page: quantity stepper, live price on button, AJAX add to cart
   * ----------------------------------------------------------------------- */
  on(doc, 'click', '[data-vela-stepper] [data-step]', function (e, btn) {
    e.preventDefault();
    var input = qs('input.qty', btn.closest('[data-vela-stepper]'));
    if (!input) { return; }
    var step = parseFloat(input.getAttribute('step')) || 1;
    var min = input.getAttribute('min') !== '' ? parseFloat(input.getAttribute('min')) : 0;
    var max = input.getAttribute('max') ? parseFloat(input.getAttribute('max')) : Infinity;
    var val = (parseFloat(input.value) || 0) + step * parseInt(btn.getAttribute('data-step'), 10);
    input.value = String(Math.min(max, Math.max(isNaN(min) ? 0 : min, val)));
    input.dispatchEvent(new Event('change', { bubbles: true }));
    if ($) { $(input).trigger('change'); }
  });

  function refreshButtonTotal(form) {
    var btn = qs('.single_add_to_cart_button', form);
    var out = btn && qs('[data-vela-atc-total]', btn);
    if (!out) { return; }
    var unit = parseFloat(form.getAttribute('data-unit-price') || btn.getAttribute('data-unit-price'));
    var qtyEl = qs('input.qty', form);
    var qty = qtyEl ? parseFloat(qtyEl.value) || 1 : 1;
    out.textContent = isNaN(unit) ? '' : '— ' + formatPrice(unit * qty);
  }
  qsa('form[data-vela-atc]').forEach(function (form) {
    form.addEventListener('change', function (e) { if (e.target.matches('input.qty')) { refreshButtonTotal(form); } });
    form.addEventListener('input', function (e) { if (e.target.matches('input.qty')) { refreshButtonTotal(form); } });

    form.addEventListener('submit', function (e) {
      var btn = qs('.single_add_to_cart_button', form);
      if (!btn || btn.classList.contains('disabled') || !window.fetch || !window.FormData) { return; }
      var variationInput = qs('input.variation_id', form);
      if (variationInput && !(parseInt(variationInput.value, 10) > 0)) { return; }
      if (qs('input[type="file"]', form)) { return; } // Let file uploads post normally.
      e.preventDefault();
      var body = new FormData(form);
      // Send the id as product_id: an "add-to-cart" field would also trigger WooCommerce's
      // own form handler on this request and add the item twice.
      var pid = body.get('product_id') || body.get('add-to-cart') || btn.value;
      body.delete('add-to-cart');
      body.set('product_id', pid);
      body.append('security', data.nonce);
      btn.classList.add('loading');
      btn.setAttribute('aria-busy', 'true');
      post(wcAjax('vela_add_to_cart'), body).then(function (res) {
        btn.classList.remove('loading');
        btn.removeAttribute('aria-busy');
        if (!res || res.success === false || !res.fragments) {
          var msg = (res && res.data && res.data.message) || i18n.error;
          announce(msg);
          var wrapper = qs('.woocommerce-notices-wrapper');
          if (wrapper) {
            wrapper.innerHTML = '<ul class="woocommerce-error" role="alert"><li></li></ul>';
            wrapper.querySelector('li').textContent = msg;
            wrapper.scrollIntoView({ behavior: 'smooth', block: 'center' });
          }
          return;
        }
        applyFragments(res, 'added_to_cart', $ ? $(btn) : null);
      }).catch(function () {
        btn.classList.remove('loading');
        btn.removeAttribute('aria-busy');
        form.submit(); // Fall back to a normal post.
      });
    });
  });

  /* Variation swatches ⇄ native selects */
  if ($) {
    $('form.variations_form').each(function () {
      var $form = $(this);
      var form = this;
      function syncFromSelects() {
        qsa('[data-vela-swatches]', form).forEach(function (group) {
          var select = qs('select', group);
          if (!select) { return; }
          var available = {};
          qsa('option', select).forEach(function (o) { if (o.value && !o.disabled) { available[o.value] = true; } });
          qsa('input[type="radio"]', group).forEach(function (r) {
            r.disabled = !available[r.value];
            r.checked = select.value === r.value;
          });
          var checked = qs('input[type="radio"]:checked', group);
          var label = qs('[data-vela-swatch-label]', group);
          if (label) { label.textContent = checked ? checked.getAttribute('data-name') : ''; }
        });
      }
      $form.on('change', '[data-vela-swatches] input[type="radio"]', function () {
        var group = this.closest('[data-vela-swatches]');
        var select = qs('select', group);
        if (select) { $(select).val(this.value).trigger('change'); }
        var label = qs('[data-vela-swatch-label]', group);
        if (label) { label.textContent = this.getAttribute('data-name'); }
      });
      $form.on('woocommerce_update_variation_values reset_data', function () { window.setTimeout(syncFromSelects, 0); });
      $form.on('found_variation', function (ev, variation) {
        form.setAttribute('data-unit-price', variation.display_price);
        refreshButtonTotal(form);
        var priceEl = qs('[data-vela-price]');
        if (priceEl && variation.price_html) { priceEl.innerHTML = '<span class="v-price font-display text-headline-md tabular-nums">' + variation.price_html + '</span>'; }
      });
      $form.on('reset_data', function () {
        form.removeAttribute('data-unit-price');
        refreshButtonTotal(form);
      });
      syncFromSelects();
    });
  }

  /* Gallery thumbnails */
  on(doc, 'click', '[data-vela-thumb]', function (e, btn) {
    var gallery = btn.closest('[data-vela-gallery]');
    var main = gallery && qs('[data-vela-main], .wp-post-image', gallery);
    if (!main) { return; }
    main.src = btn.getAttribute('data-src');
    if (btn.getAttribute('data-srcset')) { main.srcset = btn.getAttribute('data-srcset'); } else { main.removeAttribute('srcset'); }
    main.alt = btn.getAttribute('data-alt') || main.alt;
    qsa('[data-vela-thumb]', gallery).forEach(function (b) {
      var active = b === btn;
      b.classList.toggle('is-active', active);
      b.setAttribute('aria-pressed', active ? 'true' : 'false');
    });
  });

  /* ----------------------------------------------------------------------- *
   * ARIA tabs (product details) — arrows / Home / End, hash deep-links
   * ----------------------------------------------------------------------- */
  function activateTab(tab, focus) {
    var list = tab.closest('[role="tablist"]');
    var tabs = qsa('[role="tab"]', list);
    tabs.forEach(function (t) {
      var sel = t === tab;
      t.setAttribute('aria-selected', sel ? 'true' : 'false');
      t.setAttribute('tabindex', sel ? '0' : '-1');
      t.classList.toggle('is-active', sel);
      var panel = doc.getElementById(t.getAttribute('aria-controls'));
      if (panel) { panel.hidden = !sel; }
    });
    if (focus) { tab.focus(); }
  }
  qsa('[data-vela-tabs] [role="tablist"]').forEach(function (list) {
    list.addEventListener('click', function (e) {
      var tab = e.target.closest('[role="tab"]');
      if (tab) { activateTab(tab, false); }
    });
    list.addEventListener('keydown', function (e) {
      var tabs = qsa('[role="tab"]', list);
      var i = tabs.indexOf(doc.activeElement);
      if (i < 0) { return; }
      var next = null;
      if (e.key === 'ArrowRight') { next = tabs[(i + 1) % tabs.length]; }
      if (e.key === 'ArrowLeft') { next = tabs[(i - 1 + tabs.length) % tabs.length]; }
      if (e.key === 'Home') { next = tabs[0]; }
      if (e.key === 'End') { next = tabs[tabs.length - 1]; }
      if (next) { e.preventDefault(); activateTab(next, true); }
    });
  });
  function openReviews(scroll) {
    var tab = doc.getElementById('tab-title-reviews');
    if (!tab) { return; }
    activateTab(tab, false);
    if (scroll) { tab.scrollIntoView({ behavior: 'smooth', block: 'start' }); }
  }
  if (/#(reviews|comment-|tab-reviews)/.test(window.location.hash)) { openReviews(false); }
  on(doc, 'click', '[data-vela-tab-link]', function (e) { e.preventDefault(); openReviews(true); });

  /* Auth: Sign In / Create Account tabs */
  qsa('[data-vela-auth]').forEach(function (root) {
    var title = qs('[data-vela-auth-title]', root);
    var tabs = qsa('[data-vela-auth-tab]', root);
    function select(tab, focus) {
      tabs.forEach(function (t) {
        var sel = t === tab;
        t.setAttribute('aria-selected', sel ? 'true' : 'false');
        t.setAttribute('tabindex', sel ? '0' : '-1');
        var panel = doc.getElementById(t.getAttribute('aria-controls'));
        if (panel) { panel.hidden = !sel; }
      });
      if (title) { title.textContent = title.getAttribute('data-' + tab.getAttribute('data-vela-auth-tab')); }
      if (focus) { tab.focus(); }
    }
    tabs.forEach(function (t) {
      t.addEventListener('click', function () { select(t, false); });
      t.addEventListener('keydown', function (e) {
        if (e.key === 'ArrowRight' || e.key === 'ArrowLeft') {
          e.preventDefault();
          select(tabs[(tabs.indexOf(t) + 1) % tabs.length], true);
        }
      });
    });
  });
  on(doc, 'click', '[data-vela-reveal]', function (e, btn) {
    var input = doc.getElementById(btn.getAttribute('data-vela-reveal'));
    if (!input) { return; }
    var show = input.type === 'password';
    input.type = show ? 'text' : 'password';
    btn.setAttribute('aria-pressed', show ? 'true' : 'false');
  });

  /* ----------------------------------------------------------------------- *
   * Home: hero slider (manual only), trending filter, countdown, copy code
   * ----------------------------------------------------------------------- */
  qsa('[data-vela-slider]').forEach(function (root) {
    var slides = qsa('.hero-slide', root);
    var dots = qsa('[data-vela-slide-dot]', root);
    var index = 0;
    if (slides.length < 2) { return; }
    function go(n, userAction) {
      index = (n + slides.length) % slides.length;
      slides.forEach(function (s, i) { s.hidden = i !== index; });
      dots.forEach(function (d, i) {
        var active = i === index;
        d.setAttribute('aria-current', active ? 'true' : 'false');
        d.classList.toggle('w-7', active);
        d.classList.toggle('vela-grad-cta', active);
        d.classList.toggle('w-2', !active);
        d.classList.toggle('bg-light-outline-variant', !active);
      });
      if (userAction && i18n.slide) { announce(i18n.slide.replace('%1$s', index + 1).replace('%2$s', slides.length)); }
    }
    var prev = qs('[data-vela-slide-prev]', root);
    var next = qs('[data-vela-slide-next]', root);
    if (prev) { prev.addEventListener('click', function () { go(index - 1, true); }); }
    if (next) { next.addEventListener('click', function () { go(index + 1, true); }); }
    dots.forEach(function (d) { d.addEventListener('click', function () { go(parseInt(d.getAttribute('data-vela-slide-dot'), 10), true); }); });
    root.addEventListener('keydown', function (e) {
      if (e.target.closest('input,textarea,select')) { return; }
      if (e.key === 'ArrowRight') { go(index + 1, true); }
      if (e.key === 'ArrowLeft') { go(index - 1, true); }
    });
    // Swipe on touch devices.
    var startX = null;
    root.addEventListener('touchstart', function (e) { startX = e.touches[0].clientX; }, { passive: true });
    root.addEventListener('touchend', function (e) {
      if (startX === null) { return; }
      var dx = e.changedTouches[0].clientX - startX;
      if (Math.abs(dx) > 50) { go(index + (dx < 0 ? 1 : -1), true); }
      startX = null;
    }, { passive: true });
  });

  qsa('[data-vela-filter-grid]').forEach(function (root) {
    var pills = qs('[data-vela-filter-pills]', root);
    var items = qsa('[data-vela-filter-items] > li', root);
    var status = qs('[data-vela-filter-status]', root);
    if (!pills) { return; }
    pills.hidden = false;
    pills.addEventListener('click', function (e) {
      var btn = e.target.closest('[data-filter]');
      if (!btn) { return; }
      var f = btn.getAttribute('data-filter');
      qsa('[data-filter]', pills).forEach(function (b) {
        var active = b === btn;
        b.setAttribute('aria-pressed', active ? 'true' : 'false');
        b.classList.toggle('is-active', active);
      });
      var shown = 0;
      items.forEach(function (li) {
        var match = f === 'all' || (' ' + li.getAttribute('data-categories') + ' ').indexOf(' ' + f + ' ') > -1;
        li.hidden = !match;
        if (match) { shown++; }
      });
      if (status) { status.textContent = shown + ' / ' + items.length; }
    });
  });

  qsa('[data-vela-countdown]').forEach(function (el) {
    var end = parseInt(el.getAttribute('data-vela-countdown'), 10) * 1000;
    var label = el.textContent.trim();
    function pad(n) { return (n < 10 ? '0' : '') + n; }
    function tick() {
      var left = Math.max(0, end - Date.now());
      if (!left) { el.textContent = label; return; }
      var s = Math.floor(left / 1000);
      var d = Math.floor(s / 86400);
      var h = Math.floor((s % 86400) / 3600);
      var m = Math.floor((s % 3600) / 60);
      el.textContent = 'Ends in ' + (d ? d + 'd : ' : '') + pad(h) + 'h : ' + pad(m) + 'm : ' + pad(s % 60) + 's';
      window.setTimeout(tick, 1000);
    }
    el.setAttribute('aria-label', label);
    el.setAttribute('role', 'timer');
    tick();
  });

  on(doc, 'click', '[data-vela-copy]', function (e, btn) {
    var code = btn.getAttribute('data-vela-copy');
    if (!navigator.clipboard) { return; }
    navigator.clipboard.writeText(code).then(function () { announce(btn.getAttribute('data-copied') + ' ' + code); });
  });

  /* ----------------------------------------------------------------------- *
   * Live search suggestions (ARIA 1.2 combobox). Needs the Vela Store Setup
   * plugin's smart search endpoint; without it the form submits as usual.
   * ----------------------------------------------------------------------- */
  (function () {
    var cfg = data.search;
    if (!cfg || !cfg.endpoint || !window.fetch) { return; }
    var t = cfg.i18n || {};
    var cache = {};
    function esc(s) {
      return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) {
        return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
      });
    }
    function fmt(str, v) { return String(str || '').replace('%s', v).replace('%d', v); }

    qsa('[data-vela-search]').forEach(function (input, n) {
      var form = input.closest('form');
      if (!form) { return; }
      var listId = (input.id || 'vela-search-' + n) + '-listbox';
      var panel = doc.createElement('div');
      panel.id = listId;
      panel.className = 'v-suggest';
      panel.setAttribute('role', 'listbox');
      panel.setAttribute('aria-label', input.getAttribute('placeholder') || 'Search suggestions');
      panel.hidden = true;
      form.appendChild(panel);
      input.setAttribute('role', 'combobox');
      input.setAttribute('aria-autocomplete', 'list');
      input.setAttribute('aria-expanded', 'false');
      input.setAttribute('aria-controls', listId);

      var timer = null;
      var ctrl = null;
      var active = -1;
      var lastQuery = '';

      function options() { return qsa('[role="option"]', panel); }
      function close() {
        panel.hidden = true;
        input.setAttribute('aria-expanded', 'false');
        input.removeAttribute('aria-activedescendant');
        active = -1;
      }
      function setActive(i) {
        var opts = options();
        if (!opts.length) { return; }
        active = (i + opts.length) % opts.length;
        opts.forEach(function (o, k) { o.setAttribute('aria-selected', k === active ? 'true' : 'false'); });
        input.setAttribute('aria-activedescendant', opts[active].id);
        opts[active].scrollIntoView({ block: 'nearest' });
      }
      function render(res) {
        var html = '';
        var k = 0;
        var oid = function () { return listId + '-o' + (k++); };
        if (res.corrected) {
          html += '<p class="v-suggest__note">' + esc(fmt(t.didYouMean, res.corrected)) + '</p>';
        }
        if (res.categories && res.categories.length) {
          html += '<div role="group" aria-labelledby="' + listId + '-g1"><p class="v-suggest__label" id="' + listId + '-g1">' + esc(t.departments) + '</p><div class="v-suggest__chips">';
          res.categories.forEach(function (c) {
            html += '<div role="option" id="' + oid() + '" class="v-suggest__chip" data-href="' + esc(c.url) + '" aria-selected="false">' + esc(c.name) + ' <span>' + esc(fmt(t.items, c.count)) + '</span></div>';
          });
          html += '</div></div>';
        }
        if (res.products && res.products.length) {
          html += '<div role="group" aria-labelledby="' + listId + '-g2"><p class="v-suggest__label" id="' + listId + '-g2">' + esc(t.products) + '</p>';
          res.products.forEach(function (p) {
            html += '<div role="option" id="' + oid() + '" class="v-suggest__item" data-href="' + esc(p.url) + '" aria-selected="false">' +
              '<img src="' + esc(p.image) + '" alt="" width="44" height="44" loading="lazy" decoding="async">' +
              '<span class="v-suggest__text"><span class="v-suggest__name">' + esc(p.name) + '</span>' +
              '<span class="v-suggest__meta">' + esc(p.category || '') + (p.inStock ? '' : ' · ' + esc(t.outOfStock)) + '</span></span>' +
              '<span class="v-suggest__price">' + esc(p.price) + (p.regular ? '<s>' + esc(p.regular) + '</s>' : '') + '</span></div>';
          });
          html += '</div>';
        }
        if (!html || (!res.products.length && !res.categories.length)) {
          html += '<p class="v-suggest__note">' + esc(t.none) + '</p>';
        }
        if (res.total > 0) {
          html += '<div role="option" id="' + oid() + '" class="v-suggest__all" data-href="' + esc(res.allUrl) + '" aria-selected="false">' + esc(fmt(t.seeAll, res.corrected || res.query)) + '</div>';
        }
        panel.innerHTML = html;
        panel.hidden = false;
        input.setAttribute('aria-expanded', 'true');
        active = -1;
        input.removeAttribute('aria-activedescendant');
        var count = options().length;
        announce(count ? fmt(t.count, count) : t.none);
      }
      function lookup() {
        var q = input.value.trim();
        if (q.length < 2) { close(); lastQuery = ''; return; }
        if (q === lastQuery && !panel.hidden) { return; }
        lastQuery = q;
        if (cache[q]) { render(cache[q]); return; }
        if (ctrl) { ctrl.abort(); }
        ctrl = window.AbortController ? new AbortController() : null;
        fetch(cfg.endpoint + (cfg.endpoint.indexOf('?') > -1 ? '&' : '?') + 'q=' + encodeURIComponent(q), { credentials: 'same-origin', signal: ctrl ? ctrl.signal : undefined })
          .then(function (r) { return r.json(); })
          .then(function (res) {
            if (!res || typeof res !== 'object' || !('products' in res)) { return; }
            cache[q] = res;
            if (input.value.trim() === q && doc.activeElement === input) { render(res); }
          })
          .catch(function () {});
      }
      function go(opt) {
        var href = opt && opt.getAttribute('data-href');
        if (href) { window.location.href = href; }
      }

      input.addEventListener('input', function () {
        window.clearTimeout(timer);
        timer = window.setTimeout(lookup, 160);
      });
      input.addEventListener('focus', function () { if (input.value.trim().length >= 2) { lookup(); } });
      input.addEventListener('keydown', function (e) {
        if (e.key === 'ArrowDown') { e.preventDefault(); if (panel.hidden) { lookup(); } else { setActive(active + 1); } }
        else if (e.key === 'ArrowUp') { if (!panel.hidden) { e.preventDefault(); setActive(active - 1); } }
        else if (e.key === 'Escape') { if (!panel.hidden) { e.preventDefault(); e.stopPropagation(); close(); } }
        else if (e.key === 'Enter' && active > -1 && !panel.hidden) { e.preventDefault(); go(options()[active]); }
      });
      // mousedown keeps focus in the field so the click lands before blur closes the panel.
      panel.addEventListener('mousedown', function (e) { e.preventDefault(); });
      panel.addEventListener('click', function (e) { go(e.target.closest('[role="option"]')); });
      input.addEventListener('blur', function () { window.setTimeout(close, 120); });
    });
  })();

  /* ----------------------------------------------------------------------- *
   * Catalog filters, toggles, search shortcut
   * ----------------------------------------------------------------------- */
  qsa('form[data-vela-autosubmit]').forEach(function (form) {
    qsa('[data-vela-noscript]', form).forEach(function (b) { b.hidden = true; });
    form.addEventListener('change', function () { form.submit(); });
  });
  /* Language / currency menus (disclosure: button + list of links). */
  function closeMenus(except) {
    qsa('[data-vela-menu]').forEach(function (m) {
      if (m === except) { return; }
      var b = qs('button[aria-expanded]', m);
      var p = b && doc.getElementById(b.getAttribute('aria-controls'));
      if (b && p && !p.hidden) { b.setAttribute('aria-expanded', 'false'); p.hidden = true; }
    });
  }
  on(doc, 'click', '[data-vela-menu] > button[aria-controls]', function (e, btn) {
    var menu = btn.parentNode;
    var panel = doc.getElementById(btn.getAttribute('aria-controls'));
    if (!panel) { return; }
    var open = panel.hidden;
    closeMenus(menu);
    panel.hidden = !open;
    btn.setAttribute('aria-expanded', open ? 'true' : 'false');
    if (open) { var first = qs('a[aria-current="true"]', panel) || qs('a', panel); if (first) { first.focus(); } }
  });
  doc.addEventListener('click', function (e) { if (!e.target.closest || !e.target.closest('[data-vela-menu]')) { closeMenus(null); } });
  doc.addEventListener('keydown', function (e) {
    if (e.key !== 'Escape') { return; }
    var menu = e.target.closest && e.target.closest('[data-vela-menu]');
    if (!menu) { return; }
    var btn = qs('button[aria-controls]', menu);
    var panel = btn && doc.getElementById(btn.getAttribute('aria-controls'));
    if (panel && !panel.hidden) { closeMenus(null); btn.focus(); }
  });
  doc.addEventListener('focusout', function (e) {
    var menu = e.target.closest && e.target.closest('[data-vela-menu]');
    if (menu && e.relatedTarget && !menu.contains(e.relatedTarget)) { closeMenus(null); }
  });

  on(doc, 'click', '[data-vela-toggle]', function (e, btn) {
    var target = doc.getElementById(btn.getAttribute('data-vela-toggle'));
    if (!target) { return; }
    var open = btn.getAttribute('aria-expanded') !== 'true';
    btn.setAttribute('aria-expanded', open ? 'true' : 'false');
    target.classList.toggle('hidden', !open);
  });
  doc.addEventListener('keydown', function (e) {
    if (e.key !== '/' || e.metaKey || e.ctrlKey || e.altKey) { return; }
    if (e.target.closest('input,textarea,select,[contenteditable="true"]')) { return; }
    var field = qsa('[data-vela-search]').filter(function (n) { return n.offsetParent !== null; })[0];
    if (field) { e.preventDefault(); field.focus(); }
  });

  /* ----------------------------------------------------------------------- *
   * Checkout: promo code without a nested form
   * ----------------------------------------------------------------------- */
  qsa('[data-vela-coupon]').forEach(function (box) {
    var input = qs('[data-vela-coupon-input]', box);
    var btn = qs('[data-vela-coupon-apply]', box);
    function apply() {
      var code = (input.value || '').trim();
      if (!code) { announce(i18n.couponEmpty); input.focus(); return; }
      if (!window.wc_checkout_params || !$) { return; }
      btn.classList.add('loading');
      $.post(window.wc_checkout_params.wc_ajax_url.toString().replace('%%endpoint%%', 'apply_coupon'), {
        security: window.wc_checkout_params.apply_coupon_nonce,
        coupon_code: code,
        billing_email: $('form.checkout').find('input[name="billing_email"]').val()
      }).done(function (html) {
        $('.woocommerce-error, .woocommerce-message, .woocommerce-info').not('.woocommerce-form-login-toggle .woocommerce-info').remove();
        var $wrapper = $('.woocommerce-notices-wrapper').first();
        $wrapper.html(html);
        announce($('<div>').html(html).text().trim());
        $(doc.body).trigger('applied_coupon_in_checkout', [code]);
        $(doc.body).trigger('update_checkout', { update_shipping_method: false });
        input.value = '';
      }).always(function () { btn.classList.remove('loading'); });
    }
    btn.addEventListener('click', apply);
    input.addEventListener('keydown', function (e) { if (e.key === 'Enter') { e.preventDefault(); apply(); } });
  });

  /* ----------------------------------------------------------------------- *
   * Checkout: place-order label follows the payment method ("Pay $X" for
   * cards, "Confirm Order" for bank transfer…). WooCommerce resets the button
   * with .text(), which drops the icon, so rebuild it after each change.
   * ----------------------------------------------------------------------- */
  (function () {
    var first = doc.getElementById('place_order');
    if (!first || !$) { return; }
    var icon = first.querySelector('svg') ? first.querySelector('svg').outerHTML : '';
    function sync() {
      // Look the button up each time: gateways may swap the element.
      var btn = doc.getElementById('place_order');
      if (!btn) { return; }
      var r = qs('input[name="payment_method"]:checked');
      var label = (r && r.getAttribute('data-vela-button')) || btn.getAttribute('data-value') || btn.textContent;
      if (btn.querySelector('svg') && btn.textContent.trim() === label) { return; }
      btn.innerHTML = icon + '<span></span>';
      btn.lastChild.textContent = label;
      btn.value = label;
      btn.setAttribute('data-value', label);
    }
    /* Gate: keep the button inactive until required fields + terms are done.
       aria-disabled (not disabled) so it stays focusable and can explain why. */
    var form = qs('form.checkout');
    var emailRe = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    function labelOf(row, f) {
      var l = row.querySelector('label');
      return ((l && l.textContent) || f.getAttribute('aria-label') || f.name || '').replace(/\*|\(optional\)/gi, '').replace(/\s+/g, ' ').trim();
    }
    function missing() {
      var out = [];
      if (!form) { return out; }
      qsa('.validate-required', form).forEach(function (row) {
        if (row.closest('.vela-terms') || row.offsetParent === null) { return; }
        var f = row.querySelector('input:not([type="hidden"]), select, textarea');
        if (!f || f.disabled) { return; }
        var ok = f.type === 'checkbox' ? f.checked : (f.type === 'radio' ? !!row.querySelector('input:checked') : String(f.value || '').trim() !== '');
        if (ok && (row.classList.contains('validate-email') || f.type === 'email')) { ok = emailRe.test(f.value.trim()); }
        if (!ok) { out.push({ el: f, row: row, label: labelOf(row, f) }); }
      });
      if (qs('input[name="payment_method"]', form) && !qs('input[name="payment_method"]:checked', form)) {
        out.push({ el: qs('input[name="payment_method"]', form), label: i18n.choosePay });
      }
      var terms = doc.getElementById('terms');
      if (terms && !terms.checked) { out.push({ el: terms, row: terms.closest('.form-row'), label: i18n.terms, terms: true }); }
      return out;
    }
    function message(list) {
      var fields = list.filter(function (m) { return !m.terms; }).map(function (m) { return m.label; });
      if (!fields.length) { return i18n.acceptTerms; }
      var shown = fields.slice(0, 3).join(', ');
      if (fields.length > 3) { shown += ' ' + String(i18n.more).replace('%d', fields.length - 3); }
      if (list.some(function (m) { return m.terms; })) { shown += ', ' + i18n.terms; }
      return String(i18n.stillNeeded).replace('%s', shown);
    }
    function gate() {
      var btn = doc.getElementById('place_order');
      if (!btn) { return []; }
      var list = missing();
      var hint = doc.getElementById('vela-place-order-hint');
      btn.setAttribute('aria-disabled', list.length ? 'true' : 'false');
      if (hint) {
        hint.hidden = !list.length;
        hint.textContent = list.length ? message(list) : '';
        btn.setAttribute('aria-describedby', 'vela-place-order-hint');
      }
      return list;
    }
    function block(e) {
      var list = gate();
      if (!list.length) { return; }
      e.preventDefault();
      e.stopImmediatePropagation();
      list.forEach(function (m) { if (m.row) { m.row.classList.add('woocommerce-invalid', 'woocommerce-invalid-required-field'); } });
      announce(message(list));
      list[0].el.scrollIntoView({ block: 'center' });
      list[0].el.focus({ preventScroll: true });
    }
    // Capture phase: runs before WooCommerce's own submit handler.
    doc.addEventListener('click', function (e) { if (e.target.closest && e.target.closest('#place_order')) { block(e); } }, true);
    if (form) { form.addEventListener('submit', block, true); }
    var gateTimer;
    function regate() { window.clearTimeout(gateTimer); gateTimer = window.setTimeout(gate, 120); }
    doc.addEventListener('input', regate, true);
    doc.addEventListener('change', regate, true);

    function later() { window.setTimeout(sync, 0); window.setTimeout(sync, 250); regate(); }
    $(doc.body).on('payment_method_selected updated_checkout init_checkout', later);
    // WooCommerce stops propagation of the radio click, so listen on the input itself (capture).
    doc.addEventListener('change', function (e) { if (e.target && e.target.name === 'payment_method') { later(); } }, true);
    doc.addEventListener('click', function (e) { if (e.target && e.target.name === 'payment_method') { later(); } }, true);
    later();
  })();

  /* ----------------------------------------------------------------------- *
   * Checkout: bank transfer screenshot (Vela Store Setup plugin). The file is
   * stored in the session, then the payment box re-renders from the server.
   * ----------------------------------------------------------------------- */
  (function () {
    var cfg = data.receipt;
    if (!cfg || !window.fetch || !$) { return; }
    var t = cfg.i18n || {};
    var types = /\.(jpe?g|png|webp|pdf)$/i;
    function status(box, msg, bad) {
      var el = qs('[data-vss-receipt-status]', box);
      if (!el) { return; }
      el.textContent = msg || '';
      el.classList.toggle('text-light-error', !!bad);
      el.classList.toggle('text-light-on-surface-variant', !bad);
    }
    function send(box, url, body, okMsg) {
      box.setAttribute('aria-busy', 'true');
      body.append('nonce', cfg.nonce);
      return fetch(url, { method: 'POST', body: body, credentials: 'same-origin' })
        .then(function (r) { return r.json(); })
        .then(function (j) {
          box.removeAttribute('aria-busy');
          if (!j || !j.success) { status(box, (j && j.data && j.data.message) || t.failed, true); return; }
          announce(okMsg);
          $(doc.body).trigger('update_checkout', { update_shipping_method: false });
        })
        .catch(function () { box.removeAttribute('aria-busy'); status(box, t.failed, true); });
    }
    on(doc, 'change', '[data-vss-receipt-file]', function (e, input) {
      var box = input.closest('[data-vss-receipt]');
      var f = input.files && input.files[0];
      if (!f) { return; }
      if (!types.test(f.name)) { status(box, t.badType, true); input.value = ''; return; }
      if (f.size > cfg.max) { status(box, t.tooBig, true); input.value = ''; return; }
      status(box, t.uploading);
      var body = new FormData();
      body.append('receipt', f);
      send(box, cfg.upload, body, t.uploaded);
    });
    on(doc, 'click', '[data-vss-receipt-remove]', function (e, btn) {
      var box = btn.closest('[data-vss-receipt]');
      btn.disabled = true;
      send(box, cfg.remove, new FormData(), t.removed);
    });
  })();

  /* ----------------------------------------------------------------------- *
   * Wishlist + newsletter (provided by the Vela Store Setup plugin)
   * ----------------------------------------------------------------------- */
  on(doc, 'click', '[data-vela-wishlist]', function (e, btn) {
    e.preventDefault();
    if (!data.wishlist) { return; }
    if (!data.wishlist.loggedIn) { window.location.href = data.wishlist.loginUrl; return; }
    var body = new FormData();
    body.append('action', 'vela_wishlist_toggle');
    body.append('nonce', data.wishlist.nonce);
    body.append('product_id', btn.getAttribute('data-vela-wishlist'));
    btn.classList.add('loading');
    post(data.ajaxUrl, body).then(function (res) {
      btn.classList.remove('loading');
      if (!res || !res.success) { announce(i18n.error); return; }
      var saved = !!res.data.saved;
      qsa('[data-vela-wishlist="' + btn.getAttribute('data-vela-wishlist') + '"]').forEach(function (b) {
        b.setAttribute('aria-pressed', saved ? 'true' : 'false');
        var sr = qs('.sr-only', b);
        if (sr) { sr.textContent = b.getAttribute(saved ? 'data-label-remove' : 'data-label-add'); }
      });
      announce(saved ? i18n.saved : i18n.removed);
      if (!saved && btn.closest('[data-vela-saved-list]')) {
        var li = btn.closest('li');
        if (li) { li.remove(); }
      }
    });
  });

  on(doc, 'submit', 'form[data-vela-newsletter]', function (e, form) {
    if (!window.fetch) { return; }
    e.preventDefault();
    var status = qs('[data-vela-newsletter-status]', form.parentNode);
    var btn = qs('button[type="submit"]', form);
    if (btn) { btn.classList.add('loading'); }
    post(data.ajaxUrl, new FormData(form)).then(function (res) {
      if (btn) { btn.classList.remove('loading'); }
      var msg = res && res.data && res.data.message ? res.data.message : (res && res.success ? i18n.subscribed : i18n.error);
      if (status) {
        status.hidden = false;
        status.textContent = msg;
        status.className = status.className.replace(/text-(success|light-error)/g, '') + (res && res.success ? ' text-success' : ' text-light-error');
      }
      if (res && res.success) { form.reset(); }
    });
  });
})();
