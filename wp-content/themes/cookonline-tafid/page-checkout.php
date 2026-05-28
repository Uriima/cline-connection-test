<?php
get_header();

$sign_up_url = cookonline_tafid_signup_url('checkout');
$sign_in_url = cookonline_tafid_sign_in_url(cookonline_tafid_page_url('checkout'));
$payload     = cookonline_tafid_frontend_payload();
$bank_name   = $payload['payments']['bankName'] ?? 'Tafid Settlement Bank';
?>
<main class="site-main" id="siteMain" data-cook-page="checkout">
    <section class="page-section">
        <div class="page-container page-container--wide">
            <div class="section-heading">
                <p class="eyebrow"><?php esc_html_e('Checkout', 'cookonline-tafid'); ?></p>
                <h1><?php esc_html_e('Complete your order when your basket is ready.', 'cookonline-tafid'); ?></h1>
            </div>

            <?php if (!is_user_logged_in()) : ?>
                <div class="page-grid page-grid--two">
                    <article class="card">
                        <h2><?php esc_html_e('Create an account to complete your order.', 'cookonline-tafid'); ?></h2>
                        <p><?php esc_html_e('Your basket stays in cart. Create an account or sign in only at checkout.', 'cookonline-tafid'); ?></p>
                        <div class="button-row">
                            <a class="button button-primary" href="<?php echo esc_url($sign_up_url); ?>"><?php esc_html_e('Create account', 'cookonline-tafid'); ?></a>
                            <a class="button button-secondary" href="<?php echo esc_url($sign_in_url); ?>"><?php esc_html_e('Sign in', 'cookonline-tafid'); ?></a>
                        </div>
                    </article>

                    <aside class="card card--accent">
                        <div id="cartItems" class="cart-list"></div>
                        <div id="selectedMarketCard" class="summary-card"></div>
                        <div id="checkoutSummary" class="summary-card" data-cart-summary></div>
                    </aside>
                </div>
            <?php else : ?>
                <div class="page-grid page-grid--two">
                    <article class="card">
                        <form class="form-grid" id="checkoutForm">
                            <label class="field">
                                <span><?php esc_html_e('Name', 'cookonline-tafid'); ?></span>
                                <input type="text" name="billingName" placeholder="Adaobi Okafor" required>
                            </label>
                            <label class="field">
                                <span><?php esc_html_e('Phone number', 'cookonline-tafid'); ?></span>
                                <input type="tel" name="billingPhone" placeholder="+234 801 234 5678" required>
                            </label>
                            <label class="field full-width">
                                <span><?php esc_html_e('Billing email', 'cookonline-tafid'); ?></span>
                                <input type="email" name="billingEmail" placeholder="adaobi@example.com" required>
                            </label>
                            <label class="field full-width">
                                <span><?php esc_html_e('Billing / delivery address', 'cookonline-tafid'); ?></span>
                                <input type="text" name="billingAddress" placeholder="12 Admiralty Way, Port Harcourt" required>
                            </label>
                            <label class="field full-width">
                                <span><?php esc_html_e('Delivery note', 'cookonline-tafid'); ?></span>
                                <input type="text" name="deliveryNote" placeholder="<?php esc_attr_e('Optional', 'cookonline-tafid'); ?>">
                            </label>
                            <label class="field">
                                <span><?php esc_html_e('Payment method', 'cookonline-tafid'); ?></span>
                                <select name="paymentMethod" id="paymentMethodSelect">
                                    <option value="Bank Transfer"><?php esc_html_e('Bank transfer', 'cookonline-tafid'); ?></option>
                                    <option value="USSD"><?php esc_html_e('USSD', 'cookonline-tafid'); ?></option>
                                    <option value="Card"><?php esc_html_e('Card', 'cookonline-tafid'); ?></option>
                                </select>
                            </label>
                            <label class="field">
                                <span><?php esc_html_e('Referral attribution', 'cookonline-tafid'); ?></span>
                                <input type="text" name="referralAttribution" placeholder="<?php esc_attr_e('Optional', 'cookonline-tafid'); ?>">
                            </label>
                        </form>
                    </article>

                    <aside class="card card--accent">
                        <div id="selectedMarketCard" class="summary-card"></div>
                        <div id="cartItems" class="cart-list"></div>
                        <div id="checkoutSummary" class="summary-card"></div>
                        <div class="notice-card" id="paymentHint"><?php echo esc_html(sprintf(__('Bank transfer details will use %s when selected.', 'cookonline-tafid'), $bank_name)); ?></div>
                        <button class="button button-primary button-full" id="placeOrderButton" type="button"><?php esc_html_e('Place order', 'cookonline-tafid'); ?></button>
                        <div class="inline-status" id="orderResult"><?php esc_html_e('Your order number will appear here after checkout.', 'cookonline-tafid'); ?></div>
                    </aside>
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>
<?php
get_footer();

