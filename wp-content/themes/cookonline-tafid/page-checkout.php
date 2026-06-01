<?php
get_header();
$redirect_to = cookonline_tafid_page_url('checkout');
$signup_url = cookonline_tafid_signup_url('checkout', cookonline_tafid_current_referral_code(), $redirect_to);
$sign_in_url = cookonline_tafid_sign_in_url($redirect_to, 'checkout', cookonline_tafid_current_referral_code());
?>
<main class="site-main" id="siteMain" data-cook-page="checkout" data-user-logged-in="<?php echo is_user_logged_in() ? '1' : '0'; ?>">
    <section class="page-section">
        <div class="page-container">
            <div class="section-heading section-heading--compact">
                <p class="eyebrow"><?php esc_html_e('CHECKOUT', 'cookonline-tafid'); ?></p>
                <h1><?php esc_html_e('Complete your order', 'cookonline-tafid'); ?></h1>
            </div>
            <div class="checkout-layout">
                <div class="card cart-state" id="checkoutEmptyState" hidden>
                    <h2><?php esc_html_e('Your cart is empty.', 'cookonline-tafid'); ?></h2>
                </div>

                <?php if (!is_user_logged_in()) : ?>
                    <div class="card info-card" id="checkoutGuestGate" hidden>
                        <h2><?php esc_html_e('Create an account to complete your order.', 'cookonline-tafid'); ?></h2>
                        <div class="hero__actions">
                            <a class="button button-primary" href="<?php echo esc_url($signup_url); ?>"><?php esc_html_e('Create account', 'cookonline-tafid'); ?></a>
                            <a class="button button-secondary" href="<?php echo esc_url($sign_in_url); ?>"><?php esc_html_e('Sign in', 'cookonline-tafid'); ?></a>
                        </div>
                    </div>
                <?php else : ?>
                    <form class="card form-grid" id="checkoutOrderForm">
                        <label class="field">
                            <span><?php esc_html_e('Name', 'cookonline-tafid'); ?></span>
                            <input type="text" value="<?php echo esc_attr(wp_get_current_user()->display_name); ?>" required>
                        </label>
                        <label class="field">
                            <span><?php esc_html_e('Phone number', 'cookonline-tafid'); ?></span>
                            <input type="tel" value="<?php echo esc_attr((string) get_user_meta(get_current_user_id(), 'cookonline_phone', true)); ?>" required>
                        </label>
                        <label class="field field-full">
                            <span><?php esc_html_e('Billing / delivery address', 'cookonline-tafid'); ?></span>
                            <textarea rows="3" required></textarea>
                        </label>
                        <label class="field field-full">
                            <span><?php esc_html_e('Delivery note', 'cookonline-tafid'); ?></span>
                            <textarea rows="2"></textarea>
                        </label>
                        <label class="field">
                            <span><?php esc_html_e('Payment method', 'cookonline-tafid'); ?></span>
                            <select>
                                <option><?php esc_html_e('Bank transfer', 'cookonline-tafid'); ?></option>
                                <option><?php esc_html_e('USSD', 'cookonline-tafid'); ?></option>
                                <option><?php esc_html_e('Card', 'cookonline-tafid'); ?></option>
                            </select>
                        </label>
                        <div class="field field-full">
                            <button class="button button-primary" type="button"><?php esc_html_e('Place order', 'cookonline-tafid'); ?></button>
                        </div>
                    </form>
                <?php endif; ?>

            </div>
        </div>
    </section>
</main>
<?php
get_footer();

