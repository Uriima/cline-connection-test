<?php
get_header();
?>
<main class="site-main" id="siteMain" data-cook-page="cart">
    <section class="page-section">
        <div class="page-container">
            <div class="section-heading section-heading--compact">
                <p class="eyebrow"><?php esc_html_e('CART', 'cookonline-tafid'); ?></p>
                <h1><?php esc_html_e('Your cart', 'cookonline-tafid'); ?></h1>
            </div>
            <div class="cart-layout">
                <div class="card cart-state" id="cartEmptyState" hidden>
                    <h2><?php esc_html_e('Your cart is empty.', 'cookonline-tafid'); ?></h2>
                </div>
                <div class="card cart-details" id="cartDetails" hidden>
                    <div id="cartItems"></div>
                    <div class="cart-summary">
                        <div class="cart-summary__row">
                            <span><?php esc_html_e('Subtotal', 'cookonline-tafid'); ?></span>
                            <strong id="cartSubtotal"><?php echo esc_html(cookonline_tafid_ngn(0)); ?></strong>
                        </div>
                        <div class="cart-summary__actions">
                            <a class="button button-secondary" href="<?php echo esc_url(cookonline_tafid_page_url('markets')); ?>"><?php esc_html_e('Continue shopping', 'cookonline-tafid'); ?></a>
                            <a class="button button-primary" href="<?php echo esc_url(cookonline_tafid_page_url('checkout')); ?>"><?php esc_html_e('Checkout', 'cookonline-tafid'); ?></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
<?php
get_footer();

