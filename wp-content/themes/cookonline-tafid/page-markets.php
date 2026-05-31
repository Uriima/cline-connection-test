<?php
get_header();
$market_checkout_url = is_user_logged_in() ? cookonline_tafid_page_url('checkout') : cookonline_tafid_signup_url('checkout');
$markets_base_url = cookonline_tafid_page_url('markets');
$port_harcourt_url = add_query_arg('location', 'port-harcourt', $markets_base_url);
$lagos_url = add_query_arg('location', 'lagos', $markets_base_url);
$abuja_url = add_query_arg('location', 'abuja', $markets_base_url);
?>
<main class="site-main" id="siteMain" data-cook-page="markets">
    <section class="market-store-page" aria-label="<?php esc_attr_e('CookOnline local market storefront', 'cookonline-tafid'); ?>">
        <div class="page-container page-container--wide">
            <section class="market-location-screen cook-market-location-screen" id="marketLocationScreen" aria-labelledby="marketLocationHeading">
                <article class="market-location-card">
                    <p class="eyebrow"><?php esc_html_e('CookOnline Local Market', 'cookonline-tafid'); ?></p>
                    <h1 id="marketLocationHeading"><?php esc_html_e('Choose Your Shopping Location', 'cookonline-tafid'); ?></h1>
                    <p><?php esc_html_e('Select your city so CookOnline can show available local markets near you.', 'cookonline-tafid'); ?></p>
                    <div class="market-location-options" aria-label="<?php esc_attr_e('Available shopping locations', 'cookonline-tafid'); ?>">
                        <a class="market-location-option is-open" href="<?php echo esc_url($port_harcourt_url); ?>">
                            <span class="status-pill"><?php esc_html_e('Active', 'cookonline-tafid'); ?></span>
                            <strong><?php esc_html_e('Port Harcourt', 'cookonline-tafid'); ?></strong>
                            <small><?php esc_html_e('Shop fresh ingredients from Market A, Market B, or Market C.', 'cookonline-tafid'); ?></small>
                        </a>
                        <a class="market-location-option" href="<?php echo esc_url($lagos_url); ?>">
                            <span class="status-pill status-pill--muted"><?php esc_html_e('Coming soon', 'cookonline-tafid'); ?></span>
                            <strong><?php esc_html_e('Lagos', 'cookonline-tafid'); ?></strong>
                            <small><?php esc_html_e('Local-market ingredient shopping is being prepared.', 'cookonline-tafid'); ?></small>
                        </a>
                        <a class="market-location-option" href="<?php echo esc_url($abuja_url); ?>">
                            <span class="status-pill status-pill--muted"><?php esc_html_e('Coming soon', 'cookonline-tafid'); ?></span>
                            <strong><?php esc_html_e('Abuja', 'cookonline-tafid'); ?></strong>
                            <small><?php esc_html_e('Local-market ingredient shopping is being prepared.', 'cookonline-tafid'); ?></small>
                        </a>
                    </div>
                </article>
            </section>

            <section class="market-coming-soon" id="marketComingSoon" hidden></section>

            <section class="market-picker-panel cook-market-selection-screen" id="marketPickerPanel" hidden aria-labelledby="marketPickerHeading">
                <div class="market-section-heading">
                    <p class="eyebrow"><?php esc_html_e('Port Harcourt is active', 'cookonline-tafid'); ?></p>
                    <h1 id="marketPickerHeading"><?php esc_html_e('Choose a Port Harcourt Market', 'cookonline-tafid'); ?></h1>
                    <p><?php esc_html_e('Select where CookOnline should shop your ingredients.', 'cookonline-tafid'); ?></p>
                </div>
                <div class="market-picker-grid" id="marketList"></div>
                <button class="market-back-link" id="marketBackToLocation" type="button"><?php esc_html_e('Back to location selection', 'cookonline-tafid'); ?></button>
            </section>

            <section class="market-storefront cook-market-catalogue-screen" id="marketStorefront" hidden aria-labelledby="marketStorefrontHeading">
                <div class="grocery-utility-row cook-shop-toolbar">
                    <label class="grocery-search" for="marketSearchInput">
                        <span class="screen-reader-text"><?php esc_html_e('Search ingredients', 'cookonline-tafid'); ?></span>
                        <input id="marketSearchInput" type="search" placeholder="<?php esc_attr_e('Find an ingredient', 'cookonline-tafid'); ?>">
                    </label>
                    <span class="storefront-chip" id="storefrontLocationChip"><?php esc_html_e('Port Harcourt', 'cookonline-tafid'); ?></span>
                    <span class="storefront-chip" id="storefrontMarketBadge"><?php esc_html_e('Market', 'cookonline-tafid'); ?></span>
                    <button class="button button-secondary button-slim" id="changeMarketButton" type="button"><?php esc_html_e('Change market', 'cookonline-tafid'); ?></button>
                    <a class="button button-secondary button-slim" href="<?php echo esc_url(cookonline_tafid_page_url('sign-in')); ?>"><?php esc_html_e('Sign in', 'cookonline-tafid'); ?></a>
                    <a class="cart-link grocery-cart-summary" href="<?php echo esc_url(cookonline_tafid_page_url('cart')); ?>">
                        <span id="marketHeaderCartLabel"><?php esc_html_e('Cart', 'cookonline-tafid'); ?></span>
                        <strong id="marketHeaderCartTotal"></strong>
                    </a>
                </div>

                <nav class="grocery-category-tabs cook-category-rail" id="marketCategoryFilters" aria-label="<?php esc_attr_e('Browse ingredient categories', 'cookonline-tafid'); ?>"></nav>

                <div class="market-storefront-header">
                    <div>
                        <h1 id="marketStorefrontHeading"><?php esc_html_e('Market ingredients', 'cookonline-tafid'); ?></h1>
                        <p class="summary-muted" id="marketStorefrontSubtitle"></p>
                    </div>
                </div>

                <nav class="grocery-offer-strip" id="marketOfferStrip" aria-label="<?php esc_attr_e('Grocery quick links', 'cookonline-tafid'); ?>"></nav>

                <div class="grocery-product-tools" aria-label="<?php esc_attr_e('Product tools', 'cookonline-tafid'); ?>">
                    <div class="grocery-shelf-heading" id="marketProductsHeading"><?php esc_html_e('Showing ingredients', 'cookonline-tafid'); ?></div>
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
                        <div class="market-product-grid cook-product-grid" id="marketItems"></div>
                    </section>

                    <aside class="grocery-trolley-panel" id="marketTrolleyPanel" hidden aria-label="<?php esc_attr_e('Shopping trolley', 'cookonline-tafid'); ?>">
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
                        <div class="button-row trolley-actions" id="marketTrolleyActions" hidden>
                            <a class="button button-secondary" href="<?php echo esc_url(cookonline_tafid_page_url('cart')); ?>"><?php esc_html_e('View cart', 'cookonline-tafid'); ?></a>
                            <a class="button button-primary" href="<?php echo esc_url($market_checkout_url); ?>"><?php esc_html_e('Checkout', 'cookonline-tafid'); ?></a>
                        </div>
                    </aside>
                </div>
            </section>
        </div>
    </section>

    <div class="market-mobile-trolley" id="marketMobileTrolley" hidden>
        <span class="market-mobile-trolley__summary">Cart</span>
        <a href="<?php echo esc_url(cookonline_tafid_page_url('cart')); ?>"><?php esc_html_e('View cart', 'cookonline-tafid'); ?></a>
        <a href="<?php echo esc_url($market_checkout_url); ?>"><?php esc_html_e('Checkout', 'cookonline-tafid'); ?></a>
    </div>
</main>
<?php
get_footer();
