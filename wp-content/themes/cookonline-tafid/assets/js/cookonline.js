const cartKey = "cookonlineTafidCart";

function readCart() {
  try {
    const raw = window.localStorage.getItem(cartKey);
    return raw ? JSON.parse(raw) : [];
  } catch (error) {
    return [];
  }
}

function writeCart(cart) {
  window.localStorage.setItem(cartKey, JSON.stringify(cart));
  document.dispatchEvent(new CustomEvent("cookonline-cart-updated", { detail: cart }));
}

function formatMoney(amount) {
  return `${cookonlineTafid?.currencySymbol || "₦"}${Number(amount || 0).toLocaleString("en-NG")}`;
}

function cartCount(cart) {
  return cart.reduce((sum, item) => sum + Number(item.quantity || 0), 0);
}

function cartTotal(cart) {
  return cart.reduce((sum, item) => sum + Number(item.quantity || 0) * Number(item.price || 0), 0);
}

function upsertCartItem(payload, delta = 1) {
  const cart = readCart();
  const index = cart.findIndex((item) => item.key === payload.key);

  if (index === -1) {
    cart.push({ ...payload, quantity: Math.max(1, delta) });
  } else {
    cart[index].quantity = Math.max(0, Number(cart[index].quantity || 0) + delta);
    if (cart[index].quantity === 0) {
      cart.splice(index, 1);
    }
  }

  writeCart(cart);
}

function setCartItemQuantity(key, quantity) {
  const cart = readCart();
  const index = cart.findIndex((item) => item.key === key);

  if (index === -1) {
    return;
  }

  if (quantity <= 0) {
    cart.splice(index, 1);
  } else {
    cart[index].quantity = quantity;
  }

  writeCart(cart);
}

function updateHeaderCart() {
  const cart = readCart();
  const meta = document.getElementById("siteHeaderCartMeta");
  if (!meta) {
    return;
  }

  const count = cartCount(cart);
  if (!count) {
    meta.hidden = true;
    meta.textContent = "";
    return;
  }

  meta.hidden = false;
  meta.textContent = `· ${count} · ${formatMoney(cartTotal(cart))}`;
}

function syncProductControls() {
  const cart = readCart();
  document.querySelectorAll("[data-cart-controls]").forEach((wrapper) => {
    const key = wrapper.dataset.productKey;
    const item = cart.find((entry) => entry.key === key);
    const addButton = wrapper.querySelector("[data-add-to-cart]");
    const stepper = wrapper.querySelector(".quantity-stepper");
    const count = wrapper.querySelector("[data-qty-count]");

    if (!item) {
      if (addButton) {
        addButton.hidden = false;
      }
      if (stepper) {
        stepper.hidden = true;
      }
      if (count) {
        count.textContent = "1";
      }
      return;
    }

    if (addButton) {
      addButton.hidden = true;
    }
    if (stepper) {
      stepper.hidden = false;
    }
    if (count) {
      count.textContent = String(item.quantity);
    }
  });
}

function bindGlobalCartControls() {
  document.addEventListener("click", (event) => {
    const addButton = event.target.closest("[data-add-to-cart]");
    if (addButton) {
      const wrapper = addButton.closest("[data-cart-controls]");
      if (!wrapper) {
        return;
      }

      upsertCartItem(
        {
          key: wrapper.dataset.productKey,
          name: wrapper.dataset.productName,
          price: Number(wrapper.dataset.productPrice || 0),
          unit: wrapper.dataset.productUnit || "",
          category: wrapper.dataset.productCategory || "",
          source: wrapper.dataset.productSource || "",
        },
        1
      );
      return;
    }

    const minus = event.target.closest("[data-qty-minus]");
    if (minus) {
      const wrapper = minus.closest("[data-cart-controls]");
      if (wrapper) {
        const item = readCart().find((entry) => entry.key === wrapper.dataset.productKey);
        setCartItemQuantity(wrapper.dataset.productKey, Number(item?.quantity || 0) - 1);
      }
      return;
    }

    const plus = event.target.closest("[data-qty-plus]");
    if (plus) {
      const wrapper = plus.closest("[data-cart-controls]");
      if (wrapper) {
        const item = readCart().find((entry) => entry.key === wrapper.dataset.productKey);
        setCartItemQuantity(wrapper.dataset.productKey, Number(item?.quantity || 0) + 1);
      }
      return;
    }

    const removeButton = event.target.closest("[data-cart-remove]");
    if (removeButton) {
      setCartItemQuantity(removeButton.dataset.cartRemove, 0);
    }
  });
}

function initMarketCatalogue() {
  const grid = document.getElementById("marketProductGrid");
  if (!grid) {
    return;
  }

  const searchInput = document.querySelector("[data-product-search]");
  const sortSelect = document.querySelector("[data-sort-select]");
  const availabilitySelect = document.querySelector("[data-availability-filter]");
  const productCount = document.querySelector("[data-product-count]");
  const cards = Array.from(grid.querySelectorAll("[data-product-card]"));
  let activeCategory = "all";

  const applyFilters = () => {
    const search = (searchInput?.value || "").trim().toLowerCase();
    const availability = availabilitySelect?.value || "all";
    const sort = sortSelect?.value || "default";

    const filtered = cards.filter((card) => {
      const categoryMatch = activeCategory === "all" || card.dataset.category === activeCategory;
      const searchMatch = !search || card.dataset.name.includes(search);
      const stockMatch = availability === "all" || card.dataset.stock === "in";
      const visible = categoryMatch && searchMatch && stockMatch;
      card.hidden = !visible;
      return visible;
    });

    const sorted = [...filtered].sort((a, b) => {
      if (sort === "price-asc") {
        return Number(a.dataset.price) - Number(b.dataset.price);
      }
      if (sort === "price-desc") {
        return Number(b.dataset.price) - Number(a.dataset.price);
      }
      if (sort === "name-asc") {
        return a.dataset.name.localeCompare(b.dataset.name);
      }
      return 0;
    });

    sorted.forEach((card) => grid.appendChild(card));
    if (productCount) {
      productCount.textContent = `Showing ${filtered.length} ${filtered.length === 1 ? "item" : "items"}`;
    }
  };

  document.querySelectorAll("[data-category-filter]").forEach((button) => {
    button.addEventListener("click", () => {
      activeCategory = button.dataset.categoryFilter;
      document.querySelectorAll("[data-category-filter]").forEach((item) => item.classList.remove("is-active"));
      button.classList.add("is-active");
      applyFilters();
    });
  });

  searchInput?.addEventListener("input", applyFilters);
  sortSelect?.addEventListener("change", applyFilters);
  availabilitySelect?.addEventListener("change", applyFilters);
  applyFilters();
}

function renderCartPage() {
  const emptyState = document.getElementById("cartEmptyState");
  const detailState = document.getElementById("cartDetails");
  const itemsTarget = document.getElementById("cartItems");
  const subtotalTarget = document.getElementById("cartSubtotal");

  if (!emptyState || !detailState || !itemsTarget || !subtotalTarget) {
    return;
  }

  const cart = readCart();
  if (!cart.length) {
    emptyState.hidden = false;
    detailState.hidden = true;
    itemsTarget.innerHTML = "";
    subtotalTarget.textContent = formatMoney(0);
    const mealCosts = document.getElementById("cookMealCartCosts");
    if (mealCosts) {
      mealCosts.hidden = true;
    }
    return;
  }

  emptyState.hidden = true;
  detailState.hidden = false;
  const subtotal = cartTotal(cart);
  subtotalTarget.textContent = formatMoney(subtotal);

  const mealCosts = document.getElementById("cookMealCartCosts");
  const mealServiceCharge = document.getElementById("cookMealServiceCharge");
  const mealEstimatedTotal = document.getElementById("cookMealEstimatedTotal");
  const hasCookMealItems = cart.some((item) => item.source === "cook-your-meal");
  if (mealCosts) {
    mealCosts.hidden = !hasCookMealItems;
  }
  if (hasCookMealItems && mealServiceCharge && mealEstimatedTotal) {
    // Phase 2 hook: move this configurable percentage and distance-based delivery fee to the backend.
    const serviceCharge = Math.round(subtotal * 0.05);
    mealServiceCharge.textContent = formatMoney(serviceCharge);
    mealEstimatedTotal.textContent = formatMoney(subtotal + serviceCharge);
  }

  itemsTarget.innerHTML = cart
    .map(
      (item) => `
        <article class="cart-item">
          <div>
            <strong>${item.name}</strong>
            <div class="product-card__unit">${item.source ? `${item.source} · ` : ""}${item.unit || ""}</div>
          </div>
          <div class="quantity-stepper">
            <button type="button" class="stepper-button" data-cart-remove="${item.key}">Remove</button>
          </div>
          <div>${item.quantity} × ${formatMoney(item.price)}</div>
          <strong>${formatMoney(item.quantity * item.price)}</strong>
        </article>
      `
    )
    .join("");
}

function renderCheckoutPage() {
  const emptyState = document.getElementById("checkoutEmptyState");
  if (!emptyState) {
    return;
  }

  const guestGate = document.getElementById("checkoutGuestGate");
  const orderForm = document.getElementById("checkoutOrderForm");
  const cart = readCart();

  if (!cart.length) {
    emptyState.hidden = false;
    if (guestGate) {
      guestGate.hidden = true;
    }
    if (orderForm) {
      orderForm.hidden = true;
    }
    return;
  }

  emptyState.hidden = true;
  if (guestGate) {
    guestGate.hidden = false;
  }
  if (orderForm) {
    orderForm.hidden = false;
  }
}

function initSignupPage() {
  const methodScreen = document.getElementById("cookonlineMethodScreen");
  const formShell = document.getElementById("getMealSignupFormShell");
  if (!methodScreen || !formShell) {
    return;
  }

  const methodField = document.getElementById("signupMethodField");
  const emailField = document.getElementById("signupEmailField");
  const heading = document.getElementById("signupFormHeading");

  const setMethod = (method) => {
    const isPhone = method === "phone";
    methodScreen.hidden = true;
    formShell.hidden = false;
    formShell.classList.add("is-visible");
    methodField.value = method;
    heading.textContent = isPhone ? "Sign up with phone number" : "Sign up with email";
    emailField.closest(".field-email").hidden = isPhone;
    emailField.required = !isPhone;
  };

  document.getElementById("cookonline-email-signup")?.addEventListener("click", (event) => {
    event.preventDefault();
    setMethod("email");
  });

  document.getElementById("cookonline-phone-signup")?.addEventListener("click", (event) => {
    event.preventDefault();
    setMethod("phone");
  });

  document.getElementById("signupBackButton")?.addEventListener("click", () => {
    methodScreen.hidden = false;
    formShell.hidden = true;
  });

  if (formShell.dataset.initialMethod) {
    setMethod(formShell.dataset.initialMethod);
  }
}

function initSigninPage() {
  const methodScreen = document.getElementById("cookonlineSigninMethodScreen");
  const formShell = document.getElementById("cookonlineSigninFormShell");
  if (!methodScreen || !formShell) {
    return;
  }

  const methodField = document.getElementById("signinMethodField");
  const identityField = document.getElementById("signinIdentityField");
  const identityLabel = document.getElementById("signinIdentityLabel");
  const heading = document.getElementById("signinFormHeading");

  const setMethod = (method) => {
    const isPhone = method === "phone";
    methodScreen.hidden = true;
    formShell.hidden = false;
    formShell.classList.add("is-visible");
    methodField.value = method;
    heading.textContent = isPhone ? "Sign in with phone number" : "Sign in with email";
    identityLabel.textContent = isPhone ? "Phone number" : "Email address";
    identityField.placeholder = isPhone ? "+234 801 234 5678" : "adaobi@example.com";
    identityField.inputMode = isPhone ? "tel" : "email";
  };

  document.getElementById("cookonline-email-signin")?.addEventListener("click", (event) => {
    event.preventDefault();
    setMethod("email");
  });

  document.getElementById("cookonline-phone-signin")?.addEventListener("click", (event) => {
    event.preventDefault();
    setMethod("phone");
  });

  document.getElementById("signinBackButton")?.addEventListener("click", () => {
    methodScreen.hidden = false;
    formShell.hidden = true;
  });

  if (formShell.dataset.initialMethod) {
    setMethod(formShell.dataset.initialMethod);
  }
}

function initCookMealFlow() {
  const flow = document.querySelector("[data-cook-meal-flow]");
  if (!flow) {
    return;
  }

  const soupSection = flow.querySelector("[data-soup-section]");
  const ingredientSection = flow.querySelector("[data-ingredient-section]");
  const categoryPlaceholder = flow.querySelector("[data-category-placeholder]");
  const soupPlaceholder = flow.querySelector("[data-soup-placeholder]");
  const subtotalTarget = flow.querySelector("[data-meal-subtotal]");
  const processButton = flow.querySelector("[data-process-order]");
  const cartSummary = flow.querySelector("[data-meal-cart-summary]");
  const ingredientRows = Array.from(flow.querySelectorAll("[data-ingredient-row]"));

  const setStep = (step) => {
    flow.querySelectorAll("[data-flow-step]").forEach((item) => {
      item.classList.toggle("is-active", Number(item.dataset.flowStep) <= step);
    });
  };

  const calculateSubtotal = () => {
    const subtotal = ingredientRows.reduce((sum, row) => {
      if (row.classList.contains("is-removed")) {
        return sum;
      }
      return sum + Number(row.dataset.ingredientPrice || 0) * Number(row.querySelector("[data-ingredient-count]")?.textContent || 0);
    }, 0);
    if (subtotalTarget) {
      subtotalTarget.textContent = formatMoney(subtotal);
    }
    return subtotal;
  };

  flow.querySelectorAll("[data-meal-category]").forEach((button) => {
    button.addEventListener("click", () => {
      flow.querySelectorAll("[data-meal-category]").forEach((item) => item.classList.remove("cook-flow-tile-active"));
      button.classList.add("cook-flow-tile-active");
      const isSoup = button.dataset.mealCategory === "soup";
      soupSection.hidden = !isSoup;
      ingredientSection.hidden = true;
      categoryPlaceholder.hidden = isSoup;
      soupPlaceholder.hidden = true;
      processButton.disabled = true;
      cartSummary.hidden = true;
      setStep(isSoup ? 2 : 1);
    });
  });

  flow.querySelectorAll("[data-soup-option]").forEach((button) => {
    button.addEventListener("click", () => {
      flow.querySelectorAll("[data-soup-option]").forEach((item) => item.classList.remove("cook-flow-tile-active"));
      button.classList.add("cook-flow-tile-active");
      const isEgusi = button.dataset.soupOption === "egusi";
      ingredientSection.hidden = !isEgusi;
      soupPlaceholder.hidden = isEgusi;
      processButton.disabled = !isEgusi;
      cartSummary.hidden = true;
      setStep(isEgusi ? 3 : 2);
      calculateSubtotal();
    });
  });

  ingredientRows.forEach((row) => {
    const count = row.querySelector("[data-ingredient-count]");
    row.querySelector("[data-ingredient-minus]")?.addEventListener("click", () => {
      count.textContent = String(Math.max(1, Number(count.textContent || 1) - 1));
      calculateSubtotal();
    });
    row.querySelector("[data-ingredient-plus]")?.addEventListener("click", () => {
      count.textContent = String(Number(count.textContent || 1) + 1);
      calculateSubtotal();
    });
    row.querySelector("[data-ingredient-remove]")?.addEventListener("click", () => {
      row.classList.add("is-removed");
      calculateSubtotal();
    });
  });

  processButton?.addEventListener("click", () => {
    const selectedItems = ingredientRows
      .filter((row) => !row.classList.contains("is-removed"))
      .map((row) => ({
        key: `cook-your-meal-egusi-${row.dataset.ingredientKey}`,
        name: row.dataset.ingredientName,
        unit: row.dataset.ingredientUnit,
        price: Number(row.dataset.ingredientPrice || 0),
        quantity: Number(row.querySelector("[data-ingredient-count]")?.textContent || 1),
        category: "Egusi soup ingredient",
        source: "cook-your-meal",
        mealType: "Egusi soup",
      }));
    const selectedKeys = new Set(selectedItems.map((item) => item.key));
    const retainedCart = readCart().filter((item) => !item.key.startsWith("cook-your-meal-egusi-") || selectedKeys.has(item.key));
    const mergedCart = retainedCart.filter((item) => !selectedKeys.has(item.key)).concat(selectedItems);
    writeCart(mergedCart);
    cartSummary.hidden = false;
    setStep(4);
  });

  calculateSubtotal();
}

function initCookMealCheckout() {
  const flow = document.querySelector("[data-cook-meal-checkout]");
  if (!flow) {
    return;
  }

  const hasCookMealItems = readCart().some((item) => item.source === "cook-your-meal");
  flow.hidden = !hasCookMealItems;
  if (!hasCookMealItems) {
    return;
  }

  const paymentSuccess = flow.querySelector("[data-payment-success]");
  const progress = flow.querySelector("[data-cook-progress]");
  const dispatch = flow.querySelector("[data-dispatch-card]");
  const feedback = flow.querySelector("[data-feedback-card]");
  const issueForm = flow.querySelector("[data-issue-form]");
  const deliveryMessage = flow.querySelector("[data-delivery-message]");

  flow.querySelectorAll("[data-payment-placeholder]").forEach((button) => {
    button.addEventListener("click", () => {
      const year = new Date().getFullYear();
      paymentSuccess.hidden = false;
      paymentSuccess.querySelector("[data-meal-order-number]").textContent = `CO-${year}-000001`;
    });
  });

  flow.querySelector("[data-cook-now]")?.addEventListener("click", () => {
    progress.hidden = false;
  });

  flow.querySelector("[data-show-dispatch]")?.addEventListener("click", () => {
    dispatch.hidden = false;
  });

  flow.querySelector("[data-confirm-delivery]")?.addEventListener("click", () => {
    deliveryMessage.hidden = false;
    deliveryMessage.textContent = "Order receipt confirmed. Thank you.";
    issueForm.hidden = true;
    feedback.hidden = false;
  });

  flow.querySelector("[data-report-issue]")?.addEventListener("click", () => {
    issueForm.hidden = false;
    issueForm.querySelector("[data-issue-reason]")?.focus();
  });

  issueForm?.addEventListener("submit", (event) => {
    event.preventDefault();
    if (!issueForm.reportValidity()) {
      return;
    }
    deliveryMessage.hidden = false;
    deliveryMessage.textContent = "Your issue report has been recorded for support follow-up.";
    feedback.hidden = false;
  });

  feedback?.addEventListener("submit", (event) => {
    event.preventDefault();
    if (!feedback.reportValidity()) {
      return;
    }
    feedback.querySelector("[data-feedback-success]").hidden = false;
  });
}

function initHeaderInteractions() {
  const loginToggle = document.querySelector("[data-header-login-toggle]");
  const loginMenu = document.querySelector("[data-header-login-menu]");
  const locationToggle = document.querySelector("[data-header-location-toggle]");
  const locationMenu = document.querySelector("[data-header-location-menu]");
  const searchInput = document.querySelector("[data-header-search]");
  const suggestions = document.querySelector("[data-header-suggestions]");
  const menus = [
    [loginToggle, loginMenu],
    [locationToggle, locationMenu],
  ];

  const closeMenus = (exceptMenu = null) => {
    menus.forEach(([toggle, menu]) => {
      if (!toggle || !menu || menu === exceptMenu) {
        return;
      }
      menu.hidden = true;
      toggle.setAttribute("aria-expanded", "false");
    });
  };

  const closeSuggestions = () => {
    if (!searchInput || !suggestions) {
      return;
    }
    suggestions.hidden = true;
    searchInput.setAttribute("aria-expanded", "false");
  };

  menus.forEach(([toggle, menu]) => {
    if (!toggle || !menu) {
      return;
    }

    toggle.addEventListener("click", (event) => {
      event.preventDefault();
      const shouldOpen = menu.hidden;
      closeMenus(menu);
      closeSuggestions();
      menu.hidden = !shouldOpen;
      toggle.setAttribute("aria-expanded", shouldOpen ? "true" : "false");
    });
  });

  const openSuggestions = () => {
    if (!searchInput || !suggestions) {
      return;
    }
    closeMenus();
    suggestions.hidden = false;
    searchInput.setAttribute("aria-expanded", "true");
  };

  searchInput?.addEventListener("focus", openSuggestions);
  searchInput?.addEventListener("input", openSuggestions);

  document.addEventListener("click", (event) => {
    if (!event.target.closest?.(".cook-site-header")) {
      closeMenus();
      closeSuggestions();
    }
  });

  document.addEventListener("keydown", (event) => {
    if (event.key !== "Escape") {
      return;
    }
    closeMenus();
    closeSuggestions();
  });
}

function init() {
  initHeaderInteractions();
  initCookMealFlow();
  initCookMealCheckout();
  updateHeaderCart();
  syncProductControls();
  bindGlobalCartControls();
  initMarketCatalogue();
  renderCartPage();
  renderCheckoutPage();
  initSignupPage();
  initSigninPage();
  document.addEventListener("cookonline-cart-updated", () => {
    updateHeaderCart();
    syncProductControls();
    renderCartPage();
    renderCheckoutPage();
  });
}

document.addEventListener("DOMContentLoaded", init);
