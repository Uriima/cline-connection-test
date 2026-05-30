<?php
get_header();
$market_checkout_url = is_user_logged_in() ? cookonline_tafid_page_url('checkout') : cookonline_tafid_signup_url('checkout');
?>
<main class="site-main" id="siteMain" data-cook-page="markets">
    <section class="market-store-page" aria-label="<?php esc_attr_e('CookOnline local market storefront', 'cookonline-tafid'); ?>">
        <div class="page-container page-container--wide">
            <section class="market-select-screen" id="marketSelectionScreen" aria-labelledby="marketSelectionHeading">
                <div class="market-select-hero">
                    <p class="eyebrow"><?php esc_html_e('CookOnline Local Market', 'cookonline-tafid'); ?></p>
                    <h1 id="marketSelectionHeading"><?php esc_html_e('Choose where we should shop for you', 'cookonline-tafid'); ?></h1>
                    <p><?php esc_html_e('Select your city and market before browsing fresh ingredients.', 'cookonline-tafid'); ?></p>
                </div>

                <div class="market-location-cards" id="marketLocationCards" aria-label="<?php esc_attr_e('Choose your shopping location', 'cookonline-tafid'); ?>">
                    <article class="market-choice-card" data-city-card="Port Harcourt">
                        <span class="status-pill"><?php esc_html_e('Active', 'cookonline-tafid'); ?></span>
                        <h2><?php esc_html_e('Port Harcourt', 'cookonline-tafid'); ?></h2>
                        <p><?php esc_html_e('Shop fresh ingredients from active Port Harcourt local markets today.', 'cookonline-tafid'); ?></p>
                        <button class="button button-primary" type="button" data-city-choice="Port Harcourt"><?php esc_html_e('Select Port Harcourt', 'cookonline-tafid'); ?></button>
                    </article>
                    <article class="market-choice-card" data-city-card="Lagos">
                        <span class="status-pill status-pill--muted"><?php esc_html_e('Coming soon', 'cookonline-tafid'); ?></span>
                        <h2><?php esc_html_e('Lagos', 'cookonline-tafid'); ?></h2>
                        <p><?php esc_html_e('We are preparing local-market ingredient shopping for Lagos.', 'cookonline-tafid'); ?></p>
                        <button class="button button-secondary" type="button" data-city-choice="Lagos"><?php esc_html_e('View update', 'cookonline-tafid'); ?></button>
                    </article>
                    <article class="market-choice-card" data-city-card="Abuja">
                        <span class="status-pill status-pill--muted"><?php esc_html_e('Coming soon', 'cookonline-tafid'); ?></span>
                        <h2><?php esc_html_e('Abuja', 'cookonline-tafid'); ?></h2>
                        <p><?php esc_html_e('We are preparing local-market ingredient shopping for Abuja.', 'cookonline-tafid'); ?></p>
                        <button class="button button-secondary" type="button" data-city-choice="Abuja"><?php esc_html_e('View update', 'cookonline-tafid'); ?></button>
                    </article>
                </div>

                <section class="market-coming-soon" id="marketComingSoon" hidden></section>

                <section class="market-picker-panel" id="marketPickerPanel" hidden aria-labelledby="marketPickerHeading">
                    <div class="market-section-heading">
                        <p class="eyebrow"><?php esc_html_e('Choose market', 'cookonline-tafid'); ?></p>
                        <h2 id="marketPickerHeading"><?php esc_html_e('Select a Port Harcourt market', 'cookonline-tafid'); ?></h2>
                        <p><?php esc_html_e('Pick one market to open the grocery storefront and start filling your trolley.', 'cookonline-tafid'); ?></p>
                    </div>
                    <div class="market-picker-grid" id="marketList"></div>
                </section>
            </section>

            <section class="market-storefront" id="marketStorefront" hidden aria-labelledby="marketStorefrontHeading">
                <div class="grocery-utility-row">
                    <div class="storefront-badge" id="storefrontMarketBadge"><?php esc_html_e('Shopping in Port Harcourt', 'cookonline-tafid'); ?></div>
                    <button class="button button-secondary" id="changeMarketButton" type="button"><?php esc_html_e('Change market', 'cookonline-tafid'); ?></button>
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
                        <input id="marketSearchInput" type="search" placeholder="<?php esc_attr_e('Search tomatoes, pepper, rice, chicken…', 'cookonline-tafid'); ?>">
                    </label>
                </div>

                <nav class="grocery-category-tabs" id="marketCategoryFilters" aria-label="<?php esc_attr_e('Browse ingredient categories', 'cookonline-tafid'); ?>"></nav>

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
