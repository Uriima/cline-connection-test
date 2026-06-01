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

                <section class="cook-flow-card cook-meal-checkout" id="cookMealCheckoutFlow" hidden data-cook-meal-checkout>
                    <p class="eyebrow"><?php esc_html_e('COOK YOUR MEAL · PHASE 1', 'cookonline-tafid'); ?></p>
                    <h2><?php esc_html_e('Payment confirmation preview', 'cookonline-tafid'); ?></h2>
                    <p><?php esc_html_e('Choose a placeholder payment method to simulate the next step. No payment details are collected and no real payment is processed.', 'cookonline-tafid'); ?></p>
                    <p class="inline-note"><?php esc_html_e('Order number will be generated after payment confirmation.', 'cookonline-tafid'); ?></p>
                    <div class="cook-payment-options">
                        <?php foreach (array('Bank transfer', 'USSD', 'Card') as $method) : ?>
                            <button class="button button-secondary" type="button" data-payment-placeholder="<?php echo esc_attr(strtolower(str_replace(' ', '-', $method))); ?>"><?php echo esc_html($method); ?></button>
                        <?php endforeach; ?>
                    </div>

                    <div class="cook-payment-success" data-payment-success hidden>
                        <h3><?php esc_html_e('Payment confirmation received.', 'cookonline-tafid'); ?></h3>
                        <p><?php esc_html_e('Your CookOnline meal order has been created.', 'cookonline-tafid'); ?></p>
                        <p><?php esc_html_e('Order number:', 'cookonline-tafid'); ?> <strong data-meal-order-number></strong></p>
                        <button class="button button-primary" type="button" data-cook-now><?php esc_html_e('Cook Now', 'cookonline-tafid'); ?></button>
                    </div>

                    <div class="cook-progress-card" data-cook-progress hidden>
                        <p class="eyebrow"><?php esc_html_e('PROGRESS', 'cookonline-tafid'); ?></p>
                        <h3><?php esc_html_e('Cooking animation placeholder.', 'cookonline-tafid'); ?></h3>
                        <p><?php esc_html_e('Your meal preparation flow will appear here.', 'cookonline-tafid'); ?></p>
                        <ol class="cook-progress-list">
                            <li class="is-active"><?php esc_html_e('Order received', 'cookonline-tafid'); ?></li>
                            <li class="is-active"><?php esc_html_e('Cooking in progress', 'cookonline-tafid'); ?></li>
                            <li class="is-active"><?php esc_html_e('Food is ready', 'cookonline-tafid'); ?></li>
                        </ol>
                        <button class="button button-primary" type="button" data-show-dispatch><?php esc_html_e('Show dispatch status', 'cookonline-tafid'); ?></button>
                    </div>

                    <div class="cook-dispatch-card" data-dispatch-card hidden>
                        <p class="eyebrow"><?php esc_html_e('DELIVERY', 'cookonline-tafid'); ?></p>
                        <h3><?php esc_html_e('Food is ready', 'cookonline-tafid'); ?></h3>
                        <p><?php esc_html_e('Your order has been dispatched.', 'cookonline-tafid'); ?></p>
                        <dl>
                            <div><dt><?php esc_html_e('Delivery person', 'cookonline-tafid'); ?></dt><dd><?php esc_html_e('Assigned after dispatch confirmation', 'cookonline-tafid'); ?></dd></div>
                            <div><dt><?php esc_html_e('Phone number', 'cookonline-tafid'); ?></dt><dd><?php esc_html_e('Available after assignment', 'cookonline-tafid'); ?></dd></div>
                            <div><dt><?php esc_html_e('Dispatch status', 'cookonline-tafid'); ?></dt><dd><?php esc_html_e('On the way placeholder', 'cookonline-tafid'); ?></dd></div>
                        </dl>
                        <h3><?php esc_html_e('Confirm or reject order', 'cookonline-tafid'); ?></h3>
                        <div class="cook-delivery-actions">
                            <button class="button button-primary" type="button" data-confirm-delivery><?php esc_html_e('Confirm order received', 'cookonline-tafid'); ?></button>
                            <button class="button button-secondary" type="button" data-report-issue><?php esc_html_e('Report an issue', 'cookonline-tafid'); ?></button>
                        </div>
                        <form class="cook-issue-form" data-issue-form hidden>
                            <label class="field">
                                <span><?php esc_html_e('Reason for rejecting the order', 'cookonline-tafid'); ?></span>
                                <textarea rows="3" required data-issue-reason></textarea>
                            </label>
                            <button class="button button-secondary" type="submit"><?php esc_html_e('Submit issue report', 'cookonline-tafid'); ?></button>
                        </form>
                        <p class="notice-card notice-card--success" data-delivery-message hidden></p>
                    </div>

                    <form class="cook-feedback-card" data-feedback-card hidden>
                        <p class="eyebrow"><?php esc_html_e('REVIEW', 'cookonline-tafid'); ?></p>
                        <h3><?php esc_html_e('Customer review and feedback', 'cookonline-tafid'); ?></h3>
                        <label class="field">
                            <span><?php esc_html_e('Rating', 'cookonline-tafid'); ?></span>
                            <select required>
                                <option value=""><?php esc_html_e('Select rating', 'cookonline-tafid'); ?></option>
                                <option value="5"><?php esc_html_e('5 — Excellent', 'cookonline-tafid'); ?></option>
                                <option value="4"><?php esc_html_e('4 — Very good', 'cookonline-tafid'); ?></option>
                                <option value="3"><?php esc_html_e('3 — Good', 'cookonline-tafid'); ?></option>
                                <option value="2"><?php esc_html_e('2 — Fair', 'cookonline-tafid'); ?></option>
                                <option value="1"><?php esc_html_e('1 — Needs improvement', 'cookonline-tafid'); ?></option>
                            </select>
                        </label>
                        <label class="field">
                            <span><?php esc_html_e('Feedback comment', 'cookonline-tafid'); ?></span>
                            <textarea rows="3" required></textarea>
                        </label>
                        <button class="button button-primary" type="submit" data-feedback-submit><?php esc_html_e('Submit feedback', 'cookonline-tafid'); ?></button>
                        <p class="notice-card notice-card--success" data-feedback-success hidden><?php esc_html_e('Thank you. Your feedback has been recorded for publishing review.', 'cookonline-tafid'); ?></p>
                    </form>
                </section>
            </div>
        </div>
    </section>
</main>
<?php
get_footer();

