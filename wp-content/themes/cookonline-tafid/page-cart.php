<?php
get_header();
$cart_checkout_url = is_user_logged_in() ? cookonline_tafid_page_url('checkout') : cookonline_tafid_signup_url('checkout');
?>
<main class="site-main" id="siteMain" data-cook-page="cart">
    <section class="page-section">
        <div class="page-container page-container--wide">
            <div class="section-heading">
                <p class="eyebrow"><?php esc_html_e('Cart', 'cookonline-tafid'); ?></p>
                <h1><?php esc_html_e('Review your selected items.', 'cookonline-tafid'); ?></h1>
                <p><?php esc_html_e('Guests can keep building the basket and create an account only when they are ready to check out.', 'cookonline-tafid'); ?></p>
            </div>

            <div class="page-grid page-grid--two">
                <article class="card">
                    <div id="cartItems" class="cart-list"></div>
                </article>

                <aside class="card card--accent">
                    <div class="section-heading section-heading--compact">
                        <p class="eyebrow"><?php esc_html_e('Summary', 'cookonline-tafid'); ?></p>
                        <h2><?php esc_html_e('Move to checkout only when you are ready.', 'cookonline-tafid'); ?></h2>
                    </div>
                    <div class="summary-card" id="selectedMarketCard"></div>
                    <div class="summary-card" id="cartSummaryCard" data-cart-summary></div>
                    <div class="button-row">
                        <a class="button button-secondary" href="<?php echo esc_url(cookonline_tafid_page_url('markets')); ?>"><?php esc_html_e('Continue shopping', 'cookonline-tafid'); ?></a>
                        <a class="button button-primary" href="<?php echo esc_url($cart_checkout_url); ?>"><?php esc_html_e('Checkout', 'cookonline-tafid'); ?></a>
                    </div>
                </aside>
            </div>
        </div>
    </section>
</main>
<?php
get_footer();

