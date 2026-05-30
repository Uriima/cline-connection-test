(function () {
  const data = window.cookonlineTafidData || {};
  const currentUser = data.auth && data.auth.currentUser ? data.auth.currentUser : null;
  const rootPage = document.querySelector("[data-cook-page]");
  const currentPage = rootPage ? rootPage.dataset.cookPage || "" : "";
  const storageKeys = {
    cart: "cookonline_tafid_cart",
    selectedMarketId: "cookonline_tafid_selected_market_id",
    selectedCity: "cookonline_tafid_selected_city",
    userLocation: "cookonline_tafid_user_location",
    mealBuilder: "cookonline_tafid_meal_builder",
    cookieConsent: "cookonline_cookie_consent"
  };
  const pageRenderers = {};
  const moneyFormatter = new Intl.NumberFormat("en-NG", {
    style: "currency",
    currency: "NGN",
    maximumFractionDigits: 0
  });
  const state = {
    cart: normalizeCart(readStore(storageKeys.cart, [])),
    selectedMarketId: String(readStore(storageKeys.selectedMarketId, "") || ""),
    selectedCity: String(readStore(storageKeys.selectedCity, "") || ""),
    userLocation: readStore(storageKeys.userLocation, null),
    mealBuilder: readStore(storageKeys.mealBuilder, {})
  };

  init();

  function init() {
    markCurrentNav();
    initNav();
    initCookieBanner();
    setupAuthButtons();
    bindGlobalCartControls();
    initSigninPage();
    initSignupPage();
    initMealsPage();
    initCookYourMealPage();
    initMarketsPage();
    initDietMealsPage();
    initMonthlyPlanPage();
    initCheckoutPage();
    renderCartViews();
  }

  function safeArray(value) {
    return Array.isArray(value) ? value : [];
  }

  function slugify(value) {
    return String(value || "")
      .toLowerCase()
      .replace(/[^a-z0-9]+/g, "-")
      .replace(/^-+|-+$/g, "") || "item";
  }

  function escapeHtml(value) {
    return String(value == null ? "" : value)
      .replace(/&/g, "&amp;")
      .replace(/</g, "&lt;")
      .replace(/>/g, "&gt;")
      .replace(/"/g, "&quot;")
      .replace(/'/g, "&#39;");
  }

  function money(value) {
    return moneyFormatter.format(Number(value || 0)).replace(/\u00a0/g, " ");
  }

  function readStore(key, fallback) {
    try {
      const raw = window.localStorage.getItem(key);
      return raw ? JSON.parse(raw) : fallback;
    } catch (error) {
      return fallback;
    }
  }

  function writeStore(key, value) {
    try {
      window.localStorage.setItem(key, JSON.stringify(value));
    } catch (error) {
      // Ignore storage failures quietly.
    }
  }

  function setCookie(name, value, days) {
    const maxAge = Math.max(1, Number(days || 180)) * 24 * 60 * 60;
    document.cookie = `${name}=${encodeURIComponent(value)}; path=/; max-age=${maxAge}; SameSite=Lax`;
  }

  function readCookie(name) {
    const cookieString = document.cookie || "";
    const parts = cookieString.split(";").map((part) => part.trim());
    const match = parts.find((part) => part.startsWith(`${name}=`));
    return match ? decodeURIComponent(match.split("=").slice(1).join("=")) : "";
  }

  function resolvePageUrl(key) {
    if (data.pages && data.pages[key]) {
      return String(data.pages[key]);
    }
    return "/";
  }

  function currentReferralCode() {
    const params = new URLSearchParams(window.location.search);
    return params.get("ref") || "";
  }

  function pageUrlWithReferral(key, extraParams) {
    const base = new URL(resolvePageUrl(key), window.location.origin);
    const referralCode = currentReferralCode();
    if (referralCode && !base.searchParams.get("ref")) {
      base.searchParams.set("ref", referralCode);
    }
    Object.entries(extraParams || {}).forEach(([param, value]) => {
      if (value === "" || value == null) {
        return;
      }
      base.searchParams.set(param, value);
    });
    return base.toString();
  }

  function emptyState(message) {
    return `<div class="empty-state">${escapeHtml(message)}</div>`;
  }

  function normalizeCart(items) {
    return safeArray(items)
      .map((item) => ({
        slug: String(item.slug || slugify(item.name || "item")),
        name: String(item.name || "Item"),
        price: Math.max(0, Number(item.price || 0)),
        quantity: Math.max(1, Math.round(Number(item.quantity || 1))),
        unit: String(item.unit || ""),
        source: String(item.source || "general"),
        sourceLabel: String(item.sourceLabel || "CookOnline"),
        marketId: item.marketId ? Number(item.marketId) : 0,
        marketName: String(item.marketName || "")
      }))
      .filter((item) => item.slug && item.name);
  }

  function cartItemCount() {
    return state.cart.reduce((count, item) => count + Math.max(1, Number(item.quantity || 1)), 0);
  }

  function cartSubtotal() {
    return state.cart.reduce((total, item) => total + Math.max(0, Number(item.price || 0)) * Math.max(1, Number(item.quantity || 1)), 0);
  }

  function getCartQuantity(slug) {
    const entry = state.cart.find((item) => item.slug === slug);
    return entry ? Math.max(0, Number(entry.quantity || 0)) : 0;
  }

  function addCartItem(item, quantity) {
    const slug = String(item.slug || slugify(item.name || "item"));
    const qty = Math.max(1, Math.round(Number(quantity || item.quantity || 1)));
    const existing = state.cart.find((entry) => entry.slug === slug);
    if (existing) {
      existing.quantity += qty;
      existing.price = Math.max(0, Number(item.price || existing.price || 0));
      existing.unit = String(item.unit || existing.unit || "");
      existing.marketId = item.marketId ? Number(item.marketId) : existing.marketId;
      existing.marketName = String(item.marketName || existing.marketName || "");
      existing.source = String(item.source || existing.source || "general");
      existing.sourceLabel = String(item.sourceLabel || existing.sourceLabel || "CookOnline");
    } else {
      state.cart.push({
        slug,
        name: String(item.name || "Item"),
        price: Math.max(0, Number(item.price || 0)),
        quantity: qty,
        unit: String(item.unit || ""),
        source: String(item.source || "general"),
        sourceLabel: String(item.sourceLabel || "CookOnline"),
        marketId: item.marketId ? Number(item.marketId) : 0,
        marketName: String(item.marketName || "")
      });
    }

    if (item.marketId) {
      state.selectedMarketId = String(item.marketId);
      writeStore(storageKeys.selectedMarketId, state.selectedMarketId);
    }

    persistCart();
  }

  function updateCartQuantity(slug, delta) {
    state.cart = state.cart.reduce((items, item) => {
      if (item.slug !== slug) {
        items.push(item);
        return items;
      }

      const nextQuantity = Math.round(Number(item.quantity || 1) + Number(delta || 0));
      if (nextQuantity > 0) {
        items.push({ ...item, quantity: nextQuantity });
      }
      return items;
    }, []);
    persistCart();
  }

  function removeCartItem(slug) {
    state.cart = state.cart.filter((item) => item.slug !== slug);
    persistCart();
  }

  function persistCart() {
    writeStore(storageKeys.cart, state.cart);
    renderCartViews();
    if (pageRenderers[currentPage]) {
      pageRenderers[currentPage]();
    }
  }

  function getMarkets() {
    return safeArray(data.markets).map((market, index) => ({
      id: Number(market.id || index + 1),
      name: String(market.name || `Market ${index + 1}`),
      city: String(market.city || ""),
      country: String(market.country || "Nigeria"),
      eta: String(market.eta || market.status || "Open"),
      status: String(market.status || market.eta || "Open"),
      specialty: String(market.specialty || ""),
      image: String(market.image || ""),
      lat: market.lat != null ? Number(market.lat) : null,
      lng: market.lng != null ? Number(market.lng) : null,
      items: safeArray(market.items).map((item, itemIndex) => ({
        slug: String(item.slug || slugify(`${market.name}-${item.name || itemIndex}`)),
        name: String(item.name || `Market item ${itemIndex + 1}`),
        unit: String(item.unit || "unit"),
        price: Math.max(0, Number(item.salePrice || item.price || 0)),
        regularPrice: Math.max(0, Number(item.price || 0)),
        salePrice: item.salePrice != null && item.salePrice !== "" ? Math.max(0, Number(item.salePrice || 0)) : null,
        category: String(item.category || inferCategory(item.name || item.unit || "")),
        image: String(item.image || ""),
        tag: String(item.tag || ""),
        stockStatus: String(item.stockStatus || "in_stock")
      }))
    }));
  }

  function inferCategory(value) {
    const text = String(value || "").toLowerCase();
    if (/(rice|grain|beans|flour|garri|yam|plantain|pasta)/.test(text)) {
      return "Rice & Grains";
    }
    if (/(fish|meat|beef|goat|chicken|protein|catfish)/.test(text)) {
      return "Meat & Fish";
    }
    if (/(tomato|pepper|blend)/.test(text)) {
      return "Tomatoes & Pepper";
    }
    if (/(leaf|vegetable|okra|ugu|onion)/.test(text)) {
      return "Vegetables";
    }
    if (/(oil|seasoning|spice|salt)/.test(text)) {
      return "Oil & Seasoning";
    }
    if (/(juice|water|drink|beverage)/.test(text)) {
      return "Beverages";
    }
    if (/(soap|detergent|household)/.test(text)) {
      return "Household";
    }
    if (/(cream|lotion|toothpaste|personal)/.test(text)) {
      return "Personal Care";
    }
    return "Fresh market";
  }

  function getSelectedMarket() {
    const markets = getMarkets();
    const stored = markets.find((market) => String(market.id) === String(state.selectedMarketId));
    if (stored) {
      return stored;
    }
    const cartMarket = state.cart.find((item) => item.marketId);
    if (cartMarket) {
      return markets.find((market) => market.id === Number(cartMarket.marketId)) || null;
    }
    return markets[0] || null;
  }

  function setSelectedMarket(marketId) {
    state.selectedMarketId = String(marketId || "");
    writeStore(storageKeys.selectedMarketId, state.selectedMarketId);
    renderCartViews();
    if (pageRenderers.markets && currentPage === "markets") {
      pageRenderers.markets();
    }
  }

  function resolvedCheckoutMarket() {
    return getSelectedMarket();
  }

  function deliveryEstimate() {
    const market = resolvedCheckoutMarket();
    if (!market) {
      return 0;
    }
    if (state.userLocation && state.userLocation.lat != null && state.userLocation.lng != null && market.lat != null && market.lng != null) {
      const km = haversineKm(state.userLocation.lat, state.userLocation.lng, market.lat, market.lng);
      return Math.round(Math.max(0, km) * 320);
    }
    return cartSubtotal() ? 1200 : 0;
  }

  function renderCartViews() {
    const containers = document.querySelectorAll("#cartItems");
    const itemCount = cartItemCount();
    const subtotal = cartSubtotal();
    const delivery = deliveryEstimate();
    const total = subtotal + delivery;
    const selectedMarketCard = document.getElementById("selectedMarketCard");
    const floatingCartButton = document.getElementById("floatingCartButton");
    const siteCartCount = document.getElementById("siteCartCount");
    const marketHeaderCartTotal = document.getElementById("marketHeaderCartTotal");
    const market = resolvedCheckoutMarket();

    containers.forEach((container) => {
      if (!state.cart.length) {
        container.innerHTML = emptyState("Your cart is empty.");
        return;
      }

      container.innerHTML = state.cart.map((item) => `
        <article class="cart-item">
          <header>
            <div>
              <h3>${escapeHtml(item.name)}</h3>
              <div class="ingredient-meta">
                <span class="pill-tag">${escapeHtml(item.sourceLabel || "CookOnline")}</span>
                ${item.unit ? `<span class="summary-muted">${escapeHtml(item.unit)}</span>` : ""}
              </div>
            </div>
            <strong class="cart-total">${money(Number(item.price || 0) * Number(item.quantity || 1))}</strong>
          </header>
          <div class="cart-row">
            <div class="cart-actions">
              <button class="small-button" type="button" data-cart-action="decrement" data-cart-slug="${escapeHtml(item.slug)}">-</button>
              <span>${escapeHtml(String(item.quantity || 1))}</span>
              <button class="small-button" type="button" data-cart-action="increment" data-cart-slug="${escapeHtml(item.slug)}">+</button>
            </div>
            <button class="small-button" type="button" data-cart-action="remove" data-cart-slug="${escapeHtml(item.slug)}">Remove</button>
          </div>
        </article>
      `).join("");
    });

    document.querySelectorAll("[data-cart-summary]").forEach((node) => {
      node.innerHTML = state.cart.length ? `
        <div class="summary-row"><span>Items</span><strong>${itemCount}</strong></div>
        <div class="summary-row"><span>Subtotal</span><strong>${money(subtotal)}</strong></div>
        <div class="summary-row"><span>Delivery</span><strong>${money(delivery)}</strong></div>
        <div class="summary-row"><span>Total</span><strong>${money(total)}</strong></div>
      ` : emptyState("Add meals or ingredients to start your basket.");
    });

    if (selectedMarketCard) {
      if (!market) {
        selectedMarketCard.innerHTML = emptyState("Select a market when you are ready to route your order.");
      } else {
        selectedMarketCard.innerHTML = `
          <div class="summary-row">
            <strong>${escapeHtml(market.name)}</strong>
            <span class="status-pill">${escapeHtml(distanceCopy(market))}</span>
          </div>
          <p class="summary-muted">${escapeHtml(market.city)}, ${escapeHtml(market.country)}</p>
          <p class="summary-muted">${escapeHtml(market.specialty || "Fresh ingredients and staples")}</p>
        `;
      }
    }

    if (marketHeaderCartTotal) {
      marketHeaderCartTotal.textContent = money(total);
    }

    if (siteCartCount) {
      if (!itemCount) {
        siteCartCount.hidden = true;
        siteCartCount.textContent = "0";
      } else {
        siteCartCount.hidden = false;
        siteCartCount.textContent = String(itemCount);
      }
    }

    if (floatingCartButton) {
      if (!itemCount) {
        floatingCartButton.hidden = true;
      } else {
        floatingCartButton.hidden = false;
        const countNode = floatingCartButton.querySelector(".floating-cart__count");
        const totalNode = floatingCartButton.querySelector(".floating-cart__total");
        if (countNode) {
          countNode.textContent = `${itemCount} item${itemCount > 1 ? "s" : ""}`;
        }
        if (totalNode) {
          totalNode.textContent = money(total);
        }
        floatingCartButton.onclick = function () {
          if (currentPage === "markets" || currentPage === "cook-your-meal" || currentPage === "diet-meals") {
            const cartSection = document.getElementById("cartItems");
            if (cartSection) {
              cartSection.scrollIntoView({ behavior: "smooth", block: "start" });
              return;
            }
          }
          window.location.href = pageUrlWithReferral("cart");
        };
      }

      // Mobile bottom bar and cart drawer
      const mobileBar = document.getElementById('mobileBasketBar');
      const mobileCountNode = document.getElementById('mobileBasketCount');
      const mobileTotalNode = document.getElementById('mobileBasketTotal');
      const mobileViewBtn = document.getElementById('mobileBasketView');
      const mobileCheckoutBtn = document.getElementById('mobileBasketCheckout');
      const cartDrawer = document.getElementById('marketCartDrawer');

      if (mobileBar) {
        if (!itemCount) {
          mobileBar.hidden = true;
        } else {
          mobileBar.hidden = false;
          if (mobileCountNode) mobileCountNode.textContent = String(itemCount);
          if (mobileTotalNode) mobileTotalNode.textContent = money(total);
          if (mobileViewBtn) {
            mobileViewBtn.onclick = function () {
              if (cartDrawer) {
                cartDrawer.hidden = false;
                cartDrawer.setAttribute('aria-hidden', 'false');
                // render drawer content
                cartDrawer.innerHTML = `
                  <div class="drawer-header">
                    <h3>Your basket (${itemCount})</h3>
                    <button id="cartDrawerClose" class="button button-secondary">Close</button>
                  </div>
                  <div class="drawer-items">${state.cart.length ? state.cart.map((item) => `
                    <div class="drawer-item">
                      <div>
                        <strong>${escapeHtml(item.name)}</strong>
                        <div class="ingredient-meta"><span class="pill-tag">${escapeHtml(item.sourceLabel || 'CookOnline')}</span> ${item.unit ? `<span class="summary-muted">${escapeHtml(item.unit)}</span>` : ''}</div>
                      </div>
                      <div class="drawer-line">
                        <div class="cart-actions">
                          <button class="small-button" type="button" data-cart-action="decrement" data-cart-slug="${escapeHtml(item.slug)}">-</button>
                          <span>${escapeHtml(String(item.quantity || 1))}</span>
                          <button class="small-button" type="button" data-cart-action="increment" data-cart-slug="${escapeHtml(item.slug)}">+</button>
                        </div>
                        <strong class="cart-total">${money(Number(item.price || 0) * Number(item.quantity || 1))}</strong>
                        <button class="small-button" type="button" data-cart-action="remove" data-cart-slug="${escapeHtml(item.slug)}">Remove</button>
                      </div>
                    </div>
                  `).join('') : '<div class="empty-state">Your cart is empty.</div>'}</div>
                  <div class="drawer-summary">
                    <div class="summary-row"><span>Subtotal</span><strong>${money(subtotal)}</strong></div>
                    <div class="summary-row"><span>Delivery</span><strong>${money(delivery)}</strong></div>
                    <div class="summary-row"><span>Total</span><strong>${money(total)}</strong></div>
                    <div class="button-row"><a class="button button-secondary" href="${pageUrlWithReferral('cart')}">View cart</a> <a class="button button-primary" href="${pageUrlWithReferral('checkout')}">Checkout</a></div>
                  </div>
                `;
                // attach close handler
                const closeBtn = document.getElementById('cartDrawerClose');
                if (closeBtn) closeBtn.onclick = function () { cartDrawer.hidden = true; cartDrawer.setAttribute('aria-hidden', 'true'); };
              }
            };
          }
          if (mobileCheckoutBtn) {
            // ensure checkout link is correct
            mobileCheckoutBtn.setAttribute('href', pageUrlWithReferral('checkout'));
          }
        }
      }
    }
  }

  function distanceCopy(market) {
    if (state.userLocation && state.userLocation.lat != null && state.userLocation.lng != null && market.lat != null && market.lng != null) {
      const distance = haversineKm(state.userLocation.lat, state.userLocation.lng, market.lat, market.lng);
      return `${distance.toFixed(1)} km`;
    }
    return market.eta || "Nearby";
  }

  function bindGlobalCartControls() {
    document.addEventListener("click", function (event) {
      const actionButton = event.target.closest("[data-cart-action]");
      if (actionButton) {
        event.preventDefault();
        const action = actionButton.dataset.cartAction || "";
        const slug = actionButton.dataset.cartSlug || "";
        if (!slug) {
          return;
        }
        if (action === "increment") {
          updateCartQuantity(slug, 1);
        }
        if (action === "decrement") {
          updateCartQuantity(slug, -1);
        }
        if (action === "remove") {
          removeCartItem(slug);
        }
      }
    });
  }

  function markCurrentNav() {
    const links = document.querySelectorAll(".site-menu a");
    const currentPath = (window.location.pathname || "/").replace(/\/$/, "") || "/";
    links.forEach((link) => {
      const linkUrl = new URL(link.href, window.location.origin);
      const linkPath = linkUrl.pathname.replace(/\/$/, "") || "/";
      if (linkPath === currentPath) {
        link.classList.add("current");
      }
    });
  }

  function initNav() {
    const header = document.getElementById("siteHeader");
    const toggle = document.getElementById("navToggle");
    if (!header || !toggle) {
      return;
    }

    toggle.addEventListener("click", function () {
      const nextState = !header.classList.contains("menu-open");
      header.classList.toggle("menu-open", nextState);
      document.body.classList.toggle("nav-open", nextState);
      toggle.setAttribute("aria-expanded", nextState ? "true" : "false");
    });

    document.addEventListener("click", function (event) {
      if (!header.classList.contains("menu-open")) {
        return;
      }
      if (header.contains(event.target)) {
        return;
      }
      header.classList.remove("menu-open");
      document.body.classList.remove("nav-open");
      toggle.setAttribute("aria-expanded", "false");
    });
  }

  function showInline(id, message, tone) {
    const node = document.getElementById(id);
    if (!node) {
      return;
    }
    node.hidden = false;
    node.className = `notice-card notice-card--${tone || "soft"}`;
    node.textContent = message;
  }

  function initCookieBanner() {
    const pluginSignals = [
      "cookieyes-consent",
      "cookie_notice_accepted",
      "viewed_cookie_policy",
      "cookielawinfo-checkbox-necessary",
      "cmplz_banner-status",
      "complianz_consent_status",
      "cookieadmin_consent",
      "cookieadmin_status"
    ];

    function storedConsent() {
      try {
        const localValue = window.localStorage.getItem(storageKeys.cookieConsent);
        if (localValue === "accepted" || localValue === "rejected") {
          return localValue;
        }
      } catch (error) {
        // Ignore storage failures quietly.
      }

      const fallback = readCookie(storageKeys.cookieConsent);
      if (fallback === "accepted" || fallback === "rejected") {
        return fallback;
      }

      const cookieString = document.cookie || "";
      return pluginSignals.some((signal) => cookieString.includes(`${signal}=`)) ? "accepted" : "";
    }

    function rememberConsent(choice) {
      try {
        window.localStorage.setItem(storageKeys.cookieConsent, choice);
      } catch (error) {
        // Ignore storage failures quietly.
      }
      setCookie(storageKeys.cookieConsent, choice, 180);
      document.documentElement.classList.add("cookie-consent-set");
      document.body.classList.add("cookie-consent-set");
      hideThirdPartyCookieBanners();
    }

    function cookieLabel(node) {
      return String(node.textContent || node.getAttribute("aria-label") || "")
        .trim()
        .toLowerCase();
    }

    function findThirdPartyCookieRoots() {
      const roots = new Set();
      const selectorMatches = document.querySelectorAll(
        ".cookieadmin, [class*='cookieadmin'], [id*='cookieadmin'], .cky-consent-container, #cookie-law-info-bar, .cookie-notice-container, .cmplz-cookiebanner, #cookie-notice, .cli-bar-container"
      );

      selectorMatches.forEach((node) => {
        roots.add(node);
      });

      document.querySelectorAll("div, section, aside, dialog").forEach((node) => {
        const label = cookieLabel(node);
        if (!label) {
          return;
        }
        if (label.includes("powered by cookieadmin") || label.includes("we respect your privacy")) {
          roots.add(node);
        }
      });

      return Array.from(roots).filter(Boolean);
    }

    function tagThirdPartyCookieBanners() {
      return findThirdPartyCookieRoots().map((node) => {
        node.classList.add("cookonline-thirdparty-cookie");
        return node;
      });
    }

    function hideThirdPartyCookieBanners() {
      tagThirdPartyCookieBanners().forEach((node) => {
        node.classList.add("is-hidden");
        node.style.display = "none";
      });
    }

    function bindThirdPartyCookieActions() {
      tagThirdPartyCookieBanners().forEach((root) => {
        root.querySelectorAll("button, a").forEach((button) => {
          if (button.dataset.cookonlineCookieBound === "yes") {
            return;
          }
          button.dataset.cookonlineCookieBound = "yes";

          const label = cookieLabel(button);
          if (!label) {
            return;
          }

          if (label.includes("accept")) {
            button.addEventListener("click", function () {
              rememberConsent(label.includes("all") ? "accepted" : "saved");
            });
            return;
          }

          if (label.includes("reject") || label.includes("decline")) {
            button.addEventListener("click", function () {
              rememberConsent("rejected");
            });
            return;
          }

          if (label.includes("save")) {
            button.addEventListener("click", function () {
              rememberConsent("saved");
            });
          }
        });
      });
    }

    function syncCookieBanners() {
      const consent = storedConsent();
      tagThirdPartyCookieBanners();
      bindThirdPartyCookieActions();
      hideThirdPartyCookieBanners();

      if (consent) {
        document.documentElement.classList.add("cookie-consent-set");
        document.body.classList.add("cookie-consent-set");
        return;
      }
    }

    syncCookieBanners();

    const observer = new MutationObserver(function () {
      syncCookieBanners();
    });

    if (document.body) {
      observer.observe(document.body, { childList: true, subtree: true });
    }
  }

  function setupAuthButtons() {
    ["cookonline-google-signup", "cookonline-facebook-signup"].forEach((id) => {
      const button = document.getElementById(id);
      if (!button) {
        return;
      }

      const oauthUrl = button.dataset.oauthUrl || "";
      const unavailable = button.dataset.authUnavailable === "1" || !oauthUrl;
      const provider = button.dataset.provider === "facebook" ? "Facebook" : "Google";
      const mode = button.dataset.authMode === "signin" ? "signin" : "signup";
      const unavailableMessage = mode === "signin"
        ? `${provider} sign in is not configured yet. Please continue with email or phone number.`
        : `${provider} signup is not configured yet. Please continue with email.`;

      button.addEventListener("click", function (event) {
        if (unavailable) {
          event.preventDefault();
          showInline("authStatusCard", unavailableMessage, "soft");
          return;
        }
        button.classList.add("is-loading");
      });
    });
  }

  function initSignupPage() {
    if (currentPage !== "get-meal-signup") {
      return;
    }

    const methodScreen = document.getElementById("cookonlineMethodScreen");
    const formShell = document.getElementById("getMealSignupFormShell");
    const heading = document.getElementById("signupFormHeading");
    const backButton = document.getElementById("signupBackButton");
    const methodField = document.getElementById("signupMethodField");
    const emailField = document.getElementById("signupEmailField");
    const emailFieldWrap = document.querySelector(".field-email");
    const emailButton = document.getElementById("cookonline-email-signup");
    const phoneButton = document.getElementById("cookonline-phone-signup");

    if (!methodScreen || !formShell || !heading || !methodField || !emailButton || !phoneButton) {
      return;
    }

    function setMethod(mode, syncUrl) {
      const method = mode === "phone" ? "phone" : "email";
      methodScreen.hidden = true;
      formShell.hidden = false;
      formShell.classList.add("is-visible");
      formShell.dataset.method = method;
      methodField.value = method;

      if (method === "phone") {
        heading.textContent = "Sign up with phone number";
        if (emailFieldWrap) {
          emailFieldWrap.hidden = true;
        }
        if (emailField) {
          emailField.required = false;
          emailField.disabled = true;
          emailField.value = "";
        }
      } else {
        heading.textContent = "Sign up with email";
        if (emailFieldWrap) {
          emailFieldWrap.hidden = false;
        }
        if (emailField) {
          emailField.required = true;
          emailField.disabled = false;
        }
      }

      if (syncUrl) {
        const url = new URL(window.location.href);
        url.searchParams.set("method", method);
        window.history.replaceState({}, "", url.toString());
      }
    }

    function resetMethod(syncUrl) {
      methodScreen.hidden = false;
      formShell.hidden = true;
      formShell.classList.remove("is-visible");
      formShell.removeAttribute("data-method");
      if (emailFieldWrap) {
        emailFieldWrap.hidden = false;
      }
      if (emailField) {
        emailField.required = true;
        emailField.disabled = false;
      }
      if (syncUrl) {
        const url = new URL(window.location.href);
        url.searchParams.delete("method");
        window.history.replaceState({}, "", url.toString());
      }
    }

    emailButton.addEventListener("click", function (event) {
      event.preventDefault();
      setMethod("email", true);
    });

    phoneButton.addEventListener("click", function (event) {
      event.preventDefault();
      setMethod("phone", true);
    });

    if (backButton) {
      backButton.addEventListener("click", function () {
        resetMethod(true);
      });
    }

    if (formShell.dataset.initialMethod) {
      setMethod(formShell.dataset.initialMethod, false);
    } else {
      resetMethod(false);
    }
  }

  function initSigninPage() {
    if (currentPage !== "sign-in") {
      return;
    }

    const methodScreen = document.getElementById("cookonlineSigninMethodScreen");
    const formShell = document.getElementById("cookonlineSigninFormShell");
    const heading = document.getElementById("signinFormHeading");
    const backButton = document.getElementById("signinBackButton");
    const methodField = document.getElementById("signinMethodField");
    const identityField = document.getElementById("signinIdentityField");
    const identityLabel = document.getElementById("signinIdentityLabel");
    const emailButton = document.getElementById("cookonline-email-signin");
    const phoneButton = document.getElementById("cookonline-phone-signin");

    if (!methodScreen || !formShell || !heading || !methodField || !identityField || !identityLabel || !emailButton || !phoneButton) {
      return;
    }

    function setMethod(mode, syncUrl) {
      const method = mode === "phone" ? "phone" : "email";
      methodScreen.hidden = true;
      formShell.hidden = false;
      formShell.classList.add("is-visible");
      formShell.dataset.method = method;
      methodField.value = method;

      if (method === "phone") {
        heading.textContent = "Sign in with phone number";
        identityLabel.textContent = "Phone number";
        identityField.type = "tel";
        identityField.inputMode = "tel";
        identityField.autocomplete = "tel";
        identityField.placeholder = "+234 801 234 5678";
      } else {
        heading.textContent = "Sign in with email";
        identityLabel.textContent = "Email address";
        identityField.type = "email";
        identityField.inputMode = "email";
        identityField.autocomplete = "username";
        identityField.placeholder = "adaobi@example.com";
      }

      if (syncUrl) {
        const url = new URL(window.location.href);
        url.searchParams.set("method", method);
        window.history.replaceState({}, "", url.toString());
      }
    }

    function resetMethod(syncUrl) {
      methodScreen.hidden = false;
      formShell.hidden = true;
      formShell.classList.remove("is-visible");
      formShell.removeAttribute("data-method");

      if (syncUrl) {
        const url = new URL(window.location.href);
        url.searchParams.delete("method");
        window.history.replaceState({}, "", url.toString());
      }
    }

    emailButton.addEventListener("click", function (event) {
      event.preventDefault();
      setMethod("email", true);
    });

    phoneButton.addEventListener("click", function (event) {
      event.preventDefault();
      setMethod("phone", true);
    });

    if (backButton) {
      backButton.addEventListener("click", function () {
        resetMethod(true);
      });
    }

    if (formShell.dataset.initialMethod) {
      setMethod(formShell.dataset.initialMethod, false);
    } else {
      resetMethod(false);
    }
  }

  function initMealsPage() {
    if (currentPage !== "meals") {
      return;
    }
    pageRenderers.meals = function () {};
  }

  function ingredientPriceFor(name) {
    const text = String(name || "").toLowerCase();
    if (text.includes("rice")) {
      return 1800;
    }
    if (text.includes("tomato")) {
      return 3900;
    }
    if (text.includes("pepper")) {
      return 900;
    }
    if (text.includes("onion")) {
      return 450;
    }
    if (text.includes("oil")) {
      return 2200;
    }
    if (text.includes("meat") || text.includes("fish") || text.includes("catfish") || text.includes("protein")) {
      return 6500;
    }
    if (text.includes("leaf") || text.includes("vegetable") || text.includes("okra")) {
      return 1200;
    }
    if (text.includes("season")) {
      return 700;
    }
    return 1500;
  }

  function normalizeRecipes() {
    return safeArray(data.recipes).map((recipe, index) => {
      const recipeName = String(recipe.name || `Meal ${index + 1}`);
      const typeLabel = String(recipe.type || recipe.description || recipeName);
      const mealTypes = typeLabel.split("/").map((entry) => entry.trim()).filter(Boolean);
      const ingredients = safeArray(recipe.ingredients).map((ingredient, ingredientIndex) => ({
        slug: slugify(`${recipe.id || recipeName}-${ingredient.name || ingredientIndex}`),
        name: String(ingredient.name || `Ingredient ${ingredientIndex + 1}`),
        qty: Math.max(1, Math.round(Number(ingredient.qty || 1))),
        unit: String(ingredient.unit || "unit"),
        price: ingredient.price ? Number(ingredient.price) : ingredientPriceFor(ingredient.name),
        optional: Boolean(ingredient.optional) || ingredientIndex >= Math.max(3, safeArray(recipe.ingredients).length - 2)
      }));

      return {
        id: String(recipe.id || slugify(recipeName)),
        name: recipeName,
        description: String(recipe.description || "Build the ingredient basket for this meal."),
        mealTypes: mealTypes.length ? mealTypes : [recipeName],
        ingredients
      };
    });
  }

  function getMealBuilderState(recipes) {
    const firstRecipe = recipes[0];
    const selectedRecipe = recipes.find((recipe) => recipe.id === state.mealBuilder.recipeId) || firstRecipe;
    if (!selectedRecipe) {
      return null;
    }

    if (!state.mealBuilder.recipeId) {
      state.mealBuilder = {
        recipeId: selectedRecipe.id,
        servings: 4,
        mealType: selectedRecipe.mealTypes[0] || selectedRecipe.name,
        removed: [],
        quantities: {}
      };
      writeStore(storageKeys.mealBuilder, state.mealBuilder);
    }

    return {
      recipeId: selectedRecipe.id,
      servings: Math.max(1, Math.round(Number(state.mealBuilder.servings || 4))),
      mealType: state.mealBuilder.mealType || selectedRecipe.mealTypes[0] || selectedRecipe.name,
      removed: safeArray(state.mealBuilder.removed),
      quantities: state.mealBuilder.quantities || {}
    };
  }

  function scaledQuantity(baseQty, servings) {
    return Math.max(1, Math.round((Number(baseQty || 1) * Math.max(1, Number(servings || 4))) / 4));
  }

  function initCookYourMealPage() {
    if (currentPage !== "cook-your-meal") {
      return;
    }

    const recipes = normalizeRecipes();
    const catalog = document.getElementById("recipeCatalog");
    const builderPanel = document.getElementById("mealBuilderPanel");
    const summaryNode = document.getElementById("cookMealSummary");

    if (!catalog || !builderPanel || !recipes.length) {
      if (catalog) {
        catalog.innerHTML = emptyState("Meal options will appear here once recipes are available.");
      }
      if (builderPanel) {
        builderPanel.innerHTML = emptyState("No recipe data is available right now.");
      }
      return;
    }

    function setBuilderState(nextState) {
      state.mealBuilder = { ...state.mealBuilder, ...nextState };
      writeStore(storageKeys.mealBuilder, state.mealBuilder);
    }

    function render() {
      const builderState = getMealBuilderState(recipes);
      const selectedRecipe = recipes.find((recipe) => recipe.id === builderState.recipeId) || recipes[0];
      const totalEstimate = selectedRecipe.ingredients.reduce((sum, ingredient) => {
        const quantity = Number(builderState.quantities[ingredient.slug] || scaledQuantity(ingredient.qty, builderState.servings));
        if (ingredient.optional && builderState.removed.includes(ingredient.slug)) {
          return sum;
        }
        return sum + quantity * Number(ingredient.price || 0);
      }, 0);

      catalog.innerHTML = recipes.map((recipe) => `
        <article class="card recipe-card ${recipe.id === selectedRecipe.id ? "is-active" : ""}">
          <h3>${escapeHtml(recipe.name)}</h3>
          <p>${escapeHtml(recipe.description)}</p>
          <div class="ingredient-meta">
            <span class="pill-tag">${escapeHtml(recipe.mealTypes.join(" / "))}</span>
          </div>
          <button class="button ${recipe.id === selectedRecipe.id ? "button-primary" : "button-secondary"}" type="button" data-recipe-id="${escapeHtml(recipe.id)}">
            ${recipe.id === selectedRecipe.id ? "Selected" : "Build basket"}
          </button>
        </article>
      `).join("");

      builderPanel.innerHTML = `
        <div class="builder-header">
          <p class="eyebrow">Cook your meal</p>
          <h2>${escapeHtml(selectedRecipe.name)}</h2>
          <p>${escapeHtml(selectedRecipe.description)}</p>
        </div>
        <div class="builder-controls">
          <label class="field">
            <span>Meal type</span>
            <select id="mealTypeSelect">
              ${selectedRecipe.mealTypes.map((mealType) => `<option value="${escapeHtml(mealType)}"${mealType === builderState.mealType ? " selected" : ""}>${escapeHtml(mealType)}</option>`).join("")}
            </select>
          </label>
          <label class="field">
            <span>Servings</span>
            <select id="mealServingSelect">
              ${[2, 4, 6, 8].map((servings) => `<option value="${servings}"${servings === builderState.servings ? " selected" : ""}>${servings} servings</option>`).join("")}
            </select>
          </label>
        </div>
        <div class="summary-card">
          <div class="summary-row"><span>Estimated basket value</span><strong>${money(totalEstimate)}</strong></div>
          <div class="summary-row"><span>Optional ingredients</span><strong>${selectedRecipe.ingredients.filter((ingredient) => ingredient.optional).length}</strong></div>
        </div>
        <div class="ingredient-list">
          ${selectedRecipe.ingredients.map((ingredient) => {
            const removed = ingredient.optional && builderState.removed.includes(ingredient.slug);
            const quantity = Number(builderState.quantities[ingredient.slug] || scaledQuantity(ingredient.qty, builderState.servings));
            return `
              <article class="ingredient-item ${removed ? "is-removed" : ""}">
                <header>
                  <div>
                    <h3>${escapeHtml(ingredient.name)}</h3>
                    <div class="ingredient-meta">
                      <span class="pill-tag">${ingredient.optional ? "Optional" : "Mandatory"}</span>
                      <span class="summary-muted">${escapeHtml(`${quantity} ${ingredient.unit}`)}</span>
                    </div>
                  </div>
                  <strong>${money(quantity * Number(ingredient.price || 0))}</strong>
                </header>
                <div class="ingredient-actions">
                  <div class="quantity-control">
                    <button class="small-button" type="button" data-meal-action="decrement-ingredient" data-ingredient-slug="${escapeHtml(ingredient.slug)}">-</button>
                    <span>${escapeHtml(String(quantity))}</span>
                    <button class="small-button" type="button" data-meal-action="increment-ingredient" data-ingredient-slug="${escapeHtml(ingredient.slug)}">+</button>
                  </div>
                  ${ingredient.optional ? `<button class="small-button" type="button" data-meal-action="toggle-optional" data-ingredient-slug="${escapeHtml(ingredient.slug)}">${removed ? "Add back" : "Remove"}</button>` : ""}
                </div>
              </article>
            `;
          }).join("")}
        </div>
        <button class="button button-primary button-full" type="button" id="addMealBasketButton">Add ingredients to cart</button>
      `;

      if (summaryNode) {
        summaryNode.innerHTML = `
          <div class="summary-row"><span>Meal</span><strong>${escapeHtml(selectedRecipe.name)}</strong></div>
          <div class="summary-row"><span>Type</span><strong>${escapeHtml(builderState.mealType)}</strong></div>
          <div class="summary-row"><span>Servings</span><strong>${escapeHtml(String(builderState.servings))}</strong></div>
          <div class="summary-row"><span>Estimate</span><strong>${money(totalEstimate)}</strong></div>
        `;
      }
    }

    pageRenderers["cook-your-meal"] = render;
    render();

    catalog.addEventListener("click", function (event) {
      const button = event.target.closest("[data-recipe-id]");
      if (!button) {
        return;
      }
      const recipe = recipes.find((entry) => entry.id === button.dataset.recipeId);
      if (!recipe) {
        return;
      }
      setBuilderState({
        recipeId: recipe.id,
        servings: 4,
        mealType: recipe.mealTypes[0] || recipe.name,
        removed: [],
        quantities: {}
      });
      render();
    });

    builderPanel.addEventListener("change", function (event) {
      if (event.target.id === "mealTypeSelect") {
        setBuilderState({ mealType: event.target.value });
        render();
      }
      if (event.target.id === "mealServingSelect") {
        setBuilderState({ servings: Math.max(1, Number(event.target.value || 4)), quantities: {} });
        render();
      }
    });

    builderPanel.addEventListener("click", function (event) {
      const actionButton = event.target.closest("[data-meal-action], #addMealBasketButton");
      if (!actionButton) {
        return;
      }
      const builderState = getMealBuilderState(recipes);
      const selectedRecipe = recipes.find((recipe) => recipe.id === builderState.recipeId) || recipes[0];
      const ingredientSlug = actionButton.dataset.ingredientSlug || "";
      if (actionButton.id === "addMealBasketButton") {
        const nextCart = normalizeCart(state.cart);
        selectedRecipe.ingredients.forEach((ingredient) => {
          const removed = ingredient.optional && builderState.removed.includes(ingredient.slug);
          if (removed) {
            return;
          }
          const quantity = Number(builderState.quantities[ingredient.slug] || scaledQuantity(ingredient.qty, builderState.servings));
          const slug = `meal-${selectedRecipe.id}-${ingredient.slug}`;
          const existing = nextCart.find((item) => item.slug === slug);
          if (existing) {
            existing.quantity += quantity;
            return;
          }
          nextCart.push({
            slug,
            name: ingredient.name,
            price: ingredient.price,
            quantity,
            unit: ingredient.unit,
            source: "cook",
            sourceLabel: "Cook your meal",
            marketId: 0,
            marketName: ""
          });
        });
        state.cart = normalizeCart(nextCart);
        writeStore(storageKeys.cart, state.cart);
        renderCartViews();
        render();
        showInline("cookMealSummary", "Ingredient basket added to cart.", "success");
        return;
      }

      const currentQuantity = Number(builderState.quantities[ingredientSlug] || 1);
      if (actionButton.dataset.mealAction === "increment-ingredient") {
        setBuilderState({
          quantities: { ...builderState.quantities, [ingredientSlug]: currentQuantity + 1 }
        });
      }
      if (actionButton.dataset.mealAction === "decrement-ingredient") {
        setBuilderState({
          quantities: { ...builderState.quantities, [ingredientSlug]: Math.max(1, currentQuantity - 1) }
        });
      }
      if (actionButton.dataset.mealAction === "toggle-optional") {
        const removed = safeArray(builderState.removed);
        const nextRemoved = removed.includes(ingredientSlug)
          ? removed.filter((entry) => entry !== ingredientSlug)
          : removed.concat(ingredientSlug);
        setBuilderState({ removed: nextRemoved });
      }
      render();
    });
  }

  function haversineKm(lat1, lng1, lat2, lng2) {
    const toRadians = (value) => (value * Math.PI) / 180;
    const earthRadiusKm = 6371;
    const deltaLat = toRadians(Number(lat2) - Number(lat1));
    const deltaLng = toRadians(Number(lng2) - Number(lng1));
    const a = Math.sin(deltaLat / 2) * Math.sin(deltaLat / 2) +
      Math.cos(toRadians(lat1)) * Math.cos(toRadians(lat2)) *
      Math.sin(deltaLng / 2) * Math.sin(deltaLng / 2);
    return earthRadiusKm * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
  }

  function initMarketsPage() {
    if (currentPage !== "markets") {
      return;
    }

    const locationScreen = document.getElementById("marketLocationScreen");
    const storefront = document.getElementById("marketStorefront");
    const locationSelect = document.getElementById("marketLocationSelect");
    const locationContinue = document.getElementById("marketLocationContinue");
    const locationMessage = document.getElementById("marketLocationMessage");
    const marketPicker = document.getElementById("marketPickerPanel");
    const backToLocationButton = document.getElementById("marketBackToLocation");
    const comingSoon = document.getElementById("marketComingSoon");
    const marketList = document.getElementById("marketList");
    const offerStrip = document.getElementById("marketOfferStrip");
    const filters = document.getElementById("marketCategoryFilters");
    const itemsGrid = document.getElementById("marketItems");
    const searchInput = document.getElementById("marketSearchInput");
    const sortSelect = document.getElementById("marketSortSelect");
    const availabilitySelect = document.getElementById("marketAvailabilitySelect");
    const changeMarketButton = document.getElementById("changeMarketButton");
    const marketBadge = document.getElementById("storefrontMarketBadge");
    const productsHeading = document.getElementById("marketProductsHeading");
    const trolleyRoute = document.getElementById("marketTrolleyRoute");
    const trolleyItems = document.getElementById("marketTrolleyItems");
    const trolleySummary = document.getElementById("marketTrolleySummary");
    const trolleyCount = document.getElementById("marketTrolleyCount");
    const mobileTrolley = document.getElementById("marketMobileTrolley");
    const offerTabs = [
      "Fresh Market Picks",
      "Weekly Essentials",
      "Best Value",
      "Local Staples",
      "CookOnline Recommended"
    ];
    const categoryTabs = [
      { id: "all", label: "All" },
      { id: "Vegetables", label: "Vegetables" },
      { id: "Grains & Rice", label: "Grains & Rice" },
      { id: "Meat & Fish", label: "Meat & Fish" },
      { id: "Oils & Seasoning", label: "Oils & Seasoning" },
      { id: "Tubers", label: "Tubers" },
      { id: "Fruits", label: "Fruits" },
      { id: "Pantry", label: "Pantry" },
      { id: "Drinks & Others", label: "Drinks & Others" }
    ];
    let activeCity = "";
    let activeMarketId = "";
    let activeCategory = "all";
    let searchTerm = "";
    let sortMode = "featured";
    let availabilityMode = "all";

    if (!locationScreen || !storefront || !locationSelect || !locationContinue || !marketPicker || !comingSoon || !marketList || !offerStrip || !filters || !itemsGrid) {
      return;
    }

    function fallbackImage(name, tone) {
      const encodedName = encodeURIComponent(String(name || "Item"));
      const color = encodeURIComponent(tone || "#f97316");
      const svg = `<svg xmlns="http://www.w3.org/2000/svg" width="640" height="480" viewBox="0 0 640 480"><defs><linearGradient id="g" x1="0" x2="1" y1="0" y2="1"><stop stop-color="#fff7ed"/><stop offset="1" stop-color="${tone || "#fed7aa"}"/></linearGradient></defs><rect width="640" height="480" rx="42" fill="url(#g)"/><circle cx="504" cy="90" r="78" fill="${tone || "#f97316"}" opacity=".18"/><circle cx="120" cy="392" r="92" fill="${tone || "#f97316"}" opacity=".14"/><text x="50%" y="48%" dominant-baseline="middle" text-anchor="middle" font-family="Arial, sans-serif" font-size="46" font-weight="800" fill="${tone || "#c2410c"}">${String(name || "Item").replace(/&/g, "&amp;")}</text><text x="50%" y="61%" dominant-baseline="middle" text-anchor="middle" font-family="Arial, sans-serif" font-size="22" font-weight="700" fill="#6b7280">CookOnline market pick</text></svg>`;
      return `data:image/svg+xml;charset=UTF-8,${encodeURIComponent(svg).replace(encodedName, encodedName).replace(color, color)}`;
    }

    function fallbackProducts() {
      return [
        { slug: "tomatoes", name: "Basket Tomatoes", description: "Firm red tomatoes selected for stew, jollof rice, sauces, and everyday cooking.", category: "Vegetables", unit: "per basket", price: 4000, oldPrice: 4500, promoLabel: "Fresh pick", tag: "Fresh", tone: "#ef4444" },
        { slug: "fresh-pepper", name: "Fresh Pepper", description: "Hot market pepper for Nigerian soups, stews, pepper sauce, and blends.", category: "Vegetables", unit: "per paint bucket", price: 2500, oldPrice: 2800, promoLabel: "Local deal", tag: "Fresh", tone: "#dc2626" },
        { slug: "onions", name: "Red Onions", description: "Aromatic onions for rice, stew base, soups, sauces, and grilling.", category: "Vegetables", unit: "per paint bucket", price: 2800, oldPrice: null, promoLabel: "Weekly essential", tag: "Fresh", tone: "#a855f7" },
        { slug: "rice", name: "Local Rice", description: "Everyday Nigerian rice suitable for jollof, white rice, fried rice, and family meals.", category: "Grains & Rice", unit: "per paint bucket", price: 4500, oldPrice: 5000, promoLabel: "Best value", tag: "Staple", tone: "#f59e0b" },
        { slug: "beans", name: "Brown Beans", description: "Clean brown beans for porridge, moi moi, akara, and protein-rich family meals.", category: "Grains & Rice", unit: "per paint bucket", price: 3800, oldPrice: null, promoLabel: "Local staple", tag: "Staple", tone: "#92400e" },
        { slug: "garri", name: "White Garri", description: "Crisp garri for drinking, eba, and quick household staples.", category: "Pantry", unit: "per paint bucket", price: 2200, oldPrice: 2500, promoLabel: "Pantry saver", tag: "Staple", tone: "#facc15" },
        { slug: "yam", name: "Fresh Yam Tuber", description: "Good-size yam tuber for boiling, frying, porridge, or pounded yam prep.", category: "Tubers", unit: "per tuber", price: 1800, oldPrice: null, promoLabel: "Weekly essential", tag: "Fresh", tone: "#d97706" },
        { slug: "plantain", name: "Ripe Plantain", description: "Sweet ripe plantain bunch for frying, roasting, boiling, or family breakfast plates.", category: "Fruits", unit: "per bunch", price: 4100, oldPrice: 4500, promoLabel: "Market favourite", tag: "Fresh", tone: "#eab308" },
        { slug: "vegetable-oil", name: "Vegetable Oil", description: "Clear cooking oil for frying, stew preparation, and everyday kitchen use.", category: "Oils & Seasoning", unit: "per bottle", price: 2300, oldPrice: null, promoLabel: "Pantry staple", tag: "Pantry", tone: "#f97316" },
        { slug: "crayfish", name: "Dried Crayfish", description: "Aromatic crayfish for soups, stews, sauces, and traditional seasoning depth.", category: "Meat & Fish", unit: "per cup", price: 1500, oldPrice: null, promoLabel: "Soup ingredient", tag: "Soup", tone: "#fb923c" },
        { slug: "stockfish", name: "Stockfish Piece", description: "Firm stockfish pieces for traditional soups and rich Nigerian cooking.", category: "Meat & Fish", unit: "per piece", price: 3500, oldPrice: 3900, promoLabel: "Soup bundle", tag: "Soup", tone: "#94a3b8" },
        { slug: "chicken", name: "Fresh Chicken", description: "Fresh chicken cuts for stew, soups, grilling, frying, and family meals.", category: "Meat & Fish", unit: "per kg", price: 4000, oldPrice: null, promoLabel: "Protein pick", tag: "Protein", tone: "#fca5a5" },
        { slug: "beef", name: "Fresh Beef", description: "Market beef cuts for stew, soups, sauces, and weekend cooking.", category: "Meat & Fish", unit: "per kg", price: 7000, oldPrice: 7600, promoLabel: "Premium cut", tag: "Protein", tone: "#991b1b" },
        { slug: "fresh-fish", name: "Fresh Fish", description: "Fresh fish suitable for pepper soup, stew, grilling, and local dishes.", category: "Meat & Fish", unit: "per kg", price: 4500, oldPrice: null, promoLabel: "Fresh catch", tag: "Fresh", tone: "#38bdf8" },
        { slug: "ugu", name: "Ugu Leaves", description: "Fresh ugu bunches for vegetable soup, sauces, and nutrient-rich meals.", category: "Vegetables", unit: "per bunch", price: 500, oldPrice: null, promoLabel: "Fresh market pick", tag: "Fresh", tone: "#16a34a" },
        { slug: "okra", name: "Fresh Okra", description: "Tender okra for okra soup, sauces, and quick vegetable meals.", category: "Vegetables", unit: "per bowl", price: 800, oldPrice: null, promoLabel: "Fresh pick", tag: "Fresh", tone: "#22c55e" },
        { slug: "carrot", name: "Carrot Bunch", description: "Crunchy carrots for fried rice, salads, stews, and healthy snacks.", category: "Vegetables", unit: "per bunch", price: 1200, oldPrice: null, promoLabel: "Colourful veg", tag: "Fresh", tone: "#f97316" },
        { slug: "cabbage", name: "Cabbage Head", description: "Fresh cabbage heads for salads, stir fry, fried rice, and sides.", category: "Vegetables", unit: "per head", price: 1500, oldPrice: 1700, promoLabel: "Fresh deal", tag: "Fresh", tone: "#86efac" },
        { slug: "seasoning-cubes", name: "Seasoning Cubes", description: "Popular seasoning cubes for soups, stew bases, rice dishes, and everyday cooking.", category: "Oils & Seasoning", unit: "per pack", price: 900, oldPrice: null, promoLabel: "CookOnline recommended", tag: "Seasoning", tone: "#f97316" },
        { slug: "salt", name: "Table Salt", description: "Essential kitchen salt for seasoning and daily cooking.", category: "Oils & Seasoning", unit: "per pack", price: 500, oldPrice: null, promoLabel: "Essential", tag: "Seasoning", tone: "#94a3b8" },
        { slug: "palm-oil", name: "Palm Oil", description: "Rich red palm oil for soups, beans, sauces, and traditional Nigerian meals.", category: "Oils & Seasoning", unit: "per bottle", price: 1800, oldPrice: 2100, promoLabel: "Local staple", tag: "Staple", tone: "#ea580c" },
        { slug: "egusi", name: "Ground Egusi", description: "Ground egusi for thick, flavourful soups and weekend family cooking.", category: "Pantry", unit: "per paint bucket", price: 6500, oldPrice: null, promoLabel: "Soup ingredient", tag: "Soup", tone: "#fde047" },
        { slug: "ogbono", name: "Ogbono", description: "Quality ogbono for draw soup, paired with vegetables, fish, and meat.", category: "Pantry", unit: "per cup", price: 2000, oldPrice: null, promoLabel: "Soup ingredient", tag: "Soup", tone: "#a16207" },
        { slug: "irish-potatoes", name: "Irish Potatoes", description: "Fresh Irish potatoes for porridge, fries, stews, and breakfast plates.", category: "Tubers", unit: "per basket", price: 3000, oldPrice: 3400, promoLabel: "Weekly essential", tag: "Fresh", tone: "#ca8a04" }
      ].map((item) => ({
        ...item,
        image: fallbackImage(item.name, item.tone),
        stockStatus: item.slug === "stockfish" ? "out_of_stock" : "in_stock",
        salePrice: item.oldPrice && item.oldPrice > item.price ? item.price : null,
        regularPrice: item.oldPrice && item.oldPrice > item.price ? item.oldPrice : item.price
      }));
    }

    function normalizeStoreCategory(category, productName) {
      const text = `${category || ""} ${productName || ""}`.toLowerCase();
      if (/(vegetable|tomato|pepper|onion|ugu|ugwu|okra|waterleaf|scent|carrot|cabbage)/.test(text)) {
        return "Vegetables";
      }
      if (/(rice|grain|beans|garri|semo|flour|wheat|poundo)/.test(text)) {
        return "Grains & Rice";
      }
      if (/(meat|fish|beef|chicken|crayfish|stockfish|protein|seafood)/.test(text)) {
        return "Meat & Fish";
      }
      if (/(oil|season|maggi|knorr|salt|spice)/.test(text)) {
        return "Oils & Seasoning";
      }
      if (/(yam|potato|tuber)/.test(text)) {
        return "Tubers";
      }
      if (/(fruit|plantain|banana|apple|orange)/.test(text)) {
        return "Fruits";
      }
      return "Drinks & Others";
    }

    function normalizeStoreItem(item) {
      const regularPrice = Math.max(0, Number(item.regularPrice || item.price || 0));
      const salePrice = item.salePrice != null && item.salePrice !== "" ? Math.max(0, Number(item.salePrice || 0)) : null;
      const price = salePrice && salePrice < regularPrice ? salePrice : regularPrice;
      return {
        slug: String(item.slug || slugify(item.name || "ingredient")),
        name: String(item.name || "Ingredient"),
        category: normalizeStoreCategory(item.category, item.name),
        originalCategory: String(item.category || ""),
        unit: String(item.unit || "per unit"),
        description: String(item.description || "Fresh local-market ingredient selected for CookOnline shoppers."),
        promoLabel: String(item.promoLabel || item.tag || "Market pick"),
        price,
        regularPrice,
        salePrice,
        image: String(item.image || ""),
        tag: String(item.tag || ""),
        stockStatus: String(item.stockStatus || item.availability || "in_stock")
      };
    }

    function baseMarketProducts(marketName) {
      const suffix = marketName === "Market B" ? 100 : marketName === "Market C" ? 200 : 0;
      return fallbackProducts().map((item, index) => ({
        ...item,
        slug: `${item.slug}-${slugify(marketName)}`,
        price: Math.max(100, Number(item.price || 0) + suffix + (index % 3) * 50),
        regularPrice: Math.max(100, Number(item.regularPrice || item.price || 0) + suffix + (index % 3) * 50)
      }));
    }

    function fallbackMarkets() {
      return [
        { id: 9001, name: "Market A", city: "Port Harcourt", country: "Nigeria", status: "Active", specialty: "Fresh staples, vegetables, and everyday food items.", items: baseMarketProducts("Market A") },
        { id: 9002, name: "Market B", city: "Port Harcourt", country: "Nigeria", status: "Active", specialty: "Popular dry goods, grains, oils, and seasonings.", items: baseMarketProducts("Market B") },
        { id: 9003, name: "Market C", city: "Port Harcourt", country: "Nigeria", status: "Active", specialty: "Fresh produce, fish, meat, and soup ingredients.", items: baseMarketProducts("Market C") }
      ];
    }

    function marketSlug(market) {
      return slugify(market && market.name ? market.name : "market");
    }

    function storefrontMarkets() {
      const payloadMarkets = getMarkets()
        .filter((market) => market.city === "Port Harcourt")
        .map((market) => ({
          ...market,
          status: market.status === "Open" ? "Active" : (market.status || "Active"),
          specialty: market.specialty || "Fresh market essentials.",
          items: safeArray(market.items).map(normalizeStoreItem)
        }));
      const byName = new Map(payloadMarkets.map((market) => [String(market.name || "").toLowerCase(), market]));
      fallbackMarkets().forEach((fallbackMarket) => {
        const key = fallbackMarket.name.toLowerCase();
        if (!byName.has(key)) {
          byName.set(key, fallbackMarket);
          return;
        }
        const existing = byName.get(key);
        if (!safeArray(existing.items).length) {
          existing.items = fallbackMarket.items;
        }
      });
      return Array.from(byName.values()).sort((a, b) => String(a.name).localeCompare(String(b.name)));
    }

    const markets = storefrontMarkets();

    function selectedMarket() {
      return markets.find((market) => String(market.id) === String(activeMarketId || state.selectedMarketId)) || null;
    }

    function setUrlState(city, market) {
      if (!window.history || !window.history.replaceState) {
        return;
      }
      const nextUrl = new URL(window.location.href);
      if (city) {
        nextUrl.searchParams.set("location", slugify(city));
      } else {
        nextUrl.searchParams.delete("location");
      }
      if (market) {
        nextUrl.searchParams.set("market", marketSlug(market));
      } else {
        nextUrl.searchParams.delete("market");
      }
      window.history.replaceState({}, "", nextUrl.toString());
    }

    function clearStorefrontState() {
      activeMarketId = "";
      state.selectedMarketId = "";
      writeStore(storageKeys.selectedMarketId, "");
      activeCategory = "all";
      searchTerm = "";
      if (searchInput) {
        searchInput.value = "";
      }
      setUrlState(activeCity, null);
    }

    function selectCity(city) {
      activeCity = city;
      state.selectedCity = city;
      writeStore(storageKeys.selectedCity, city);
      clearStorefrontState();
      renderSelection();
    }

    function openStorefront(market) {
      if (!market) {
        return;
      }
      activeCity = "Port Harcourt";
      activeMarketId = String(market.id);
      state.selectedCity = activeCity;
      state.selectedMarketId = activeMarketId;
      writeStore(storageKeys.selectedCity, activeCity);
      writeStore(storageKeys.selectedMarketId, activeMarketId);
      setSelectedMarket(activeMarketId);
      setUrlState(activeCity, market);
      activeCategory = "all";
      searchTerm = "";
      if (searchInput) {
        searchInput.value = "";
      }
      renderStorefront();
      storefront.scrollIntoView({ behavior: "smooth", block: "start" });
    }

    function comingSoonMarkup(city) {
      const sharedMedia = data.comingSoonMedia || { type: "none" };
      const cityKey = slugify(city).replace(/-/g, "");
      const cityMedia = sharedMedia.cities && sharedMedia.cities[cityKey] ? sharedMedia.cities[cityKey] : null;
      const media = cityMedia && cityMedia.type !== "none" ? cityMedia : sharedMedia;
      let mediaMarkup = `
        <div class="coming-soon-placeholder">
          <span>CookOnline</span>
          <strong>${escapeHtml(city)}</strong>
          <small>Local-market ingredient shopping</small>
        </div>`;
      if (media.type === "image" && media.image) {
        mediaMarkup = `<img class="coming-soon-media" src="${escapeHtml(media.image)}" alt="${escapeHtml(city)} coming soon banner">`;
      }
      if (media.type === "video" && media.video) {
        mediaMarkup = `<video class="coming-soon-media" src="${escapeHtml(media.video)}" controls playsinline></video>`;
      }
      return `
        <article class="coming-soon-card">
          <div class="coming-soon-copy">
            <p class="eyebrow">Coming soon</p>
            <h2>CookOnline market shopping is coming soon to ${escapeHtml(city)}</h2>
            <p>We are preparing selected local market access for your city.</p>
            <div class="button-row">
              <a class="button button-primary" href="mailto:admin@cookonline.local?subject=${encodeURIComponent(`Notify me about CookOnline ${city}`)}">Notify me</a>
              <button class="button button-secondary" type="button" data-back-location="1">Back to location selection</button>
            </div>
          </div>
          <div class="coming-soon-media-card">${mediaMarkup}</div>
        </article>`;
    }

    function renderSelection() {
      locationScreen.hidden = false;
      storefront.hidden = true;

    if (mobileTrolley) {
        mobileTrolley.hidden = true;
      }
      if (locationSelect) {
        locationSelect.value = activeCity || "";
      }
      if (!activeCity) {
        marketPicker.hidden = true;
        comingSoon.hidden = true;
        comingSoon.innerHTML = "";
        renderCartViews();
        return;
      }
      if (activeCity === "Lagos" || activeCity === "Abuja") {
        locationScreen.hidden = true;
        marketPicker.hidden = true;
        comingSoon.hidden = false;
        comingSoon.innerHTML = comingSoonMarkup(activeCity);
        renderCartViews();
        return;
      }
      locationScreen.hidden = true;
      comingSoon.hidden = true;
      comingSoon.innerHTML = "";
      marketPicker.hidden = false;
      marketList.innerHTML = markets.map((market) => `
        <article class="market-shop-card ${String(market.id) === String(activeMarketId) ? "is-active" : ""}">
          <div class="market-shop-card__top">
            <span class="status-pill">Active</span>
            <span class="summary-muted">Port Harcourt</span>
          </div>
          <h3>${escapeHtml(market.name)}</h3>
          <p>${escapeHtml(market.specialty || "Fresh market essentials.")}</p>
          <button class="button button-primary button-full" type="button" data-shop-market="${escapeHtml(String(market.id))}">Shop ${escapeHtml(market.name)}</button>
        </article>
      `).join("");
      renderCartViews();
    }

    function productImageMarkup(item) {
      if (item.image) {
        return `<img src="${escapeHtml(item.image)}" alt="${escapeHtml(item.name)}">`;
      }
      return `<div class="product-image-placeholder"><span>${escapeHtml((item.name || "I").slice(0, 1).toUpperCase())}</span></div>`;
    }

    function visibleProducts(market) {
      const products = safeArray(market && market.items).filter((item) => {
        const haystack = `${item.name} ${item.unit} ${item.category} ${item.tag} ${item.description} ${item.promoLabel} ${market.name}`.toLowerCase();
        const matchesSearch = !searchTerm || haystack.includes(searchTerm);
        const matchesCategory = activeCategory === "all" || item.category === activeCategory;
        const matchesAvailability = availabilityMode === "all" || item.stockStatus === availabilityMode;
        return matchesSearch && matchesCategory && matchesAvailability;
      });
      if (sortMode === "name") {
        return products.sort((a, b) => a.name.localeCompare(b.name));
      }
      if (sortMode === "price_asc") {
        return products.sort((a, b) => a.price - b.price);
      }
      if (sortMode === "price_desc") {
        return products.sort((a, b) => b.price - a.price);
      }
      return products;
    }

    function cartSlugFor(market, item) {
      return `market-${market.id}-${item.slug}`;
    }

    function renderStorefront() {
      const market = selectedMarket();
      if (!market) {
        renderSelection();
        return;
      }

      locationScreen.hidden = true;
      storefront.hidden = false;
      if (marketBadge) {
        marketBadge.textContent = `Shopping in Port Harcourt • ${market.name}`;
      }
      if (productsHeading) {
        productsHeading.textContent = `${market.name} shelves`;
      }

      if (sortSelect) {
        sortSelect.value = sortMode;
      }
      if (availabilitySelect) {
        availabilitySelect.value = availabilityMode;
      }
      offerStrip.innerHTML = offerTabs.map((label) => `<button class="grocery-offer-chip" type="button" data-offer-search="${escapeHtml(label)}">${escapeHtml(label)}</button>`).join("");
      filters.innerHTML = categoryTabs.map((category) => `
        <button class="tab ${category.id === activeCategory ? "is-active" : ""}" type="button" data-market-category="${escapeHtml(category.id)}">
          ${escapeHtml(category.label)}
        </button>
      `).join("");

      const products = visibleProducts(market);
      itemsGrid.innerHTML = products.length ? products.map((item) => {
        const cartSlug = cartSlugFor(market, item);
        const quantity = getCartQuantity(cartSlug);
        const outOfStock = item.stockStatus === "out_of_stock";
        const hasSale = item.salePrice != null && item.salePrice > 0 && item.salePrice < item.regularPrice;
        return `
          <article class="market-product-card ${outOfStock ? "is-out" : ""} ${quantity ? "is-added" : ""}">
            <div class="product-card__image">${productImageMarkup(item)}</div>
            <div class="product-card__body">
              <div class="product-card__badges">
                <span class="pill-tag">${escapeHtml(item.promoLabel || item.tag || item.category)}</span>
                <span class="status-pill ${outOfStock ? "status-pill--muted" : ""}">${outOfStock ? "Out of stock" : "Available"}</span>
              </div>
              <div class="product-rating" aria-label="Quality indicator">★ ★ ★ ★ <span>Market checked</span></div>
              <h3>${escapeHtml(item.name)}</h3>
              <p class="product-description">${escapeHtml(item.description || "Fresh local-market ingredient selected for CookOnline shoppers.")}</p>
              <p class="summary-muted">${escapeHtml(market.name)} • ${escapeHtml(item.category)}</p>
              <p class="summary-muted">${escapeHtml(item.unit)}</p>
              <div class="product-price">
                <strong>${money(item.price)}</strong>
                ${hasSale ? `<span>${money(item.regularPrice)}</span>` : ""}
              </div>
              <div class="product-buy-row">
                <div class="cart-actions product-stepper" aria-label="Quantity controls for ${escapeHtml(item.name)}">
                  <button class="small-button" type="button" data-cart-action="decrement" data-cart-slug="${escapeHtml(cartSlug)}" ${quantity ? "" : "disabled"}>-</button>
                  <span>${escapeHtml(String(quantity || 0))}</span>
                  <button class="small-button" type="button" data-market-add="${escapeHtml(item.slug)}" ${outOfStock ? "disabled" : ""}>+</button>
                </div>
                <button class="button button-primary" type="button" data-market-add="${escapeHtml(item.slug)}" ${outOfStock ? "disabled" : ""}>${quantity ? "Added" : "Add"}</button>
              </div>
            </div>
          </article>`;
      }).join("") : emptyState("No ingredients match this search. Try another shelf or clear the search.");

      renderMarketTrolley();
      renderCartViews();
    }

    function renderMarketTrolley() {
      const market = selectedMarket();
      const marketCart = state.cart.filter((item) => !market || String(item.marketId) === String(market.id) || item.marketName === market.name);
      const count = marketCart.reduce((sum, item) => sum + Number(item.quantity || 1), 0);
      const subtotal = marketCart.reduce((sum, item) => sum + Number(item.price || 0) * Number(item.quantity || 1), 0);
      const label = `${count} item${count === 1 ? "" : "s"}`;

      if (trolleyCount) {
        trolleyCount.textContent = label;
      }
      if (trolleyRoute) {
        trolleyRoute.innerHTML = market ? `
          <div class="summary-row"><span>Location</span><strong>Port Harcourt</strong></div>
          <div class="summary-row"><span>Market</span><strong>${escapeHtml(market.name)}</strong></div>
        ` : emptyState("Select a Port Harcourt market to start shopping.");
      }
      if (trolleyItems) {
        trolleyItems.innerHTML = marketCart.length ? marketCart.map((item) => `
          <article class="trolley-line">
            <div>
              <strong>${escapeHtml(item.name)}</strong>
              <span>${escapeHtml(item.quantity || 1)} × ${money(item.price)} ${item.unit ? `• ${escapeHtml(item.unit)}` : ""}</span>
            </div>
            <div>
              <strong>${money(Number(item.price || 0) * Number(item.quantity || 1))}</strong>
              <button class="small-button" type="button" data-cart-action="remove" data-cart-slug="${escapeHtml(item.slug)}">×</button>
            </div>
          </article>
        `).join("") : emptyState("Your trolley is empty. Add fresh ingredients from the shelves.");
      }
      if (trolleySummary) {
        trolleySummary.innerHTML = `
          <div class="summary-row"><span>Items</span><strong>${label}</strong></div>
          <div class="summary-row"><span>Subtotal</span><strong>${money(subtotal)}</strong></div>
          <div class="summary-row"><span>Delivery</span><strong>Calculated at checkout</strong></div>
        `;
      }
      if (mobileTrolley) {
        mobileTrolley.hidden = storefront.hidden || count === 0;
        const countNode = mobileTrolley.querySelector(".market-mobile-trolley__count");
        const totalNode = mobileTrolley.querySelector(".market-mobile-trolley__total");
        if (countNode) {
          countNode.textContent = label;
        }
        if (totalNode) {
          totalNode.textContent = money(subtotal);
        }
      }
    }

    pageRenderers.markets = function () {
      if (storefront.hidden) {
        renderSelection();
      } else {
        renderStorefront();
      }
    };

    locationContinue.addEventListener("click", function () {
      const city = locationSelect ? String(locationSelect.value || "") : "";
      if (!city) {
        if (locationMessage) {
          locationMessage.textContent = "Please choose Port Harcourt, Lagos, or Abuja to continue.";
        }
        return;
      }
      if (locationMessage) {
        locationMessage.textContent = "";
      }
      selectCity(city);
    });

    if (backToLocationButton) {
      backToLocationButton.addEventListener("click", function () {
        activeCity = "";
        clearStorefrontState();
        renderSelection();
      });
    }

    comingSoon.addEventListener("click", function (event) {
      const button = event.target.closest("[data-back-location]");
      if (!button) {
        return;
      }
      activeCity = "";
      clearStorefrontState();
      renderSelection();
    });

    marketList.addEventListener("click", function (event) {
      const button = event.target.closest("[data-shop-market]");
      if (!button) {
        return;
      }
      const market = markets.find((entry) => String(entry.id) === String(button.dataset.shopMarket));
      openStorefront(market);
    });

    if (changeMarketButton) {
      changeMarketButton.addEventListener("click", function () {
        activeCity = "";
        clearStorefrontState();
        renderSelection();
        locationScreen.scrollIntoView({ behavior: "smooth", block: "start" });
      });
    }

    offerStrip.addEventListener("click", function (event) {
      const button = event.target.closest("[data-offer-search]");
      if (!button || !searchInput) {
        return;
      }
      const label = button.dataset.offerSearch || "";
      activeCategory = "all";
      if (/fresh/i.test(label)) {
        searchTerm = "fresh";
      } else if (/weekly/i.test(label)) {
        searchTerm = "weekly essential";
      } else if (/value/i.test(label)) {
        searchTerm = "best value";
      } else if (/staple/i.test(label)) {
        searchTerm = "staple";
      } else {
        searchTerm = "recommended";
      }
      searchInput.value = searchTerm;
      renderStorefront();
    });

    filters.addEventListener("click", function (event) {
      const button = event.target.closest("[data-market-category]");
      if (!button) {
        return;
      }
      activeCategory = button.dataset.marketCategory || "all";
      renderStorefront();
    });

    itemsGrid.addEventListener("click", function (event) {
      const addButton = event.target.closest("[data-market-add]");
      if (!addButton) {
        return;
      }
      const market = selectedMarket();
      const item = market ? safeArray(market.items).find((entry) => entry.slug === addButton.dataset.marketAdd) : null;
      if (!market || !item || item.stockStatus === "out_of_stock") {
        return;
      }
      addCartItem({
        slug: cartSlugFor(market, item),
        name: item.name,
        price: item.price,
        quantity: 1,
        unit: item.unit,
        source: "market",
        sourceLabel: market.name,
        marketId: market.id,
        marketName: market.name
      }, 1);
      renderStorefront();
    });

    if (searchInput) {
      searchInput.addEventListener("input", function () {
        searchTerm = String(searchInput.value || "").trim().toLowerCase();
        renderStorefront();
      });
    }

    if (sortSelect) {
      sortSelect.addEventListener("change", function () {
        sortMode = sortSelect.value || "featured";
        renderStorefront();
      });
    }

    if (availabilitySelect) {
      availabilitySelect.addEventListener("change", function () {
        availabilityMode = availabilitySelect.value || "all";
        renderStorefront();
      });
    }

    if (mobileTrolley) {
      mobileTrolley.addEventListener("click", function () {
        const panel = document.querySelector(".grocery-trolley-panel");
        if (panel) {
          panel.scrollIntoView({ behavior: "smooth", block: "start" });
        }
      });
    }

    const params = new URLSearchParams(window.location.search);
    const requestedLocation = params.get("location") || "";
    const requestedMarket = params.get("market") || "";
    if (requestedLocation === "port-harcourt" && requestedMarket) {
      const requested = markets.find((market) => marketSlug(market) === requestedMarket);
      if (requested) {
        openStorefront(requested);
        return;
      }
    }

    activeCity = "";
    state.selectedCity = "";
    state.selectedMarketId = "";
    if (locationSelect) {
      locationSelect.value = "";
    }
    renderSelection();
  }

  function initDietMealsPage() {
    if (currentPage !== "diet-meals") {
      return;
    }

    const plans = safeArray(data.dietPlans).map((plan, index) => ({
      id: String(plan.id || `diet-${index + 1}`),
      title: String(plan.title || `Diet meal ${index + 1}`),
      description: String(plan.description || "Diet-focused meal support."),
      category: String(plan.category || "General healthy meals"),
      price: Math.max(0, Number(plan.price || 0))
    }));
    const grid = document.getElementById("dietPlanGrid");
    const tabs = document.getElementById("dietCategoryTabs");
    let activeCategory = "all";

    if (!grid || !tabs) {
      return;
    }

    function render() {
      const visiblePlans = plans.filter((plan) => activeCategory === "all" || plan.category === activeCategory);
      tabs.querySelectorAll("[data-diet-category]").forEach((button) => {
        button.classList.toggle("is-active", (button.dataset.dietCategory || "all") === activeCategory);
      });

      grid.innerHTML = visiblePlans.length ? visiblePlans.map((plan) => {
        const cartSlug = `diet-${plan.id}`;
        const quantity = getCartQuantity(cartSlug);
        return `
          <article class="card diet-card">
            <div class="ingredient-meta">
              <span class="pill-tag">${escapeHtml(plan.category)}</span>
            </div>
            <h3>${escapeHtml(plan.title)}</h3>
            <p>${escapeHtml(plan.description)}</p>
            <strong>${money(plan.price)}</strong>
            ${quantity ? `
              <div class="cart-actions">
                <button class="small-button" type="button" data-cart-action="decrement" data-cart-slug="${escapeHtml(cartSlug)}">-</button>
                <span>${escapeHtml(String(quantity))}</span>
                <button class="small-button" type="button" data-cart-action="increment" data-cart-slug="${escapeHtml(cartSlug)}">+</button>
              </div>
            ` : `
              <button class="button button-primary" type="button" data-diet-add="${escapeHtml(plan.id)}">Add to cart</button>
            `}
          </article>
        `;
      }).join("") : emptyState("No diet meals match this category yet.");

      renderCartViews();
    }

    pageRenderers["diet-meals"] = render;
    render();

    tabs.addEventListener("click", function (event) {
      const button = event.target.closest("[data-diet-category]");
      if (!button) {
        return;
      }
      activeCategory = button.dataset.dietCategory || "all";
      render();
    });

    grid.addEventListener("click", function (event) {
      const addButton = event.target.closest("[data-diet-add]");
      if (!addButton) {
        return;
      }
      const plan = plans.find((entry) => entry.id === addButton.dataset.dietAdd);
      if (!plan) {
        return;
      }
      addCartItem({
        slug: `diet-${plan.id}`,
        name: plan.title,
        price: plan.price,
        quantity: 1,
        unit: "meal plan",
        source: "diet",
        sourceLabel: "Diet meal"
      }, 1);
      render();
    });
  }

  function initMonthlyPlanPage() {
    if (currentPage !== "monthly-meal-plan") {
      return;
    }

    const familySizeSelect = document.getElementById("familySizeSelect");
    const weeklyFrequencySelect = document.getElementById("weeklyFrequencySelect");
    const monthlyBudgetSelect = document.getElementById("monthlyBudgetSelect");
    const preview = document.getElementById("monthlyPlanPreview");
    const plans = safeArray(data.familyPlans);

    if (!familySizeSelect || !weeklyFrequencySelect || !monthlyBudgetSelect || !preview) {
      return;
    }

    function renderPreview() {
      const familySize = Number(familySizeSelect.value || 4);
      const weeklyMeals = Number(weeklyFrequencySelect.value || 5);
      const budget = monthlyBudgetSelect.value || "balanced";
      const matchingPlan = plans.find((plan) => String(plan.id || "").includes(String(familySize))) || plans[0] || null;
      const multiplier = budget === "premium" ? 1.25 : budget === "economy" ? 0.85 : 1;
      const estimate = matchingPlan ? Math.round(Number(matchingPlan.price || 0) * multiplier * Math.max(1, weeklyMeals / 5)) : Math.round(familySize * weeklyMeals * 3200 * multiplier);

      preview.innerHTML = `
        <div class="summary-row"><span>Family size</span><strong>${escapeHtml(String(familySize))}</strong></div>
        <div class="summary-row"><span>Meals per week</span><strong>${escapeHtml(String(weeklyMeals))}</strong></div>
        <div class="summary-row"><span>Budget tier</span><strong>${escapeHtml(budget)}</strong></div>
        <div class="summary-row"><span>Estimated monthly basket</span><strong>${money(estimate)}</strong></div>
        <p class="summary-muted">This preview shows a sample monthly flow. Create an account only when you are ready to save or fund the plan.</p>
      `;
    }

    pageRenderers["monthly-meal-plan"] = renderPreview;
    renderPreview();
    [familySizeSelect, weeklyFrequencySelect, monthlyBudgetSelect].forEach((select) => {
      select.addEventListener("change", renderPreview);
    });
  }

  function checkoutSignupUrl() {
    return pageUrlWithReferral("signup", { next: "checkout" });
  }

  function getCustomerProfile() {
    return currentUser && currentUser.customerProfile ? currentUser.customerProfile : {};
  }

  function customerNumericId() {
    const profile = getCustomerProfile();
    return profile.customerId || profile.numericId || profile.customerNumericId || "";
  }

  function prefillCheckoutForm() {
    const form = document.getElementById("checkoutForm");
    if (!form || !currentUser) {
      return;
    }

    const profile = getCustomerProfile();
    fillInput(form, "billingName", profile.name || currentUser.displayName || "");
    const email = String(profile.email || currentUser.email || "");
    fillInput(form, "billingEmail", email.endsWith("@cookonline.local") ? "" : email);
    fillInput(form, "billingPhone", profile.phone || "");
    fillInput(form, "referralAttribution", profile.referralCode || currentReferralCode() || "");
  }

  function fillInput(form, name, value) {
    const input = form.querySelector(`[name="${name}"]`);
    if (input && !input.value) {
      input.value = value || "";
    }
  }

  function updatePaymentHint() {
    const hint = document.getElementById("paymentHint");
    const select = document.getElementById("paymentMethodSelect");
    if (!hint || !select) {
      return;
    }

    const bankName = (data.payments && data.payments.bankName) || "Tafid Settlement Bank";
    if (select.value === "Bank Transfer") {
      hint.textContent = `Bank transfer details will use ${bankName} after your order is created.`;
      return;
    }

    if (!(data.payments && data.payments.configured)) {
      hint.textContent = "Card and USSD are placeholders right now. You can still continue with bank transfer.";
      return;
    }

    hint.textContent = `You will be redirected to secure ${select.value} payment after the order is created.`;
  }

  function formToObject(form) {
    const payload = {};
    new FormData(form).forEach((value, key) => {
      payload[key] = value;
    });
    return payload;
  }

  async function apiPost(action, payload) {
    const body = new URLSearchParams();
    body.set("action", action);
    body.set("nonce", String(data.nonce || ""));
    Object.entries(payload || {}).forEach(([key, value]) => {
      body.set(key, value == null ? "" : String(value));
    });

    const response = await fetch(String(data.ajaxUrl || "/wp-admin/admin-ajax.php"), {
      method: "POST",
      credentials: "same-origin",
      headers: {
        "Content-Type": "application/x-www-form-urlencoded; charset=UTF-8"
      },
      body: body.toString()
    });
    const json = await response.json();
    if (!response.ok || !json || !json.success) {
      throw new Error(json && json.data && json.data.message ? json.data.message : "The request could not be completed.");
    }
    return json.data || {};
  }

  async function submitCheckout() {
    if (!state.cart.length) {
      showInline("orderResult", "Your cart is empty.", "error");
      return;
    }

    if (!currentUser) {
      window.location.href = checkoutSignupUrl();
      return;
    }

    const form = document.getElementById("checkoutForm");
    const market = resolvedCheckoutMarket();
    if (!form || !market) {
      showInline("orderResult", "Select a market before you place this order.", "error");
      return;
    }

    const payload = formToObject(form);
    payload.marketId = market.id;
    payload.customerId = customerNumericId();
    payload.userLat = state.userLocation && state.userLocation.lat != null ? state.userLocation.lat : "";
    payload.userLng = state.userLocation && state.userLocation.lng != null ? state.userLocation.lng : "";
    payload.cart = JSON.stringify(state.cart);

    try {
      const response = await apiPost("tafid_place_order", payload);
      showInline("orderResult", response.paymentCopy || `Order ${response.orderNumber || "created"} was created successfully.`, "success");
      state.cart = [];
      writeStore(storageKeys.cart, state.cart);
      renderCartViews();
      if (response.checkoutUrl) {
        window.setTimeout(function () {
          window.location.href = response.checkoutUrl;
        }, 1200);
      }
    } catch (error) {
      showInline("orderResult", error.message || "Checkout could not be completed right now.", "error");
    }
  }

  function initCheckoutPage() {
    if (currentPage !== "checkout") {
      return;
    }

    pageRenderers.checkout = renderCartViews;

    if (!currentUser) {
      return;
    }

    prefillCheckoutForm();
    updatePaymentHint();

    const paymentMethodSelect = document.getElementById("paymentMethodSelect");
    if (paymentMethodSelect) {
      paymentMethodSelect.addEventListener("change", updatePaymentHint);
    }

    const placeOrderButton = document.getElementById("placeOrderButton");
    if (placeOrderButton) {
      placeOrderButton.addEventListener("click", submitCheckout);
    }
  }
})();
