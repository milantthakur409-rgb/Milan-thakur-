/* DAR SALES — front-end interactions */
(function () {
  'use strict';

  /* ---------- Mobile nav ---------- */
  var toggle = document.querySelector('.nav-toggle');
  var menu = document.getElementById('navmenu');
  if (toggle && menu) {
    toggle.addEventListener('click', function () {
      var open = menu.classList.toggle('open');
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
    menu.querySelectorAll('a').forEach(function (a) {
      a.addEventListener('click', function () {
        menu.classList.remove('open');
        toggle.setAttribute('aria-expanded', 'false');
      });
    });
  }

  /* ---------- Dark mode ---------- */
  var tt = document.getElementById('themeToggle');
  function paintToggle() {
    if (!tt) return;
    tt.textContent = document.documentElement.getAttribute('data-theme') === 'dark' ? '☀️' : '🌙';
  }
  paintToggle();
  if (tt) {
    tt.addEventListener('click', function () {
      var dark = document.documentElement.getAttribute('data-theme') === 'dark';
      if (dark) { document.documentElement.removeAttribute('data-theme'); }
      else { document.documentElement.setAttribute('data-theme', 'dark'); }
      try { localStorage.setItem('ds-theme', dark ? 'light' : 'dark'); } catch (e) {}
      paintToggle();
    });
  }

  /* ---------- FAQ accordion ---------- */
  document.querySelectorAll('.faq-q').forEach(function (q) {
    q.addEventListener('click', function () {
      var item = q.closest('.faq-item');
      var ans = item.querySelector('.faq-a');
      var open = item.classList.toggle('open');
      q.setAttribute('aria-expanded', open ? 'true' : 'false');
      ans.style.maxHeight = open ? ans.scrollHeight + 'px' : '0';
    });
  });

  /* ---------- Time-based greeting (Asia/Kolkata) ---------- */
  function istGreeting() {
    // IST = UTC + 5:30
    var now = new Date();
    var utc = now.getTime() + now.getTimezoneOffset() * 60000;
    var ist = new Date(utc + 5.5 * 3600000);
    var h = ist.getHours();
    if (h < 12) return 'Good Morning';
    if (h < 17) return 'Good Afternoon';
    return 'Good Evening';
  }
  window.DS_greeting = istGreeting;

  /* ---------- Products page: search + filters ---------- */
  var pSearch = document.getElementById('pSearch');
  if (pSearch) {
    var pCat = document.getElementById('pCat');
    var pBrand = document.getElementById('pBrand');
    var pSort = document.getElementById('pSort');
    var grid = document.getElementById('productGrid');
    var count = document.getElementById('resultCount');
    var cards = Array.prototype.slice.call(grid.querySelectorAll('.product-card'));

    function applyFilters() {
      var q = pSearch.value.trim().toLowerCase();
      var cat = pCat ? pCat.value : '';
      var brand = pBrand ? pBrand.value : '';
      var shown = 0;
      cards.forEach(function (c) {
        var hay = (c.dataset.name + ' ' + c.dataset.sku + ' ' + c.dataset.brandname).toLowerCase();
        var ok = (!q || hay.indexOf(q) !== -1)
              && (!cat || c.dataset.cat === cat)
              && (!brand || c.dataset.brand === brand);
        c.classList.toggle('hidden', !ok);
        if (ok) shown++;
      });
      if (count) count.textContent = shown + ' product' + (shown === 1 ? '' : 's') + ' found';
      if (pSort && pSort.value) sortCards(pSort.value);
    }
    function sortCards(mode) {
      var visible = cards.filter(function (c) { return !c.classList.contains('hidden'); });
      visible.sort(function (a, b) {
        if (mode === 'price-asc') return (+a.dataset.price) - (+b.dataset.price);
        if (mode === 'price-desc') return (+b.dataset.price) - (+a.dataset.price);
        if (mode === 'name') return a.dataset.name.localeCompare(b.dataset.name);
        return 0;
      });
      visible.forEach(function (c) { grid.appendChild(c); });
    }
    [pSearch, pCat, pBrand, pSort].forEach(function (el) {
      if (el) el.addEventListener('input', applyFilters);
    });
    // pre-select category from ?cat= handled server-side; run once
    applyFilters();
  }

  /* ---------- Bulk order cart builder ---------- */
  var builder = document.getElementById('orderBuilder');
  if (builder && window.DS_PRODUCTS) {
    var products = window.DS_PRODUCTS;
    var wa = window.DS_WA || '919622253436';
    var cart = {}; // id -> qty
    var listEl = document.getElementById('pickerList');
    var searchEl = document.getElementById('pickerSearch');
    var cartEl = document.getElementById('cartItems');
    var subEl = document.getElementById('cartSub');
    var gstEl = document.getElementById('cartGst');
    var totEl = document.getElementById('cartTotal');
    var byId = {};
    products.forEach(function (p) { byId[p.id] = p; });

    function renderPicker(filter) {
      filter = (filter || '').trim().toLowerCase();
      var rows = products.filter(function (p) {
        if (!filter) return true;
        return (p.name + ' ' + p.sku + ' ' + p.brand).toLowerCase().indexOf(filter) !== -1;
      }).slice(0, 60);
      listEl.innerHTML = rows.map(function (p) {
        return '<div class="picker-row">'
          + '<div class="info"><strong>' + esc(p.name) + '</strong>'
          + '<small>' + esc(p.brand) + ' • ' + esc(p.unit) + ' • SKU ' + esc(p.sku) + ' • GST ' + p.gst + '%</small></div>'
          + '<div class="price">₹' + p.price + '</div>'
          + '<button type="button" class="btn btn-primary btn-sm" data-add="' + p.id + '">Add</button>'
          + '</div>';
      }).join('') || '<div class="cart-empty">No products match your search.</div>';
    }

    function renderCart() {
      var ids = Object.keys(cart);
      if (!ids.length) {
        cartEl.innerHTML = '<div class="cart-empty">Your list is empty. Add products from the left.</div>';
      } else {
        cartEl.innerHTML = ids.map(function (id) {
          var p = byId[id], qty = cart[id];
          return '<div class="cart-item">'
            + '<div><strong>' + esc(p.name) + '</strong><br><small style="color:var(--muted)">' + esc(p.unit) + ' • ₹' + p.price + '</small></div>'
            + '<div class="qty"><button type="button" data-dec="' + id + '">−</button>'
            + '<input type="number" min="1" value="' + qty + '" data-qty="' + id + '">'
            + '<button type="button" data-inc="' + id + '">+</button></div>'
            + '<button type="button" class="rm" data-rm="' + id + '" aria-label="Remove">🗑</button>'
            + '</div>';
        }).join('');
      }
      var sub = 0, gst = 0;
      ids.forEach(function (id) {
        var p = byId[id], qty = cart[id];
        var line = p.price * qty;
        sub += line;
        gst += line * (p.gst / 100);
      });
      subEl.textContent = '₹' + sub.toFixed(2);
      gstEl.textContent = '₹' + gst.toFixed(2);
      totEl.textContent = '₹' + (sub + gst).toFixed(2);
    }

    function addToCart(id) { cart[id] = (cart[id] || 0) + 1; renderCart(); }

    listEl.addEventListener('click', function (e) {
      var b = e.target.closest('[data-add]');
      if (b) addToCart(b.getAttribute('data-add'));
    });
    cartEl.addEventListener('click', function (e) {
      var inc = e.target.closest('[data-inc]'), dec = e.target.closest('[data-dec]'), rm = e.target.closest('[data-rm]');
      if (inc) { cart[inc.dataset.inc]++; renderCart(); }
      if (dec) { var i = dec.dataset.dec; cart[i] = Math.max(1, cart[i] - 1); renderCart(); }
      if (rm) { delete cart[rm.dataset.rm]; renderCart(); }
    });
    cartEl.addEventListener('change', function (e) {
      var q = e.target.closest('[data-qty]');
      if (q) { cart[q.dataset.qty] = Math.max(1, parseInt(q.value, 10) || 1); renderCart(); }
    });
    if (searchEl) searchEl.addEventListener('input', function () { renderPicker(searchEl.value); });

    // Build + send WhatsApp order
    var form = document.getElementById('orderForm');
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      var ids = Object.keys(cart);
      var errBox = document.getElementById('orderError');
      errBox.textContent = '';
      if (!ids.length) { errBox.textContent = 'Please add at least one product to your order.'; return; }
      var name = form.cname.value.trim();
      var mobile = form.cmobile.value.trim();
      var address = form.caddress.value.trim();
      if (!name || !mobile || !address) { errBox.textContent = 'Please fill in your name, mobile and address.'; return; }
      if (!/^[0-9+\-\s]{8,15}$/.test(mobile)) { errBox.textContent = 'Please enter a valid mobile number.'; return; }

      var sub = 0, gst = 0, lines = [];
      ids.forEach(function (id, i) {
        var p = byId[id], qty = cart[id], line = p.price * qty, lg = line * (p.gst / 100);
        sub += line; gst += lg;
        lines.push((i + 1) + '. ' + p.name + ' (' + p.unit + ') x ' + qty
          + ' = ₹' + line.toFixed(2) + '  [SKU ' + p.sku + ', HSN ' + p.hsn + ', GST ' + p.gst + '%]');
      });
      var total = sub + gst;
      var g = istGreeting();
      var msg = g + ' DAR SALES COMPANY PVT. LTD.,\n\n'
        + 'I would like to place a wholesale order:\n\n'
        + lines.join('\n')
        + '\n\n--------------------\n'
        + 'Subtotal: ₹' + sub.toFixed(2) + '\n'
        + 'GST: ₹' + gst.toFixed(2) + '\n'
        + 'Grand Total: ₹' + total.toFixed(2) + '\n'
        + '--------------------\n\n'
        + 'Customer Details:\n'
        + 'Name: ' + name + '\n'
        + 'Mobile: ' + mobile + '\n'
        + 'Address: ' + address + '\n\n'
        + 'Please confirm availability and delivery. Thank you!';
      // Open WhatsApp immediately (must be inside the click to avoid popup blocking)
      window.open('https://wa.me/' + wa + '?text=' + encodeURIComponent(msg), '_blank');

      // Best-effort: log the order to the admin panel in the background
      try {
        var cartPayload = ids.map(function (id) { return { id: +id, qty: cart[id] }; });
        fetch('api/log-order.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': window.DS_CSRF || '' },
          body: JSON.stringify({ cart: cartPayload, customer: { name: name, mobile: mobile, address: address } })
        }).catch(function () {});
      } catch (e) {}
    });

    renderPicker('');
    renderCart();
  }

  function esc(s) {
    return String(s).replace(/[&<>"']/g, function (m) {
      return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[m];
    });
  }
})();
