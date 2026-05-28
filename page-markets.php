<?php
get_header();
?>
<main class="site-main" id="siteMain" data-cook-page="markets">
    <section class="page-section">
        <div class="page-container page-container--wide">
            <div class="section-heading">
                <p class="eyebrow"><?php esc_html_e('Markets', 'cookonline-tafid'); ?></p>
                <h1><?php esc_html_e('Buy ingredients from local market', 'cookonline-tafid'); ?></h1>
                <p><?php esc_html_e('Browse markets, compare ingredients, and add products to your cart before checkout.', 'cookonline-tafid'); ?></p>
            </div>

            <article class="card search-card">
                <div class="search-shell">
                    <label class="search-field" for="marketSearchInput">
                        <span class="screen-reader-text"><?php esc_html_e('Search ingredients and products', 'cookonline-tafid'); ?></span>
                        <input id="marketSearchInput" type="search" placeholder="<?php esc_attr_e('Search rice, tomatoes, fish, oil...', 'cookonline-tafid'); ?>">
                    </label>
                    <div class="search-actions">
                        <button class="button button-secondary" id="useLocationButton" type="button"><?php esc_html_e('Use my location to find nearby markets', 'cookonline-tafid'); ?></button>
                        <label class="field field--compact">
                            <span><?php esc_html_e('Choose city', 'cookonline-tafid'); ?></span>
                            <select id="marketCitySelect"></select>
                        </label>
                    </div>
                    <div class="inline-status" id="locationStatus"><?php esc_html_e('Browse markets directly or use location when you want nearby suggestions.', 'cookonline-tafid'); ?></div>
                </div>
            </article>

            <div class="page-grid page-grid--two">
                <article class="card">
                    <div class="section-heading section-heading--compact">
                        <p class="eyebrow"><?php esc_html_e('Available markets', 'cookonline-tafid'); ?></p>
                        <h2><?php esc_html_e('Choose a market for this basket.', 'cookonline-tafid'); ?></h2>
                    </div>
                    <div class="market-grid" id="marketList"></div>
                </article>

                <article class="card">
                    <div class="section-heading section-heading--compact">
                        <p class="eyebrow"><?php esc_html_e('Categories and products', 'cookonline-tafid'); ?></p>
                        <h2><?php esc_html_e('Browse ingredients and add them to cart.', 'cookonline-tafid'); ?></h2>
                    </div>
                    <div class="tab-row" id="marketCategoryFilters"></div>
                    <div class="catalog-grid" id="marketItems"></div>
                </article>
            </div>

            <div class="page-grid page-grid--two">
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
                        <a class="button button-primary" href="<?php echo esc_url(cookonline_tafid_page_url('checkout')); ?>"><?php esc_html_e('Checkout', 'cookonline-tafid'); ?></a>
                    </div>
                </aside>
            </div>
        </div>
    </section>

    <button class="floating-cart" id="floatingCartButton" type="button" hidden>
        <span class="floating-cart__count">0 items</span>
        <strong class="floating-cart__total">NGN 0</strong>
        <span><?php esc_html_e('View cart', 'cookonline-tafid'); ?></span>
    </button>
</main>
<?php
get_footer();

