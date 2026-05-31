(() => {
  'use strict';
  const CART_KEY = 'cookonline_tafid_cart_v1';
  const money = (value) => `₦${Number(value).toLocaleString('en-NG')}`;
  const readCart = () => { try { return JSON.parse(localStorage.getItem(CART_KEY)) || {}; } catch (_) { return {}; } };
  const writeCart = (cart) => { localStorage.setItem(CART_KEY, JSON.stringify(cart)); updateCartUI(); };
  const cartStats = (cart = readCart()) => Object.values(cart).reduce((stats, item) => ({ count: stats.count + item.quantity, total: stats.total + (item.price * item.quantity) }), { count: 0, total: 0 });
  const cartText = (stats) => stats.count ? `Cart · ${stats.count} · ${money(stats.total)}` : 'Cart';

  function updateCartUI() {
    const cart = readCart();
    const stats = cartStats(cart);
    document.querySelectorAll('[data-cart-link]').forEach((link) => { link.textContent = cartText(stats); });
    document.querySelectorAll('[data-cart-summary]').forEach((summary) => {
      summary.hidden = !stats.count;
      summary.textContent = stats.count ? `${stats.count} item${stats.count === 1 ? '' : 's'} · ${money(stats.total)} · Go to cart` : '';
    });
    document.querySelectorAll('[data-product-card]').forEach((card) => renderProductAction(card, cart));
    renderCartPage(cart);
  }

  function renderProductAction(card, cart) {
    const action = card.querySelector('[data-product-action]');
    if (!action || card.dataset.stock !== 'in') return;
    const item = cart[card.dataset.id];
    if (!item) { action.innerHTML = '<button class="cook-add-button" type="button" data-cart-add>Add</button>'; return; }
    action.innerHTML = `<div class="cook-qty-stepper"><button type="button" data-cart-change="-1" aria-label="Decrease ${item.name}">−</button><strong>${item.quantity}</strong><button type="button" data-cart-change="1" aria-label="Increase ${item.name}">+</button></div>`;
  }

  function changeProduct(card, amount) {
    const cart = readCart();
    const id = card.dataset.id;
    if (!cart[id]) cart[id] = { id, name: card.dataset.name, unit: card.dataset.unit, price: Number(card.dataset.price), quantity: 0 };
    cart[id].quantity += amount;
    if (cart[id].quantity <= 0) delete cart[id];
    writeCart(cart);
  }

  function renderCartPage(cart) {
    const page = document.querySelector('[data-cart-page]');
    if (!page) return;
    const items = Object.values(cart);
    if (!items.length) { page.innerHTML = '<p>Your cart is empty.</p>'; return; }
    const rows = items.map((item) => `<tr><td>${escapeHtml(item.name)}<br><small>${escapeHtml(item.unit)}</small></td><td><div class="cook-qty-stepper" data-cart-row="${escapeHtml(item.id)}"><button type="button" data-row-change="-1">−</button><strong>${item.quantity}</strong><button type="button" data-row-change="1">+</button></div></td><td>${money(item.price)}</td><td>${money(item.price * item.quantity)}</td><td><button class="cook-text-link" type="button" data-cart-remove="${escapeHtml(item.id)}">Remove</button></td></tr>`).join('');
    page.innerHTML = `<div class="cook-card"><table class="cook-cart-table"><thead><tr><th>Product</th><th>Quantity</th><th>Price</th><th>Total</th><th></th></tr></thead><tbody>${rows}</tbody></table><p class="cook-cart-total"><strong>Total</strong><strong>${money(cartStats(cart).total)}</strong></p><a class="cook-button" href="${escapeHtml(window.cookonlineConfig?.checkoutUrl || '/checkout/')}">Checkout</a></div>`;
  }

  function escapeHtml(value) { const el = document.createElement('span'); el.textContent = String(value); return el.innerHTML; }

  document.addEventListener('click', (event) => {
    const tab = event.target.closest('[data-meal-tab]');
    if (tab) {
      document.querySelectorAll('[data-meal-tab]').forEach((item) => { item.classList.toggle('is-active', item === tab); item.setAttribute('aria-selected', item === tab ? 'true' : 'false'); });
      document.querySelectorAll('[data-meal-panel]').forEach((panel) => panel.classList.toggle('is-active', panel.dataset.mealPanel === tab.dataset.mealTab));
    }
    const card = event.target.closest('[data-product-card]');
    if (card && event.target.closest('[data-cart-add]')) changeProduct(card, 1);
    if (card && event.target.closest('[data-cart-change]')) changeProduct(card, Number(event.target.closest('[data-cart-change]').dataset.cartChange));
    const rowChange = event.target.closest('[data-row-change]');
    if (rowChange) { const id = rowChange.closest('[data-cart-row]').dataset.cartRow; const cart = readCart(); cart[id].quantity += Number(rowChange.dataset.rowChange); if (cart[id].quantity <= 0) delete cart[id]; writeCart(cart); }
    const remove = event.target.closest('[data-cart-remove]');
    if (remove) { const cart = readCart(); delete cart[remove.dataset.cartRemove]; writeCart(cart); }
    const toggle = event.target.closest('[data-signup-toggle]');
    if (toggle) document.querySelectorAll('[data-signup-form]').forEach((form) => { form.hidden = form.dataset.signupForm !== toggle.dataset.signupToggle; });
  });

  document.querySelectorAll('[data-required-select-form]').forEach((form) => form.addEventListener('submit', (event) => {
    const select = form.querySelector('[data-required-select]'); const error = form.querySelector('[data-select-error]');
    if (!select.value) { event.preventDefault(); error.hidden = false; select.focus(); } else error.hidden = true;
  }));

  const grid = document.querySelector('[data-product-grid]');
  if (grid) {
    const cards = [...grid.querySelectorAll('[data-product-card]')];
    const search = document.querySelector('[data-product-search]'); const sort = document.querySelector('[data-product-sort]'); const stock = document.querySelector('[data-product-stock]'); const count = document.querySelector('[data-product-count]');
    let category = 'All';
    const filter = () => {
      const term = search.value.trim().toLowerCase(); let visible = cards.filter((card) => (category === 'All' || card.dataset.category === category) && (!term || card.dataset.name.toLowerCase().includes(term)) && (stock.value === 'all' || stock.value === card.dataset.stock));
      visible.sort((a, b) => sort.value === 'name' ? a.dataset.name.localeCompare(b.dataset.name) : sort.value === 'price-asc' ? Number(a.dataset.price) - Number(b.dataset.price) : sort.value === 'price-desc' ? Number(b.dataset.price) - Number(a.dataset.price) : Number(a.dataset.order) - Number(b.dataset.order));
      cards.forEach((card) => { card.hidden = !visible.includes(card); }); visible.forEach((card) => grid.append(card)); count.textContent = `Showing ${visible.length} items`;
    };
    document.querySelectorAll('[data-category]').forEach((button) => button.addEventListener('click', () => { document.querySelectorAll('[data-category]').forEach((item) => item.classList.toggle('is-active', item === button)); category = button.dataset.category; filter(); }));
    [search, sort, stock].forEach((control) => control.addEventListener(control === search ? 'input' : 'change', filter));
    document.querySelector('[data-header-search]')?.addEventListener('input', (event) => { search.value = event.target.value; filter(); });
  }
  updateCartUI();
})();
