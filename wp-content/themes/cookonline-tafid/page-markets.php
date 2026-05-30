<?php
get_header();
$market_checkout_url = is_user_logged_in() ? cookonline_tafid_page_url('checkout') : cookonline_tafid_signup_url('checkout');
?>
<main class="site-main" id="siteMain" data-cook-page="markets">
    <section class="market-store-page" aria-label="<?php esc_attr_e('CookOnline local market storefront', 'cookonline-tafid'); ?>">
        <div class="page-container page-container--wide">
            <section class="market-location-screen" id="marketLocationScreen" aria-labelledby="marketLocationHeading">
                <article class="market-location-card">
                    <p class="eyebrow"><?php esc_html_e('CookOnline Local Market', 'cookonline-tafid'); ?></p>
                    <h1 id="marketLocationHeading"><?php esc_html_e('Choose Your Shopping Location', 'cookonline-tafid'); ?></h1>
                    <p><?php esc_html_e('Select your city so CookOnline can show available local markets near you.', 'cookonline-tafid'); ?></p>
                    <label class="field market-location-field" for="marketLocationSelect">
                        <span><?php esc_html_e('Shopping Location', 'cookonline-tafid'); ?></span>
                        <select id="marketLocationSelect">
                            <option value=""><?php esc_html_e('Select location', 'cookonline-tafid'); ?></option>
                            <option value="Port Harcourt"><?php esc_html_e('Port Harcourt', 'cookonline-tafid'); ?></option>
                            <option value="Lagos"><?php esc_html_e('Lagos', 'cookonline-tafid'); ?></option>
                            <option value="Abuja"><?php esc_html_e('Abuja', 'cookonline-tafid'); ?></option>
                        </select>
                    </label>
                    <button class="button button-primary button-full" id="marketLocationContinue" type="button"><?php esc_html_e('Continue', 'cookonline-tafid'); ?></button>
                    <div class="inline-status market-location-message" id="marketLocationMessage" aria-live="polite"></div>
                </article>
            </section>

            <section class="market-coming-soon" id="marketComingSoon" hidden></section>

            <section class="market-picker-panel" id="marketPickerPanel" hidden aria-labelledby="marketPickerHeading">
                <div class="market-section-heading">
                    <p class="eyebrow"><?php esc_html_e('Port Harcourt is active', 'cookonline-tafid'); ?></p>
                    <h1 id="marketPickerHeading"><?php esc_html_e('Choose a Port Harcourt Market', 'cookonline-tafid'); ?></h1>
                    <p><?php esc_html_e('Select where CookOnline should shop your ingredients.', 'cookonline-tafid'); ?></p>
                </div>
                <div class="market-picker-grid" id="marketList"></div>
                <button class="button button-secondary" id="marketBackToLocation" type="button"><?php esc_html_e('Back to location selection', 'cookonline-tafid'); ?></button>
            </section>

            <section class="market-storefront" id="marketStorefront" hidden aria-labelledby="marketStorefrontHeading">
                <div class="grocery-utility-row">
                    <div class="storefront-badge" id="storefrontMarketBadge"><?php esc_html_e('Shopping in Port Harcourt', 'cookonline-tafid'); ?></div>
                    <button class="button button-secondary" id="changeMarketButton" type="button"><?php esc_html_e('Change location/market', 'cookonline-tafid'); ?></button>
                    <a class="button button-secondary" href="<?php echo esc_url(cookonline_tafid_page_url('sign-in')); ?>"><?php esc_html_e('Sign in', 'cookonline-tafid'); ?></a>
                    <a class="cart-link grocery-cart-summary" href="<?php echo esc_url(cookonline_tafid_page_url('cart')); ?>">
                        <span><?php esc_html_e('Trolley', 'cookonline-tafid'); ?></span>
                        <strong id="marketHeaderCartTotal"><?php esc_html_e('₦0', 'cookonline-tafid'); ?></strong>
                    </a>
                </div>

                <nav class="grocery-offer-strip" id="marketOfferStrip" aria-label="<?php esc_attr_e('Grocery quick links', 'cookonline-tafid'); ?>"></nav>

                <div class="market-storefront-header">
                    <div>
                        <p class="eyebrow"><?php esc_html_e('Fresh ingredient shelves', 'cookonline-tafid'); ?></p>
                        <h1 id="marketStorefrontHeading"><?php esc_html_e('Browse fresh market ingredients', 'cookonline-tafid'); ?></h1>
                    </div>
                    <label class="grocery-search" for="marketSearchInput">
                        <span class="screen-reader-text"><?php esc_html_e('Search ingredients', 'cookonline-tafid'); ?></span>
                        <input id="marketSearchInput" type="search" placeholder="<?php esc_attr_e('Search tomatoes, rice, pepper, chicken…', 'cookonline-tafid'); ?>">
                    </label>
                </div>

                <div class="grocery-controls-row">
                    <nav class="grocery-category-tabs" id="marketCategoryFilters" aria-label="<?php esc_attr_e('Browse ingredient categories', 'cookonline-tafid'); ?>"></nav>
                    <div class="grocery-filter-controls">
                        <label class="field field--compact" for="marketSortSelect">
                            <span><?php esc_html_e('Sort', 'cookonline-tafid'); ?></span>
                            <select id="marketSortSelect">
                                <option value="featured"><?php esc_html_e('Featured', 'cookonline-tafid'); ?></option>
                                <option value="name"><?php esc_html_e('Sort by name', 'cookonline-tafid'); ?></option>
                                <option value="price_asc"><?php esc_html_e('Sort by price: low to high', 'cookonline-tafid'); ?></option>
                                <option value="price_desc"><?php esc_html_e('Sort by price: high to low', 'cookonline-tafid'); ?></option>
                            </select>
                        </label>
                        <label class="field field--compact" for="marketAvailabilitySelect">
                            <span><?php esc_html_e('Availability', 'cookonline-tafid'); ?></span>
                            <select id="marketAvailabilitySelect">
                                <option value="all"><?php esc_html_e('All products', 'cookonline-tafid'); ?></option>
                                <option value="in_stock"><?php esc_html_e('In stock only', 'cookonline-tafid'); ?></option>
                                <option value="out_of_stock"><?php esc_html_e('Out of stock only', 'cookonline-tafid'); ?></option>
                            </select>
                        </label>
                    </div>
                </div>

                <div class="grocery-store-layout">
                    <section class="grocery-products-column" aria-label="<?php esc_attr_e('Ingredient products', 'cookonline-tafid'); ?>">
                        <div class="grocery-shelf-heading" id="marketProductsHeading"><?php esc_html_e('All ingredients', 'cookonline-tafid'); ?></div>
                        <div class="market-product-grid" id="marketItems"></div>
                    </section>

                    <aside class="grocery-trolley-panel" aria-label="<?php esc_attr_e('Shopping trolley', 'cookonline-tafid'); ?>">
                        <div class="trolley-panel-header">
                            <div>
                                <p class="eyebrow"><?php esc_html_e('Trolley', 'cookonline-tafid'); ?></p>
                                <h2><?php esc_html_e('Your market basket', 'cookonline-tafid'); ?></h2>
                            </div>
                            <span class="status-pill" id="marketTrolleyCount"><?php esc_html_e('0 items', 'cookonline-tafid'); ?></span>
                        </div>
                        <div class="summary-card" id="marketTrolleyRoute"></div>
                        <div id="marketTrolleyItems" class="trolley-items"></div>
                        <div id="marketTrolleySummary" class="trolley-summary"></div>
                        <div class="button-row trolley-actions">
                            <a class="button button-secondary" href="<?php echo esc_url(cookonline_tafid_page_url('cart')); ?>"><?php esc_html_e('View cart', 'cookonline-tafid'); ?></a>
                            <a class="button button-primary" href="<?php echo esc_url($market_checkout_url); ?>"><?php esc_html_e('Checkout', 'cookonline-tafid'); ?></a>
                        </div>
                    </aside>
                </div>
            </section>
        </div>
    </section>

    <button class="market-mobile-trolley" id="marketMobileTrolley" type="button" hidden>
        <span class="market-mobile-trolley__count">0 items</span>
        <strong class="market-mobile-trolley__total">₦0</strong>
        <span><?php esc_html_e('View trolley', 'cookonline-tafid'); ?></span>
    </button>
    <div id="mobileBasketBar" class="mobile-basket" hidden>
        <div class="mobile-basket__left">
            <span id="mobileBasketCount">0</span>
            <span>items</span>
        </div>
        <div class="mobile-basket__center">
            <strong id="mobileBasketTotal">NGN 0</strong>
        </div>
        <div class="mobile-basket__actions">
            <button id="mobileBasketView" class="button button-secondary">View</button>
            <a id="mobileBasketCheckout" class="button button-primary" href="<?php echo esc_url($market_checkout_url); ?>"><?php esc_html_e('Checkout', 'cookonline-tafid'); ?></a>
        </div>
    </div>

    <div id="marketCartDrawer" class="cart-drawer" hidden aria-hidden="true"></div>
</main>
<?php
get_footer();
