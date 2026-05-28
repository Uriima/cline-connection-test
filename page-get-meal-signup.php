<?php
get_header();

$payload            = cookonline_tafid_frontend_payload();
$notice             = cookonline_tafid_signup_notice();
$next_flow          = cookonline_tafid_normalize_flow(wp_unslash($_GET['next'] ?? 'checkout'));
$referral_code      = sanitize_text_field(wp_unslash($_GET['ref'] ?? ''));
$initial_method     = sanitize_key(wp_unslash($_GET['method'] ?? ''));
$initial_method     = in_array($initial_method, array('email', 'phone'), true) ? $initial_method : '';
$redirect_target    = cookonline_tafid_auth_redirect_target($next_flow, wp_unslash($_GET['redirect_to'] ?? ''));
$social_redirect    = $referral_code ? add_query_arg('ref', $referral_code, $redirect_target) : $redirect_target;
$signup_url         = cookonline_tafid_signup_url($next_flow, $referral_code, $redirect_target);
$email_method_url   = add_query_arg('method', 'email', $signup_url);
$phone_method_url   = add_query_arg('method', 'phone', $signup_url);
$agreement_url      = cookonline_tafid_page_url('user-agreement');
$privacy_url        = cookonline_tafid_page_url('privacy-policy');
$sign_in_url        = cookonline_tafid_sign_in_url($redirect_target, $next_flow, $referral_code);
$app_icon           = cookonline_tafid_app_icon_url();
$google_button      = cookonline_tafid_social_provider_button_markup('google', $social_redirect, 'register');
$facebook_button    = cookonline_tafid_social_provider_button_markup('facebook', $social_redirect, 'register');
$google_admin_note  = cookonline_tafid_render_social_setup_notice('google');
$facebook_admin_note= cookonline_tafid_render_social_setup_notice('facebook');
?>
<main class="site-main" id="siteMain" data-cook-page="get-meal-signup">
    <section class="page-section">
        <div class="page-container page-container--narrow">
            <article class="card auth-card">
                <div class="auth-brand">
                    <?php if ($app_icon) : ?>
                        <img class="auth-brand__icon" src="<?php echo esc_url($app_icon); ?>" alt="">
                    <?php endif; ?>
                    <div class="auth-brand__copy">
                        <strong><?php esc_html_e('CookOnline by Tafid', 'cookonline-tafid'); ?></strong>
                        <span><?php esc_html_e('Create your Get Meal account', 'cookonline-tafid'); ?></span>
                    </div>
                </div>

                <div class="section-heading section-heading--compact">
                    <h1><?php esc_html_e('Create your Get Meal account', 'cookonline-tafid'); ?></h1>
                </div>

                <?php if ('checkout' === $next_flow) : ?>
                    <p class="inline-note inline-note--strong"><?php esc_html_e('Create an account to complete your order.', 'cookonline-tafid'); ?></p>
                <?php endif; ?>

                <?php if ($notice) : ?>
                    <div class="notice-card notice-card--<?php echo esc_attr($notice['type']); ?>"><?php echo esc_html($notice['message']); ?></div>
                <?php endif; ?>

                <div class="signup-method-stage" id="cookonlineMethodScreen">
                    <div class="provider-grid">
                        <?php if ($google_button) : ?>
                            <div class="social-provider-slot social-provider-slot--google"><?php echo $google_button; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
                        <?php endif; ?>
                        <?php if ($facebook_button) : ?>
                            <div class="social-provider-slot social-provider-slot--facebook"><?php echo $facebook_button; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
                        <?php endif; ?>
                        <a class="provider-button provider-button--primary" id="cookonline-email-signup" href="<?php echo esc_url($email_method_url); ?>" data-signup-method="email">
                            <span><?php esc_html_e('Continue with Email', 'cookonline-tafid'); ?></span>
                        </a>
                        <a class="provider-button provider-button--light" id="cookonline-phone-signup" href="<?php echo esc_url($phone_method_url); ?>" data-signup-method="phone">
                            <span><?php esc_html_e('Continue with Phone Number', 'cookonline-tafid'); ?></span>
                        </a>
                    </div>
                    <p class="auth-switch"><?php esc_html_e('Already have an account?', 'cookonline-tafid'); ?> <a href="<?php echo esc_url($sign_in_url); ?>"><?php esc_html_e('Sign in', 'cookonline-tafid'); ?></a></p>
                    <?php if ($google_admin_note) : ?>
                        <?php echo $google_admin_note; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                    <?php endif; ?>
                    <?php if ($facebook_admin_note) : ?>
                        <?php echo $facebook_admin_note; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                    <?php endif; ?>
                </div>

                <div class="notice-card notice-card--soft" id="authStatusCard" hidden></div>

                <div class="signup-form-shell<?php echo $initial_method ? ' is-visible' : ''; ?>" id="getMealSignupFormShell"<?php echo $initial_method ? '' : ' hidden'; ?> data-initial-method="<?php echo esc_attr($initial_method); ?>">
                    <button class="back-link" type="button" id="signupBackButton">&larr; <?php esc_html_e('Choose another method', 'cookonline-tafid'); ?></button>
                    <div class="section-heading section-heading--compact">
                        <h2 id="signupFormHeading"><?php esc_html_e('Sign up with email', 'cookonline-tafid'); ?></h2>
                    </div>
                    <form class="form-grid" id="cookonlineSignupForm" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                        <input type="hidden" name="action" value="cookonline_tafid_signup">
                        <input type="hidden" name="signup_method" value="<?php echo esc_attr($initial_method ?: 'email'); ?>" id="signupMethodField">
                        <input type="hidden" name="next_flow" value="<?php echo esc_attr($next_flow); ?>">
                        <input type="hidden" name="redirect_to" value="<?php echo esc_attr($redirect_target); ?>">
                        <input type="text" name="company_name" class="signup-honeypot" tabindex="-1" autocomplete="off">
                        <?php wp_nonce_field('cookonline_tafid_signup', 'cookonline_tafid_signup_nonce'); ?>

                        <label class="field">
                            <span><?php esc_html_e('First name', 'cookonline-tafid'); ?></span>
                            <input type="text" name="first_name" placeholder="Adaobi" required>
                        </label>
                        <label class="field">
                            <span><?php esc_html_e('Last name', 'cookonline-tafid'); ?></span>
                            <input type="text" name="last_name" placeholder="Okafor" required>
                        </label>
                        <label class="field field-email field-full">
                            <span><?php esc_html_e('Email address', 'cookonline-tafid'); ?></span>
                            <input type="email" name="email" id="signupEmailField" placeholder="adaobi@example.com" required>
                        </label>
                        <label class="field field-full">
                            <span><?php esc_html_e('Phone number', 'cookonline-tafid'); ?></span>
                            <input type="tel" name="phone" placeholder="+234 801 234 5678" required>
                        </label>
                        <label class="field">
                            <span><?php esc_html_e('Password', 'cookonline-tafid'); ?></span>
                            <input type="password" name="password" placeholder="<?php esc_attr_e('Minimum 8 characters', 'cookonline-tafid'); ?>" required>
                        </label>
                        <label class="field">
                            <span><?php esc_html_e('Confirm password', 'cookonline-tafid'); ?></span>
                            <input type="password" name="confirm_password" placeholder="<?php esc_attr_e('Repeat password', 'cookonline-tafid'); ?>" required>
                        </label>
                        <label class="field field-full">
                            <span><?php esc_html_e('Referral code, optional', 'cookonline-tafid'); ?></span>
                            <input type="text" name="referral_code" value="<?php echo esc_attr($referral_code); ?>" placeholder="TAFID001">
                        </label>
                        <label class="checkbox field-full">
                            <input type="checkbox" name="agreement" value="1" required>
                            <span>
                                <?php
                                printf(
                                    wp_kses(
                                        __('I agree to the <a href="%s" target="_blank" rel="noopener noreferrer">User Agreement</a>', 'cookonline-tafid'),
                                        array('a' => array('href' => array(), 'target' => array(), 'rel' => array()))
                                    ),
                                    esc_url($agreement_url)
                                );
                                ?>
                            </span>
                        </label>
                        <label class="checkbox field-full">
                            <input type="checkbox" name="privacy" value="1" required>
                            <span>
                                <?php
                                printf(
                                    wp_kses(
                                        __('I agree to the <a href="%s" target="_blank" rel="noopener noreferrer">Privacy Policy</a>', 'cookonline-tafid'),
                                        array('a' => array('href' => array(), 'target' => array(), 'rel' => array()))
                                    ),
                                    esc_url($privacy_url)
                                );
                                ?>
                            </span>
                        </label>
                        <button class="button button-primary button-full" type="submit"><?php esc_html_e('Create Get Meal Account', 'cookonline-tafid'); ?></button>
                    </form>
                </div>
            </article>
        </div>
    </section>
</main>
<?php
get_footer();
