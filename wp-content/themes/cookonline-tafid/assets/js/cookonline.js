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
    .map((item) => {
      const quantity = Number(item.quantity || 0);
      const price = Number(item.price || 0);
      const metaPrefix = item.source === "cook-your-meal" ? `${item.ingredient_group || "Ingredient"} · ` : item.source ? `${item.source} · ` : "";
      const meta = `${metaPrefix}${item.unit || ""}`;
      return `
        <article class="cart-item">
          <div class="cart-item__details">
            <strong>${escapeMealBuilderHtml(item.name)}</strong>
            <div class="product-card__unit">${escapeMealBuilderHtml(meta)}</div>
          </div>
          <div class="cart-item__actions">
            <button type="button" class="stepper-button" data-cart-remove="${escapeMealBuilderHtml(item.key)}">Remove</button>
          </div>
          <div class="cart-item__quantity">${quantity} × ${formatMoney(price)}</div>
          <strong class="cart-item__total">${formatMoney(quantity * price)}</strong>
        </article>
      `;
    })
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

function escapeMealBuilderHtml(value) {
  return String(value ?? "")
    .replace(/&/g, "&amp;")
    .replace(/</g, "&lt;")
    .replace(/>/g, "&gt;")
    .replace(/"/g, "&quot;")
    .replace(/'/g, "&#039;");
}

function initCookMealBuilder() {
  const builder = document.querySelector("[data-cook-meal-builder]");
  const config = cookonlineTafid?.mealBuilder;
  if (!builder || !config) return;

  const mealType = builder.querySelector("[data-meal-type]");
  const subtypeField = builder.querySelector("[data-subtype-field]");
  const subtypeLabel = builder.querySelector("[data-subtype-label]");
  const subtypeSelectWrap = builder.querySelector("[data-subtype-select-wrap]");
  const mealSubtype = builder.querySelector("[data-meal-subtype]");
  const soupCombobox = builder.querySelector("[data-soup-combobox]");
  const soupSearch = builder.querySelector("[data-meal-subtype-search]");
  const soupSuggestions = builder.querySelector("[data-meal-subtype-suggestions]");
  const servingCount = builder.querySelector("[data-serving-count]");
  const ingredientSection = builder.querySelector("[data-ingredient-section]");
  const ingredientList = builder.querySelector("[data-ingredient-list]");
  const customIngredientGrid = builder.querySelector("[data-custom-ingredient-grid]");
  const customIngredientName = builder.querySelector("[data-custom-ingredient-name]");
  const deliveryCity = builder.querySelector("[data-delivery-city]");
  const deliveryArea = builder.querySelector("[data-delivery-area]");
  const deliveryCityBanner = builder.querySelector("[data-delivery-city-banner]");
  const deliveryCityBannerTitle = builder.querySelector("[data-delivery-city-banner-title]");
  const deliveryAreaSearch = builder.querySelector("[data-delivery-area-search]");
  const deliveryAreaSuggestions = builder.querySelector("[data-delivery-area-suggestions]");
  const deliveryLandmark = builder.querySelector("[data-delivery-landmark]");
  const validation = builder.querySelector("[data-meal-validation]");
  const success = builder.querySelector("[data-meal-cart-success]");
  const successMessage = builder.querySelector("[data-meal-cart-success-message]");
  const estimateCopy = builder.querySelector("[data-meal-estimate-copy]");
  const confirmation = builder.querySelector("[data-confirm-meal-order]");
  const confirmationStatus = builder.querySelector("[data-order-confirmation-status]");
  const processOrder = builder.querySelector("[data-process-meal-order]");
  const subtotalTarget = builder.querySelector("[data-meal-subtotal]");
  const summaryTitle = builder.querySelector("[data-meal-summary-title]");
  const summaryServings = builder.querySelector("[data-meal-summary-servings]");
  const summaryCount = builder.querySelector("[data-meal-summary-count]");
  const summaryDelivery = builder.querySelector("[data-meal-summary-delivery]");
  let ingredients = [];

  const setStep = (step) => builder.querySelectorAll("[data-builder-step]").forEach((item) => item.classList.toggle("is-active", Number(item.dataset.builderStep) <= step));
  const variantOptions = (variant) => variant === "seasoning" ? config.seasoningOptions || [] : variant === "leaf" ? config.leafOptions || [] : variant === "oil" ? config.oilOptions || [] : variant === "meat" ? config.meatOptions || [] : variant === "fish" ? config.fishOptions || [] : variant === "noodlesProtein" ? config.noodlesProteinOptions || [] : [];
  const selectedSubtypeLabel = () => mealSubtype.options?.[mealSubtype.selectedIndex]?.textContent || "";
  const selectedMealTypeLabel = () => mealType.options?.[mealType.selectedIndex]?.textContent || "";
  const subtypeFieldLabel = () => mealType.value === "noodles" ? "Noodles brand option" : `${selectedMealTypeLabel() || "Meal"} type`;
  const subtypePlaceholder = () => mealType.value === "noodles" ? "Choose noodles brand" : `Select ${escapeMealBuilderHtml((selectedMealTypeLabel() || "meal").toLowerCase())} type`;
  const selectedAreaLabel = () => config.deliveryAreas?.[deliveryArea.value] || "";
  const catalogItem = (key) => config.ingredientCatalog?.[key] || {};
  const withCatalog = (item) => { const catalog = catalogItem(item.key); return { ...item, ...catalog, key: item.key, name: item.name || catalog.name, description: catalog.description || item.description || "", photo_url: catalog.photo_url || item.photo_url || "" }; };
  const normalizeIngredientQuantity = (value) => Math.max(1, Math.round(Number(value || 1)));
  const calculateSubtotal = () => ingredients.reduce((sum, item) => sum + normalizeIngredientQuantity(item.quantity) * Number(item.price || 0), 0);
  const closeBuilderMenus = () => {
    soupSuggestions.hidden = true;
    soupSearch.setAttribute("aria-expanded", "false");
    deliveryAreaSuggestions.hidden = true;
    deliveryAreaSearch.setAttribute("aria-expanded", "false");
  };

  const renderSummary = () => {
    subtotalTarget.textContent = formatMoney(calculateSubtotal());
    summaryServings.textContent = String(servingCount.value || 1);
    summaryCount.textContent = String(ingredients.length);
    summaryDelivery.textContent = selectedAreaLabel() || "Select area";
    summaryTitle.textContent = mealSubtype.value ? selectedSubtypeLabel() : mealType.value ? selectedMealTypeLabel() : "Select a meal to begin";
    estimateCopy.textContent = mealSubtype.value ? `Site-generated estimate for ${servingCount.value || 1} adult serving${Number(servingCount.value || 1) === 1 ? "" : "s"}. Adjust quantities, remove suggestions, or add your own ingredients before confirming.` : "Select a meal type to generate a serving-based ingredient estimate.";
  };

  const renderIngredients = () => {
    ingredientSection.hidden = !ingredients.length;
    ingredientList.innerHTML = ingredients.map((item, index) => {
      const options = variantOptions(item.variant);
      const selectedName = item.selectedVariant || item.name;
      const variants = options.length ? `<label class="cook-ingredient-variant"><span>${escapeMealBuilderHtml(item.group)} type</span><select data-ingredient-variant data-index="${index}">${options.map((option) => `<option value="${escapeMealBuilderHtml(option)}"${option === selectedName ? " selected" : ""}>${escapeMealBuilderHtml(option)}</option>`).join("")}</select></label>` : "";
      const thumbnail = item.photo_url ? `<img class="cook-ingredient-thumbnail" src="${escapeMealBuilderHtml(item.photo_url)}" alt="" loading="lazy">` : "";
      return `<article class="cook-ingredient-card" data-ingredient-row data-index="${index}">${thumbnail}<div class="cook-ingredient-meta"><div><strong data-ingredient-name>${escapeMealBuilderHtml(selectedName)}</strong>${item.optional ? '<span class="cook-optional-badge">Optional</span>' : ""}</div><span>${escapeMealBuilderHtml(item.group)} · ${escapeMealBuilderHtml(item.unit)}</span>${item.description ? `<small>${escapeMealBuilderHtml(item.description)}</small>` : ""}${variants}</div><div class="cook-ingredient-line-price"><span>${formatMoney(item.price)} each</span><strong>${formatMoney(normalizeIngredientQuantity(item.quantity) * Number(item.price))}</strong></div><div class="cook-ingredient-controls cook-meal-stepper"><button type="button" data-ingredient-minus data-index="${index}" aria-label="Decrease ${escapeMealBuilderHtml(selectedName)} quantity">&minus;</button><input type="number" min="1" step="1" value="${escapeMealBuilderHtml(normalizeIngredientQuantity(item.quantity))}" data-ingredient-quantity data-index="${index}" aria-label="${escapeMealBuilderHtml(selectedName)} quantity"><button type="button" data-ingredient-plus data-index="${index}" aria-label="Increase ${escapeMealBuilderHtml(selectedName)} quantity">+</button><button class="cook-ingredient-remove" type="button" data-ingredient-remove data-index="${index}">Remove</button></div></article>`;
    }).join("");
    renderSummary();
  };

  const renderCustomIngredients = () => {
    customIngredientGrid.innerHTML = Object.entries(config.ingredientCatalog || {}).map(([key, item]) => `<article class="cook-custom-ingredient-card">${item.photo_url ? `<img src="${escapeMealBuilderHtml(item.photo_url)}" alt="${escapeMealBuilderHtml(item.name)}" loading="lazy">` : ""}<div><strong>${escapeMealBuilderHtml(item.name)}</strong><span>${escapeMealBuilderHtml(item.description || item.group || "Ingredient")}</span><b>${formatMoney(item.price)} / ${escapeMealBuilderHtml(item.unit || "portion")}</b></div><button type="button" data-add-custom-ingredient="${escapeMealBuilderHtml(key)}">Add</button></article>`).join("");
  };

  const populateIngredients = () => {
    const templates = config.recipes?.[mealType.value]?.[mealSubtype.value] || [];
    const servings = Number(servingCount.value || 1);
    const customIngredients = ingredients.filter((item) => item.custom);
    ingredients = templates.map((template) => withCatalog({ ...template, quantity: normalizeIngredientQuantity(Number(template.quantity || 1) * servings), selectedVariant: variantOptions(template.variant)[0] || template.name })).concat(customIngredients);
    renderIngredients();
    setStep(ingredients.length ? 4 : 3);
  };

  const renderSuggestionButtons = (target, options, query, attribute) => {
    const normalized = String(query || "").trim().toLowerCase();
    const filtered = Object.entries(options).filter(([, label]) => !normalized || label.toLowerCase().includes(normalized));
    target.innerHTML = filtered.length ? filtered.map(([value, label]) => `<button type="button" role="option" data-${attribute}="${escapeMealBuilderHtml(value)}">${escapeMealBuilderHtml(label)}</button>`).join("") : '<p class="cook-combobox-empty">No matching options</p>';
    target.hidden = false;
  };

  const renderSoupSuggestions = () => renderSuggestionButtons(soupSuggestions, config.subtypes?.soup || {}, soupSearch.value, "soup-value");
  const renderAreaSuggestions = () => renderSuggestionButtons(deliveryAreaSuggestions, config.deliveryAreas || {}, deliveryAreaSearch.value, "area-value");

  const updateSubtypes = () => {
    const options = config.subtypes?.[mealType.value] || {};
    subtypeLabel.textContent = subtypeFieldLabel();
    const placeholderAttributes = mealType.value === "noodles" ? " disabled selected hidden" : "";
    mealSubtype.innerHTML = `<option value=""${placeholderAttributes}>${subtypePlaceholder()}</option>` + Object.entries(options).map(([value, label]) => `<option value="${escapeMealBuilderHtml(value)}">${escapeMealBuilderHtml(label)}</option>`).join("");
    subtypeField.hidden = !mealType.value;
    mealSubtype.disabled = !mealType.value;
    const usesSearch = mealType.value === "soup";
    soupCombobox.hidden = !usesSearch;
    subtypeSelectWrap.hidden = usesSearch;
    soupSearch.value = "";
    closeBuilderMenus();
    ingredients = [];
    renderIngredients();
    setStep(mealType.value ? 2 : 1);
  };

  const updateLandmarks = () => {
    const options = config.deliveryLandmarks?.[deliveryArea.value] || [];
    deliveryLandmark.innerHTML = '<option value="">No landmark selected</option>' + options.map((label) => `<option value="${escapeMealBuilderHtml(label)}">${escapeMealBuilderHtml(label)}</option>`).join("");
    deliveryLandmark.disabled = !deliveryArea.value;
    renderSummary();
    if (deliveryArea.value) setStep(5);
  };

  const resetConfirmation = () => { confirmation.checked = false; processOrder.disabled = true; confirmationStatus.textContent = "Confirm your reviewed basket to enable submission."; };
  const hideMessages = (preserveConfirmation = false) => { validation.hidden = true; validation.textContent = ""; success.hidden = true; if (!preserveConfirmation) resetConfirmation(); };

  mealType.addEventListener("change", () => { hideMessages(); updateSubtypes(); });
  mealSubtype.addEventListener("change", () => { hideMessages(); populateIngredients(); });
  servingCount.addEventListener("change", () => { hideMessages(); if (mealSubtype.value) populateIngredients(); setStep(mealSubtype.value ? 4 : 3); });
  deliveryCity.addEventListener("change", () => {
    const city = config.deliveryCities?.[deliveryCity.value] || {};
    const available = deliveryCity.value === "port-harcourt" && city.available !== false;
    deliveryCityBanner.hidden = available;
    deliveryCityBannerTitle.textContent = available ? "" : `${city.label || "This city"} — ${city.status || "Coming soon"}`;
    deliveryAreaSearch.disabled = !available;
    if (!available) { deliveryArea.value = ""; deliveryAreaSearch.value = ""; updateLandmarks(); }
    hideMessages(); renderSummary();
  });

  soupSearch.addEventListener("focus", renderSoupSuggestions);
  soupSearch.addEventListener("input", renderSoupSuggestions);
  soupSuggestions.addEventListener("click", (event) => {
    const button = event.target.closest?.("[data-soup-value]"); if (!button) return;
    mealSubtype.value = button.dataset.soupValue; soupSearch.value = config.subtypes.soup[mealSubtype.value]; closeBuilderMenus(); hideMessages(); populateIngredients();
  });
  deliveryAreaSearch.addEventListener("focus", renderAreaSuggestions);
  deliveryAreaSearch.addEventListener("input", () => { deliveryArea.value = ""; updateLandmarks(); renderAreaSuggestions(); });
  deliveryAreaSuggestions.addEventListener("click", (event) => {
    const button = event.target.closest?.("[data-area-value]"); if (!button) return;
    deliveryArea.value = button.dataset.areaValue; deliveryAreaSearch.value = config.deliveryAreas[deliveryArea.value]; closeBuilderMenus(); hideMessages(); updateLandmarks();
  });

  deliveryLandmark.addEventListener("change", () => { hideMessages(); renderSummary(); });

  customIngredientGrid.addEventListener("click", (event) => {
    const button = event.target.closest?.("[data-add-custom-ingredient]"); if (!button) return;
    const key = button.dataset.addCustomIngredient; const item = catalogItem(key); if (!item.name) return;
    const existing = ingredients.find((ingredient) => ingredient.key === key);
    if (existing) existing.quantity = normalizeIngredientQuantity(existing.quantity) + 1;
    else ingredients.push(withCatalog({ ...item, key, quantity: 1, selectedVariant: variantOptions(item.variant)[0] || item.name, custom: true }));
    hideMessages(); renderIngredients();
  });

  builder.querySelector("[data-add-custom-name]")?.addEventListener("click", () => {
    const name = customIngredientName.value.trim(); if (!name) return;
    const key = `custom-${name.toLowerCase().replace(/[^a-z0-9]+/g, "-").replace(/^-|-$/g, "") || Date.now()}`;
    const existing = ingredients.find((ingredient) => ingredient.key === key);
    if (existing) existing.quantity = normalizeIngredientQuantity(existing.quantity) + 1;
    else ingredients.push({ key, name, group: "Custom ingredient", unit: "portion", price: 0, quantity: 1, description: "Added by you", photo_url: "", selectedVariant: name, custom: true });
    customIngredientName.value = ""; hideMessages(); renderIngredients();
  });

  ingredientList.addEventListener("click", (event) => {
    const button = event.target.closest?.("button[data-index]"); if (!button) return;
    const index = Number(button.dataset.index); if (!ingredients[index]) return;
    if (button.matches("[data-ingredient-remove]")) ingredients.splice(index, 1);
    if (button.matches("[data-ingredient-minus]")) ingredients[index].quantity = Math.max(1, normalizeIngredientQuantity(ingredients[index].quantity) - 1);
    if (button.matches("[data-ingredient-plus]")) ingredients[index].quantity = normalizeIngredientQuantity(ingredients[index].quantity) + 1;
    hideMessages(); renderIngredients();
  });
  ingredientList.addEventListener("change", (event) => {
    const index = Number(event.target.dataset.index); if (!ingredients[index]) return;
    if (event.target.matches("[data-ingredient-quantity]")) ingredients[index].quantity = normalizeIngredientQuantity(event.target.value);
    if (event.target.matches("[data-ingredient-variant]")) ingredients[index].selectedVariant = event.target.value;
    hideMessages(); renderIngredients();
  });

  confirmation.addEventListener("change", () => {
    hideMessages(true); processOrder.disabled = !confirmation.checked; confirmationStatus.textContent = confirmation.checked ? "Basket confirmed. You can now submit your ingredients to cart." : "Confirm your reviewed basket to enable submission.";
  });

  processOrder.addEventListener("click", () => {
    let message = "";
    if (!mealType.value) message = "Please select a meal type.";
    else if (!mealSubtype.value) message = "Please select a meal subtype.";
    else if (!servingCount.value) message = "Please select the number of servings.";
    else if (deliveryCity.value !== "port-harcourt") message = "Port Harcourt is currently the available delivery city.";
    else if (!deliveryArea.value) message = "Please select a Port Harcourt delivery area to estimate delivery cost.";
    else if (!ingredients.length) message = "Please keep at least one ingredient in your basket.";
    else if (!confirmation.checked) message = "Please confirm your reviewed ingredient basket before submitting.";
    if (message) { validation.textContent = message; validation.hidden = false; success.hidden = true; return; }
    const prefix = `cook-your-meal-${mealType.value}-${mealSubtype.value}-`;
    const selectedItems = ingredients.map((item) => ({ key: `${prefix}${item.key}`, name: item.selectedVariant || item.name, unit: item.unit, price: Number(item.price || 0), quantity: normalizeIngredientQuantity(item.quantity), category: item.group, source: "cook-your-meal", meal_type: mealType.value, meal_subtype: selectedSubtypeLabel(), servings: Number(servingCount.value), delivery_city: deliveryCity.value, delivery_area: deliveryArea.value, delivery_area_label: selectedAreaLabel(), landmark: deliveryLandmark.value, ingredient_group: item.group, description: item.description || "", photo_url: item.photo_url || "", selected_variants: item.selectedVariant || "", selected_variant: item.selectedVariant || "" }));
    writeCart(readCart().filter((item) => !String(item.key).startsWith(prefix)).concat(selectedItems));
    updateHeaderCart();
    syncProductControls();
    successMessage.textContent = `${selectedItems.length} ingredient${selectedItems.length === 1 ? "" : "s"} added to cart.`;
    validation.hidden = true; success.hidden = false; setStep(6);
  });

  builder.querySelector("[data-continue-editing]")?.addEventListener("click", () => { success.hidden = true; });
  document.addEventListener("click", (event) => { if (!event.target.closest?.(".cook-meal-combobox")) closeBuilderMenus(); });
  document.addEventListener("keydown", (event) => { if (event.key === "Escape") closeBuilderMenus(); });
  renderCustomIngredients();
  resetConfirmation();
  renderSummary();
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

  document.querySelectorAll("[data-header-dropdown-close]").forEach((button) => {
    button.addEventListener("click", () => {
      closeMenus();
      closeSuggestions();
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
  initCookMealBuilder();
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
