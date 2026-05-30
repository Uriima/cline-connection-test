<?php
get_header();
$market_checkout_url = is_user_logged_in() ? cookonline_tafid_page_url('checkout') : cookonline_tafid_signup_url('checkout');
?>
<main class="site-main" id="siteMain" data-cook-page="markets">
    <section class="page-section market-shop-page">
        <div class="page-container page-container--wide">
            <div class="section-heading">
                <p class="eyebrow"><?php esc_html_e('Local market shopping', 'cookonline-tafid'); ?></p>
                <h1><?php esc_html_e('Buy Ingredients from Local Markets', 'cookonline-tafid'); ?></h1>
                <p><?php esc_html_e('Shop fresh ingredients from selected local markets in your city.', 'cookonline-tafid'); ?></p>
            </div>

            <section class="market-location-panel" aria-labelledby="marketLocationHeading">
                <div>
                    <p class="eyebrow"><?php esc_html_e('Choose your shopping location', 'cookonline-tafid'); ?></p>
                    <h2 id="marketLocationHeading"><?php esc_html_e('Where should we shop for you?', 'cookonline-tafid'); ?></h2>
                    <p><?php esc_html_e('Manual city selection comes first. Port Harcourt is active now; Lagos and Abuja are coming soon.', 'cookonline-tafid'); ?></p>
                </div>
                <div class="location-pill-grid" id="marketLocationPills" role="group" aria-label="<?php esc_attr_e('Choose your shopping location', 'cookonline-tafid'); ?>">
                    <button class="location-pill" type="button" data-city-choice="Port Harcourt"><?php esc_html_e('Port Harcourt', 'cookonline-tafid'); ?><span><?php esc_html_e('Active', 'cookonline-tafid'); ?></span></button>
                    <button class="location-pill" type="button" data-city-choice="Lagos"><?php esc_html_e('Lagos', 'cookonline-tafid'); ?><span><?php esc_html_e('Coming soon', 'cookonline-tafid'); ?></span></button>
                    <button class="location-pill" type="button" data-city-choice="Abuja"><?php esc_html_e('Abuja', 'cookonline-tafid'); ?><span><?php esc_html_e('Coming soon', 'cookonline-tafid'); ?></span></button>
                </div>
            </section>

            <section class="market-coming-soon" id="marketComingSoon" hidden></section>

            <section class="market-browse-shell" id="marketBrowseShell" hidden>
                <div class="shopping-topbar" aria-label="<?php esc_attr_e('Market shopping controls', 'cookonline-tafid'); ?>">
                    <label class="shopping-search" for="marketSearchInput">
                        <span class="screen-reader-text"><?php esc_html_e('Find an ingredient', 'cookonline-tafid'); ?></span>
                        <input id="marketSearchInput" type="search" placeholder="<?php esc_attr_e('Search tomatoes, rice, pepper, chicken...', 'cookonline-tafid'); ?>">
                    </label>
                    <label class="field field--compact shopping-select">
                        <span><?php esc_html_e('Location', 'cookonline-tafid'); ?></span>
                        <select id="marketCitySelect">
                            <option value=""><?php esc_html_e('Choose location', 'cookonline-tafid'); ?></option>
                        </select>
                    </label>
                    <label class="field field--compact shopping-select">
                        <span><?php esc_html_e('Market', 'cookonline-tafid'); ?></span>
                        <select id="marketHeaderSelect"></select>
                    </label>
                    <a class="button button-secondary shopping-login" href="<?php echo esc_url(cookonline_tafid_page_url('sign-in')); ?>"><?php esc_html_e('Sign in', 'cookonline-tafid'); ?></a>
                    <a class="cart-link shopping-cart-button" href="<?php echo esc_url(cookonline_tafid_page_url('cart')); ?>">
                        <span><?php esc_html_e('Cart', 'cookonline-tafid'); ?></span>
                        <strong id="marketHeaderCartTotal"><?php esc_html_e('₦0', 'cookonline-tafid'); ?></strong>
                    </a>
                </div>

                <div class="inline-status" id="locationStatus"><?php esc_html_e('Select Port Harcourt to see available markets.', 'cookonline-tafid'); ?></div>

                <div class="page-grid page-grid--market">
                    <aside class="card market-sidebar">
                        <div class="section-heading section-heading--compact">
                            <p class="eyebrow"><?php esc_html_e('Port Harcourt markets', 'cookonline-tafid'); ?></p>
                            <h2><?php esc_html_e('Select market', 'cookonline-tafid'); ?></h2>
                        </div>
                        <div class="market-grid market-grid--stacked" id="marketList"></div>
                    </aside>

                    <article class="card market-products-card">
                        <div class="section-heading section-heading--compact">
                            <p class="eyebrow"><?php esc_html_e('Browse ingredients', 'cookonline-tafid'); ?></p>
                            <h2 id="marketProductsHeading"><?php esc_html_e('Choose a market to browse products.', 'cookonline-tafid'); ?></h2>
                        </div>
                        <div class="tab-row category-scroll" id="marketCategoryFilters"></div>
                        <div class="catalog-grid market-product-grid" id="marketItems"></div>
                    </article>
                </div>

                <div class="page-grid page-grid--two market-cart-row">
                    <article class="card">
                        <div class="section-heading section-heading--compact">
                            <p class="eyebrow"><?php esc_html_e('Cart', 'cookonline-tafid'); ?></p>
                            <h2><?php esc_html_e('Keep your basket ready before checkout.', 'cookonline-tafid'); ?></h2>
                        </div>
                        <div id="cartItems" class="cart-list"></div>
                    </article>

                    <aside class="card card--accent">
                        <div class="section-heading section-heading--compact">
                            <p class="eyebrow"><?php esc_html_e('Summary', 'cookonline-tafid'); ?></p>
                            <h2><?php esc_html_e('Review your market and basket before checkout.', 'cookonline-tafid'); ?></h2>
                        </div>
                        <div id="selectedMarketCard" class="summary-card"></div>
                        <div id="marketCartSummary" class="summary-card" data-cart-summary></div>
                        <div class="button-row">
                            <a class="button button-secondary" href="<?php echo esc_url(cookonline_tafid_page_url('cart')); ?>"><?php esc_html_e('View cart', 'cookonline-tafid'); ?></a>
                            <a class="button button-primary" href="<?php echo esc_url($market_checkout_url); ?>"><?php esc_html_e('Checkout', 'cookonline-tafid'); ?></a>
                        </div>
                    </aside>
                </div>
            </section>
        </div>
    </section>

    <button class="floating-cart" id="floatingCartButton" type="button" hidden>
        <span class="floating-cart__count">0 items</span>
        <strong class="floating-cart__total">NGN 0</strong>
        <span><?php esc_html_e('View cart', 'cookonline-tafid'); ?></span>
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
