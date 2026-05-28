<?php
get_header();
?>
<main class="site-main" id="siteMain" data-cook-page="diet-meals">
    <section class="page-section">
        <div class="page-container page-container--wide">
            <div class="section-heading">
                <p class="eyebrow"><?php esc_html_e('Diet meals', 'cookonline-tafid'); ?></p>
                <h1><?php esc_html_e('Browse diet-focused meals before checkout.', 'cookonline-tafid'); ?></h1>
                <p><?php esc_html_e('Guests can explore available diet baskets and add them to cart before creating an account.', 'cookonline-tafid'); ?></p>
            </div>

            <div class="tab-row diet-tabs" id="dietCategoryTabs">
                <button class="tab is-active" type="button" data-diet-category="all"><?php esc_html_e('All', 'cookonline-tafid'); ?></button>
                <button class="tab" type="button" data-diet-category="General healthy meals"><?php esc_html_e('General healthy meals', 'cookonline-tafid'); ?></button>
                <button class="tab" type="button" data-diet-category="Diabetic-friendly meals"><?php esc_html_e('Diabetic-friendly meals', 'cookonline-tafid'); ?></button>
                <button class="tab" type="button" data-diet-category="Low-salt meals"><?php esc_html_e('Low-salt meals', 'cookonline-tafid'); ?></button>
                <button class="tab" type="button" data-diet-category="Weight management"><?php esc_html_e('Weight management', 'cookonline-tafid'); ?></button>
                <button class="tab" type="button" data-diet-category="High-protein meals"><?php esc_html_e('High-protein meals', 'cookonline-tafid'); ?></button>
            </div>

            <div class="page-grid page-grid--two">
                <article class="card">
                    <div class="catalog-grid" id="dietPlanGrid"></div>
                </article>

                <aside class="card card--accent">
                    <div class="section-heading section-heading--compact">
                        <p class="eyebrow"><?php esc_html_e('Cart', 'cookonline-tafid'); ?></p>
                        <h2><?php esc_html_e('Keep diet selections ready before checkout.', 'cookonline-tafid'); ?></h2>
                    </div>
                    <div class="notice-card">
                        <?php esc_html_e('Diet meals are provided for lifestyle support and should not replace professional medical advice.', 'cookonline-tafid'); ?>
                    </div>
                    <div id="cartItems" class="cart-list"></div>
                    <div id="dietCartSummary" class="summary-card" data-cart-summary></div>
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

