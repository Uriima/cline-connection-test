<?php
get_header();
?>
<main class="site-main" id="siteMain" data-cook-page="cook-your-meal">
    <section class="page-section">
        <div class="page-container page-container--wide">
            <div class="section-heading">
                <p class="eyebrow"><?php esc_html_e('Cook your meal', 'cookonline-tafid'); ?></p>
                <h1><?php esc_html_e('Build your ingredient basket before checkout.', 'cookonline-tafid'); ?></h1>
                <p><?php esc_html_e('Choose a meal, adjust servings, remove optional extras, and add ingredients to your cart.', 'cookonline-tafid'); ?></p>
            </div>

            <div class="page-grid page-grid--two">
                <article class="card">
                    <div class="builder-shell" id="mealBuilderPanel"></div>
                </article>

                <article class="card">
                    <div class="section-heading section-heading--compact">
                        <p class="eyebrow"><?php esc_html_e('Meal categories', 'cookonline-tafid'); ?></p>
                        <h2><?php esc_html_e('Choose a dish to start.', 'cookonline-tafid'); ?></h2>
                    </div>
                    <div class="catalog-grid" id="recipeCatalog"></div>
                </article>
            </div>

            <div class="page-grid page-grid--two">
                <article class="card">
                    <div class="section-heading section-heading--compact">
                        <p class="eyebrow"><?php esc_html_e('Cart', 'cookonline-tafid'); ?></p>
                        <h2><?php esc_html_e('Review your ingredient basket.', 'cookonline-tafid'); ?></h2>
                    </div>
                    <div id="cartItems" class="cart-list"></div>
                </article>

                <aside class="card card--accent">
                    <div class="section-heading section-heading--compact">
                        <p class="eyebrow"><?php esc_html_e('Next step', 'cookonline-tafid'); ?></p>
                        <h2><?php esc_html_e('Choose a market or continue to checkout when ready.', 'cookonline-tafid'); ?></h2>
                    </div>
                    <div id="cookMealSummary" class="summary-card" data-cart-summary></div>
                    <div class="button-row">
                        <a class="button button-secondary" href="<?php echo esc_url(cookonline_tafid_flow_url('market')); ?>"><?php esc_html_e('Browse markets', 'cookonline-tafid'); ?></a>
                        <a class="button button-primary" href="<?php echo esc_url(cookonline_tafid_page_url('cart')); ?>"><?php esc_html_e('View cart', 'cookonline-tafid'); ?></a>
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

